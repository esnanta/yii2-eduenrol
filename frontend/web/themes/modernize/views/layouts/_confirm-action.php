<?php

use yii\helpers\Html;

/** @var string $id */
/** @var string $title */
/** @var string $message */
/** @var array $route */
/** @var array $fields */
?>
<div class="modal fade" id="<?= Html::encode($id) ?>" tabindex="-1"
     aria-labelledby="<?= Html::encode($id) ?>-title" aria-describedby="<?= Html::encode($id) ?>-message"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <?= Html::beginForm($route, 'post', ['class' => 'modal-content']) ?>
        <?php foreach ($fields as $name => $value): ?>
            <?= Html::hiddenInput($name, $value) ?>
        <?php endforeach ?>
        <div class="modal-header">
            <h2 class="modal-title fs-5" id="<?= Html::encode($id) ?>-title"><?= Html::encode($title) ?></h2>
            <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="<?= Html::encode(Yii::t('frontend', 'Close')) ?>"></button>
        </div>
        <div class="modal-body">
            <p class="mb-0" id="<?= Html::encode($id) ?>-message"><?= Html::encode($message) ?></p>
        </div>
        <div class="modal-footer">
            <?= Html::button(Html::encode(Yii::t('frontend', 'Cancel')), [
                'class' => 'btn btn-outline-secondary',
                'data-bs-dismiss' => 'modal',
            ]) ?>
            <?= Html::submitButton(Html::encode($title), ['class' => 'btn btn-danger']) ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>
