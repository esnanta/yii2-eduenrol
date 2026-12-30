<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\ApplicantGradeQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%applicant_grade}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $applicant_id
 * @property int|null $admission_period_id
 * @property int|null $course_id
 * @property string|null $title
 * @property int|null $semester_id
 * @property string|null $grade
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
 * @property \common\models\project\Course|null $course
 * @property \common\models\project\Office|null $office
 * @property \common\models\project\Semester|null $semester
 */
class ApplicantGrade extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%applicant_grade}}';
    }

    public function rules(): array
    {
        return [
            [['office_id', 'applicant_id', 'admission_period_id', 'course_id', 'title', 'semester_id', 'grade', 'description'], 'default', 'value' => null],
            [['office_id', 'applicant_id', 'admission_period_id', 'course_id', 'semester_id'], 'integer'],
            [['grade'], 'number'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['applicant_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Applicant::class, 'targetAttribute' => ['applicant_id' => 'id']],
            [['course_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Course::class, 'targetAttribute' => ['course_id' => 'id']],
            [['admission_period_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\AdmissionPeriod::class, 'targetAttribute' => ['admission_period_id' => 'id']],
            [['semester_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\project\Semester::class, 'targetAttribute' => ['semester_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'office_id' => Yii::t('common', 'Office ID'),
            'applicant_id' => Yii::t('common', 'Applicant ID'),
            'admission_period_id' => Yii::t('common', 'Admission Period ID'),
            'course_id' => Yii::t('common', 'Course ID'),
            'title' => Yii::t('common', 'Title'),
            'semester_id' => Yii::t('common', 'Semester ID'),
            'grade' => Yii::t('common', 'Grade'),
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

    public static function find(): ApplicantGradeQuery
    {
        return new ApplicantGradeQuery(static::class);
    }

    public function getAdmissionPeriod(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\AdmissionPeriod::class, ['id' => 'admission_period_id']);
    }

    public function getApplicant(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Applicant::class, ['id' => 'applicant_id']);
    }

    public function getCourse(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Course::class, ['id' => 'course_id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Office::class, ['id' => 'office_id']);
    }

    public function getSemester(): ActiveQuery
    {
        return $this->hasOne(\common\models\project\Semester::class, ['id' => 'semester_id']);
    }
}
