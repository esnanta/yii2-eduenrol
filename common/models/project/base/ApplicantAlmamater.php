<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\ApplicantAlmamaterQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%applicant_almamater}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $applicant_id
 * @property int|null $admission_period_id
 * @property string|null $title
 * @property string|null $national_school_principal_number
 * @property string|null $national_registration_number
 * @property string|null $school_registration_number
 * @property int|null $educational_stage_id
 * @property int|null $school_status
 * @property string|null $phone_number
 * @property string|null $date_graduation
 * @property int|null $study_time_length
 * @property int|null $tuition_payer
 * @property string|null $certificate_serial_number
 * @property string|null $examination_serial_number
 * @property string|null $examination_card_number
 * @property string|null $address_street
 * @property string|null $address_village
 * @property string|null $address_sub_district
 * @property string|null $address_city
 * @property string|null $address_province
 * @property int|null $residence_id
 * @property int|null $distance
 * @property int|null $transportation_id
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
 * @property \common\models\project\Office|null $office
 * @property \common\models\project\Residence|null $residence
 * @property \common\models\project\Transportation|null $transportation
 */
class ApplicantAlmamater extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%applicant_almamater}}';
    }

    public function rules(): array
    {
        return [
            [['office_id', 'applicant_id', 'admission_period_id', 'title', 'national_school_principal_number', 'national_registration_number', 'school_registration_number', 'educational_stage_id', 'school_status', 'phone_number', 'date_graduation', 'study_time_length', 'tuition_payer', 'certificate_serial_number', 'examination_serial_number', 'examination_card_number', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'residence_id', 'distance', 'transportation_id', 'description'], 'default', 'value' => null],
            [['office_id', 'applicant_id', 'admission_period_id', 'educational_stage_id', 'school_status', 'study_time_length', 'tuition_payer', 'residence_id', 'distance', 'transportation_id'], 'integer'],
            [['date_graduation'], 'safe'],
            [['address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'description'], 'string'],
            [['title', 'phone_number'], 'string', 'max' => 100],
            [['national_school_principal_number', 'national_registration_number', 'school_registration_number'], 'string', 'max' => 20],
            [['certificate_serial_number', 'examination_serial_number', 'examination_card_number'], 'string', 'max' => 15],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['applicant_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Applicant::class, 'targetAttribute' => ['applicant_id' => 'id']],
            [['educational_stage_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\EducationalStage::class, 'targetAttribute' => ['educational_stage_id' => 'id']],
            [['admission_period_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\AdmissionPeriod::class, 'targetAttribute' => ['admission_period_id' => 'id']],
            [['residence_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Residence::class, 'targetAttribute' => ['residence_id' => 'id']],
            [['transportation_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Transportation::class, 'targetAttribute' => ['transportation_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'office_id' => Yii::t('common', 'Office ID'),
            'applicant_id' => Yii::t('common', 'Applicant ID'),
            'admission_period_id' => Yii::t('common', 'Admission Period ID'),
            'title' => Yii::t('common', 'Title'),
            'national_school_principal_number' => Yii::t('common', 'National School Principal Number'),
            'national_registration_number' => Yii::t('common', 'National Registration Number'),
            'school_registration_number' => Yii::t('common', 'School Registration Number'),
            'educational_stage_id' => Yii::t('common', 'Educational Stage ID'),
            'school_status' => Yii::t('common', 'School Status'),
            'phone_number' => Yii::t('common', 'Phone Number'),
            'date_graduation' => Yii::t('common', 'Date Graduation'),
            'study_time_length' => Yii::t('common', 'Study Time Length'),
            'tuition_payer' => Yii::t('common', 'Tuition Payer'),
            'certificate_serial_number' => Yii::t('common', 'Certificate Serial Number'),
            'examination_serial_number' => Yii::t('common', 'Examination Serial Number'),
            'examination_card_number' => Yii::t('common', 'Examination Card Number'),
            'address_street' => Yii::t('common', 'Address Street'),
            'address_village' => Yii::t('common', 'Address Village'),
            'address_sub_district' => Yii::t('common', 'Address Sub District'),
            'address_city' => Yii::t('common', 'Address City'),
            'address_province' => Yii::t('common', 'Address Province'),
            'residence_id' => Yii::t('common', 'Residence ID'),
            'distance' => Yii::t('common', 'Distance'),
            'transportation_id' => Yii::t('common', 'Transportation ID'),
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

    public static function find(): ApplicantAlmamaterQuery
    {
        return new ApplicantAlmamaterQuery(static::class);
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

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Office::class, ['id' => 'office_id']);
    }

    public function getResidence(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Residence::class, ['id' => 'residence_id']);
    }

    public function getTransportation(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Transportation::class, ['id' => 'transportation_id']);
    }
}
