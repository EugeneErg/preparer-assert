<?php

declare(strict_types=1);

namespace EugeneErg\PreparerAssert;

use Closure;
use EugeneErg\Assert\Assert;
use EugeneErg\Assert\ValidationException;
use EugeneErg\Preparer\Database\RowMapper;

/**
 * Rows as objects: Assert::hydrate() checks a row against the attributes of the class and builds it.
 * Keys are the column aliases of the query; #[From] and #[Keys] of Assert rename them.
 *
 *     $db = new Connection($pdo, mapper: new AssertRowMapper());
 *     $orders = $db->fetchAll($query, [], Order::class);    // list<Order>, or ValidationException
 *
 * The values already have their PHP types (int, numeric as string, bool, DateTimeImmutable), so a row
 * that does not fit the class means the query and the class disagree — that is what Assert reports.
 */
final readonly class AssertRowMapper implements RowMapper
{
    /**
     * @param null|(Closure(non-empty-list<\EugeneErg\Assert\Violation>): \Throwable)|string $message
     *        what Assert::hydrate() takes: a message, or your own exception made of the violations
     */
    public function __construct(private Closure|string|null $message = null)
    {
    }

    /**
     * @template T of object
     * @param array<string, mixed> $row
     * @param class-string<T> $class
     * @return T
     *
     * @throws ValidationException
     */
    public function map(array $row, string $class): object
    {
        return Assert::hydrate($class, $row, $this->message);
    }
}
