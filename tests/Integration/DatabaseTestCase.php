<?php

declare(strict_types=1);

namespace Tests\Integration;

use DateTimeImmutable;
use EugeneErg\Preparer\Database\Connection;
use EugeneErg\Preparer\Source\Table;
use EugeneErg\Preparer\Sql;
use EugeneErg\PreparerAssert\AssertRowMapper;
use PDO;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use Tests\Fixtures\Account;

/** Objects straight from a real database: Connection + AssertRowMapper. */
abstract class DatabaseTestCase extends TestCase
{
    private ?PDO $pdo = null;

    abstract protected static function connect(): ?PDO;

    abstract protected static function createTable(PDO $pdo): void;

    protected function setUp(): void
    {
        $this->pdo = static::connect();

        if ($this->pdo === null) {
            self::markTestSkipped('No database configured for ' . static::class . '.');
        }

        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        static::createTable($this->pdo);
        $this->pdo->exec(<<<'SQL'
            INSERT INTO bridge_accounts (id, name, active, balance, joined_at)
            VALUES (1, 'Ann', TRUE, 12.50, '2026-03-15 10:20:30'), (2, 'Bob', FALSE, 0, '2026-04-01 00:00:00');
            SQL);
    }

    #[TestDox('fetchAll() gives Account objects, checked by Assert')]
    public function testObjects(): void
    {
        $accounts = new Table('bridge_accounts');
        $query = Sql::select("
            SELECT {$accounts->getInteger('id')} AS id, {$accounts->getString('name')} AS name,
                   {$accounts->getBoolean('active')} AS active, {$accounts->getNumeric('balance')} AS balance,
                   {$accounts->getDateTime('joined_at')} AS joined_at
            FROM {$accounts}
            ORDER BY {$accounts}.id
        ");
        $db = new Connection($this->pdo ?? throw new \LogicException('No connection.'), mapper: new AssertRowMapper());

        self::assertEquals(
            [
                new Account(1, 'Ann', true, '12.50', new DateTimeImmutable('2026-03-15 10:20:30')),
                new Account(2, 'Bob', false, '0.00', new DateTimeImmutable('2026-04-01 00:00:00')),
            ],
            $db->fetchAll($query, [], Account::class),
        );
    }
}
