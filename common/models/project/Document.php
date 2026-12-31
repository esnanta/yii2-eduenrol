<?php

namespace common\models\project;

use common\models\project\base\Document as BaseDocument;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class Document extends BaseDocument
{

    public function softDelete(): bool
    {
        if ($this->getApplicantDocuments()->withDeleted()->exists()) {
            $this->addError('id', Yii::t('backend', 'This record is still referenced and cannot be deleted.'));
            return false;
        }

        return parent::softDelete();
    }
}
