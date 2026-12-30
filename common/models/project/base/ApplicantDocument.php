<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\ApplicantDocumentQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%applicant_document}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $applicant_id
 * @property int|null $admission_period_id
 * @property int|null $document_id
 * @property string|null $title
 * @property int|null $quantity
 * @property string|null $file_name
 * @property int|null $document_status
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
 * @property \common\models\project\Document|null $document
 * @property \common\models\project\Office|null $office
 */
class ApplicantDocument extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%applicant_document}}';
    }

    public function rules(): array
    {
        return [
            [['office_id', 'applicant_id', 'admission_period_id', 'document_id', 'title', 'quantity', 'file_name', 'document_status', 'description'], 'default', 'value' => null],
            [['office_id', 'applicant_id', 'admission_period_id', 'document_id', 'quantity', 'document_status'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['file_name'], 'string', 'max' => 200],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['applicant_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Applicant::class, 'targetAttribute' => ['applicant_id' => 'id']],
            [['document_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Document::class, 'targetAttribute' => ['document_id' => 'id']],
            [['admission_period_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\AdmissionPeriod::class, 'targetAttribute' => ['admission_period_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'office_id' => Yii::t('common', 'Office ID'),
            'applicant_id' => Yii::t('common', 'Applicant ID'),
            'admission_period_id' => Yii::t('common', 'Admission Period ID'),
            'document_id' => Yii::t('common', 'Document ID'),
            'title' => Yii::t('common', 'Title'),
            'quantity' => Yii::t('common', 'Quantity'),
            'file_name' => Yii::t('common', 'File Name'),
            'document_status' => Yii::t('common', 'Document Status'),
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

    public static function find(): ApplicantDocumentQuery
    {
        return new ApplicantDocumentQuery(static::class);
    }

    public function getAdmissionPeriod(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\AdmissionPeriod::class, ['id' => 'admission_period_id']);
    }

    public function getApplicant(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Applicant::class, ['id' => 'applicant_id']);
    }

    public function getDocument(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Document::class, ['id' => 'document_id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Office::class, ['id' => 'office_id']);
    }
}
