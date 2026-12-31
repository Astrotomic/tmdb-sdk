<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Payload;
use Carbon\CarbonImmutable;

readonly class TvSeason
{
    final public function __construct(
        public ?CarbonImmutable $airDate,
        public int $episodeCount,
        public int $id,
        public string $name,
        public ?string $overview,
        public ?string $posterPath,
        public int $seasonNumber,
        public float $voteAverage,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            airDate: empty($data['air_date']) ? null : CarbonImmutable::parse(Payload::string($data['air_date'])),
            episodeCount: Payload::integer($data['episode_count']),
            id: Payload::integer($data['id']),
            name: Payload::string($data['name']),
            overview: Payload::nullableString($data['overview']),
            posterPath: Payload::nullableString($data['poster_path']),
            seasonNumber: Payload::integer($data['season_number']),
            voteAverage: Payload::number($data['vote_average']),
        );
    }

    public function poster(): Poster
    {
        return new Poster(
            $this->posterPath,
            $this->name
        );
    }
}
