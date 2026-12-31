<?php

namespace common\models\project;

use common\models\project\base\Office as BaseOffice;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class Office extends BaseOffice
{

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $this->unique_id = $this->getOldAttribute('unique_id') ?: bin2hex(random_bytes(7));

        return true;
    }

    public function softDelete(): bool
    {
        if ($this->getEmployments()->withDeleted()->exists()
            || $this->getStaff()->withDeleted()->exists()
            || $this->getApplicants()->withDeleted()->exists()
            || $this->getApplicantAlmamaters()->withDeleted()->exists()
            || $this->getApplicantDocuments()->withDeleted()->exists()
            || $this->getApplicantFamilies()->withDeleted()->exists()
            || $this->getApplicantGrades()->withDeleted()->exists()) {
            $this->addError('id', Yii::t('backend', 'This record is still referenced and cannot be deleted.'));
            return false;
        }

        return parent::softDelete();
    }
}
