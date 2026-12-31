<?php

namespace backend\controllers;

use Yii;
use common\models\project\DigitalAsset;
use backend\models\search\DigitalAssetSearch;
use common\base\BaseController;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\web\ConflictHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * DigitalAssetController implements the CRUD actions for the DigitalAsset model.
 */
class DigitalAssetController extends BaseController
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all DigitalAsset models.
     * @return string
     * @throws ForbiddenHttpException
     */
    public function actionIndex(): string
    {
        $this->checkAccess('digitalAsset.index');

        $searchModel = new DigitalAssetSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        // Existing application-owned search models may predate the relation columns.
        $dataProvider->query->with(['digitalAssetCategory']);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'options' => $this->referenceOptions($searchModel, ['digital_asset_category_id']),
        ]);
    }

    /**
     * Displays a single DigitalAsset model.
     * @param int $id ID
     * @return string
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $this->checkAccess('digitalAsset.view');
        $model = $this->findModel($id, ['digitalAssetCategory']);
        $this->checkAccess('digitalAsset.view', $model);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new DigitalAsset model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|Response
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function actionCreate(): Response|string
    {
        $this->checkAccess('digitalAsset.create');

        $model = new DigitalAsset();

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            $saved = $model->save();
            if ($saved) {
                $this->flashSuccess(Yii::t('backend', 'Data saved successfully.'));
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'options' => $this->referenceOptions($model, ['digital_asset_category_id']),
        ]);
    }

    /**
     * Updates an existing DigitalAsset model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return Response|string
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     * @throws Exception
     */
    public function actionUpdate(int $id): Response|string
    {
        $this->checkAccess('digitalAsset.update');
        $model = $this->findModel($id);
        $this->checkAccess('digitalAsset.update', $model);

        if (Yii::$app->request->isPost) {
            $version = $this->requireExpectedVersion($model, Yii::$app->request->post('verlock'));
            try {
                if (
                    $model->load(Yii::$app->request->post())
                    && $model->save()
                ) {
                    // Native Yii may skip SQL for clean instances. Check the persisted version in that case.
                    if ((int) $model->getAttribute('verlock') === $version &&
                        (string) $model::find()->andWhere($model->getPrimaryKey(true))->select('verlock')->scalar() !== (string) $version) {
                        throw new StaleObjectException('The record version has changed.');
                    }
                    if ((int) $model->getAttribute('verlock') !== $version) {
                        $this->flashSuccess(Yii::t('backend', 'Data updated successfully.'));
                    }
                    return $this->redirect(['view', 'id' => $model->id]);
                }
                // A domain save may report a stale locked source by returning false.
                if ((string) $model::find()->andWhere($model->getPrimaryKey(true))->select('verlock')->scalar() !== (string) $version) {
                    throw new StaleObjectException('The record version has changed.');
                }
            } catch (StaleObjectException) {
                throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
            }
        }

        return $this->render('update', [
            'model' => $model,
            'options' => $this->referenceOptions($model, ['digital_asset_category_id']),
        ]);
    }

    /**
     * Deletes an existing DigitalAsset model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return Response
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionDelete(int $id): Response
    {
        $this->checkAccess('digitalAsset.delete');
        $model = $this->findModel($id);
        $this->checkAccess('digitalAsset.delete', $model);
        $this->requireExpectedVersion($model, Yii::$app->request->post('verlock'));
        try {
            $deleted = $model->delete() === 1;
        } catch (StaleObjectException) {
            throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
        }
        if (!$deleted) {
            $errors = $model->getFirstErrors();
            throw new ConflictHttpException(
                $errors === []
                    ? Yii::t('common', 'Unable to delete the record.')
                    : reset($errors)
            );
        }

        $this->flashSuccess(Yii::t('backend', 'Data deleted successfully.'));
        return $this->redirect(['index']);
    }

    /**
     * Finds the DigitalAsset model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return DigitalAsset the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id, array $relations = []): DigitalAsset
    {
        $model = DigitalAsset::find()->andWhere(['id' => $id])->with($relations)->one();
        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    private function referenceOptions(DigitalAsset $model, array $attributes): array
    {
        $options = [];
        foreach ($attributes as $attribute) {
            $options[$attribute] = match ($attribute) {
                'digital_asset_category_id' => \common\models\project\DigitalAssetCategory::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
            };
        }

        return $options;
    }
}
