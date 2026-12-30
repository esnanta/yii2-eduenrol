<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\StaffQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%staff}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $user_id
 * @property int|null $employment_id
 * @property string|null $title
 * @property string $initial
 * @property string|null $identity_number
 * @property string|null $phone_number
 * @property int|null $gender_status
 * @property int|null $active_status
 * @property string|null $address
 * @property string|null $asset_name
 * @property string|null $email
 * @property string|null $description
 * @property string $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $is_deleted
 * @property string|null $deleted_at
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 * @property \common\models\project\Employment|null $employment
 * @property \common\models\project\Office|null $office
 * @property \common\models\User|null $user
 */
class Staff extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%staff}}';
    }

    public function rules(): array
    {
        return [
            [['office_id', 'user_id', 'employment_id', 'title', 'identity_number', 'phone_number', 'gender_status', 'active_status', 'address', 'asset_name', 'email', 'description'], 'default', 'value' => null],
            [['office_id', 'user_id', 'employment_id', 'gender_status', 'active_status'], 'integer'],
            [['initial'], 'required'],
            [['address', 'description'], 'string'],
            [['title', 'identity_number', 'email'], 'string', 'max' => 100],
            [['initial'], 'string', 'max' => 10],
            [['phone_number'], 'string', 'max' => 50],
            [['asset_name'], 'string', 'max' => 200],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['employment_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Employment::class, 'targetAttribute' => ['employment_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'office_id' => Yii::t('common', 'Office ID'),
            'user_id' => Yii::t('common', 'User ID'),
            'employment_id' => Yii::t('common', 'Employment ID'),
            'title' => Yii::t('common', 'Title'),
            'initial' => Yii::t('common', 'Initial'),
            'identity_number' => Yii::t('common', 'Identity Number'),
            'phone_number' => Yii::t('common', 'Phone Number'),
            'gender_status' => Yii::t('common', 'Gender Status'),
            'active_status' => Yii::t('common', 'Active Status'),
            'address' => Yii::t('common', 'Address'),
            'asset_name' => Yii::t('common', 'Asset Name'),
            'email' => Yii::t('common', 'Email'),
            'description' => Yii::t('common', 'Description'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'created_by' => Yii::t('common', 'Created By'),
            'updated_by' => Yii::t('common', 'Updated By'),
            'is_deleted' => Yii::t('common', 'Is Deleted'),
            'deleted_at' => Yii::t('common', 'Deleted At'),
            'deleted_by' => Yii::t('common', 'Deleted By'),
            'verlock' => Yii::t('common', 'Verlock'),
            'uuid' => Yii::t('common', 'Uuid'),
        ];
    }

    public static function find(): StaffQuery
    {
        return new StaffQuery(static::class);
    }

    public function getEmployment(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Employment::class, ['id' => 'employment_id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Office::class, ['id' => 'office_id']);
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'user_id']);
    }
}
