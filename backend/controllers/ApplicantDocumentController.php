<?php

namespace backend\controllers;

use common\components\filesystem\LocalFlysystemBuilder;
use League\Flysystem\FilesystemOperator;
use Yii;
use yii\web\UploadedFile;
use common\models\project\ApplicantDocument;
use backend\models\search\ApplicantDocumentSearch;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\web\BadRequestHttpException;
use yii\web\ConflictHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * ApplicantDocumentController implements the CRUD actions for the ApplicantDocument model.
 */
class ApplicantDocumentController extends ApplicantRelatedController
{
    protected function permissionPrefix(): string
    {
        return 'applicantDocument';
    }

    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                    'review' => ['post'],
                    'file' => ['get', 'head'],
                ],
            ],
        ];
    }

    /**
     * Lists all ApplicantDocument models.
     * @return string
     * @throws ForbiddenHttpException
     */
    public function actionIndex(): string
    {

        $searchModel = new ApplicantDocumentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere(['applicant_id' => $this->parentApplicant->id]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'options' => $this->referenceOptions(['document_id']),
        ]);
    }

    /**
     * Displays a single ApplicantDocument model.
     * @param int $id ID
     * @return string
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $model = $this->findModel($id, ['office', 'applicant', 'document', 'admissionPeriod']);
        $this->checkAccess('applicantDocument.view', $model);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new ApplicantDocument model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|Response
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function actionCreate(): Response|string
    {

        $model = new ApplicantDocument();

        if (Yii::$app->request->isPost && $this->loadChild($model)) {
            $saved = $this->saveDocument($model);
            if ($saved) {
                $this->flashSuccess(Yii::t('backend', 'Data saved successfully.'));
                return $this->redirect(['view', 'id' => $model->id, 'applicantId' => $this->parentApplicant->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'options' => $this->referenceOptions(['document_id']),
        ]);
    }

    /**
     * Updates an existing ApplicantDocument model.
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
        $this->checkAccess('applicantDocument.update', $model);

        if (Yii::$app->request->isPost) {
            $version = $this->requireExpectedVersion($model, Yii::$app->request->post('verlock'));
            try {
                if (
                    $this->loadChild($model)
                    && $this->saveDocument($model)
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
            'options' => $this->referenceOptions(['document_id']),
        ]);
    }

    /**
     * Deletes an existing ApplicantDocument model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return Response
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        $this->checkAccess('applicantDocument.delete', $model);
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
     * Finds the ApplicantDocument model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return ApplicantDocument the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id, array $relations = []): ApplicantDocument
    {
        $model = ApplicantDocument::find()->andWhere(['id' => $id, 'applicant_id' => $this->parentApplicant->id])->with($relations)->one();
        if ($model instanceof ApplicantDocument) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function actionFile(int $id, string $disposition = 'attachment'): Response
    {
        $model = $this->findModel($id);
        $this->checkAccess('applicantDocument.view', $model);
        $name = $model->file_name;
        if ($name === null || !preg_match('/\A[a-f0-9]{32}\.pdf\z/', $name)
            || !$this->documentStorage()->fileExists($name)) {
            throw new NotFoundHttpException();
        }

        $response = Yii::$app->getResponse();
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        return $response->sendStreamAsFile($this->documentStorage()->readStream($name), 'applicant-document.pdf', [
            'mimeType' => 'application/pdf',
            'inline' => $disposition === 'inline',
        ]);
    }

    public function actionReview(int $id): Response
    {
        $model = $this->findModel($id);
        $this->checkAccess('applicantDocument.update', $model);
        $request = Yii::$app->getRequest();
        $this->requireExpectedVersion($model, $request->post('verlock'));
        $status = $request->post('document_status');
        if ((!is_int($status) && !is_string($status))
            || !array_key_exists($status, ApplicantDocument::options('document_status'))) {
            throw new BadRequestHttpException(Yii::t('backend', 'Invalid document status.'));
        }

        $model->document_status = (int) $status;
        try {
            if ($model->update(false, ['document_status']) === false) {
                throw new ConflictHttpException(Yii::t('common', 'Unable to update the record.'));
            }
        } catch (StaleObjectException) {
            throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
        }

        return $this->redirect(['view', 'id' => $id, 'applicantId' => $this->parentApplicant->id]);
    }

    private function saveDocument(ApplicantDocument $model): bool
    {
        $model->file = UploadedFile::getInstance($model, 'file');
        if (!$model->validate()) {
            return false;
        }
        if ($model->file === null) {
            return $model->save(false);
        }

        $stream = fopen($model->file->tempName, 'rb');
        if ($stream === false) {
            $model->addError('file', Yii::t('backend', 'Could not read the uploaded PDF.'));
            return false;
        }

        $storage = $this->documentStorage();
        $oldName = $model->file_name;
        $name = bin2hex(random_bytes(16)) . '.pdf';
        $saved = false;
        try {
            $storage->writeStream($name, $stream);
            $model->file_name = $name;
            $saved = $model->save(false);
            return $saved;
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
            if (!$saved) {
                $model->file_name = $oldName;
                try {
                    $storage->delete($name);
                } catch (\Throwable $exception) {
                    Yii::error($exception, __METHOD__);
                }
            }
        }
    }

    private function documentStorage(): FilesystemOperator
    {
        $builder = new LocalFlysystemBuilder();
        $builder->path = '@storage/runtime/applicant-documents';

        return $builder->build();
    }

    private function referenceOptions(array $attributes): array
    {
        $options = [];
        foreach ($attributes as $attribute) {
            $options[$attribute] = match ($attribute) {
                'document_id' => \common\models\project\Document::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
            };
        }

        return $options;
    }
}
