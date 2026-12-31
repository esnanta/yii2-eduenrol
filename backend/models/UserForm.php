<?php

namespace backend\models;

use common\models\User;
use common\models\UserToken;
use Yii;
use yii\base\Exception;
use yii\base\Model;
use yii\helpers\ArrayHelper;

/**
 * Create user form
 */
class UserForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $status;
    public $roles;

    private $model;
    private array $originalRoles = [];

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            ['username', 'filter', 'filter' => 'trim'],
            ['username', 'required'],
            ['username', 'unique', 'targetClass' => User::class, 'filter' => function ($query) {
                if (!$this->getModel()->isNewRecord) {
                    $query->andWhere(['not', ['id' => $this->getModel()->id]]);
                }
            }],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'filter', 'filter' => 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'filter' => function ($query) {
                if (!$this->getModel()->isNewRecord) {
                    $query->andWhere(['not', ['id' => $this->getModel()->id]]);
                }
            }],

            ['password', 'required', 'on' => 'create'],
            ['password', 'string', 'min' => 6],

            [['status'], 'integer'],
            [['roles'], 'each',
                'rule' => ['in', 'range' => ArrayHelper::getColumn(
                    Yii::$app->authManager->getRoles(),
                    'name'
                )]
            ],
        ];
    }

    /**
     * @return User
     */
    public function getModel()
    {
        if (!$this->model) {
            $this->model = new User();
        }
        return $this->model;
    }

    /**
     * @param User $model
     * @return mixed
     */
    public function setModel($model)
    {
        $this->username = $model->username;
        $this->email = $model->email;
        $this->status = $model->status;
        $this->model = $model;
        $auth = Yii::$app->authManager;
        $this->originalRoles = array_keys(array_intersect_key(
            $auth->getRoles(),
            $auth->getAssignments($model->getId()),
        ));
        $this->roles = $this->originalRoles;
        return $this->model;
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'username' => Yii::t('common', 'Username'),
            'email' => Yii::t('common', 'Email'),
            'status' => Yii::t('common', 'Status'),
            'password' => Yii::t('common', 'Password'),
            'roles' => Yii::t('common', 'Roles')
        ];
    }

    /**
     * Signs user up.
     * @return bool|null whether the model was saved, or null if validation fails
     * @throws Exception
     */
    public function save()
    {
        if (!$this->validate()) {
            return null;
        }

        $model = $this->getModel();
        $isNewRecord = $model->getIsNewRecord();
        $activatingAccount = !$isNewRecord
            && (int) $model->status === User::STATUS_NOT_ACTIVE
            && (int) $this->status === User::STATUS_ACTIVE;
        // Yii submits an empty string for an unchecked checkbox list.
        $roles = is_array($this->roles) ? array_unique($this->roles) : [];

        return User::getDb()->transaction(function () use ($model, $isNewRecord, $activatingAccount, $roles): bool {
            $model->username = $this->username;
            $model->email = $this->email;
            $model->status = $this->status;
            if ($this->password) {
                $model->setPassword($this->password);
            }
            if (!$model->save()) {
                throw new Exception('Model not saved');
            }

            if ($isNewRecord) {
                $model->afterSignup();
            }
            if ($roles !== $this->originalRoles) {
                $auth = Yii::$app->authManager;
                $availableRoles = $auth->getRoles();
                $assignedRoles = array_keys(array_intersect_key(
                    $availableRoles,
                    $auth->getAssignments($model->getId()),
                ));
                foreach (array_diff($roles, $assignedRoles) as $name) {
                    if (!isset($availableRoles[$name])) {
                        throw new Exception('The selected role no longer exists.');
                    }
                    $auth->assign($availableRoles[$name], $model->getId());
                }
                foreach (array_diff($assignedRoles, $roles) as $name) {
                    $auth->revoke($availableRoles[$name], $model->getId());
                }
            }
            if ($activatingAccount) {
                if ($roles === []) {
                    $model->assignDefaultRole();
                }
                UserToken::deleteAll(['user_id' => $model->getId(), 'type' => UserToken::TYPE_ACTIVATION]);
            }

            return !$model->hasErrors();
        });
    }
}
