<?php

namespace backend\controllers;

use common\models\project\AdmissionPeriod;
use common\models\project\Office;
use common\models\project\Religion;
use Yii;
use common\models\project\Applicant;
use backend\models\search\ApplicantSearch;
use common\base\BaseController;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\web\BadRequestHttpException;
use yii\web\ConflictHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * ApplicantController implements the CRUD actions for the Applicant model.
 */
class ApplicantController extends BaseController
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                    'finalize' => ['post'],
                    'reopen' => ['post'],
                    'approve' => ['post'],
                    'reject' => ['post'],
                    'reset-approval' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Applicant models.
     * @return string
     * @throws ForbiddenHttpException
     */
    public function actionIndex(): string
    {
        $this->checkAccess('applicant.index');

        $searchModel = new ApplicantSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'options' => $this->referenceOptions(),
        ]);
    }

    /**
     * Displays a single Applicant model.
     * @param int $id ID
     * @return string
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $this->checkAccess('applicant.view');
        $model = $this->findModel($id, ['admissionPeriod', 'office', 'religion']);
        $this->checkAccess('applicant.view', $model);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new Applicant model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|Response
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function actionCreate(): Response|string
    {
        $this->checkAccess('applicant.create');

        $model = new Applicant();

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            $saved = $model->save();
            if ($saved) {
                $this->flashSuccess(Yii::t('backend', 'Data saved successfully.'));
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'options' => $this->referenceOptions(),
        ]);
    }

    /**
     * Updates an existing Applicant model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return Response|string
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     * @throws Exception
     * @throws ConflictHttpException|BadRequestHttpException
     */
    public function actionUpdate(int $id): Response|string
    {
        $this->checkAccess('applicant.update');
        $model = $this->findModel($id);
        $this->checkAccess('applicant.update', $model);
        if (!$model->isEditable()) {
            throw new ConflictHttpException(Yii::t('backend', 'Only open applicants with pending approval can be edited.'));
        }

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
            'options' => $this->referenceOptions(),
        ]);
    }

    /**
     * Deletes an existing Applicant model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return Response
     * @throws ForbiddenHttpException
     * @throws BadRequestHttpException
     * @throws ConflictHttpException
     * @throws NotFoundHttpException|Exception
     */
    public function actionDelete(int $id): Response
    {
        $this->checkAccess('applicant.delete');
        $model = $this->findModel($id);
        $this->checkAccess('applicant.delete', $model);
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
     * Finds the Applicant model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Applicant the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id, array $relations = []): Applicant
    {
        $model = Applicant::find()->andWhere(['id' => $id])->with($relations)->one();
        if ($model instanceof Applicant) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionFinalize(int $id): Response
    {
        return $this->changeFinalStatus($id, 'applicant.finalize', true);
    }

    public function actionReopen(int $id): Response
    {
        return $this->changeFinalStatus($id, 'applicant.reopen', false);
    }

    private function changeFinalStatus(int $id, string $permission, bool $finalize): Response
    {
        $this->checkAccess($permission);
        $model = $this->findModel($id);
        $this->checkAccess($permission, $model);
        $this->requireExpectedVersion($model, Yii::$app->request->post('verlock'));
        try {
            if (!$model->changeFinalStatus($finalize)) {
                throw new ConflictHttpException(Yii::t('backend', 'The applicant is not in the expected final status.'));
            }
        } catch (StaleObjectException) {
            throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
        }

        return $this->redirect(['view', 'id' => $id]);
    }

    public function actionApprove(int $id): Response
    {
        return $this->changeApproval($id, 'applicant.approve', Applicant::APPROVAL_STATUS_APPROVED);
    }

    public function actionReject(int $id): Response
    {
        return $this->changeApproval($id, 'applicant.reject', Applicant::APPROVAL_STATUS_REJECTED);
    }

    public function actionResetApproval(int $id): Response
    {
        return $this->changeApproval($id, 'applicant.resetApproval', Applicant::APPROVAL_STATUS_PENDING);
    }

    private function changeApproval(int $id, string $permission, int $status): Response
    {
        $this->checkAccess($permission);
        $model = $this->findModel($id);
        $this->checkAccess($permission, $model);
        $this->requireExpectedVersion($model, Yii::$app->request->post('verlock'));
        try {
            if (!$model->changeApprovalStatus($status, (int) Yii::$app->user->id)) {
                throw new ConflictHttpException(Yii::t('backend', 'The applicant is not in the expected approval status.'));
            }
        } catch (StaleObjectException) {
            throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
        }

        return $this->redirect(['view', 'id' => $id]);
    }

    private function referenceOptions(): array
    {
        return [
            'admission_period_id' => AdmissionPeriod::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
            'office_id' => Office::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
            'religion_id' => Religion::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
        ];
    }
}
