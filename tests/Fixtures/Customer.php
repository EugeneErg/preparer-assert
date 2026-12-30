<?php

declare(strict_types=1);

namespace Tests\Fixtures;

final readonly class Customer
{
    public function __construct(public string $name)
    {
    }
}
