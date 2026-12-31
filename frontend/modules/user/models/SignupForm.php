<?php

namespace frontend\modules\user\models;

use common\models\User;
use Yii;
use yii\base\Exception;
use yii\base\Model;

/**
 * Signup form
 */
class SignupForm extends Model
{
    /**
     * @var string
     */
    public $username;
    /**
     * @var string
     */
    public $email;
    /**
     * @var string
     */
    public $password;
    /**
     * @var string
     */
    public $password_confirm;

    public bool $activationEmailFailed = false;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['username', 'email', 'password', 'password_confirm'], 'required'],
            ['username', 'filter', 'filter' => 'trim'],
            ['username', 'unique',
                'targetClass' => '\common\models\User',
                'message' => Yii::t('frontend', 'This username has already been taken.')
            ],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'filter', 'filter' => 'trim'],
            ['email', 'email'],
            ['email', 'unique',
                'targetClass' => '\common\models\User',
                'message' => Yii::t('frontend', 'This email address has already been taken.')
            ],

            ['password', 'string', 'min' => 6],
            ['password_confirm', 'compare', 'compareAttribute' => 'password', 'skipOnEmpty' => false],
        ];
    }

    /**
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'username' => Yii::t('frontend', 'Username'),
            'email' => Yii::t('frontend', 'E-mail'),
            'password' => Yii::t('frontend', 'Password'),
            'password_confirm' => Yii::t('frontend', 'Confirm Password')
        ];
    }

    /**
     * Signs user up.
     *
     * @return User|null the saved model or null if saving fails
     * @throws Exception
     */
    public function signup()
    {
        $this->activationEmailFailed = false;
        if (!$this->validate()) {
            return null;
        }

        $requiresEmailActivation = Yii::$app->getModule('user')->enableEmailActivation;
        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->status = $requiresEmailActivation ? User::STATUS_NOT_ACTIVE : User::STATUS_ACTIVE;
        $user->setPassword($this->password);
        User::getDb()->transaction(static function () use ($user): void {
            if (!$user->save()) {
                throw new Exception("User couldn't be saved");
            }

            $user->afterSignup();
        });
        if ($requiresEmailActivation) {
            $this->activationEmailFailed = !(new ResendEmailForm(['email' => $user->email]))->sendEmail();
        }

        return $user;
    }
}
