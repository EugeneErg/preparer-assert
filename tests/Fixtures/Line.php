<?php

declare(strict_types=1);

namespace Tests\Fixtures;

final readonly class Line
{
    public function __construct(public int $id, public string $price)
    {
    }
}
