<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Enums\TvEpisodeType;
use Astrotomic\Tmdb\Images\Backdrop;
use Astrotomic\Tmdb\Support\Payload;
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
            id: Payload::integer($data['id']),
            name: Payload::string($data['name']),
            overview: Payload::nullableString($data['overview']),
            voteAverage: Payload::number($data['vote_average']),
            voteCount: Payload::integer($data['vote_count']),
            airDate: empty($data['air_date']) ? null : CarbonImmutable::parse(Payload::string($data['air_date'])),
            episodeNumber: Payload::integer($data['episode_number']),
            episodeType: TvEpisodeType::from(Payload::enumValue($data['episode_type'])),
            productionCode: Payload::string($data['production_code']),
            runtime: empty($data['runtime']) ? null : CarbonInterval::minutes($data['runtime'])->cascade(),
            seasonNumber: Payload::integer($data['season_number']),
            showId: Payload::integer($data['show_id']),
            stillPath: Payload::nullableString($data['still_path']),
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
