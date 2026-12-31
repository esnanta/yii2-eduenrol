<?php

namespace common\models\project;

use common\models\project\base\Course as BaseCourse;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class Course extends BaseCourse
{

    public function softDelete(): bool
    {
        if ($this->getApplicantGrades()->withDeleted()->exists()) {
            $this->addError('id', Yii::t('backend', 'This record is still referenced and cannot be deleted.'));
            return false;
        }

        return parent::softDelete();
    }
}
