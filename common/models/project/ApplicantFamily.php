<?php

namespace common\models\project;

use common\models\project\base\ApplicantFamily as BaseApplicantFamily;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class ApplicantFamily extends BaseApplicantFamily
{
    public const int FAMILY_TYPE_FATHER = 1;
    public const int FAMILY_TYPE_MOTHER = 2;
    public const int FAMILY_TYPE_GUARDIAN = 3;

    public static function options(string $attribute): array
    {
        return match ($attribute) {
            'family_type' => [
                self::FAMILY_TYPE_FATHER => Yii::t('backend', 'Father'),
                self::FAMILY_TYPE_MOTHER => Yii::t('backend', 'Mother'),
                self::FAMILY_TYPE_GUARDIAN => Yii::t('backend', 'Guardian'),
            ],
            'citizenship_status' => Applicant::options('citizenship_status'),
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
            [['applicant_id', 'family_type'], 'required'],
            ['family_type', 'in', 'range' => array_keys(self::options('family_type'))],
            ['citizenship_status', 'in', 'range' => array_keys(self::options('citizenship_status'))],
            ['family_type', 'unique', 'targetAttribute' => ['applicant_id', 'family_type']],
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
