<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Enums\TvEpisodeType;
use Astrotomic\Tmdb\Images\Backdrop;
use Astrotomic\Tmdb\Support\Type;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterval;

readonly class TvEpisode
{
    final public function __construct(
        public int $id,
        public string $name,
        public ?string $overview,
        public float $voteAverage,
        public int $voteCount,
        public ?CarbonImmutable $airDate,
        public int $episodeNumber,
        public TvEpisodeType $episodeType,
        public string $productionCode,
        public ?CarbonInterval $runtime,
        public int $seasonNumber,
        public int $showId,
        public ?string $stillPath,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            name: Type::string($data['name']),
            overview: Type::string($data['overview'], nullable: true),
            voteAverage: Type::number($data['vote_average']),
            voteCount: Type::integer($data['vote_count']),
            airDate: empty($data['air_date']) ? null : CarbonImmutable::parse(Type::string($data['air_date'])),
            episodeNumber: Type::integer($data['episode_number']),
            episodeType: TvEpisodeType::from(Type::enumValue($data['episode_type'])),
            productionCode: Type::string($data['production_code']),
            runtime: empty($data['runtime']) ? null : CarbonInterval::minutes($data['runtime'])->cascade(),
            seasonNumber: Type::integer($data['season_number']),
            showId: Type::integer($data['show_id']),
            stillPath: Type::string($data['still_path'], nullable: true),
        );
    }

    public function still(): Backdrop
    {
        return new Backdrop(
            $this->stillPath,
            $this->name
        );
    }
}
