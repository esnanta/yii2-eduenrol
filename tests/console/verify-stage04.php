<?php

declare(strict_types=1);

use common\base\BaseActiveRecord;
use common\behaviors\UploadBehavior;
use project\modules\generator\Module;
use project\modules\generator\_gii\model\Generator;
use project\modules\generator\components\GeneratedFiles;
use yii\db\Query;
use yii\db\StaleObjectException;
use yii\helpers\FileHelper;

// Require the fully migrated, empty-of-domain-data disposable test schema first.
require __DIR__ . '/verify-project-schema.php';

// Also reject aliases for the application database before any fixture writes or DDL.
$applicationDsn = (string) env('DB_DSN');
preg_match('/(?:^mysql:|;)dbname=([^;]+)/', $applicationDsn, $applicationDatabase);
$testDatabase = $db->createCommand('SELECT DATABASE()')->queryScalar();
requireProjectSchema(is_string($testDatabase) && $testDatabase !== ''
    && isset($applicationDatabase[1]) && $testDatabase !== trim($applicationDatabase[1]),
    'Use a disposable test database with a different name from the application database.');


$generator = new Generator([
    'modelNamespace' => 'common\\models\\project',
    'useSchemaName' => false,
    'useClassConstant' => true,
    'template' => 'project',
    'templates' => ['project' => $root . '/project/modules/generator/_gii/model/templates'],
]);
$master = ['office', 'employment', 'staff', 'course', 'document', 'educational_stage', 'income',
    'occupation', 'religion', 'residence', 'semester', 'transportation', 'digital_asset_category'];
$transaction = ['admission_period', 'applicant', 'applicant_almamater', 'applicant_document',
    'applicant_family', 'applicant_grade', 'digital_asset'];
$eligible = [...$master, ...$transaction];
sort($eligible);
requireProjectSchema($generator->listTables() === $eligible, 'Wrong generator allowlist.');
requireProjectSchema($generator->selectTables('master', null) === $master, 'Wrong master group.');
requireProjectSchema($generator->selectTables('transaction', null) === $transaction, 'Wrong transaction group.');
requireProjectSchema($generator->selectTables(null, 'admission_period,' . $resolveTable('admission_period'))
    === ['admission_period'], 'Logical and physical aliases must select the same model.');
foreach (['user', 'page', 'counter', 'applicant_standing', 'event', 'asset', 'asset_category'] as $excluded) {
    try {
        $generator->selectTables(null, $excluded);
    } catch (RuntimeException) {
        continue;
    }
    throw new RuntimeException("Unexpected eligible model for $excluded.");
}

$files = $generator->renderModels($eligible);
$basePath = Yii::getAlias('@common/models/project/base');
foreach (['AdmissionPeriod' => 'admission_period', 'DigitalAsset' => 'digital_asset',
    'DigitalAssetCategory' => 'digital_asset_category'] as $class => $table) {
    $rendered = $files['Base models']["$basePath/$class.php"] ?? '';
    requireProjectSchema(str_contains($rendered, "return '{{%$table}}';"), "Wrong rendered table name for $class.");
}
foreach ([
    'Applicant' => ['AdmissionPeriod', 'admission_period_id'],
    'ApplicantAlmamater' => ['AdmissionPeriod', 'admission_period_id'],
    'ApplicantDocument' => ['AdmissionPeriod', 'admission_period_id'],
    'ApplicantFamily' => ['AdmissionPeriod', 'admission_period_id'],
    'ApplicantGrade' => ['AdmissionPeriod', 'admission_period_id'],
    'DigitalAsset' => ['DigitalAssetCategory', 'digital_asset_category_id'],
    'Staff' => ['User', 'user_id'],
] as $class => [$parent, $column]) {
    $namespace = $parent === 'User' ? 'common\\models' : 'common\\models\\project';
    $rendered = $files['Base models']["$basePath/$class.php"] ?? '';
    requireProjectSchema(str_contains($rendered, "hasOne(\\$namespace\\$parent::class, ['id' => '$column'])"),
        "Missing rendered FK relation for $class.");
}
foreach (Module::projectConfig()['persistenceContract']['foundationFiles'] as $path) {
    requireProjectSchema(is_file(Yii::getAlias($path)), "Missing generator foundation $path.");
}
requireProjectSchema(is_subclass_of(UploadBehavior::class, \trntv\filekit\behaviors\UploadBehavior::class),
    'Upload foundation must extend FileKit.');

