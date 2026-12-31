<?php

namespace frontend\modules\user\controllers;

use common\models\User;
use common\models\UserToken;
use frontend\modules\user\models\LoginForm;
use frontend\modules\user\models\PasswordResetRequestForm;
use frontend\modules\user\models\ResetPasswordForm;
use frontend\modules\user\models\SignupForm;
use frontend\modules\user\models\ResendEmailForm;
use Throwable;
use Yii;
use yii\authclient\AuthAction;
use yii\authclient\BaseClient;
use yii\base\Exception;
use yii\base\InvalidArgumentException;
use yii\db\StaleObjectException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\widgets\ActiveForm;

/**
 * Class SignInController
 * @package frontend\modules\user\controllers
 * @author Eugene Terentev <eugene@terentev.net>
 */
class SignInController extends Controller
{

    /**
     * @return array
     */
    public function actions(): array
    {
        return [
            'oauth' => [
                'class' => AuthAction::class,
                'successCallback' => [$this, 'successOAuthCallback']
            ]
        ];
    }

    /**
     * @return array
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => [
                            'signup', 'login', 'login-by-pass', 'request-password-reset', 'reset-password', 'oauth', 'activation', 'resend-email'
                        ],
                        'allow' => true,
                        'roles' => ['?']
                    ],
                    [
                        'actions' => [
                            'signup', 'login', 'request-password-reset', 'reset-password', 'oauth', 'activation', 'resend-email'
                        ],
                        'allow' => false,
                        'roles' => ['@'],
                        'denyCallback' => function () {
                            return Yii::$app->controller->redirect(['/user/default/index']);
                        }
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ]
                ]
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post']
                ]
            ]
        ];
    }

    /**
     * @return array|string|Response
     */
    public function actionLogin(): Response|array|string
    {
        $model = new LoginForm();
        if (Yii::$app->request->isAjax) {
            $model->load($_POST);
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        return $this->render('login', [
            'model' => $model
        ]);
    }

    /**
     * @param $token
     * @return Response
     * @throws ForbiddenHttpException
     * @throws \Exception
     * @throws Throwable
     * @throws StaleObjectException
     */
    public function actionLoginByPass($token): Response
    {
        if (!$this->module->enableLoginByPass) {
            throw new NotFoundHttpException();
        }

        $user = UserToken::use($token, UserToken::TYPE_LOGIN_PASS);

        if ($user === null || (int) $user->status !== User::STATUS_ACTIVE) {
            throw new ForbiddenHttpException();
        }

        Yii::$app->user->login($user);
        return $this->goHome();
    }

    /**
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    /**
     * @return string|Response
     * @throws Exception
     */
    public function actionSignup(): Response|string
    {
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post())) {
            $user = $model->signup();
            if ($user !== null) {
                if ((int) $user->status === User::STATUS_ACTIVE) {
                    Yii::$app->user->login($user);
                } else {
                    $this->setActivationPendingFlash($model->activationEmailFailed);
                }
                return $this->goHome();
            }
        }

