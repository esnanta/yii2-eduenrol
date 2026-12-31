<?php

use common\widgets\ActionColumn;
use rmrevin\yii\fontawesome\FAS;
use yii\grid\GridView;
use yii\grid\SerialColumn;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\search\ApplicantFamilySearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var array $options
 */

$this->title = Yii::t('backend', 'Applicant Families');
$this->params['breadcrumbs'][] = $this->title;
$this->registerCss(<<<'CSS'
.applicant-family-index .table th,
.applicant-family-index .table td,
.applicant-family-index .select2-container .select2-selection .select2-selection__rendered {
    white-space: normal;
    overflow-wrap: anywhere;
}
.applicant-family-index .table .form-control,
.applicant-family-index .select2-container {
    max-width: 100%;
}
.applicant-family-index .select2-container .select2-selection {
    height: auto;
}
CSS);
?>

<div class="applicant-family-index">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?php if (Yii::$app->user->can('applicantFamily.create')): ?>
                <?= Html::a(FAS::icon('plus') . ' ' . Yii::t('backend', 'Add New {modelClass}', ['modelClass' => Yii::t('backend', 'Applicant Family')]), ['create'], [
                    'class' => 'btn btn-success mr-2 my-1 text-wrap',
                ]) ?>
            <?php endif; ?>
            <?= Html::a(Yii::t('backend', 'Reset'), ['index'], ['class' => 'btn btn-secondary my-1 text-wrap']) ?>
        </div>

        <div class="card-body p-0">
            <?= $this->render('_search', ['model' => $searchModel, 'options' => $options]) ?>
            <?= Html::errorSummary($searchModel, ['class' => 'error-summary m-3']) ?>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'layout' => "{items}\n<div class=\"p-2\">{pager}</div>",
                'options' => ['class' => ['grid-view', 'w-100']],
                'tableOptions' => [
                    'class' => ['table', 'table-striped', 'table-bordered', 'table-sm', 'mb-0', 'w-100', 'text-wrap', 'text-break'],
                    'style' => 'table-layout: fixed;',
                ],
                'columns' => [
                    ['class' => SerialColumn::class, 'options' => ['style' => 'width: 6%;']],
                    [
                        'attribute' => 'office_id',
                        'value' => static fn (\common\models\project\ApplicantFamily $model) => $model->office?->title,
                        'filter' => $options['office_id'],
                    ],
                    [
                        'attribute' => 'applicant_id',
                        'value' => static fn (\common\models\project\ApplicantFamily $model) => $model->applicant?->title,
                        'filter' => $options['applicant_id'],
                    ],
                    [
                        'attribute' => 'admission_period_id',
                        'value' => static fn (\common\models\project\ApplicantFamily $model) => $model->admissionPeriod?->title,
                        'filter' => $options['admission_period_id'],
                    ],
                    [
                        'attribute' => 'family_type',
                        'format' => 'integer',
                        'filter' => Html::activeInput('number', $searchModel, 'family_type', ['class' => 'form-control', 'step' => '1']),
                    ],
                    'title',
                    [
                        'class' => ActionColumn::class,
                        'template' => '{view} {update} {delete}',
                        'contentOptions' => ['class' => ['text-wrap', 'text-break']],
                        'buttons' => [
                            'delete' => static fn ($url, $model) => Html::a(FAS::icon('trash'), $url, [
                                'title' => Yii::t('yii', 'Delete'),
                                'class' => 'btn btn-danger btn-xs text-wrap text-break mw-100 mb-1',
                                'data-method' => 'post',
                                'data-confirm' => Yii::t('yii', 'Are you sure you want to delete this item?'),
                                'data-params' => ['verlock' => $model->getAttribute('verlock')],
                            ]),
                        ],
                        'visibleButtons' => [
                            'view' => static fn ($model): bool => Yii::$app->user->can('applicantFamily.view', ['model' => $model]),
                            'update' => static fn ($model): bool => Yii::$app->user->can('applicantFamily.update', ['model' => $model]),
                            'delete' => static fn ($model): bool => Yii::$app->user->can('applicantFamily.delete', ['model' => $model]),
                        ],
                    ],
                ],
            ]) ?>
        </div>
        <div class="card-footer">
            <?= getDataProviderSummary($dataProvider) ?>
        </div>
    </div>
</div>
