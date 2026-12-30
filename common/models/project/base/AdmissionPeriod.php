<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\AdmissionPeriodQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%admission_period}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $date_start
 * @property string|null $date_end
 * @property string|null $location
 * @property string|null $content
 * @property int|null $view_counter
 * @property string|null $description
 * @property int|null $is_open_registration
 * @property int|null $is_using_comingsoon
 * @property int|null $is_active
 * @property int|null $days_for_comingsoon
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
 */
class AdmissionPeriod extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%admission_period}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'date_start', 'date_end', 'location', 'content', 'view_counter', 'description', 'is_open_registration', 'is_using_comingsoon', 'is_active', 'days_for_comingsoon'], 'default', 'value' => null],
            [['date_start', 'date_end'], 'safe'],
            [['location', 'content', 'description'], 'string'],
            [['view_counter', 'is_open_registration', 'is_using_comingsoon', 'is_active', 'days_for_comingsoon'], 'integer'],
            [['title'], 'string', 'max' => 200],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'title' => Yii::t('common', 'Title'),
            'date_start' => Yii::t('common', 'Date Start'),
            'date_end' => Yii::t('common', 'Date End'),
            'location' => Yii::t('common', 'Location'),
            'content' => Yii::t('common', 'Content'),
            'view_counter' => Yii::t('common', 'View Counter'),
            'description' => Yii::t('common', 'Description'),
            'is_open_registration' => Yii::t('common', 'Is Open Registration'),
            'is_using_comingsoon' => Yii::t('common', 'Is Using Comingsoon'),
            'is_active' => Yii::t('common', 'Is Active'),
            'days_for_comingsoon' => Yii::t('common', 'Days For Comingsoon'),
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

    public static function find(): AdmissionPeriodQuery
    {
        return new AdmissionPeriodQuery(static::class);
    }

    public function getApplicantAlmamaters(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantAlmamater::class, ['admission_period_id' => 'id']);
    }

    public function getApplicantDocuments(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantDocument::class, ['admission_period_id' => 'id']);
    }

    public function getApplicantFamilies(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantFamily::class, ['admission_period_id' => 'id']);
    }

    public function getApplicantGrades(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantGrade::class, ['admission_period_id' => 'id']);
    }

    public function getApplicants(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\Applicant::class, ['admission_period_id' => 'id']);
    }
}
