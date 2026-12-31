<?php

namespace frontend\controllers;

use common\models\project\AdmissionPeriod;
use common\models\project\Applicant;
use common\models\User;
use DateTimeImmutable;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\ConflictHttpException;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\Response;
use yii\web\ServerErrorHttpException;

class ApplicantController extends Controller
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['enroll' => ['POST']],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
        ];
    }

    public function actionEnroll(): Response
    {
        $userId = Yii::$app->user->id;
        $officeId = Yii::$app->params['admissionOfficeId'];
        Applicant::getDb()->transaction(static function ($db) use ($userId, $officeId): void {
            // Serialize submissions for this account before checking its enrollment history.
            $status = $db->createCommand(
                'SELECT [[status]] FROM {{%user}} WHERE [[id]] = :id FOR UPDATE',
                [':id' => $userId],
            )->queryScalar();
            if ($status === false || (int) $status !== User::STATUS_ACTIVE) {
                throw new ForbiddenHttpException();
            }

            if (Applicant::find()->withDeleted()->where(['user_id' => $userId])->exists()) {
                throw new ConflictHttpException(Yii::t('frontend', 'This account is already registered for admission.'));
            }

            // Keep the active period stable until the applicant and its child records are saved.
            $period = AdmissionPeriod::findBySql(
                'SELECT * FROM {{%admission_period}} WHERE [[is_deleted]] = 0 AND [[is_active]] = :active LIMIT 1 FOR SHARE',
                [':active' => AdmissionPeriod::ENABLED],
            )->one();
            if (!$period?->isPublicRegistrationAvailable(new DateTimeImmutable('@' . time()), true)) {
                throw new ForbiddenHttpException(Yii::t('frontend', 'Admission registration is closed.'));
            }

            $applicant = new Applicant([
                'user_id' => $userId,
                'admission_period_id' => $period->id,
                'office_id' => $officeId,
            ]);
            if (!$applicant->save()) {
                Yii::error($applicant->getErrors(), __METHOD__);
                throw new ServerErrorHttpException(Yii::t('frontend', 'Unable to complete admission registration.'));
            }
        });

        return $this->redirect(['/site/index', '#' => 'psb'], 303);
    }
}
