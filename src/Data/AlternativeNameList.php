<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class AlternativeNameList
{
    /**
     * @param  array<int, AlternativeName>  $results
     */
    final public function __construct(
        public int $id,
        public array $results,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            results: array_map(AlternativeName::fromArray(...), Type::rows($data['results'] ?? null) ?? []),
        );
    }
}
