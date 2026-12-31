<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;

readonly class ScreenedEpisode
{
    final public function __construct(
        public int $id,
        public int $episodeNumber,
        public int $seasonNumber,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            episodeNumber: Type::integer($data['episode_number']),
            seasonNumber: Type::integer($data['season_number']),
        );
    }
}
