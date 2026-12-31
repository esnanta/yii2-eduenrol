<?php

namespace frontend\modules\user\models;

use common\models\User;
use common\models\UserToken;
use Yii;
use yii\base\InvalidArgumentException;
use yii\base\Model;

/**
 * Password reset form
 */
class ResetPasswordForm extends Model
{
    /**
     * @var
     */
    public $password;

    /**
     * @var UserToken
     */
    private $token;

    /**
     * Creates a form model given a token.
     *
     * @param  string $token
     * @param  array $config name-value pairs that will be used to initialize the object properties
     * @throws \yii\base\InvalidArgumentException if token is empty or not valid
     */
    public function __construct($token, $config = [])
    {
        if (empty($token) || !is_string($token)) {
            throw new InvalidArgumentException('Password reset token cannot be blank.');
        }
        /** @var UserToken $tokenModel */
        $this->token = UserToken::find()
            ->notExpired()
            ->byType(UserToken::TYPE_PASSWORD_RESET)
            ->byToken($token)
            ->one();

        if (!$this->token) {
            throw new InvalidArgumentException('Wrong password reset token.');
        }
        parent::__construct($config);
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['password', 'required'],
            ['password', 'string', 'min' => 6],
        ];
    }

    /**
     * Resets password.
     *
     * @return boolean if password was reset.
     */
    public function resetPassword()
    {
        $user = $this->token->user;
        if ($user === null || (int) $user->status !== User::STATUS_ACTIVE) {
            return false;
        }

        $user->setPassword($this->password);
        $transaction = User::getDb()->beginTransaction();
        $level = $transaction->getLevel();
        try {
            $claimed = UserToken::deleteAll([
                'and',
                ['id' => $this->token->id],
                ['>', 'expire_at', time()],
            ]);
            // The form has already validated the new password. Leave unrelated account fields alone.
            if ($claimed !== 1 || $user->update(false, ['password_hash', 'updated_at']) !== 1) {
                return false;
            }

            $transaction->commit();
            return true;
        } finally {
            if ($transaction->getIsActive() && $transaction->getLevel() === $level) {
                $transaction->rollBack();
            }
        }
    }

    /**
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'password' => Yii::t('frontend', 'Password')
        ];
    }
}
