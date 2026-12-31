<?php

namespace common\models\project;

use common\models\project\base\AdmissionPeriod as BaseAdmissionPeriod;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class AdmissionPeriod extends BaseAdmissionPeriod
{
    public const int DISABLED = 1;
    public const int ENABLED = 2;

    public static function flagOptions(): array
    {
        return [self::DISABLED => Yii::t('backend', 'Disabled'), self::ENABLED => Yii::t('backend', 'Enabled')];
    }

    public function rules(): array
    {
        return [
            ...parent::rules(),
            [['is_active', 'is_open_registration', 'is_using_comingsoon'], 'in', 'range' => array_keys(self::flagOptions())],
            [['date_start', 'date_end'], 'datetime', 'format' => 'php:Y-m-d H:i:s'],
            ['date_end', 'compare', 'compareAttribute' => 'date_start', 'operator' => '>=', 'type' => 'string',
                'when' => static fn (self $model): bool => $model->date_start !== null && !$model->hasErrors('date_start')],
        ];
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_DEFAULT][] = '!view_counter';
        return $scenarios;
    }

    public function transactions(): array
    {
        return [self::SCENARIO_DEFAULT => self::OP_INSERT | self::OP_UPDATE];
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($insert) {
            $this->view_counter = 0;
        }

        if ((int) $this->is_active === self::ENABLED) {
            $db = self::getDb();
            $isolation = $db->createCommand('SELECT @@transaction_isolation')->queryScalar();
            if (!in_array($isolation, ['REPEATABLE-READ', 'SERIALIZABLE'], true)) {
                throw new \RuntimeException('Admission period activation requires REPEATABLE READ or SERIALIZABLE isolation.');
            }
            // The indexed primary-key range also locks the insertion gap under InnoDB REPEATABLE READ.
            $rows = $db->createCommand(
                'SELECT * FROM {{%admission_period}} WHERE [[id]] >= 0 ORDER BY [[id]] FOR UPDATE'
            )->queryAll();
            foreach ($rows as $row) {
                if ((int) $row['is_deleted'] !== 0 || (int) $row['is_active'] !== self::ENABLED
                    || (int) $row['id'] === (int) $this->id) {
                    continue;
                }
                $period = self::instantiate($row);
                self::populateRecord($period, $row);
                $period->is_active = self::DISABLED;
                if (!$period->save(false, ['is_active'])) {
                    throw new \RuntimeException('Unable to deactivate the previous admission period.');
                }
            }
        }

        return true;
    }

    public function softDelete(): bool
    {
        if ($this->getApplicants()->withDeleted()->exists()
            || $this->getApplicantAlmamaters()->withDeleted()->exists()
            || $this->getApplicantDocuments()->withDeleted()->exists()
            || $this->getApplicantFamilies()->withDeleted()->exists()
            || $this->getApplicantGrades()->withDeleted()->exists()) {
            $this->addError('id', Yii::t('backend', 'This record is still referenced and cannot be deleted.'));
            return false;
        }

        return parent::softDelete();
    }

    public function isPublicRegistrationAvailable(\DateTimeInterface $time, bool $registrationEnabled): bool
    {
        return $registrationEnabled && $this->isWithinRegistrationWindow($time);
    }

    public function isWithinRegistrationWindow(\DateTimeInterface $time): bool
    {
        if ((int) $this->is_active !== self::ENABLED || !$this->date_start || !$this->date_end) {
            return false;
        }

        $zone = new \DateTimeZone('Asia/Jakarta');
        return $time >= new \DateTimeImmutable($this->date_start, $zone)
            && $time <= new \DateTimeImmutable($this->date_end, $zone);
    }
}
