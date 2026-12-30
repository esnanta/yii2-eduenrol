<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap5\ActiveForm */
/* @var $model \backend\models\LoginForm */

$this->title = Yii::t('backend', 'Sign In');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mx-auto col-md-6 col-lg-5">
    <div class="h3 mb-3">
        <?php echo Html::encode($this->title) ?>
    </div>

    <div class="card">
        <div class="card-body">
            <p class="text-muted"><?php echo Yii::t('backend', 'Sign in to start your session') ?></p>

            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
            <?= $form->errorSummary($model, ['class' => 'alert alert-danger']) ?>
            <?= $form->field($model, 'username')->textInput(['autocomplete' => 'username']) ?>
            <?= $form->field($model, 'password')->passwordInput(['autocomplete' => 'current-password']) ?>
            <?php echo $form->field($model, 'rememberMe')->checkbox() ?>

            <?php echo Html::submitButton(Yii::t('backend', 'Sign In'), [
                'class' => 'btn btn-primary w-100',
                'name' => 'login-button'
            ]) ?>
            <?php ActiveForm::end() ?>
        </div>
    </div>
</div>