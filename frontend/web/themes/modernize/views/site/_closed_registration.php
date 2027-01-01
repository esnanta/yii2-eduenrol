<?php

use yii\helpers\Html;

/** @var string $status */
/** @var DateTimeImmutable|null $startsAt */
/** @var DateTimeImmutable|null $endsAt */
?>
<div class="table-responsive mb-4">
    <table class="table table-striped table-borderless align-middle mb-0">
        <caption class="visually-hidden"><?= Html::encode(Yii::t('frontend', 'Registration schedule (WIB)')) ?></caption>
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col"><?= Html::encode(Yii::t('frontend', 'Information')) ?></th>
                <th scope="col"><?= Html::encode(Yii::t('frontend', 'Date')) ?></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <th scope="row" class="fw-normal"><?= Html::encode(Yii::t('frontend', 'Registration Status')) ?></th>
                <td><?= Html::encode($status) ?></td>
            </tr>
            <?php if ($startsAt !== null && $endsAt !== null): ?>
                <tr>
                    <td>2</td>
                    <th scope="row" class="fw-normal"><?= Html::encode(Yii::t('frontend', 'Open Registration')) ?></th>
                    <td class="text-nowrap"><?= Html::encode($startsAt->format('d-m-Y H:i:s')) ?></td>
                </tr>
                <tr>
                    <td>3</td>
                    <th scope="row" class="fw-normal"><?= Html::encode(Yii::t('frontend', 'Closed')) ?></th>
                    <td class="text-nowrap"><?= Html::encode($endsAt->format('d-m-Y H:i:s')) ?></td>
                </tr>
            <?php endif ?>
        </tbody>
    </table>
</div>
