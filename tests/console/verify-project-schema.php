<?php

declare(strict_types=1);

use yii\console\Application;
use yii\db\Expression;
use yii\db\Query;
use yii\helpers\ArrayHelper;

$root = dirname(__DIR__, 2);
require $root . '/vendor/autoload.php';
defined('YII_ENV') or define('YII_ENV', 'test');
require $root . '/common/env.php';
require $root . '/vendor/yiisoft/yii2/Yii.php';
require $root . '/common/config/bootstrap.php';
require $root . '/console/config/bootstrap.php';

$config = ArrayHelper::merge(
    require $root . '/common/config/base.php',
    require $root . '/common/config/console.php',
    require $root . '/console/config/console.php',
    require $root . '/tests/config/base.php'
);
$testDsn = $config['components']['db']['dsn'];
if (!is_string($testDsn) || trim($testDsn) === '' || trim($testDsn) === trim((string) env('DB_DSN'))) {
    fwrite(STDERR, "Configure TEST_DB_DSN for a separate disposable database.\n");
    exit(1);
}
// Keep verifier failures from writing to the application's database log target.
$config['components']['log']['targets'] = [];
$db = (new Application($config))->getDb();

function requireProjectSchema(bool $condition, string $description): void
{
    if (!$condition) {
        throw new RuntimeException($description);
    }
}

function projectColumnType(string $type): string
{
    // MySQL 8.4 omits most integer display widths from column metadata.
    return preg_replace('/\b(tinyint|smallint|mediumint|int|bigint)\(\d+\)/i', '$1', strtolower($type));
}

function projectIndexColumns(string $columns): array
{
    return array_map(static fn (string $column): string => trim($column, " `"), explode(',', $columns));
}

function projectReferentialAction(?string $action): string
{
    return $action === null || $action === '' || $action === 'NO ACTION' ? 'RESTRICT' : $action;
}

requireProjectSchema($db->getDriverName() === 'mysql', 'Expected MySQL.');
$ddl = file_get_contents($root . '/sql/zttrhcuc_psb.sql');
requireProjectSchema($ddl !== false, 'Cannot read authoritative schema.');

$legacyCore = [
    'office', 'employment', 'staff', 'course', 'document', 'educational_stage', 'income', 'occupation',
    'religion', 'residence', 'semester', 'transportation', 'event', 'applicant', 'applicant_almamater',
    'applicant_document', 'applicant_family', 'applicant_grade', 'asset_category', 'asset',
];
$compatibility = [
    'counter', 'applicant_standing', 'dashblock', 'import_data', 'import_attribute', 'notification', 'site_link',
];
$renamedTables = ['event' => 'admission_period', 'asset_category' => 'digital_asset_category', 'asset' => 'digital_asset'];
$legacyNames = array_flip($renamedTables);
$core = array_map(static fn (string $name): string => $renamedTables[$name] ?? $name, $legacyCore);
$admissionTables = ['applicant', 'applicant_almamater', 'applicant_document', 'applicant_family', 'applicant_grade'];
$names = array_merge($core, $compatibility);
$coreTables = [
    'user', 'user_profile', 'user_token', 'rbac_auth_rule', 'rbac_auth_item', 'rbac_auth_item_child',
    'rbac_auth_assignment',
    'page', 'article_category', 'article', 'article_attachment', 'widget_menu', 'widget_text',
    'widget_carousel', 'widget_carousel_item', 'file_storage_item', 'key_storage_item', 'timeline_event',
    'i18n_source_message', 'i18n_message', 'system_log', 'system_db_migration', 'system_rbac_migration',
];
$schema = $db->getSchema();
$resolveTable = static fn (string $name): string => $schema->getRawTableName('{{%' . $name . '}}');
$expectedTables = array_map($resolveTable, array_merge($names, $coreTables));
$tableNames = $schema->getTableNames();
$missingTables = array_diff($expectedTables, $tableNames);
$unexpectedTables = array_diff($tableNames, $expectedTables);
requireProjectSchema($missingTables === [], 'Missing tables: ' . implode(', ', $missingTables));
requireProjectSchema($unexpectedTables === [], 'Unexpected tables: ' . implode(', ', $unexpectedTables));

