<?php

namespace frontend\controllers;

use common\base\BaseActiveRecord;
use common\models\project\AdmissionPeriod;
use common\models\project\Applicant;
use common\models\project\ApplicantAlmamater;
use common\models\project\ApplicantDocument;
use common\models\project\ApplicantFamily;
use common\models\project\ApplicantGrade;
use common\models\project\Course;
use common\models\project\Document;
use common\models\project\EducationalStage;
use common\models\project\Income;
use common\models\project\Occupation;
use common\models\project\Religion;
use common\models\project\Residence;
use common\models\project\Semester;
use common\models\project\Transportation;
use common\models\User;
use common\validators\UploadRules;
use DateTimeImmutable;
use trntv\filekit\actions\DeleteAction;
use trntv\filekit\actions\UploadAction;
use Yii;
use yii\db\StaleObjectException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\Url;
use yii\validators\DateValidator;
use yii\web\BadRequestHttpException;
use yii\web\ConflictHttpException;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\ServerErrorHttpException;
use yii\web\UploadedFile;

class ApplicantController extends Controller
{
    private const VIEWS = '@frontend/web/themes/modernize/views/';

    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'enroll' => ['POST'],
                    'summary' => ['GET', 'HEAD'],
                    'view' => ['GET', 'HEAD', 'POST'],
                    'update' => ['GET', 'HEAD', 'POST'],
                    'photo' => ['GET', 'HEAD'],
                    'photo-upload' => ['POST'],
                    'photo-save' => ['POST'],
                    'photo-preview' => ['GET', 'HEAD'],
                    'photo-delete' => ['DELETE'],
                    'almamater' => ['GET', 'HEAD', 'POST'],
                    'almamater-update' => ['GET', 'HEAD', 'POST'],
                    'family' => ['GET', 'HEAD', 'POST'],
                    'family-update' => ['GET', 'HEAD', 'POST'],
                    'grades' => ['GET', 'HEAD'],
                    'grade' => ['GET', 'HEAD', 'POST'],
                    'documents' => ['GET', 'HEAD'],
                    'document' => ['GET', 'HEAD', 'POST'],
                    'document-create' => ['GET', 'HEAD', 'POST'],
                    'document-delete' => ['POST'],
                    'document-file' => ['GET', 'HEAD'],
                    'final' => ['POST'],
                    'print-card' => ['GET', 'HEAD'],
                    'print-card-achievement' => ['GET', 'HEAD'],
                    'print-document' => ['GET', 'HEAD'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
        ];
    }

    public function actionEnroll(): Response
    {
        $userId = Yii::$app->user->id;
        $officeId = Yii::$app->params['admissionOfficeId'];
        Applicant::getDb()->transaction(static function ($db) use ($userId, $officeId): void {
            // Serialize submissions for this account before checking its enrollment history.
            $userTable = $db->quoteSql(User::tableName());
            $status = $db->createCommand(
                "SELECT `status` FROM $userTable WHERE `id` = :id FOR UPDATE",
                [':id' => $userId],
            )->queryScalar();
            if ($status === false || (int) $status !== User::STATUS_ACTIVE) {
                throw new ForbiddenHttpException();
            }

            if (Applicant::find()->withDeleted()->where(['user_id' => $userId])->exists()) {
                throw new ConflictHttpException(Yii::t('frontend', 'This account is already registered for admission.'));
            }

            // Keep the active period stable until the applicant and its child records are saved.
            $periodTable = AdmissionPeriod::getDb()->quoteSql(AdmissionPeriod::tableName());
            $period = AdmissionPeriod::findBySql(
                "SELECT * FROM $periodTable WHERE `is_deleted` = 0 AND `is_active` = :active LIMIT 1 FOR SHARE",
                [':active' => AdmissionPeriod::ENABLED],
            )->one();
            if (!$period?->isPublicRegistrationAvailable(new DateTimeImmutable('@' . time()), true)) {
                throw new ForbiddenHttpException(Yii::t('frontend', 'Admission registration is closed.'));
            }

            $applicant = new Applicant([
                'user_id' => $userId,
                'admission_period_id' => $period->id,
                'office_id' => $officeId,
            ]);
            if (!$applicant->save()) {
                Yii::error($applicant->getErrors(), __METHOD__);
                throw new ServerErrorHttpException(Yii::t('frontend', 'Unable to complete admission registration.'));
            }
        });

        $this->flashSuccess(Yii::t('frontend', 'Registration completed successfully.'));
        return $this->redirect(['/site/index', '#' => 'psb'], 303);
    }

    public function actionSummary(): string
    {
        $applicant = $this->ownedApplicant();
        return $this->render(self::VIEWS . 'applicant/summary', [
            'applicant' => $applicant,
            'schools' => $applicant->getApplicantAlmamaters()->indexBy('educational_stage_id')->all(),
            'family' => $applicant->getApplicantFamilies()->indexBy('family_type')->all(),
            'gradeCount' => (int) $applicant->getApplicantGrades()->count(),
            'filledGrades' => (int) $applicant->getApplicantGrades()->andWhere(['>', 'grade', 0])->count(),
            'documentCount' => (int) $applicant->getApplicantDocuments()->andWhere(['<>', 'file_name', ''])->count(),
        ]);
    }

    public function actionView(): Response|string
    {
        $applicant = $this->ownedApplicant();
        if (Yii::$app->request->isPost) {
            return $this->updateApplicant($applicant);
        }

        return $this->render(self::VIEWS . 'applicant/view', [
            'model' => $applicant,
            'fields' => $this->profileFields(),
            'editable' => $applicant->isEditable(),
        ]);
    }

    public function actionUpdate(): Response|string
    {
        return $this->updateApplicant($this->ownedApplicant());
    }

    private function updateApplicant(Applicant $applicant): Response|string
    {
        $this->requireEditable($applicant);

        return $this->editProfile($applicant, $applicant, 'applicant/update',
            Yii::t('frontend', 'Profile'), $this->profileFields(), ['view']);
    }

    private function profileFields(): array
    {
        return [
            'title' => 'text', 'nick_name' => 'text', 'identity_number' => 'text',
            'family_card_number' => 'text', 'birth_certificate_number' => 'text',
            'birth_place' => 'text', 'date_birth' => 'date',
            'religion_id' => $this->referenceOptions(Religion::class),
            'citizenship_status' => Applicant::options('citizenship_status'),
            'gender_status' => Applicant::options('gender_status'),
            'blood_type' => Applicant::options('blood_type'),
            'height' => 'text', 'weight' => 'text', 'address_street' => 'text',
            'address_village' => 'text', 'address_sub_district' => 'text', 'address_city' => 'text',
            'address_province' => 'text', 'phone_number' => 'text', 'birth_order' => 'text',
            'child_status' => Applicant::options('child_status'),
            'number_of_sibling' => 'text', 'number_of_step_sibling' => 'text', 'number_of_dependent' => 'text',
            'native_language' => 'text', 'hobby' => 'text', 'illness' => 'text', 'disability' => 'text',
            'description' => 'textarea',
        ];
    }

    public function actions(): array
    {
        $previewUrl = Url::to(['/applicant/photo-preview']);
        $storage = Applicant::photoStorageConfig() + [
            'baseUrl' => $previewUrl . (str_contains($previewUrl, '?') ? '&' : '?') . 'path=',
        ];

        return [
            'photo-upload' => [
                'class' => UploadAction::class,
                'fileStorage' => $storage,
                'sessionKey' => $this->photoSessionKey(),
                'disableCsrf' => false,
                'deleteRoute' => 'photo-delete',
                'validationRules' => [
                    array_replace(UploadRules::images()[0], [
                        'extensions' => ['jpg', 'jpeg', 'png'],
                        'mimeTypes' => ['image/jpeg', 'image/png'],
                        'maxSize' => 2097152,
                        'maxWidth' => 4096,
                        'maxHeight' => 4096,
                        'skipOnEmpty' => false,
                    ]),
                ],
            ],
            'photo-delete' => [
                'class' => DeleteAction::class,
                'fileStorage' => $storage,
                'sessionKey' => $this->photoSessionKey(),
            ],
        ];
    }

    public function beforeAction($action): bool
    {
        if ($action->id === 'photo-upload') {
            Yii::$app->response->format = Response::FORMAT_HTML;
        }
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (in_array($action->id, ['photo-upload', 'photo-delete'], true)) {
            $applicant = $this->ownedApplicant();
            $this->requireEditable($applicant);
            if ($action->id === 'photo-upload') {
                if (Yii::$app->request->get('upload-path') !== null
                    || !is_string($action->fileparam)
                    || !preg_match('/\A[a-zA-Z0-9_-]{1,128}\z/', $action->fileparam)) {
                    throw new BadRequestHttpException();
                }
                $files = UploadedFile::getInstancesByName($action->fileparam);
                if (count($files) !== 1 || UploadRules::isExecutableName($files[0]->name)) {
                    throw new BadRequestHttpException();
                }
                Yii::$app->response->format = Response::FORMAT_JSON;
            } else {
                $path = Yii::$app->request->get('path');
                if (!is_string($path) || !Applicant::isPhotoName($path) || $path === $applicant->file_name) {
                    throw new ForbiddenHttpException();
                }
            }
        }

        return true;
    }

    public function actionPhoto(): Response
    {
        return $this->sendPhoto($this->ownedApplicant()->file_name);
    }

    public function actionPhotoPreview(string $path): Response
    {
        $this->ownedApplicant();
        $path = ltrim($path, '/');
        if (!in_array($path, Yii::$app->session->get($this->photoSessionKey(), []), true)) {
            throw new NotFoundHttpException();
        }

        return $this->sendPhoto($path);
    }

    private function sendPhoto(?string $name): Response
    {
        $storage = Applicant::photoStorage();
        if (!Applicant::isPhotoName($name) || !$storage->fileExists($name)) {
            throw new NotFoundHttpException();
        }

        $response = Yii::$app->response;
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        return $response->sendStreamAsFile($storage->readStream($name), $name, [
            'mimeType' => str_ends_with(strtolower($name), '.png') ? 'image/png' : 'image/jpeg',
            'inline' => true,
        ]);
    }

    private function photoSessionKey(): string
    {
        return '_applicantPhotos_' . Yii::$app->user->id;
    }

    public function actionPhotoSave(): Response
    {
        $data = Yii::$app->request->post('Applicant');
        $path = is_array($data) && is_array($data['photo'] ?? null) ? ($data['photo']['path'] ?? null) : null;
        $key = $this->photoSessionKey();
        $pending = Yii::$app->session->get($key, []);
        try {
            $oldName = Applicant::getDb()->transaction(function () use ($path, $pending): ?string {
                $applicant = $this->ownedApplicant(true);
                $this->requireEditable($applicant);
                $this->requireVersion($applicant, Yii::$app->request->post('verlock'));
                if (!is_string($path) || !Applicant::isPhotoName($path) || !in_array($path, $pending, true)) {
                    throw new BadRequestHttpException(Yii::t('frontend', 'Select an uploaded photo.'));
                }
                $oldName = $applicant->file_name;
                if (!$applicant->savePhoto($path)) {
                    throw new ConflictHttpException(Yii::t('frontend', 'Unable to save photo.'));
                }

                return $oldName;
            });
        } catch (StaleObjectException) {
            throw new ConflictHttpException(Yii::t('frontend', 'The record has changed. Reload it before trying again.'));
        }

        Yii::$app->session->set($key, array_values(array_diff($pending, [$path])));
        if (Applicant::isPhotoName($oldName) && $oldName !== $path) {
            try {
                Applicant::photoStorage()->delete($oldName);
            } catch (\Throwable $exception) {
                Yii::error($exception, __METHOD__);
            }
        }
        $this->flashSuccess(Yii::t('frontend', 'Photo saved successfully.'));
        return $this->redirect(['view'], 303);
    }

    public function actionAlmamater(int $edu): Response|string
    {
        $applicant = $this->ownedApplicant();
        $model = $applicant->getApplicantAlmamaters()->andWhere(['educational_stage_id' => $edu])->one();
        if (!$model instanceof ApplicantAlmamater) {
            throw new NotFoundHttpException();
        }
        $title = $model->educationalStage?->title ?? Yii::t('frontend', 'Almamater');
        $fields = $this->almamaterFields();
        if (Yii::$app->request->isPost) {
            return $this->updateAlmamater($applicant, $model, $title, $fields, $edu);
        }

        return $this->render(self::VIEWS . 'applicant-almamater/view', [
            'model' => $model, 'title' => $title, 'fields' => $fields, 'editable' => $applicant->isEditable(),
        ]);
    }

    public function actionAlmamaterUpdate(int $edu): Response|string
    {
        $applicant = $this->ownedApplicant();
        $model = $applicant->getApplicantAlmamaters()->andWhere(['educational_stage_id' => $edu])->one();
        if (!$model instanceof ApplicantAlmamater) {
            throw new NotFoundHttpException();
        }

        return $this->updateAlmamater($applicant, $model,
            $model->educationalStage?->title ?? Yii::t('frontend', 'Almamater'), $this->almamaterFields(), $edu);
    }

    private function updateAlmamater(Applicant $applicant, ApplicantAlmamater $model, string $title, array $fields, int $edu): Response|string
    {
        $this->requireEditable($applicant);
        return $this->editProfile($applicant, $model, 'applicant/update', $title, $fields, ['almamater', 'edu' => $edu]);
    }

    private function almamaterFields(): array
    {
        return [
            'title' => 'text', 'national_school_principal_number' => 'text',
            'school_status' => ApplicantAlmamater::options('school_status'),
            'national_registration_number' => 'text', 'school_registration_number' => 'text',
            'tuition_payer' => ApplicantAlmamater::options('tuition_payer'),
            'study_time_length' => 'text', 'date_graduation' => 'date',
            'address_street' => 'text', 'address_village' => 'text', 'address_sub_district' => 'text',
            'address_city' => 'text', 'address_province' => 'text',
            'residence_id' => $this->referenceOptions(Residence::class),
            'transportation_id' => $this->referenceOptions(Transportation::class),
            'distance' => 'text', 'description' => 'textarea',
        ];
    }

    public function actionFamily(int $type): Response|string
    {
        $applicant = $this->ownedApplicant();
        $model = $applicant->getApplicantFamilies()->andWhere(['family_type' => $type])->one();
        if (!$model instanceof ApplicantFamily) {
            throw new NotFoundHttpException();
        }
        $title = $model->enumLabel('family_type') ?? Yii::t('frontend', 'Family');
        $fields = $this->familyFields();
        if (Yii::$app->request->isPost) {
            return $this->updateFamily($applicant, $model, $title, $fields, $type);
        }

        return $this->render(self::VIEWS . 'applicant-family/view', [
            'model' => $model, 'title' => $title, 'fields' => $fields, 'editable' => $applicant->isEditable(),
        ]);
    }

    public function actionFamilyUpdate(int $type): Response|string
    {
        $applicant = $this->ownedApplicant();
        $model = $applicant->getApplicantFamilies()->andWhere(['family_type' => $type])->one();
        if (!$model instanceof ApplicantFamily) {
            throw new NotFoundHttpException();
        }

        return $this->updateFamily($applicant, $model,
            $model->enumLabel('family_type') ?? Yii::t('frontend', 'Family'), $this->familyFields(), $type);
    }

    private function updateFamily(Applicant $applicant, ApplicantFamily $model, string $title, array $fields, int $type): Response|string
    {
        $this->requireEditable($applicant);
        return $this->editProfile($applicant, $model, 'applicant/update', $title, $fields, ['family', 'type' => $type]);
    }

    private function familyFields(): array
    {
        return [
            'title' => 'text', 'identity_number' => 'text', 'birth_place' => 'text', 'date_birth' => 'date',
            'religion_id' => $this->referenceOptions(Religion::class),
            'citizenship_status' => ApplicantFamily::options('citizenship_status'),
            'educational_stage_id' => $this->referenceOptions(EducationalStage::class),
            'occupation_id' => $this->referenceOptions(Occupation::class),
            'income_id' => $this->referenceOptions(Income::class),
            'address_street' => 'text', 'address_village' => 'text', 'address_sub_district' => 'text',
            'address_city' => 'text', 'address_province' => 'text', 'phone_number' => 'text',
        ];
    }

    public function actionGrades(?int $sem = null): string
    {
        $applicant = $this->ownedApplicant();
        $semesters = $this->view->params['admissionSemesters'];
        if ($sem !== null && !isset($semesters[$sem])) {
            throw new NotFoundHttpException();
        }
        $grades = $applicant->getApplicantGrades()->andFilterWhere(['semester_id' => $sem])
            ->with(['course', 'semester'])->orderBy(['semester_id' => SORT_ASC, 'course_id' => SORT_ASC])->all();
        return $this->render(self::VIEWS . 'applicant-grade/index', [
            'grades' => $grades, 'semesters' => $semesters, 'semesterId' => $sem,
            'editable' => $applicant->isEditable(),
        ]);
    }

    public function actionGrade(int $id): Response|string
    {
        $applicant = $this->ownedApplicant();
        $model = $applicant->getApplicantGrades()->andWhere(['id' => $id])->one();
        if (!$model instanceof ApplicantGrade) {
            throw new NotFoundHttpException();
        }
        return $this->editProfile($applicant, $model, 'applicant-grade/view',
            $model->course?->title ?? Yii::t('frontend', 'Grade'), ['grade' => 'text'],
            ['grades', 'sem' => $model->semester_id]);
    }

    public function actionDocuments(): string
    {
        $applicant = $this->ownedApplicant();
        return $this->render(self::VIEWS . 'applicant-document/index', [
            'applicant' => $applicant,
            'documents' => $applicant->getApplicantDocuments()->with('document')->orderBy(['id' => SORT_ASC])->all(),
        ]);
    }

    public function actionDocument(int $id): Response|string
    {
        $applicant = $this->ownedApplicant();
        $model = $this->ownedDocument($applicant, $id);
        if (Yii::$app->request->isPost && UploadedFile::getInstance($model, 'file') !== null) {
            throw new BadRequestHttpException(Yii::t('frontend', 'Replacing a PDF is unavailable.'));
        }
        return $this->editProfile($applicant, $model, 'applicant-document/view',
            $model->document?->title ?? Yii::t('frontend', 'Document'),
            ['title' => 'text', 'description' => 'textarea'], ['document', 'id' => $id]);
    }

    public function actionDocumentCreate(): Response|string
    {
        $applicant = $this->ownedApplicant();
        $this->requireEditable($applicant);
        $model = new ApplicantDocument([
            'applicant_id' => $applicant->id,
            'office_id' => $applicant->office_id,
            'admission_period_id' => $applicant->admission_period_id,
        ]);

        if (Yii::$app->request->isPost) {
            try {
                $saved = Applicant::getDb()->transaction(function () use ($applicant, $model): bool {
                    $current = $this->ownedApplicant(true);
                    $this->requireEditable($current);
                    if ((int) $current->id !== (int) $applicant->id) {
                        throw new NotFoundHttpException();
                    }
                    $model->office_id = $current->office_id;
                    $model->admission_period_id = $current->admission_period_id;
                    $this->loadFields($model, ['document_id' => true, 'title' => true, 'description' => true]);
                    $model->file = UploadedFile::getInstance($model, 'file');
                    if (!$model->validate()) {
                        return false;
                    }
                    if ($this->hasIdenticalDocument($current, $model)) {
                        $model->addError('file', Yii::t('frontend', 'This PDF has already been uploaded for this document type.'));
                        return false;
                    }
                    return $model->saveWithUpload();
                });
            } catch (\League\Flysystem\FilesystemException $exception) {
                Yii::error($exception, __METHOD__);
                $model->addError('file', Yii::t('frontend', 'Unable to store the uploaded PDF. Please contact the administrator.'));
                $saved = false;
            }
            if ($saved) {
                $this->flashSuccess(Yii::t('frontend', 'Document uploaded successfully.'));
                return $this->redirect(['document', 'id' => $model->id], 303);
            }
        }

        return $this->render(self::VIEWS . 'applicant-document/create', [
            'model' => $model, 'documentList' => $this->referenceOptions(Document::class),
        ]);
    }

    public function actionDocumentDelete(int $id): Response
    {
        try {
            Applicant::getDb()->transaction(function () use ($id): void {
                $applicant = $this->ownedApplicant(true);
                $this->requireEditable($applicant);
                $model = $this->ownedDocument($applicant, $id);
                $this->requirePendingDocument($model);
                $this->requireVersion($model, Yii::$app->request->post('verlock'));
                if ($model->delete() !== 1) {
                    throw new ConflictHttpException(Yii::t('frontend', 'Unable to delete the document.'));
                }
            });
        } catch (StaleObjectException) {
            throw new ConflictHttpException(Yii::t('frontend', 'The record has changed. Reload it before trying again.'));
        }
        $this->flashSuccess(Yii::t('frontend', 'Document deleted successfully.'));
        return $this->redirect(['documents'], 303);
    }

    public function actionDocumentFile(int $id, string $disposition = 'attachment'): Response
    {
        $model = $this->ownedDocument($this->ownedApplicant(), $id);
        $name = $model->file_name;
        $storage = ApplicantDocument::storage();
        if ($name === null || !preg_match('/\A[a-f0-9]{32}\.pdf\z/', $name) || !$storage->fileExists($name)) {
            throw new NotFoundHttpException();
        }
        $response = Yii::$app->response;
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Pragma', 'no-cache');
        return $response->sendStreamAsFile($storage->readStream($name), 'applicant-document.pdf', [
            'mimeType' => 'application/pdf',
            'inline' => $disposition === 'inline',
        ]);
    }

    public function actionFinal(): Response
    {
        try {
            Applicant::getDb()->transaction(function (): void {
                $applicant = $this->ownedApplicant(true);
                $this->requireVersion($applicant, Yii::$app->request->post('verlock'));
                if (!$applicant->changeFinalStatus(true)) {
                    throw new ConflictHttpException(Yii::t('frontend', 'This applicant record cannot be finalized.'));
                }
            });
        } catch (StaleObjectException) {
            throw new ConflictHttpException(Yii::t('frontend', 'The record has changed. Reload it before trying again.'));
        }
        $this->flashSuccess(Yii::t('frontend', 'Applicant data finalized successfully.'));
        return $this->redirect(['summary'], 303);
    }

    public function actionPrintCard(): string
    {
        return $this->renderPrintCard('print_card');
    }

    public function actionPrintCardAchievement(): string
    {
        return $this->renderPrintCard('print_card_achievement');
    }

    public function actionPrintDocument(): string
    {
        $applicant = $this->finalizedApplicant();
        $schools = $applicant->getApplicantAlmamaters()
            ->with(['educationalStage', 'residence', 'transportation'])->indexBy('educational_stage_id')->all();
        $family = $applicant->getApplicantFamilies()
            ->with(['religion', 'educationalStage', 'occupation', 'income'])->indexBy('family_type')->all();
        $grades = [];
        foreach ($applicant->getApplicantGrades()->all() as $grade) {
            $grades[$grade->course_id][$grade->semester_id] = $grade->grade;
        }

        return $this->render(self::VIEWS . 'applicant/print_document', [
            'applicant' => $applicant,
            'schools' => $schools,
            'family' => $family,
            'documents' => $applicant->getApplicantDocuments()->with('document')->orderBy(['id' => SORT_ASC])->all(),
            'courses' => Course::find()->orderBy(['sequence' => SORT_ASC, 'id' => SORT_ASC])->all(),
            'semesters' => Semester::find()->orderBy(['sequence' => SORT_ASC, 'id' => SORT_ASC])->all(),
            'grades' => $grades,
            'average' => $applicant->sumAverage(),
        ]);
    }

    private function renderPrintCard(string $view): string
    {
        $applicant = $this->finalizedApplicant();

        return $this->render(self::VIEWS . 'applicant/' . $view, [
            'applicant' => $applicant,
            'applicantAlmamaterJunior' => $applicant->getApplicantAlmamaters()
                ->andWhere(['educational_stage_id' => 4])->one(),
        ]);
    }

    private function finalizedApplicant(): Applicant
    {
        $applicant = $this->ownedApplicant();
        if ((int) $applicant->final_status !== Applicant::FINAL_STATUS_FINALIZED) {
            throw new ForbiddenHttpException(Yii::t('frontend', 'Finalize your applicant data before printing.'));
        }
        $this->view->params['applicantPrint'] = true;

        return $applicant;
    }

    private function ownedDocument(Applicant $applicant, int $id): ApplicantDocument
    {
        $model = $applicant->getApplicantDocuments()->andWhere(['id' => $id])->one();
        if (!$model instanceof ApplicantDocument) {
            throw new NotFoundHttpException();
        }
        return $model;
    }

    private function hasIdenticalDocument(Applicant $applicant, ApplicantDocument $model): bool
    {
        $hash = hash_file('sha256', $model->file->tempName);
        if ($hash === false) {
            throw new ServerErrorHttpException(Yii::t('frontend', 'Unable to read the uploaded PDF.'));
        }
        $storage = ApplicantDocument::storage();
        $names = $applicant->getApplicantDocuments()->andWhere(['document_id' => $model->document_id])
            ->select('file_name')->column();
        foreach ($names as $name) {
            if ($name === null || !preg_match('/\A[a-f0-9]{32}\.pdf\z/', $name) || !$storage->fileExists($name)) {
                continue;
            }
            $stream = $storage->readStream($name);
            try {
                $context = hash_init('sha256');
                hash_update_stream($context, $stream);
                if (hash_final($context) === $hash) {
                    return true;
                }
            } finally {
                fclose($stream);
            }
        }
        return false;
    }

    private function ownedApplicant(bool $lock = false): Applicant
    {
        $userId = Yii::$app->user->id;
        if ($lock) {
            $applicantTable = Applicant::getDb()->quoteSql(Applicant::tableName());
            $model = Applicant::findBySql(
                "SELECT * FROM $applicantTable WHERE `user_id` = :user AND `is_deleted` = 0 ORDER BY `id` LIMIT 1 FOR UPDATE",
                [':user' => $userId],
            )->one();
        } else {
            $model = Applicant::find()->where(['user_id' => $userId])->orderBy(['id' => SORT_ASC])->one();
        }
        if (!$model instanceof Applicant) {
            throw new NotFoundHttpException();
        }
        if (!$lock) {
            Yii::$app->response->headers->set('Cache-Control', 'private, no-store');
            $this->view->params['admissionSemesters'] = Semester::find()
                ->select(['title', 'id'])->orderBy(['sequence' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column();
        }
        return $model;
    }

    private function editProfile(
        Applicant $applicant,
        BaseActiveRecord $model,
        string $view,
        string $title,
        array $fields,
        array $destination,
    ): Response|string {
        $request = Yii::$app->request;
        if ($request->isPost) {
            try {
                $saved = Applicant::getDb()->transaction(function () use ($applicant, $model, $fields, $request): bool {
                    $current = $this->ownedApplicant(true);
                    $this->requireEditable($current);
                    if ((int) $current->id !== (int) $applicant->id || !$model->refresh()
                        || (int) ($model instanceof Applicant ? $model->id : $model->applicant_id) !== (int) $current->id) {
                        throw new NotFoundHttpException();
                    }
                    $this->requireVersion($model, $request->post('verlock'));
                    if ($model instanceof ApplicantDocument) {
                        $this->requirePendingDocument($model);
                    }
                    $this->loadFields($model, $fields);
                    return !$model->hasErrors() && $model->save();
                });
            } catch (StaleObjectException) {
                throw new ConflictHttpException(Yii::t('frontend', 'The record has changed. Reload it before trying again.'));
            }
            if ($saved) {
                $this->flashSuccess(Yii::t('frontend', 'Changes saved successfully.'));
                return $this->redirect($destination, 303);
            }
        }
        return $this->render(self::VIEWS . $view, [
            'model' => $model, 'title' => $title, 'fields' => $fields,
            'editable' => $applicant->isEditable()
                && (!$model instanceof ApplicantDocument || (int) $model->document_status === ApplicantDocument::DOCUMENT_STATUS_PENDING),
        ]);
    }

    private function flashSuccess(string $message): void
    {
        Yii::$app->session->setFlash('alert', [
            'body' => \yii\helpers\Html::encode($message),
            'options' => ['class' => 'alert-success'],
        ]);
    }

    private function requireEditable(Applicant $applicant): void
    {
        if (!$applicant->isEditable()) {
            throw new ConflictHttpException(Yii::t('frontend', 'The applicant record is finalized.'));
        }
    }

    private function requirePendingDocument(ApplicantDocument $model): void
    {
        if ((int) $model->document_status !== ApplicantDocument::DOCUMENT_STATUS_PENDING) {
            throw new ConflictHttpException(Yii::t('frontend', 'A reviewed document can no longer be changed.'));
        }
    }

    private function loadFields(BaseActiveRecord $model, array $fields): void
    {
        $data = Yii::$app->request->post($model->formName());
        if (!is_array($data)) {
            throw new BadRequestHttpException();
        }
        $data = array_intersect_key($data, $fields);
        $model->setAttributes($data);
        foreach ($data as $attribute => $value) {
            if ($fields[$attribute] !== 'date' || $value === '' || $value === null) {
                continue;
            }
            $validator = new DateValidator(['format' => 'php:Y-m-d', 'strictDateFormat' => true]);
            $validator->validateAttribute($model, $attribute);
        }
    }

    private function requireVersion(BaseActiveRecord $model, mixed $version): void
    {
        if (!$model->matchesLockVersion($version)) {
            throw new StaleObjectException('The record version has changed.');
        }
    }

    /** @param class-string<BaseActiveRecord> $class */
    private function referenceOptions(string $class): array
    {
        return $class::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])
            ->indexBy('id')->column();
    }
}
