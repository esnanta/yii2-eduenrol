<?php

namespace common\models\project;

use common\models\project\base\DigitalAssetCategory as BaseDigitalAssetCategory;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class DigitalAssetCategory extends BaseDigitalAssetCategory
{

    public function softDelete(): bool
    {
        if ($this->getDigitalAssets()->withDeleted()->exists()) {
            $this->addError('id', Yii::t('backend', 'This record is still referenced and cannot be deleted.'));
            return false;
        }

        return parent::softDelete();
    }
}
