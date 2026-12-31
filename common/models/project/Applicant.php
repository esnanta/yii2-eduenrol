<?php

namespace common\models\project;

use common\models\project\base\Applicant as BaseApplicant;
use common\models\User;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class Applicant extends BaseApplicant
{
    public const int GENDER_MALE = 1;
    public const int GENDER_FEMALE = 2;
    public const int CITIZENSHIP_INDONESIAN = 1;
    public const int CITIZENSHIP_FOREIGN = 2;
    public const int BLOOD_TYPE_A = 1;
    public const int BLOOD_TYPE_B = 2;
    public const int BLOOD_TYPE_AB = 3;
    public const int BLOOD_TYPE_O = 4;
    public const int BLOOD_TYPE_UNKNOWN = 5;
    public const int CHILD_BIOLOGICAL = 1;
    public const int CHILD_STEP = 2;
    public const int CHILD_ADOPTED = 3;
    public const int FINAL_STATUS_OPEN = 1;
    public const int FINAL_STATUS_FINALIZED = 2;
    public const int APPROVAL_STATUS_PENDING = 1;
    public const int APPROVAL_STATUS_APPROVED = 2;
    public const int APPROVAL_STATUS_REJECTED = 3;

    public static function options(string $attribute): array
    {
        return match ($attribute) {
            'gender_status' => [
                self::GENDER_MALE => Yii::t('backend', 'Male'),
                self::GENDER_FEMALE => Yii::t('backend', 'Female'),
            ],
            'citizenship_status' => [
                self::CITIZENSHIP_INDONESIAN => Yii::t('backend', 'Indonesian'),
                self::CITIZENSHIP_FOREIGN => Yii::t('backend', 'Foreign'),
            ],
            'blood_type' => [
                self::BLOOD_TYPE_A => Yii::t('backend', 'A'),
                self::BLOOD_TYPE_B => Yii::t('backend', 'B'),
                self::BLOOD_TYPE_AB => Yii::t('backend', 'AB'),
                self::BLOOD_TYPE_O => Yii::t('backend', 'O'),
                self::BLOOD_TYPE_UNKNOWN => Yii::t('backend', 'Unknown'),
            ],
            'child_status' => [
                self::CHILD_BIOLOGICAL => Yii::t('backend', 'Biological child'),
                self::CHILD_STEP => Yii::t('backend', 'Stepchild'),
                self::CHILD_ADOPTED => Yii::t('backend', 'Adopted child'),
            ],
            'final_status' => [
                self::FINAL_STATUS_OPEN => Yii::t('backend', 'Not finalized'),
                self::FINAL_STATUS_FINALIZED => Yii::t('backend', 'Finalized'),
            ],
            'approval_status' => [
                self::APPROVAL_STATUS_PENDING => Yii::t('backend', 'Pending'),
                self::APPROVAL_STATUS_APPROVED => Yii::t('backend', 'Approved'),
                self::APPROVAL_STATUS_REJECTED => Yii::t('backend', 'Rejected'),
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
            ['admission_period_id', 'required', 'when' => static fn (self $model): bool => $model->isNewRecord,
                'enableClientValidation' => false],
            [['office_id', 'admission_period_id'], function (string $attribute): void {
                if (!$this->isNewRecord && $this->isAttributeChanged($attribute, false) && $this->hasRelatedRecords()) {
                    $this->addError($attribute, Yii::t('backend', 'The office or period cannot be changed while this applicant has related records.'));
                }
            }, 'skipOnEmpty' => false],
            ['date_birth', 'date', 'format' => 'php:Y-m-d', 'strictDateFormat' => true,
                'when' => static fn (self $model): bool => $model->isAttributeChanged('date_birth'),
                'enableClientValidation' => false],
            ['user_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
            ['email', 'email'],
            ['gender_status', 'in', 'range' => array_keys(self::options('gender_status'))],
            ['citizenship_status', 'in', 'range' => array_keys(self::options('citizenship_status'))],
            ['blood_type', 'in', 'range' => array_keys(self::options('blood_type'))],
            ['child_status', 'in', 'range' => array_keys(self::options('child_status'))],
        ];
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        array_push(
            $scenarios[self::SCENARIO_DEFAULT],
            '!record_number', '!file_name', '!final_status', '!date_final',
            '!approval_status', '!date_approval', '!approved_by'
        );

        return $scenarios;
    }

    public function beforeValidate(): bool
    {
        $previous = $this->getOldAttribute('date_birth');
        if (is_string($previous) && $this->date_birth === substr($previous, 0, 10)) {
            $this->date_birth = $previous;
        }

        return parent::beforeValidate();
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($insert) {
            $this->final_status ??= self::FINAL_STATUS_OPEN;
            $this->approval_status ??= self::APPROVAL_STATUS_PENDING;
        }

        return true;
    }

    public function softDelete(): bool
    {
        if ($this->hasRelatedRecords()) {
            $this->addError('id', Yii::t('backend', 'This record is still referenced and cannot be deleted.'));
            return false;
        }

        return parent::softDelete();
    }

    public function sumAverage(): string
    {
        $grades = $this->getApplicantGrades();
        $count = (int) $grades->count();
        $average = $count === 0 ? 0.0 : (float) $grades->sum('grade') / $count;

        return Yii::$app->formatter->asDecimal(round($average, 2, PHP_ROUND_HALF_UP));
    }

    private function hasRelatedRecords(): bool
    {
        return $this->getApplicantAlmamaters()->withDeleted()->exists()
            || $this->getApplicantDocuments()->withDeleted()->exists()
            || $this->getApplicantFamilies()->withDeleted()->exists()
            || $this->getApplicantGrades()->withDeleted()->exists();
    }
}