$invalid = clone $generator->schemaForTable('admission_period');
unset($invalid->columns['uuid']);
$rejected = false;
try {
    $generator->persistenceContract($invalid)['validateSchema']($invalid, 'admission_period', Module::projectConfig());
} catch (RuntimeException) {
    $rejected = true;
}
requireProjectSchema($rejected, 'Generator accepted a table with a missing UUID.');

$paths = array_keys(array_replace(...array_values($files)));
$snapshot = static fn (): array => array_map(
    static fn (string $path): string|false|null => is_file($path) ? hash_file('sha256', $path) : null,
    $paths
);
$beforePreview = $snapshot();
requireProjectSchema(Yii::$app->runAction('generator/model-group', ['transaction', 'dryRun' => true]) === 0,
    'Generator dry-run failed.');
requireProjectSchema($snapshot() === $beforePreview, 'Generator dry-run modified its targets.');

$tempRoot = sys_get_temp_dir() . '/eduenrol-stage04-' . bin2hex(random_bytes(8));
FileHelper::createDirectory($tempRoot);
try {
    $writer = new GeneratedFiles($tempRoot);
    $owned = "$tempRoot/Owned.php";
    $schemaFile = "$tempRoot/Schema.php";
    file_put_contents($owned, "<?php\n// application-owned\n");
    file_put_contents($schemaFile, "<?php\n/**\n * Generated schema model for {{%admission_period}}.\n */\n");
    $proposal = "<?php\n// new proposal\n";
    $plan = $writer->plan([$owned => $proposal, $schemaFile => $proposal], true);
    requireProjectSchema($plan[$owned]['operation'] === 'preserved'
        && $plan[$schemaFile]['operation'] === 'replace', 'Schema marker or application file protection failed.');
    requireProjectSchema($writer->plan([$owned => $proposal], false, true)[$owned]['operation'] === 'overwrite',
        'Explicit force plan failed.');
    $writer->write($plan);
    requireProjectSchema(file_get_contents($owned) === "<?php\n// application-owned\n"
        && file_get_contents($schemaFile) === $proposal, 'Unexpected file protection result.');
    $rejected = false;
    try {
        $writer->plan([$tempRoot . '/../Outside.php' => $proposal], false);
    } catch (RuntimeException) {
        $rejected = true;
    }
    requireProjectSchema($rejected, 'Generator accepted a path outside the fixture root.');
} finally {
    FileHelper::removeDirectory($tempRoot);
}

final class Stage04AdmissionFixture extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%admission_period}}';
    }

    public function rules(): array
    {
        return [[['title', 'verlock'], 'safe']];
    }
}

$dbTransaction = $db->beginTransaction();
try {
    $record = new Stage04AdmissionFixture();
    $record->setAttributes(['title' => 'Stage 04 synthetic', 'verlock' => 50]);
    requireProjectSchema(!$record->isAttributeSafe('verlock') && $record->save(), 'Cannot save persistence fixture.');
    $id = $record->getPrimaryKey();
    requireProjectSchema((int) $record->verlock === 0 && $record->created_by === null
        && abs(time() - (new DateTimeImmutable($record->created_at, new DateTimeZone('UTC')))->getTimestamp()) < 60
        && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/D', $record->uuid) === 1,
        'Unexpected UUID or UTC insert audit.');
    $stale = Stage04AdmissionFixture::findOne($id);
    $record->title = 'Stage 04 updated';
    requireProjectSchema($record->update(true, ['title']) === 1 && (int) $record->verlock === 1
        && $record->updated_at !== null && $record->updated_by === null, 'Unexpected version or update audit.');
    $stale->title = 'Stage 04 stale';
    $rejected = false;
    try {
        $stale->update();
    } catch (StaleObjectException) {
        $rejected = true;
    }
    requireProjectSchema($rejected, 'Stale update was accepted.');
    requireProjectSchema($record->delete() === 1 && $record->deleted_at !== null
        && (int) $record->verlock === 2 && Stage04AdmissionFixture::findOne($id) === null
        && Stage04AdmissionFixture::find()->deleted()->byId($id)->exists(), 'Soft-delete scope failed.');
    requireProjectSchema($record->restore() && (int) $record->verlock === 3 && $record->deleted_at === null
        && $record->deleted_by === null && Stage04AdmissionFixture::find()->byId($id)->exists(), 'Restore failed.');
} finally {
    $dbTransaction->rollBack();
}

