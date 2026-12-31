<?php

namespace common\models\project;

use common\models\project\base\ApplicantAlmamater as BaseApplicantAlmamater;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class ApplicantAlmamater extends BaseApplicantAlmamater
{
    public const int SCHOOL_PUBLIC = 1;
    public const int SCHOOL_PRIVATE = 2;
    public const int SCHOOL_MTS_PUBLIC = 3;
    public const int SCHOOL_MTS_PRIVATE = 4;
    public const int PAYER_FATHER = 1;
    public const int PAYER_MOTHER = 2;
    public const int PAYER_BOTH = 3;
    public const int PAYER_GUARDIAN = 4;
    public const int PAYER_SELF = 5;

    public static function options(string $attribute): array
    {
        return match ($attribute) {
            'school_status' => [
                self::SCHOOL_PUBLIC => Yii::t('backend', 'Negeri'),
                self::SCHOOL_PRIVATE => Yii::t('backend', 'Swasta'),
                self::SCHOOL_MTS_PUBLIC => Yii::t('backend', 'MTsN'),
                self::SCHOOL_MTS_PRIVATE => Yii::t('backend', 'MTsS'),
            ],
            'tuition_payer' => [
                self::PAYER_FATHER => Yii::t('backend', 'Father'),
                self::PAYER_MOTHER => Yii::t('backend', 'Mother'),
                self::PAYER_BOTH => Yii::t('backend', 'Both parents'),
                self::PAYER_GUARDIAN => Yii::t('backend', 'Guardian'),
                self::PAYER_SELF => Yii::t('backend', 'Self'),
            ],
            default => [],
        };
    }

    public function enumLabel(string $attribute): ?string
    {
        $value = $this->getAttribute($attribute);

        return $value === null ? null : (self::options($attribute)[$value] ?? (string) $value);
    }

    public function rules(): array
    {
        return [
            ...parent::rules(),
            [['applicant_id', 'educational_stage_id'], 'required'],
            ['school_status', 'in', 'range' => array_keys(self::options('school_status'))],
            ['tuition_payer', 'in', 'range' => array_keys(self::options('tuition_payer'))],
            ['educational_stage_id', 'unique', 'targetAttribute' => ['applicant_id', 'educational_stage_id']],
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
