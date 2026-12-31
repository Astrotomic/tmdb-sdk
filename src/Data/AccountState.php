<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class AccountState
{
    final public function __construct(
        public int $id,
        public bool $favorite,
        public bool $watchlist,
        public ?float $rating,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            favorite: Type::boolean($data['favorite']),
            watchlist: Type::boolean($data['watchlist']),
            rating: is_array($data['rated'] ?? null) ? Type::number($data['rated']['value']) : null,
        );
    }
}
