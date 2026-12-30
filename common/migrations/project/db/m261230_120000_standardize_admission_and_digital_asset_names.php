<?php

use yii\db\Migration;
use yii\helpers\ArrayHelper;

class m261230_120000_standardize_admission_and_digital_asset_names extends Migration
{
    private const TABLES = [
        'event' => 'admission_period',
        'asset_category' => 'digital_asset_category',
        'asset' => 'digital_asset',
    ];

    private const ADMISSION_TABLES = [
        'applicant', 'applicant_almamater', 'applicant_document', 'applicant_family', 'applicant_grade',
    ];

    public function up(): void
    {
        $this->renameSchema(false);
    }

    public function down(): void
    {
        $this->renameSchema(true);
    }

    private function renameSchema(bool $reverse): void
    {
        $schema = $this->db->getSchema();
        $tables = $reverse ? array_flip(self::TABLES) : self::TABLES;
        foreach ($tables as $source => $target) {
            if (strlen($schema->getRawTableName('{{%' . $target . '}}')) > 64
                || $schema->getTableSchema('{{%' . $source . '}}', true) === null
                || $schema->getTableSchema('{{%' . $target . '}}', true) !== null) {
                throw new RuntimeException("Cannot rename $source to $target. Check the schema and migration history.");
            }
        }

        $operations = [];
        foreach (self::ADMISSION_TABLES as $table) {
            $key = "FK_tx_{$table}_event";
            $operations[] = $this->columnRename(
                $table,
                $reverse ? 'admission_period' : 'event',
                'event_id',
                'admission_period_id',
                $key,
                "idx_{$table}_admission_period",
                $reverse
            );
        }
        $operations[] = $this->columnRename(
            $reverse ? 'digital_asset' : 'asset',
            $reverse ? 'digital_asset_category' : 'asset_category',
            'asset_category_id',
            'digital_asset_category_id',
            'FK_tx_archive_category',
            'idx_digital_asset_category',
            $reverse
        );

        // MySQL renames these tables in a single statement and updates FK targets.
        $renames = $undoRenames = [];
        foreach ($tables as $source => $target) {
            $renames[] = "{{%$source}} TO {{%$target}}";
            $undoRenames[] = "{{%$target}} TO {{%$source}}";
        }
        $operations[] = ['RENAME TABLE ' . implode(', ', $renames), 'RENAME TABLE ' . implode(', ', $undoRenames)];

        $completed = [];
        try {
            foreach ($operations as [$statement, $inverse]) {
                $this->execute($statement);
                $completed[] = $inverse;
            }
        } catch (Throwable $failure) {
            // MySQL DDL commits independently. Undo only statements that completed.
            foreach (array_reverse($completed) as $inverse) {
                try {
                    $this->execute($inverse);
                } catch (Throwable $recoveryFailure) {
                    throw new RuntimeException(
                        'Schema rename and recovery failed. Stop writes and restore the pre-migration backup. '
                        . 'Recovery failed: ' . $recoveryFailure->getMessage(),
                        0,
                        $failure
                    );
                }
            }
            throw $failure;
        } finally {
            $schema->refresh();
        }
    }

    /** Validate the existing column, supporting index and still-enforced FK before any DDL. */
    private function columnRename(
        string $table,
        string $parent,
        string $from,
        string $to,
        string $foreignKey,
        string $newIndex,
        bool $reverse
    ): array {
        $schema = $this->db->getSchema();
        $tableRef = '{{%' . $table . '}}';
        [$oldIndex, $targetIndex] = [$foreignKey, $newIndex];
        if ($reverse) {
            [$from, $to] = [$to, $from];
            [$oldIndex, $targetIndex] = [$targetIndex, $oldIndex];
        }

        $columns = $schema->getTableSchema($tableRef, true)?->columns ?? [];
        $indexes = ArrayHelper::index($schema->getTableIndexes($tableRef, true), 'name');
        $keys = ArrayHelper::index($schema->getTableForeignKeys($tableRef, true), 'name');
        $index = $indexes[$oldIndex] ?? null;
        $key = $keys[$foreignKey] ?? null;
        $column = $columns[$from] ?? null;
        if ($column === null || isset($columns[$to]) || $column->type !== 'integer'
            || !$column->allowNull || $column->defaultValue !== null || $column->unsigned
            || $index === null || $index->columnNames !== [$from] || $index->isUnique || isset($indexes[$targetIndex])
            || $key === null || $key->columnNames !== [$from] || $key->foreignColumnNames !== ['id']
            || $key->foreignTableName !== $schema->getRawTableName("{{%$parent}}")
            || !in_array($key->onDelete, ['RESTRICT', 'NO ACTION'], true)
            || !in_array($key->onUpdate, ['RESTRICT', 'NO ACTION'], true)) {
            throw new RuntimeException("Unexpected column, index, or foreign key for $table.$from. Check the schema and migration history.");
        }

        // InnoDB updates the existing FK when the column is renamed. Keep its symbol
        // to avoid dropping enforcement or colliding with database-wide FK names.
        return [
            "ALTER TABLE $tableRef RENAME COLUMN [[$from]] TO [[$to]], RENAME INDEX [[$oldIndex]] TO [[$targetIndex]]",
            "ALTER TABLE $tableRef RENAME COLUMN [[$to]] TO [[$from]], RENAME INDEX [[$targetIndex]] TO [[$oldIndex]]",
        ];
    }
}
