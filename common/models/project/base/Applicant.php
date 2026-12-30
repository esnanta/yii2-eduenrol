<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\ApplicantQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%applicant}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $admission_period_id
 * @property int|null $user_id
 * @property string|null $email
 * @property string|null $record_number
 * @property string|null $family_card_number
 * @property string|null $identity_number
 * @property string|null $birth_certificate_number
 * @property string|null $title
 * @property string|null $nick_name
 * @property int|null $gender_status
 * @property string|null $birth_place
 * @property string|null $date_birth
 * @property int|null $religion_id
 * @property int|null $citizenship_status
 * @property string|null $address_street
 * @property string|null $address_village
 * @property string|null $address_sub_district
 * @property string|null $address_city
 * @property string|null $address_province
 * @property string|null $phone_number
 * @property string|null $hobby
 * @property int|null $blood_type
 * @property int|null $height
 * @property int|null $weight
 * @property int|null $head_circle
 * @property int|null $number_of_sibling
 * @property int|null $number_of_dependent
 * @property int|null $number_of_step_sibling
 * @property int|null $birth_order
 * @property int|null $child_status
 * @property string|null $native_language
 * @property string|null $illness
 * @property string|null $disability
 * @property string|null $file_name
 * @property int|null $final_status
 * @property string|null $date_final
 * @property int|null $approval_status
 * @property int|null $date_approval
 * @property int|null $approved_by
 * @property string|null $description
 * @property string $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $deleted_at
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 * @property int $is_deleted
 * @property \common\models\project\AdmissionPeriod|null $admissionPeriod
 * @property \common\models\project\ApplicantAlmamater[] $applicantAlmamaters
 * @property \common\models\project\ApplicantDocument[] $applicantDocuments
 * @property \common\models\project\ApplicantFamily[] $applicantFamilies
 * @property \common\models\project\ApplicantGrade[] $applicantGrades
 * @property \common\models\project\Office|null $office
 * @property \common\models\project\Religion|null $religion
 */
class Applicant extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%applicant}}';
    }

    public function rules(): array
    {
        return [
            [['office_id', 'admission_period_id', 'user_id', 'email', 'record_number', 'family_card_number', 'identity_number', 'birth_certificate_number', 'title', 'nick_name', 'gender_status', 'birth_place', 'date_birth', 'religion_id', 'citizenship_status', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'phone_number', 'hobby', 'blood_type', 'height', 'weight', 'head_circle', 'number_of_sibling', 'number_of_dependent', 'number_of_step_sibling', 'birth_order', 'child_status', 'native_language', 'illness', 'disability', 'file_name', 'final_status', 'date_final', 'approval_status', 'date_approval', 'approved_by', 'description'], 'default', 'value' => null],
            [['office_id', 'admission_period_id', 'user_id', 'gender_status', 'religion_id', 'citizenship_status', 'blood_type', 'height', 'weight', 'head_circle', 'number_of_sibling', 'number_of_dependent', 'number_of_step_sibling', 'birth_order', 'child_status', 'final_status', 'approval_status', 'date_approval', 'approved_by'], 'integer'],
            [['date_birth', 'date_final'], 'safe'],
            [['hobby', 'illness', 'disability', 'description'], 'string'],
            [['email', 'title', 'nick_name', 'native_language', 'file_name'], 'string', 'max' => 100],
            [['record_number'], 'string', 'max' => 15],
            [['family_card_number', 'identity_number', 'birth_certificate_number', 'birth_place', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'phone_number'], 'string', 'max' => 50],
            [['admission_period_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\AdmissionPeriod::class, 'targetAttribute' => ['admission_period_id' => 'id']],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['religion_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Religion::class, 'targetAttribute' => ['religion_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'office_id' => Yii::t('common', 'Office ID'),
            'admission_period_id' => Yii::t('common', 'Admission Period ID'),
            'user_id' => Yii::t('common', 'User ID'),
            'email' => Yii::t('common', 'Email'),
            'record_number' => Yii::t('common', 'Record Number'),
            'family_card_number' => Yii::t('common', 'Family Card Number'),
            'identity_number' => Yii::t('common', 'Identity Number'),
            'birth_certificate_number' => Yii::t('common', 'Birth Certificate Number'),
            'title' => Yii::t('common', 'Title'),
            'nick_name' => Yii::t('common', 'Nick Name'),
            'gender_status' => Yii::t('common', 'Gender Status'),
            'birth_place' => Yii::t('common', 'Birth Place'),
            'date_birth' => Yii::t('common', 'Date Birth'),
            'religion_id' => Yii::t('common', 'Religion ID'),
            'citizenship_status' => Yii::t('common', 'Citizenship Status'),
            'address_street' => Yii::t('common', 'Address Street'),
            'address_village' => Yii::t('common', 'Address Village'),
            'address_sub_district' => Yii::t('common', 'Address Sub District'),
            'address_city' => Yii::t('common', 'Address City'),
            'address_province' => Yii::t('common', 'Address Province'),
            'phone_number' => Yii::t('common', 'Phone Number'),
            'hobby' => Yii::t('common', 'Hobby'),
            'blood_type' => Yii::t('common', 'Blood Type'),
            'height' => Yii::t('common', 'Height'),
            'weight' => Yii::t('common', 'Weight'),
            'head_circle' => Yii::t('common', 'Head Circle'),
            'number_of_sibling' => Yii::t('common', 'Number Of Sibling'),
            'number_of_dependent' => Yii::t('common', 'Number Of Dependent'),
            'number_of_step_sibling' => Yii::t('common', 'Number Of Step Sibling'),
            'birth_order' => Yii::t('common', 'Birth Order'),
            'child_status' => Yii::t('common', 'Child Status'),
            'native_language' => Yii::t('common', 'Native Language'),
            'illness' => Yii::t('common', 'Illness'),
            'disability' => Yii::t('common', 'Disability'),
            'file_name' => Yii::t('common', 'File Name'),
            'final_status' => Yii::t('common', 'Final Status'),
            'date_final' => Yii::t('common', 'Date Final'),
            'approval_status' => Yii::t('common', 'Approval Status'),
            'date_approval' => Yii::t('common', 'Date Approval'),
            'approved_by' => Yii::t('common', 'Approved By'),
            'description' => Yii::t('common', 'Description'),
            'created_at' => Yii::t('common', 'Created At'),
            'updated_at' => Yii::t('common', 'Updated At'),
            'created_by' => Yii::t('common', 'Created By'),
            'updated_by' => Yii::t('common', 'Updated By'),
            'deleted_at' => Yii::t('common', 'Deleted At'),
            'deleted_by' => Yii::t('common', 'Deleted By'),
            'verlock' => Yii::t('common', 'Verlock'),
            'uuid' => Yii::t('common', 'Uuid'),
            'is_deleted' => Yii::t('common', 'Is Deleted'),
        ];
    }

    public static function find(): ApplicantQuery
    {
        return new ApplicantQuery(static::class);
    }

    public function getAdmissionPeriod(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\AdmissionPeriod::class, ['id' => 'admission_period_id']);
    }

    public function getApplicantAlmamaters(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantAlmamater::class, ['applicant_id' => 'id']);
    }

    public function getApplicantDocuments(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantDocument::class, ['applicant_id' => 'id']);
    }

    public function getApplicantFamilies(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantFamily::class, ['applicant_id' => 'id']);
    }

    public function getApplicantGrades(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantGrade::class, ['applicant_id' => 'id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Office::class, ['id' => 'office_id']);
    }

    public function getReligion(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Religion::class, ['id' => 'religion_id']);
    }
}
