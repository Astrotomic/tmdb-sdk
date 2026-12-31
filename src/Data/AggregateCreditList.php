<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class AggregateCreditList
{
    /**
     * @param  array<int, AggregatePersonCredit>  $cast
     * @param  array<int, AggregatePersonCredit>  $crew
     */
    final public function __construct(
        public int $id,
        public array $cast,
        public array $crew,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            cast: array_map(AggregatePersonCredit::fromArray(...), Type::rows($data['cast'] ?? null) ?? []),
            crew: array_map(AggregatePersonCredit::fromArray(...), Type::rows($data['crew'] ?? null) ?? []),
        );
    }
}