$tableMetadata = (new Query())->select(['TABLE_NAME', 'TABLE_COLLATION', 'ENGINE'])
    ->from('information_schema.TABLES')
    ->where(['TABLE_SCHEMA' => new Expression('DATABASE()')])
    ->indexBy('TABLE_NAME')->all($db);

foreach ($names as $name) {
    $legacy = 'tx_' . ($legacyNames[$name] ?? $name);
    $columnMap = $name === 'digital_asset' ? ['asset_category_id' => 'digital_asset_category_id'] : [];
    $indexMap = $name === 'digital_asset' ? ['FK_tx_archive_category' => 'idx_digital_asset_category'] : [];
    if (in_array($name, $admissionTables, true)) {
        $columnMap = ['event_id' => 'admission_period_id'];
        $indexMap = ["FK_tx_{$name}_event" => "idx_{$name}_admission_period"];
    }
    $mapColumns = static fn (string $columns): array => array_map(
        static fn (string $column): string => $columnMap[$column] ?? $column,
        projectIndexColumns($columns)
    );
    $target = $resolveTable($name);
    $pattern = '/^CREATE TABLE `' . $legacy . '` \(\R(.*?)^\).*?COLLATE=(\w+);/ms';
    requireProjectSchema(preg_match($pattern, $ddl, $table) === 1, "Missing source definition for $legacy.");
    requireProjectSchema(($tableMetadata[$target]['TABLE_COLLATION'] ?? null) === $table[2], "Wrong collation on $target.");
    requireProjectSchema(($tableMetadata[$target]['ENGINE'] ?? null) === 'InnoDB', "Wrong engine on $target.");

    preg_match_all('/^\s+`(\w+)` ([^\r\n]+?)(?:,)?$/m', $table[1], $columnMatches, PREG_SET_ORDER);
    $expected = array_column($columnMatches, 2, 1);
    preg_match_all('/^ALTER TABLE `' . $legacy . '`\s+(.*?);/ms', $ddl, $changes);
    $alter = implode("\n", $changes[1]);
    if (preg_match('/MODIFY `(\w+)` ([^\r\n;]+)/', $alter, $modified)) {
        $expected[$modified[1]] = $modified[2];
    }
    if (in_array($name, $core, true)) {
        $expected['created_at'] = 'datetime NOT NULL';
        $expected['uuid'] = 'varchar(36) NOT NULL';
        foreach (['verlock', 'is_deleted'] as $column) {
            $type = explode(' ', $expected[$column] ?? 'tinyint', 2)[0];
            $expected[$column] = "$type NOT NULL DEFAULT 0";
        }
    }

    foreach ($columnMap as $before => $after) {
        $expected[$after] = $expected[$before];
        unset($expected[$before]);
    }
    $actual = $schema->getTableSchema($target)->columns;
    requireProjectSchema(array_diff_key($expected, $actual) === [] && array_diff_key($actual, $expected) === [],
        "Column set mismatch for $target.");
    foreach ($expected as $column => $definition) {
        preg_match('/^\w+(?:\([\d,]+\))?(?: unsigned)?/i', $definition, $type);
        preg_match("/\bDEFAULT (NULL|'[^']*'|-?\d+)/", $definition, $default);
        $value = !isset($default[1]) || $default[1] === 'NULL' ? null : trim($default[1], "'");
        $actualValue = $actual[$column]->defaultValue;
        requireProjectSchema(
            projectColumnType($actual[$column]->dbType) === projectColumnType($type[0])
                && $actual[$column]->allowNull === !str_contains($definition, 'NOT NULL')
                && $actual[$column]->autoIncrement === str_contains($definition, 'AUTO_INCREMENT')
                && ($actualValue === null ? null : (string) $actualValue) === $value,
            "Column metadata mismatch for $target.$column."
        );
    }

    preg_match('/ADD PRIMARY KEY \(([^)]+)\)/', $alter, $primaryKey);
    requireProjectSchema($schema->getTableSchema($target)->primaryKey === projectIndexColumns($primaryKey[1]),
        "Primary key mismatch for $target.");
    preg_match_all('/ADD (UNIQUE )?KEY `([^\x60]+)` \(([^)]+)\)/', $alter, $indexMatches, PREG_SET_ORDER);
    $indexes = ArrayHelper::index($schema->getTableIndexes($target), 'name');
    foreach ($indexMatches as [, $unique, $key, $columns]) {
        $key = $indexMap[$key] ?? $key;
        requireProjectSchema(isset($indexes[$key])
            && $indexes[$key]->isUnique === ($unique !== '')
            && $indexes[$key]->columnNames === $mapColumns($columns), "Index mismatch for $target.$key.");
    }
    requireProjectSchema(array_diff(array_keys($indexes), array_map(
        static fn (string $key): string => $indexMap[$key] ?? $key,
        array_column($indexMatches, 2)
    )) === [],
        "Unexpected secondary index on $target.");

    preg_match_all('/ADD CONSTRAINT `([^\x60]+)` FOREIGN KEY \(([^)]+)\) REFERENCES `tx_(\w+)` \(([^)]+)\)([^,\r\n]*)/',
        $alter, $keyMatches, PREG_SET_ORDER);
    $keys = ArrayHelper::index($schema->getTableForeignKeys($target), 'name');
    requireProjectSchema(count($keys) === count($keyMatches), "Foreign key count mismatch for $target.");
    foreach ($keyMatches as [, $key, $columns, $parent, $parentColumns, $actions]) {
        $fk = $keys[$key] ?? null;
        preg_match('/ON DELETE (CASCADE|SET NULL|RESTRICT|NO ACTION)/', $actions, $onDelete);
        preg_match('/ON UPDATE (CASCADE|SET NULL|RESTRICT|NO ACTION)/', $actions, $onUpdate);
        requireProjectSchema($fk !== null
            && $fk->columnNames === $mapColumns($columns)
            && $fk->foreignTableName === $resolveTable($renamedTables[$parent] ?? $parent)
            && $fk->foreignColumnNames === projectIndexColumns($parentColumns)
            && projectReferentialAction($fk->onDelete) === projectReferentialAction($onDelete[1] ?? null)
            && projectReferentialAction($fk->onUpdate) === projectReferentialAction($onUpdate[1] ?? null),
            "Foreign key mismatch for $target.$key."
        );
    }
}

