<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class KeywordList
{
    /**
     * @param  array<int, Keyword>  $keywords
     */
    final public function __construct(
        public int $id,
        public array $keywords,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            keywords: array_map(Keyword::fromArray(...), Type::rows($data['keywords'] ?? $data['results'] ?? null) ?? []),
        );
    }
}
