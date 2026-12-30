<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\ApplicantFamilyQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%applicant_family}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $applicant_id
 * @property int|null $admission_period_id
 * @property int|null $family_type
 * @property string|null $title
 * @property string|null $identity_number
 * @property string|null $birth_place
 * @property string|null $date_birth
 * @property int|null $religion_id
 * @property int|null $educational_stage_id
 * @property int|null $occupation_id
 * @property int|null $income_id
 * @property string|null $phone_number
 * @property int|null $citizenship_status
 * @property string|null $address_street
 * @property string|null $address_village
 * @property string|null $address_sub_district
 * @property string|null $address_city
 * @property string|null $address_province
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
 * @property \common\models\project\Applicant|null $applicant
 * @property \common\models\project\EducationalStage|null $educationalStage
 * @property \common\models\project\Income|null $income
 * @property \common\models\project\Occupation|null $occupation
 * @property \common\models\project\Office|null $office
 * @property \common\models\project\Religion|null $religion
 */
class ApplicantFamily extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%applicant_family}}';
    }

    public function rules(): array
    {
        return [
            [['office_id', 'applicant_id', 'admission_period_id', 'family_type', 'title', 'identity_number', 'birth_place', 'date_birth', 'religion_id', 'educational_stage_id', 'occupation_id', 'income_id', 'phone_number', 'citizenship_status', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'description'], 'default', 'value' => null],
            [['office_id', 'applicant_id', 'admission_period_id', 'family_type', 'religion_id', 'educational_stage_id', 'occupation_id', 'income_id', 'citizenship_status'], 'integer'],
            [['date_birth'], 'safe'],
            [['description'], 'string'],
            [['title', 'birth_place'], 'string', 'max' => 100],
            [['identity_number', 'phone_number', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province'], 'string', 'max' => 50],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['applicant_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Applicant::class, 'targetAttribute' => ['applicant_id' => 'id']],
            [['educational_stage_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\EducationalStage::class, 'targetAttribute' => ['educational_stage_id' => 'id']],
            [['admission_period_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\AdmissionPeriod::class, 'targetAttribute' => ['admission_period_id' => 'id']],
            [['income_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Income::class, 'targetAttribute' => ['income_id' => 'id']],
            [['occupation_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Occupation::class, 'targetAttribute' => ['occupation_id' => 'id']],
            [['religion_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Religion::class, 'targetAttribute' => ['religion_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'office_id' => Yii::t('common', 'Office ID'),
            'applicant_id' => Yii::t('common', 'Applicant ID'),
            'admission_period_id' => Yii::t('common', 'Admission Period ID'),
            'family_type' => Yii::t('common', 'Family Type'),
            'title' => Yii::t('common', 'Title'),
            'identity_number' => Yii::t('common', 'Identity Number'),
            'birth_place' => Yii::t('common', 'Birth Place'),
            'date_birth' => Yii::t('common', 'Date Birth'),
            'religion_id' => Yii::t('common', 'Religion ID'),
            'educational_stage_id' => Yii::t('common', 'Educational Stage ID'),
            'occupation_id' => Yii::t('common', 'Occupation ID'),
            'income_id' => Yii::t('common', 'Income ID'),
            'phone_number' => Yii::t('common', 'Phone Number'),
            'citizenship_status' => Yii::t('common', 'Citizenship Status'),
            'address_street' => Yii::t('common', 'Address Street'),
            'address_village' => Yii::t('common', 'Address Village'),
            'address_sub_district' => Yii::t('common', 'Address Sub District'),
            'address_city' => Yii::t('common', 'Address City'),
            'address_province' => Yii::t('common', 'Address Province'),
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

    public static function find(): ApplicantFamilyQuery
    {
        return new ApplicantFamilyQuery(static::class);
    }

    public function getAdmissionPeriod(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\AdmissionPeriod::class, ['id' => 'admission_period_id']);
    }

    public function getApplicant(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Applicant::class, ['id' => 'applicant_id']);
    }

    public function getEducationalStage(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\EducationalStage::class, ['id' => 'educational_stage_id']);
    }

    public function getIncome(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Income::class, ['id' => 'income_id']);
    }

    public function getOccupation(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Occupation::class, ['id' => 'occupation_id']);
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
