<?php

namespace common\models\project;

use common\models\project\base\ApplicantGrade as BaseApplicantGrade;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class ApplicantGrade extends BaseApplicantGrade
{

    public function rules(): array
    {
        return [
            ...parent::rules(),
            [['applicant_id', 'course_id', 'semester_id'], 'required'],
            ['course_id', 'unique', 'targetAttribute' => ['applicant_id', 'course_id', 'semester_id']],
            ['applicant_id', function (): void {
                $parent = $this->getApplicant()->one();
                if ($parent === null
                    || (!$this->isNewRecord && $this->isAttributeChanged('applicant_id', false))
                    || (string) $this->office_id !== (string) $parent->office_id
                    || (string) $this->admission_period_id !== (string) $parent->admission_period_id) {
                    $this->addError('applicant_id', Yii::t('backend', 'The applicant, office and admission period must match.'));
                }
            }],
        ];
    }
}
