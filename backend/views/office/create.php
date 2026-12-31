<?php

/**
 * @var yii\web\View $this
 * @var common\models\project\Office $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Office')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Offices'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="office-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
