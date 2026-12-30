<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\OfficeQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%office}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property string|null $unique_id
 * @property string|null $token
 * @property string|null $title
 * @property string|null $phone_number
 * @property string|null $fax_number
 * @property string|null $email
 * @property string|null $web
 * @property string|null $address
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string|null $facebook
 * @property string|null $google_plus
 * @property string|null $instagram
 * @property string|null $twitter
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
 * @property \common\models\project\ApplicantAlmamater[] $applicantAlmamaters
 * @property \common\models\project\ApplicantDocument[] $applicantDocuments
 * @property \common\models\project\ApplicantFamily[] $applicantFamilies
 * @property \common\models\project\ApplicantGrade[] $applicantGrades
 * @property \common\models\project\Applicant[] $applicants
 * @property \common\models\project\Employment[] $employments
 * @property \common\models\project\Staff[] $staff
 */
class Office extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%office}}';
    }

    public function rules(): array
    {
        return [
            [['unique_id', 'token', 'title', 'phone_number', 'fax_number', 'email', 'web', 'address', 'latitude', 'longitude', 'facebook', 'google_plus', 'instagram', 'twitter', 'description'], 'default', 'value' => null],
            [['description'], 'string'],
            [['unique_id'], 'string', 'max' => 15],
            [['token'], 'string', 'max' => 5],
            [['title', 'phone_number', 'fax_number', 'email', 'web', 'address', 'latitude', 'longitude', 'facebook', 'google_plus', 'instagram', 'twitter'], 'string', 'max' => 100],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'unique_id' => Yii::t('common', 'Unique ID'),
            'token' => Yii::t('common', 'Token'),
            'title' => Yii::t('common', 'Title'),
            'phone_number' => Yii::t('common', 'Phone Number'),
            'fax_number' => Yii::t('common', 'Fax Number'),
            'email' => Yii::t('common', 'Email'),
            'web' => Yii::t('common', 'Web'),
            'address' => Yii::t('common', 'Address'),
            'latitude' => Yii::t('common', 'Latitude'),
            'longitude' => Yii::t('common', 'Longitude'),
            'facebook' => Yii::t('common', 'Facebook'),
            'google_plus' => Yii::t('common', 'Google Plus'),
            'instagram' => Yii::t('common', 'Instagram'),
            'twitter' => Yii::t('common', 'Twitter'),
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

    public static function find(): OfficeQuery
    {
        return new OfficeQuery(static::class);
    }

    public function getApplicantAlmamaters(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantAlmamater::class, ['office_id' => 'id']);
    }

    public function getApplicantDocuments(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantDocument::class, ['office_id' => 'id']);
    }

    public function getApplicantFamilies(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantFamily::class, ['office_id' => 'id']);
    }

    public function getApplicantGrades(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantGrade::class, ['office_id' => 'id']);
    }

    public function getApplicants(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Applicant::class, ['office_id' => 'id']);
    }

    public function getEmployments(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Employment::class, ['office_id' => 'id']);
    }

    public function getStaff(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Staff::class, ['office_id' => 'id']);
    }
}
