<?php

declare(strict_types=1);

namespace Tests;

use DateTimeImmutable;
use EugeneErg\Assert\ValidationException;
use EugeneErg\PreparerAssert\AssertRowMapper;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Tests\Fixtures\Account;
use Tests\Fixtures\Customer;
use Tests\Fixtures\Line;
use Tests\Fixtures\Order;

final class AssertRowMapperTest extends TestCase
{
    #[TestDox('A typed row becomes the object; #[From] renames a column')]
    public function testMaps(): void
    {
        $joined = new DateTimeImmutable('2026-03-15 10:20:30');
        $account = (new AssertRowMapper())->map(
            ['id' => 1, 'name' => 'Ann', 'active' => true, 'balance' => '12.50', 'joined_at' => $joined],
            Account::class,
        );

        self::assertEquals(new Account(1, 'Ann', true, '12.50', $joined), $account);
    }

    #[TestDox('An array inside a row becomes an object, a list of rows — a list of objects')]
    public function testNested(): void
    {
        $order = (new AssertRowMapper())->map(['id' => 1, 'customer' => ['name' => 'Ann'], 'lines' => [['id' => 5, 'price' => '2.50']]], Order::class);

        self::assertEquals(new Order(1, new Customer('Ann'), [new Line(5, '2.50')]), $order);
    }

    #[TestDox('A row that does not fit the class: the violations of Assert, not a TypeError')]
    public function testRefuses(): void
    {
        try {
            (new AssertRowMapper())->map(['id' => '1', 'name' => '', 'active' => true, 'balance' => '0'], Account::class);
            self::fail('Expected a ValidationException.');
        } catch (ValidationException $e) {
            $paths = array_map(static fn ($v): string => implode('.', $v->path), $e->violations);
            sort($paths);
            self::assertSame(['id', 'joined_at', 'name'], $paths);
        }
    }

    #[TestDox('Your own exception, as Assert::hydrate() takes it')]
    public function testOwnException(): void
    {
        $mapper = new AssertRowMapper(static fn (array $violations) => new RuntimeException(count($violations) . ' problems'));

        $this->expectExceptionObject(new RuntimeException('1 problems'));
        $mapper->map(['id' => 1, 'name' => 'Ann', 'active' => true, 'balance' => '0'], Account::class);
    }
}
