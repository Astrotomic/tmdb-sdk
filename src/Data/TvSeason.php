<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Type;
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
            airDate: empty($data['air_date']) ? null : CarbonImmutable::parse(Type::string($data['air_date'])),
            episodeCount: Type::integer($data['episode_count']),
            id: Type::integer($data['id']),
            name: Type::string($data['name']),
            overview: Type::string($data['overview'], nullable: true),
            posterPath: Type::string($data['poster_path'], nullable: true),
            seasonNumber: Type::integer($data['season_number']),
            voteAverage: Type::number($data['vote_average']),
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
