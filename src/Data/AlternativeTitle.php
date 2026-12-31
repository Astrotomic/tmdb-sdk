<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class AlternativeTitle
{
    /**
     * @param  array<int, Title>  $titles
     */
    final public function __construct(
        public int $id,
        public array $titles,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            titles: array_map(Title::fromArray(...), Type::rows($data['titles'] ?? $data['results'] ?? null) ?? []),
        );
    }
}
