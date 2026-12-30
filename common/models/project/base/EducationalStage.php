<?php

namespace common\models\project\base;

use common\base\BaseActiveRecord;
use common\models\project\query\EducationalStageQuery;
use Yii;
use yii\db\ActiveQuery;

/**
 * Generated schema model for {{%educational_stage}}.
 * Do not edit; put custom logic in the extended model.
 *
 * @property int $id
 * @property string|null $title
 * @property int|null $sequence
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
 * @property \common\models\project\ApplicantAlmamater[] $applicantAlmamaters
 * @property \common\models\project\ApplicantFamily[] $applicantFamilies
 */
class EducationalStage extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%educational_stage}}';
    }

    public function rules(): array
    {
        return [
            [['title', 'sequence', 'description'], 'default', 'value' => null],
            [['sequence'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => Yii::t('common', 'ID'),
            'title' => Yii::t('common', 'Title'),
            'sequence' => Yii::t('common', 'Sequence'),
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

    public static function find(): EducationalStageQuery
    {
        return new EducationalStageQuery(static::class);
    }

    public function getApplicantAlmamaters(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantAlmamater::class, ['educational_stage_id' => 'id']);
    }

    public function getApplicantFamilies(): ActiveQuery
    {
        return $this->hasMany(\common\models\project\ApplicantFamily::class, ['educational_stage_id' => 'id']);
    }
}
