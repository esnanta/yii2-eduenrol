<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\DigitalAssetCategory $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Digital Asset Category')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Digital Asset Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="digital-asset-category-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
