<?php

declare(strict_types=1);

namespace Tests\Integration;

use PDO;

/** Skipped unless PREPARER_MYSQL_DSN is set. */
final class MySqlTest extends DatabaseTestCase
{
    protected static function connect(): ?PDO
    {
        $dsn = getenv('PREPARER_MYSQL_DSN');

        return $dsn === false || $dsn === '' ? null : new PDO($dsn);
    }

    protected static function createTable(PDO $pdo): void
    {
        $pdo->exec(<<<'SQL'
            DROP TABLE IF EXISTS bridge_accounts;
            CREATE TABLE bridge_accounts (id integer, name text, active boolean, balance decimal(10, 2), joined_at datetime);
            SQL);
    }
}