$identity = 'm261230_120000_standardize_admission_and_digital_asset_names';
require "$root/common/migrations/project/db/$identity.php";
$migration = new $identity(['db' => $db]);
$applicantTables = ['applicant', 'applicant_almamater', 'applicant_document', 'applicant_family', 'applicant_grade'];
$transition = [
    'event' => 'admission_period', 'asset_category' => 'digital_asset_category', 'asset' => 'digital_asset',
];
$fixtures = [];
$insert = static function (string $table, array $attributes) use ($db, &$fixtures): int {
    $audit = ['uuid' => sprintf('00000000-0000-4000-8000-%012d', count($fixtures) + 1),
        'created_at' => '2026-01-01 00:00:00', 'verlock' => 7];
    $db->createCommand()->insert('{{%' . $table . '}}', $attributes + $audit)->execute();
    $id = (int) $db->getLastInsertID();
    $fixtures[$table] = ['id' => $id] + $attributes + $audit;
    return $id;
};

$migration->down();
$fixtureTransaction = $db->beginTransaction();
try {
    $event = $insert('event', ['title' => 'Synthetic event']);
    $category = $insert('asset_category', ['title' => 'Synthetic category']);
    $insert('asset', ['asset_category_id' => $category, 'asset_name' => 'synthetic.txt']);
    $applicant = $insert('applicant', ['event_id' => $event]);
    foreach (array_slice($applicantTables, 1) as $table) {
        $insert($table, ['event_id' => $event, 'applicant_id' => $applicant]);
    }
    $fixtureTransaction->commit();
} catch (Throwable $failure) {
    $fixtureTransaction->rollBack();
    throw $failure;
} finally {
    // Restore the migrated schema, even if fixture preparation fails.
    $migration->up();
}

try {
    foreach ($fixtures as $legacy => $expected) {
        $target = $transition[$legacy] ?? $legacy;
        if (isset($expected['event_id'])) {
            $expected['admission_period_id'] = $expected['event_id'];
            unset($expected['event_id']);
        }
        if (isset($expected['asset_category_id'])) {
            $expected['digital_asset_category_id'] = $expected['asset_category_id'];
            unset($expected['asset_category_id']);
        }
        $actual = (new Query())->select(array_keys($expected))->from('{{%' . $target . '}}')
            ->where(['id' => $expected['id']])->one($db);
        requireProjectSchema(is_array($actual) && array_map('strval', $actual) === array_map('strval', $expected),
            "Upgrade changed synthetic row values in $target.");
    }
    $rejected = false;
    try {
        $db->createCommand()->delete('{{%admission_period}}', ['id' => $event])->execute();
    } catch (\yii\db\IntegrityException) {
        $rejected = true;
    }
    requireProjectSchema($rejected, 'Upgraded foreign key did not protect the admission period.');

    $migration->down();
    try {
        foreach ($fixtures as $table => $expected) {
            $actual = (new Query())->select(array_keys($expected))->from('{{%' . $table . '}}')
                ->where(['id' => $expected['id']])->one($db);
            requireProjectSchema(is_array($actual) && array_map('strval', $actual) === array_map('strval', $expected),
                "Rollback changed synthetic row values in $table.");
        }
    } finally {
        $migration->up();
    }
} finally {
    foreach (array_reverse($fixtures, true) as $legacy => $row) {
        $target = $transition[$legacy] ?? $legacy;
        $db->createCommand()->delete('{{%' . $target . '}}', ['id' => $row['id']])->execute();
    }
}

fwrite(STDOUT, "Verified Stage 04 generator, persistence, synthetic upgrade and rollback.\n");
