<?php

namespace common\models\project;

use common\components\filesystem\LocalFlysystemBuilder;
use common\models\project\base\ApplicantDocument as BaseApplicantDocument;
use League\Flysystem\FilesystemOperator;
use Yii;

/**
 * Domain model. Custom rules and behavior belong here.
 */
class ApplicantDocument extends BaseApplicantDocument
{
    public const int DOCUMENT_STATUS_PENDING = 1;
    public const int DOCUMENT_STATUS_APPROVED = 2;
    public const int DOCUMENT_STATUS_REJECTED = 3;

    public static function options(string $attribute): array
    {
        return match ($attribute) {
            'document_status' => [
                self::DOCUMENT_STATUS_PENDING => Yii::t('backend', 'Pending'),
                self::DOCUMENT_STATUS_APPROVED => Yii::t('backend', 'Approved'),
                self::DOCUMENT_STATUS_REJECTED => Yii::t('backend', 'Rejected'),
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
            [['applicant_id', 'document_id'], 'required'],
            ['document_status', 'in', 'range' => array_keys(self::options('document_status'))],
            ['file', 'file', 'extensions' => ['pdf'], 'mimeTypes' => ['application/pdf'],
                'maxSize' => 2097152, 'skipOnEmpty' => false,
                'when' => static fn (self $model): bool => $model->isNewRecord || $model->file !== null],
            ['applicant_id', function (): void {
                $parent = $this->getApplicant()->one();
                if ($parent === null
                    || (!$this->isNewRecord && $this->isAttributeChanged('applicant_id', false))
                    || (string) $this->office_id !== (string) $parent->office_id
                    || (string) $this->admission_period_id !== (string) $parent->admission_period_id) {
                    $this->addError('applicant_id', Yii::t('backend', 'The applicant, office and admission period must match.'));
                }
            }],
        ];
    }

    public ?\yii\web\UploadedFile $file = null;

    public static function storage(): FilesystemOperator
    {
        $builder = new LocalFlysystemBuilder();
        $builder->path = '@storage/runtime/applicant-documents';

        return $builder->build();
    }

    public function saveWithUpload(): bool
    {
        if (!$this->validate()) {
            return false;
        }
        if ($this->file === null) {
            return $this->save(false);
        }

        $storage = self::storage();
        $oldName = $this->file_name;
        $name = bin2hex(random_bytes(16)) . '.pdf';
        $stream = fopen($this->file->tempName, 'rb');
        if ($stream === false) {
            $this->addError('file', Yii::t('backend', 'Could not read the uploaded PDF.'));
            return false;
        }

        $saved = false;
        try {
            $storage->writeStream($name, $stream);
            $this->file_name = $name;
            $saved = $this->save(false);
            return $saved;
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
            if (!$saved) {
                $this->file_name = $oldName;
                try {
                    $storage->delete($name);
                } catch (\Throwable $exception) {
                    Yii::error($exception, __METHOD__);
                }
            }
        }
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        array_push($scenarios[self::SCENARIO_DEFAULT], '!file_name', '!document_status');
        return $scenarios;
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if ($insert) {
            $this->document_status = self::DOCUMENT_STATUS_PENDING;
        }

        return true;
    }
}