        return $this->render('signup', [
            'model' => $model
        ]);
    }

    /**
     * @param $token
     * @return Response
     * @throws BadRequestHttpException
     * @throws NotFoundHttpException|Throwable
     */
    public function actionActivation($token): Response
    {
        if (!$this->module->enableEmailActivation) {
            throw new NotFoundHttpException();
        }

        $token = UserToken::find()
            ->byType(UserToken::TYPE_ACTIVATION)
            ->byToken($token)
            ->notExpired()
            ->one();

        if (!$token || !$token->user) {
            throw new BadRequestHttpException;
        }

        $user = $token->user;
        User::getDb()->transaction(function () use ($user): void {
            $updated = User::updateAll(
                ['status' => User::STATUS_ACTIVE],
                ['id' => $user->id, 'status' => User::STATUS_NOT_ACTIVE]
            );
            if ($updated !== 1) {
                throw new BadRequestHttpException;
            }

            $user->refresh();
            if (Yii::$app->authManager->getRolesByUser($user->id) === []) {
                $user->assignDefaultRole();
            }
            UserToken::deleteAll(['user_id' => $user->id, 'type' => UserToken::TYPE_ACTIVATION]);
        });
        Yii::$app->getUser()->login($user);
        Yii::$app->getSession()->setFlash('alert', [
            'body' => Yii::t('frontend', 'Your account has been successfully activated.'),
            'options' => ['class' => 'alert-success']
        ]);

        return $this->goHome();
    }

    /**
     * @return string|Response
     */
    public function actionRequestPasswordReset(): Response|string
    {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->getSession()->setFlash('alert', [
                    'body' => Yii::t('frontend', 'Check your email for further instructions.'),
                    'options' => ['class' => 'alert-success']
                ]);

                return $this->goHome();
            } else {
                Yii::$app->getSession()->setFlash('alert', [
                    'body' => Yii::t('frontend', 'Sorry, we are unable to reset password for email provided.'),
                    'options' => ['class' => 'alert-danger']
                ]);
            }
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * @param $token
     * @return string|Response
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token): Response|string
    {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->getSession()->setFlash('alert', [
                'body' => Yii::t('frontend', 'New password was saved.'),
                'options' => ['class' => 'alert-success']
            ]);
            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionResendEmail(): Response|string
    {
        if (!$this->module->enableEmailActivation) {
            throw new NotFoundHttpException();
        }

        $model = new ResendEmailForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->getSession()->setFlash('alert', [
                    'body' => Yii::t('frontend', 'Check your email for further instructions.'),
                    'options' => ['class' => 'alert-success']
                ]);

                return $this->goHome();
            } else {
                Yii::$app->getSession()->setFlash('alert', [
                    'body' => Yii::t('frontend', 'Sorry, we are unable to resend activation link for email provided.'),
                    'options' => ['class' => 'alert-danger']
                ]);
            }
        }

        return $this->render('resend-email', [
            'model' => $model,
        ]);
    }

    /**
     * @param $client BaseClient
     * @return bool
     * @throws Exception
     * @throws \Exception
     */
    public function successOAuthCallback($client): bool
    {
        // use BaseClient::normalizeUserAttributeMap to provide consistency for user attribute`s names
        $attributes = $client->getUserAttributes();
        $user = User::find()->where([
            'oauth_client' => $client->getName(),
            'oauth_client_user_id' => ArrayHelper::getValue($attributes, 'id')
        ])->one();
        if ($user instanceof User) {
            if ((int) $user->status !== User::STATUS_ACTIVE) {
                $this->setActivationPendingFlash();
                return false;
            }

            return Yii::$app->user->login($user, 3600 * 24 * 30);
        }

        $user = new User();
        $user->scenario = 'oauth_create';
        $user->username = ArrayHelper::getValue($attributes, 'login');
        $email = ArrayHelper::getValue($attributes, 'email')
            ?? ArrayHelper::getValue($attributes, ['emails', 0, 'value']);
        if (!is_string($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Yii::$app->session->setFlash('alert', [
                'options' => ['class' => 'alert-danger'],
                'body' => Yii::t('frontend', 'An email address is required to activate your account.'),
            ]);
            return false;
        }
        $user->email = $email;
        $user->oauth_client = $client->getName();
        $user->oauth_client_user_id = ArrayHelper::getValue($attributes, 'id');
        $requiresEmailActivation = $this->module->enableEmailActivation;
        $user->status = $requiresEmailActivation ? User::STATUS_NOT_ACTIVE : User::STATUS_ACTIVE;
        $user->setPassword(Yii::$app->security->generateRandomString());
        $saved = User::getDb()->transaction(static function () use ($user, $attributes, $client): bool {
            if (!$user->save()) {
                return false;
            }
            $profileData = [];
            if ($client->getName() === 'facebook') {
                $profileData['firstname'] = ArrayHelper::getValue($attributes, 'first_name');
                $profileData['lastname'] = ArrayHelper::getValue($attributes, 'last_name');
            }
            $user->afterSignup($profileData);
            return true;
        });
        if ($saved) {
            if (!$requiresEmailActivation) {
                return Yii::$app->user->login($user, 3600 * 24 * 30);
            }
            $activationEmailFailed = !(new ResendEmailForm(['email' => $user->email]))->sendEmail();
            $this->setActivationPendingFlash($activationEmailFailed);
            return false;
        }

        if ($user->email && User::find()->where(['email' => $user->email])->exists()) {
            Yii::$app->session->setFlash('alert', [
                'options' => ['class' => 'alert-danger'],
                'body' => Yii::t('frontend', 'We already have a user with email {email}.', ['email' => $user->email]),
            ]);
            return false;
        }

        throw new Exception('OAuth error');
    }

    private function setActivationPendingFlash(bool $activationEmailFailed = false): void
    {
        if ($activationEmailFailed) {
            Yii::$app->session->setFlash('alert', [
                'body' => Yii::t('frontend', 'Your account was created, but the activation email could not be sent. Use “Resend my activation email” on the sign-in page to try again.'),
                'options' => ['class' => 'alert-warning'],
            ]);
            return;
        }

        Yii::$app->session->setFlash('alert', [
            'body' => $this->module->enableEmailActivation
                ? Yii::t('frontend', 'Your account is awaiting activation. Check your email for further instructions.')
                : Yii::t('frontend', 'Your account is awaiting activation by an administrator.'),
            'options' => ['class' => 'alert-success'],
        ]);
    }
}
