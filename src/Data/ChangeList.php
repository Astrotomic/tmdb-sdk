<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class ChangeList
{
    /**
     * @param  array<int, Change>  $changes
     */
    final public function __construct(
        public array $changes,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            changes: array_map(Change::fromArray(...), Type::rows($data['changes'] ?? null) ?? []),
        );
    }
}
