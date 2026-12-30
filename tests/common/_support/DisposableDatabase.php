<?php

declare(strict_types=1);

namespace tests\common\_support;

use RuntimeException;
use yii\db\Connection;

final class DisposableDatabase
{
    public static function assertSeparate(Connection $db): void
    {
        $applicationDsn = (string) env('DB_DSN');
        $testDsn = trim((string) env('TEST_DB_DSN'));
        if ($testDsn === '' || trim($db->dsn) !== $testDsn || trim($applicationDsn) === $testDsn
            || $db->getDriverName() !== 'mysql') {
            throw new RuntimeException('Configure TEST_DB_DSN for a separate disposable MySQL database.');
        }

        preg_match('/(?:^mysql:|;)dbname=([^;]+)/', $applicationDsn, $applicationDatabase);
        $testDatabase = $db->createCommand('SELECT DATABASE()')->queryScalar();
        if (!is_string($testDatabase) || $testDatabase === '' || !isset($applicationDatabase[1])
            || $testDatabase === trim($applicationDatabase[1])) {
            throw new RuntimeException('Use a disposable test database with a different name from the application database.');
        }
    }
}
