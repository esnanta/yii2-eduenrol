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
    public const int FINAL_STATUS_OPEN = 1;
    public const int APPROVAL_STATUS_PENDING = 1;

    public function rules(): array
    {
        return [
            ...parent::rules(),
            ['admission_period_id', 'required', 'when' => static fn (self $model): bool => $model->isNewRecord,
                'enableClientValidation' => false],
            ['admission_period_id', function (): void {
                if (!$this->isNewRecord && $this->isAttributeChanged('admission_period_id', false) && $this->hasRelatedRecords()) {
                    $this->addError('admission_period_id', Yii::t('backend', 'The period cannot be changed while this applicant has related records.'));
                }
            }],
            ['user_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
            ['email', 'email'],
            ['gender_status', 'in', 'range' => [1, 2]],
            ['citizenship_status', 'in', 'range' => [1, 2]],
            ['blood_type', 'in', 'range' => [1, 2, 3, 4, 5]],
            ['child_status', 'in', 'range' => [1, 2, 3]],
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

    private function hasRelatedRecords(): bool
    {
        return $this->getApplicantAlmamaters()->withDeleted()->exists()
            || $this->getApplicantDocuments()->withDeleted()->exists()
            || $this->getApplicantFamilies()->withDeleted()->exists()
            || $this->getApplicantGrades()->withDeleted()->exists();
    }
}
