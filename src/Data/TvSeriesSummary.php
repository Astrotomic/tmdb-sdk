<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Carbon\CarbonImmutable;

readonly class TvSeriesSummary
{
    /**
     * @param  array<array-key, int>  $genreIds
     * @param  array<array-key, string>  $originCountry
     */
    final public function __construct(
        public int $id,
        public string $name,
        public string $originalName,
        public string $originalLanguage,
        public ?string $overview,
        public ?bool $adult,
        public ?string $backdropPath,
        public ?string $posterPath,
        public ?CarbonImmutable $firstAirDate,
        public array $genreIds,
        public array $originCountry,
        public ?float $popularity,
        public ?float $voteAverage,
        public ?int $voteCount,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            name: Type::string($data['name']),
            originalName: Type::string($data['original_name']),
            originalLanguage: Type::string($data['original_language']),
            overview: Type::string($data['overview'] ?? null, nullable: true),
            adult: Type::boolean($data['adult'] ?? null, nullable: true),
            backdropPath: Type::string($data['backdrop_path'] ?? null, nullable: true),
            posterPath: Type::string($data['poster_path'] ?? null, nullable: true),
            firstAirDate: empty($data['first_air_date']) ? null : CarbonImmutable::parse(Type::string($data['first_air_date'])),
            genreIds: Type::integers($data['genre_ids'] ?? []),
            originCountry: Type::strings($data['origin_country'] ?? []),
            popularity: Type::number($data['popularity'] ?? null, nullable: true),
            voteAverage: Type::number($data['vote_average'] ?? null, nullable: true),
            voteCount: Type::integer($data['vote_count'] ?? null, nullable: true),
        );
    }
}
