<?php

declare(strict_types=1);

namespace Tests\Fixtures;

use DateTimeImmutable;
use EugeneErg\Assert\Attributes as A;

final readonly class Account
{
    public function __construct(
        public int $id,
        #[A\Length(min: 1)]
        public string $name,
        public bool $active,
        public string $balance,
        #[A\From('joined_at')]
        public DateTimeImmutable $joined,
        public ?string $note = null,
    ) {
    }
}
