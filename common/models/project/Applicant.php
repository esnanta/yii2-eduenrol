<?php

namespace common\models\project;

use common\behaviors\AuditBehavior;
use common\components\filesystem\LocalFlysystemBuilder;
use common\models\project\base\Applicant as BaseApplicant;
use common\models\User;
use League\Flysystem\FilesystemOperator;
use trntv\filekit\behaviors\UploadBehavior;
use trntv\filekit\Storage;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class Applicant extends BaseApplicant
{
    public const int GENDER_MALE = 1;
    public const int GENDER_FEMALE = 2;
    public const int CITIZENSHIP_INDONESIAN = 1;
    public const int CITIZENSHIP_FOREIGN = 2;
    public const int BLOOD_TYPE_A = 1;
    public const int BLOOD_TYPE_B = 2;
    public const int BLOOD_TYPE_AB = 3;
    public const int BLOOD_TYPE_O = 4;
    public const int BLOOD_TYPE_UNKNOWN = 5;
    public const int CHILD_BIOLOGICAL = 1;
    public const int CHILD_STEP = 2;
    public const int CHILD_ADOPTED = 3;
    public const int FINAL_STATUS_OPEN = 1;
    public const int FINAL_STATUS_FINALIZED = 2;
    public const int APPROVAL_STATUS_PENDING = 1;
    public const int APPROVAL_STATUS_APPROVED = 2;
    public const int APPROVAL_STATUS_REJECTED = 3;

    /** @var array|null Trusted File Kit metadata for the photo save operation. */
    public $photo;

    public static function options(string $attribute): array
    {
        return match ($attribute) {
            'gender_status' => [
                self::GENDER_MALE => Yii::t('backend', 'Male'),
                self::GENDER_FEMALE => Yii::t('backend', 'Female'),
            ],
            'citizenship_status' => [
                self::CITIZENSHIP_INDONESIAN => Yii::t('backend', 'Indonesian'),
                self::CITIZENSHIP_FOREIGN => Yii::t('backend', 'Foreign'),
            ],
            'blood_type' => [
                self::BLOOD_TYPE_A => Yii::t('backend', 'A'),
                self::BLOOD_TYPE_B => Yii::t('backend', 'B'),
                self::BLOOD_TYPE_AB => Yii::t('backend', 'AB'),
                self::BLOOD_TYPE_O => Yii::t('backend', 'O'),
                self::BLOOD_TYPE_UNKNOWN => Yii::t('backend', 'Unknown'),
            ],
            'child_status' => [
                self::CHILD_BIOLOGICAL => Yii::t('backend', 'Biological child'),
                self::CHILD_STEP => Yii::t('backend', 'Stepchild'),
                self::CHILD_ADOPTED => Yii::t('backend', 'Adopted child'),
            ],
            'final_status' => [
                self::FINAL_STATUS_OPEN => Yii::t('backend', 'Not finalized'),
                self::FINAL_STATUS_FINALIZED => Yii::t('backend', 'Finalized'),
            ],
            'approval_status' => [
                self::APPROVAL_STATUS_PENDING => Yii::t('backend', 'Pending'),
                self::APPROVAL_STATUS_APPROVED => Yii::t('backend', 'Approved'),
                self::APPROVAL_STATUS_REJECTED => Yii::t('backend', 'Rejected'),
            ],
            default => [],
        };
    }

    public function enumLabel(string $attribute): ?string
    {
        $value = $this->getAttribute($attribute);

        return $value === null ? null : (self::options($attribute)[$value] ?? (string) $value);
    }

    public function rules(): array
    {
        return [
            ...parent::rules(),
            ['admission_period_id', 'required', 'when' => static fn (self $model): bool => $model->isNewRecord,
                'enableClientValidation' => false],
            [['office_id', 'admission_period_id'], function (string $attribute): void {
                if (!$this->isNewRecord && $this->isAttributeChanged($attribute, false) && $this->hasRelatedRecords()) {
                    $this->addError($attribute, Yii::t('backend', 'The office or period cannot be changed while this applicant has related records.'));
                }
            }, 'skipOnEmpty' => false],
            ['date_birth', 'date', 'format' => 'php:Y-m-d', 'strictDateFormat' => true,
                'when' => static fn (self $model): bool => $model->isAttributeChanged('date_birth'),
                'enableClientValidation' => false],
            ['user_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
            ['email', 'email'],
            ['photo', 'safe'],
            ['gender_status', 'in', 'range' => array_keys(self::options('gender_status'))],
            ['citizenship_status', 'in', 'range' => array_keys(self::options('citizenship_status'))],
            ['blood_type', 'in', 'range' => array_keys(self::options('blood_type'))],
            ['child_status', 'in', 'range' => array_keys(self::options('child_status'))],
        ];
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        array_push(
            $scenarios[self::SCENARIO_DEFAULT],
            '!record_number', '!file_name', '!photo', '!final_status', '!date_final',
            '!approval_status', '!date_approval', '!approved_by'
        );

        return $scenarios;
    }

    public function beforeValidate(): bool
    {
        $previous = $this->getOldAttribute('date_birth');
        if (is_string($previous) && $this->date_birth === substr($previous, 0, 10)) {
            $this->date_birth = $previous;
        }

        return parent::beforeValidate();
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($insert) {
            $this->record_number = $this->allocateRecordNumber();
            $this->final_status ??= self::FINAL_STATUS_OPEN;
            $this->approval_status ??= self::APPROVAL_STATUS_PENDING;
        }

        return true;
    }

    private function allocateRecordNumber(): string
    {
        $db = self::getDb();
        $now = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta'));
        $key = 'MBA' . $now->format('y');
        $actor = AuditBehavior::currentActorId();
        $db->createCommand()->upsert('{{%counter}}', [
            'id' => $key,
            'counter' => 0,
            'created_at' => $now->getTimestamp(),
            'created_by' => $actor,
        ], false)->execute();

        // The yearly counter row stays locked until the Applicant insert transaction ends.
        do {
            $updated = $db->createCommand(
                'UPDATE {{%counter}} SET [[counter]] = COALESCE([[counter]], 0) + 1, [[updated_at]] = :time, [[updated_by]] = :actor'
                . ' WHERE [[id]] = :id AND COALESCE([[counter]], 0) BETWEEN 0 AND 2147483646',
                [':id' => $key, ':time' => $now->getTimestamp(), ':actor' => $actor],
            )->execute();
            if ($updated !== 1) {
                throw new \RuntimeException('The yearly applicant counter could not be incremented.');
            }

            $sequence = (new \yii\db\Query())->select('counter')->from('{{%counter}}')->where(['id' => $key])->scalar($db);
            $number = $key . str_pad((string) $sequence, 5, '0', STR_PAD_LEFT);
        } while ($db->createCommand(
            'SELECT [[id]] FROM {{%applicant}} WHERE [[record_number]] = :number LIMIT 1 FOR UPDATE',
            [':number' => $number],
        )->queryScalar() !== false);

        return $number;
    }

    public function transactions(): array
    {
        $transactions = parent::transactions();
        $transactions[$this->scenario] = ($transactions[$this->scenario] ?? 0) | self::OP_INSERT;

        return $transactions;
    }

    public function afterSave($insert, $changedAttributes): void
    {
        if ($insert) {
            $this->addChildData();
        }

        parent::afterSave($insert, $changedAttributes);
    }

    public function addChildData(): void
    {
        if ($this->isNewRecord) {
            throw new \LogicException('Save the applicant before initializing related records.');
        }

        self::getDb()->transaction(function (): void {
            // Serialize initialization for this applicant, including explicit retries.
            $parent = self::getDb()->createCommand(
                'SELECT [[office_id]], [[admission_period_id]] FROM {{%applicant}}'
                . ' WHERE [[id]] = :id AND [[is_deleted]] = 0 FOR UPDATE',
                [':id' => $this->id],
            )->queryOne();
            if ($parent === false) {
                throw new \RuntimeException('Cannot initialize a missing or deleted applicant.');
            }

            $context = ['applicant_id' => $this->id] + $parent;
            $records = [];
            // Legacy ApplicantAlmamater uses reference IDs 3 (SD) and 4 (SMP).
            foreach ([3, 4] as $stageId) {
                $key = ['educational_stage_id' => $stageId];
                if (!$this->getApplicantAlmamaters()->withDeleted()->andWhere($key)->exists()) {
                    $records[] = new ApplicantAlmamater($context + $key);
                }
            }

            foreach (array_keys(ApplicantFamily::options('family_type')) as $type) {
                $key = ['family_type' => $type];
                if (!$this->getApplicantFamilies()->withDeleted()->andWhere($key)->exists()) {
                    $records[] = new ApplicantFamily($context + $key);
                }
            }

            $courses = Course::find()->orderBy(['sequence' => SORT_ASC])->all();
            $semesters = Semester::find()->orderBy(['sequence' => SORT_ASC])->all();
            $existingGrades = $this->getApplicantGrades()->withDeleted()
                ->select(['semester_id', 'course_id'])->asArray()->all();
            $gradeKeys = [];
            foreach ($existingGrades as $grade) {
                $gradeKeys[$grade['semester_id']][$grade['course_id']] = true;
            }
            foreach ($semesters as $semester) {
                foreach ($courses as $course) {
                    if (!isset($gradeKeys[$semester->id][$course->id])) {
                        $records[] = new ApplicantGrade($context + [
                            'course_id' => $course->id,
                            'semester_id' => $semester->id,
                            'title' => $course->title,
                            'grade' => 0,
                        ]);
                    }
                }
            }

            foreach ($records as $record) {
                if (!$record->save()) {
                    throw new \RuntimeException(
                        'Unable to initialize ' . $record->formName() . ': ' . implode(', ', $record->getFirstErrors())
                    );
                }
            }
        });
    }

    public static function photoStorageConfig(): array
    {
        return [
            'class' => Storage::class,
            'filesystem' => [
                'class' => LocalFlysystemBuilder::class,
                'path' => '@storage/runtime/applicant-photos',
            ],
            'useDirindex' => false,
        ];
    }

    public static function photoStorage(): FilesystemOperator
    {
        return Yii::createObject(self::photoStorageConfig())->getFilesystem();
    }

    public static function isPhotoName(?string $name): bool
    {
        return $name !== null && preg_match('/\A[a-zA-Z0-9_-]{32}\.(?:jpe?g|png)\z/i', $name) === 1;
    }

    public function hasPhoto(): bool
    {
        return self::isPhotoName($this->file_name) && self::photoStorage()->fileExists($this->file_name);
    }

    public function savePhoto(string $path): bool
    {
        if (!$this->isEditable() || !self::isPhotoName($path) || !self::photoStorage()->fileExists($path)) {
            return false;
        }

        // Use the Starter Kit's single-file mapping only for this explicit save.
        // File replacement cleanup is deferred until the enclosing transaction commits.
        $this->photo = ['path' => $path];
        $this->attachBehavior('photoUpload', [
            'class' => UploadBehavior::class,
            'attribute' => 'photo',
            'pathAttribute' => 'file_name',
            'filesStorage' => self::photoStorageConfig(),
        ]);
        try {
            $valid = $this->validate(['photo']);
        } finally {
            $this->detachBehavior('photoUpload');
        }

        return $valid && $this->save(false, ['file_name']);
    }

    public function isEditable(): bool
    {
        return (int) $this->final_status === self::FINAL_STATUS_OPEN
            && (int) $this->approval_status === self::APPROVAL_STATUS_PENDING;
    }

    public function changeApprovalStatus(int $status, int $actorId): bool
    {
        $current = (int) $this->approval_status;
        if ($status === self::APPROVAL_STATUS_PENDING) {
            if (!in_array($current, [self::APPROVAL_STATUS_APPROVED, self::APPROVAL_STATUS_REJECTED], true)) {
                return false;
            }
            $this->date_approval = null;
            $this->approved_by = null;
        } else {
            if (!in_array($status, [self::APPROVAL_STATUS_APPROVED, self::APPROVAL_STATUS_REJECTED], true)
                || (int) $this->final_status !== self::FINAL_STATUS_FINALIZED
                || $current !== self::APPROVAL_STATUS_PENDING) {
                return false;
            }
            $this->date_approval = time();
            $this->approved_by = $actorId;
        }

        $this->approval_status = $status;
        return $this->save(false, ['approval_status', 'date_approval', 'approved_by']);
    }

    public function changeFinalStatus(bool $finalize): bool
    {
        $expected = $finalize ? self::FINAL_STATUS_OPEN : self::FINAL_STATUS_FINALIZED;
        if ((int) $this->final_status !== $expected || (int) $this->approval_status !== self::APPROVAL_STATUS_PENDING) {
            return false;
        }

        $this->final_status = $finalize ? self::FINAL_STATUS_FINALIZED : self::FINAL_STATUS_OPEN;
        $this->date_final = $finalize ? gmdate('Y-m-d H:i:s') : null;
        return $this->save(false, ['final_status', 'date_final']);
    }

    public function softDelete(): bool
    {
        if ($this->hasRelatedRecords()) {
            $this->addError('id', Yii::t('backend', 'This record is still referenced and cannot be deleted.'));
            return false;
        }

        return parent::softDelete();
    }

    public function sumAverage(): string
    {
        $grades = $this->getApplicantGrades();
        $count = (int) $grades->count();
        $average = $count === 0 ? 0.0 : (float) $grades->sum('grade') / $count;

        return Yii::$app->formatter->asDecimal(round($average, 2, PHP_ROUND_HALF_UP));
    }

    private function hasRelatedRecords(): bool
    {
        return $this->getApplicantAlmamaters()->withDeleted()->exists()
            || $this->getApplicantDocuments()->withDeleted()->exists()
            || $this->getApplicantFamilies()->withDeleted()->exists()
            || $this->getApplicantGrades()->withDeleted()->exists();
    }
}
