<?php

namespace common\models\project;

use common\models\project\base\Staff as BaseStaff;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class Staff extends BaseStaff
{
    public const int ACTIVE_STATUS_YES = 1;
    public const int ACTIVE_STATUS_NO = 2;

    public static function genderOptions(): array
    {
        return [1 => Yii::t('backend', 'Male'), 2 => Yii::t('backend', 'Female')];
    }

    public static function activeStatusOptions(): array
    {
        return [
            self::ACTIVE_STATUS_YES => Yii::t('backend', 'Yes'),
            self::ACTIVE_STATUS_NO => Yii::t('backend', 'No'),
        ];
    }

    public function rules(): array
    {
        return [
            ...parent::rules(),
            ['gender_status', 'in', 'range' => array_keys(self::genderOptions())],
            ['active_status', 'in', 'range' => array_keys(self::activeStatusOptions())],
            ['employment_id', 'validateEmploymentOffice'],
        ];
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_DEFAULT][] = '!asset_name';

        return $scenarios;
    }

    public function validateEmploymentOffice(): void
    {
        if ($this->office_id === null || $this->hasErrors('office_id')) {
            return;
        }

        $employment = $this->getEmployment()->one();
        if ($employment?->office_id !== null && (int) $employment->office_id !== (int) $this->office_id) {
            $this->addError('employment_id', Yii::t('backend', 'Choose an employment record from the same office.'));
        }
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if ($insert) {
            $this->active_status = self::ACTIVE_STATUS_YES;
        }

        return true;
    }
}
