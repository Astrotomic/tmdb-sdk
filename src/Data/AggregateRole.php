<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class AggregateRole
{
    final public function __construct(
        public string $creditId,
        public string $character,
        public int $episodeCount,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            creditId: Type::string($data['credit_id']),
            character: Type::string($data['character']),
            episodeCount: Type::integer($data['episode_count']),
        );
    }
}
