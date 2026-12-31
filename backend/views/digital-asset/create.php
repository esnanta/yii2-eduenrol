<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\DigitalAsset $model
 * @var array $options
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Digital Asset')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Digital Assets'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="digital-asset-create">

    <?= $this->render('_form', [
        'model' => $model,
        'options' => $options,
    ]) ?>

</div>
