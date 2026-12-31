<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\DigitalAssetCategory $model
 */

$label = $model->title ?? implode(', ', $model->getPrimaryKey(true));
$this->title = rtrim(Yii::t('backend', 'Update {modelClass}: ', ['modelClass' => Yii::t('backend', 'Digital Asset Category')])) . ' ' . $label;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Digital Asset Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $label, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>
<div class="digital-asset-category-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