foreach ([
    'system_db_migration' => ['db', 'project/db', 'project/seed'],
    'system_rbac_migration' => ['rbac', 'project/rbac'],
] as $ledger => $paths) {
    $versions = (new Query())->select('version')->from('{{%' . $ledger . '}}')->column($db);
    $expectedVersions = ['m000000_000000_base'];
    foreach ($paths as $path) {
        foreach (glob("$root/common/migrations/$path/m*.php") as $file) {
            $expectedVersions[] = basename($file, '.php');
        }
    }
    sort($versions);
    sort($expectedVersions);
    requireProjectSchema($versions === $expectedVersions, 'Migration history mismatch in ' . $resolveTable($ledger) . '.');
}

$seeds = [
    'course' => [5, 'Pendidikan Agama'], 'document' => [6, 'Juara 1,2,3 OSN'],
    'educational_stage' => [12, 'Tidak Sekolah'], 'income' => [6, 'Kurang dari Rp. 500,000'],
    'occupation' => [14, 'Tidak Bekerja'], 'religion' => [7, 'Islam'], 'residence' => [6, 'Bersama Orang Tua'],
    'semester' => [3, 'Semester III'], 'transportation' => [9, 'Jalan Kaki'],
];
foreach ($names as $name) {
    $target = $resolveTable($name);
    $query = (new Query())->from('{{%' . $name . '}}');
    if (!isset($seeds[$name])) {
        requireProjectSchema(!$query->exists($db), "Unexpected seed data in $target.");
        continue;
    }
    [$count, $firstTitle] = $seeds[$name];
    $rows = $query->select(['id', 'title', 'created_at', 'created_by', 'uuid', 'verlock', 'is_deleted'])
        ->orderBy('id')->all($db);
    requireProjectSchema(array_map('intval', array_column($rows, 'id')) === range(1, $count) && $rows[0]['title'] === $firstTitle,
        "Reference data mismatch for $target.");
    foreach ($rows as $row) {
        requireProjectSchema($row['created_at'] !== null && $row['created_by'] === null
            && preg_match('/^[\da-f]{8}-(?:[\da-f]{4}-){3}[\da-f]{12}$/i', $row['uuid']) === 1
            && (int) $row['verlock'] === 0 && (int) $row['is_deleted'] === 0, "Invalid seed audit in $target.");
    }
}
fwrite(STDOUT, "Verified 27 project tables, starter-kit tables and ledgers, and 68 reference rows.\n");
