<?php

namespace backend\controllers;

use Yii;
use common\models\project\ApplicantAlmamater;
use backend\models\search\ApplicantAlmamaterSearch;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\web\ConflictHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * ApplicantAlmamaterController implements the CRUD actions for the ApplicantAlmamater model.
 */
class ApplicantAlmamaterController extends ApplicantRelatedController
{
    protected function permissionPrefix(): string
    {
        return 'applicantAlmamater';
    }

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
     * Lists all ApplicantAlmamater models.
     * @return string
     * @throws ForbiddenHttpException
     */
    public function actionIndex(): string
    {

        $searchModel = new ApplicantAlmamaterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['applicant_id' => $this->parentApplicant->id]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'options' => $this->referenceOptions(['educational_stage_id', 'residence_id', 'transportation_id']),
        ]);
    }

    /**
     * Displays a single ApplicantAlmamater model.
     * @param int $id ID
     * @return string
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id, ['office', 'applicant', 'educationalStage', 'admissionPeriod', 'residence', 'transportation']);
        $this->checkAccess('applicantAlmamater.view', $model);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new ApplicantAlmamater model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|Response
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function actionCreate(): Response|string
    {

        $model = new ApplicantAlmamater();

        if (Yii::$app->request->isPost && $this->loadChild($model)) {
            $saved = $model->save();
            if ($saved) {
                $this->flashSuccess(Yii::t('backend', 'Data saved successfully.'));
                return $this->redirect(['view', 'id' => $model->id, 'applicantId' => $this->parentApplicant->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'options' => $this->referenceOptions(['educational_stage_id', 'residence_id', 'transportation_id']),
        ]);
    }

    /**
     * Updates an existing ApplicantAlmamater model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return Response|string
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     * @throws Exception
     */
    public function actionUpdate(int $id): Response|string
    {
        $model = $this->findModel($id);
        $this->checkAccess('applicantAlmamater.update', $model);

        if (Yii::$app->request->isPost) {
            $version = $this->requireExpectedVersion($model, Yii::$app->request->post('verlock'));
            try {
                if (
                    $this->loadChild($model)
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
                    return $this->redirect(['view', 'id' => $model->id, 'applicantId' => $this->parentApplicant->id]);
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
            'options' => $this->referenceOptions(['educational_stage_id', 'residence_id', 'transportation_id']),
        ]);
    }

    /**
     * Deletes an existing ApplicantAlmamater model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return Response
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        $this->checkAccess('applicantAlmamater.delete', $model);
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
        return $this->redirect(['index', 'applicantId' => $this->parentApplicant->id]);
    }

    /**
     * Finds the ApplicantAlmamater model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return ApplicantAlmamater the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id, array $relations = []): ApplicantAlmamater
    {
        $model = ApplicantAlmamater::find()->andWhere(['id' => $id, 'applicant_id' => $this->parentApplicant->id])->with($relations)->one();
        if ($model instanceof ApplicantAlmamater) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    private function referenceOptions(array $attributes): array
    {
        $options = [];
        foreach ($attributes as $attribute) {
            $options[$attribute] = match ($attribute) {
                'educational_stage_id' => \common\models\project\EducationalStage::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
                'residence_id' => \common\models\project\Residence::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
                'transportation_id' => \common\models\project\Transportation::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
            };
        }

        return $options;
    }
}
