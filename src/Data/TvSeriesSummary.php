<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country as CountryValue;
use Astrotomic\Tmdb\Values\Language as LanguageValue;
use Carbon\CarbonImmutable;

readonly class TvSeriesSummary
{
    /**
     * @param  array<array-key, int>  $genreIds
     * @param  array<array-key, CountryValue>  $originCountry
     */
    final public function __construct(
        public int $id,
        public string $name,
        public string $originalName,
        public ?LanguageValue $originalLanguage,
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
            originalLanguage: Type::language($data['original_language'] ?? null, nullable: true),
            overview: Type::string($data['overview'] ?? null, nullable: true),
            adult: Type::boolean($data['adult'] ?? null, nullable: true),
            backdropPath: Type::string($data['backdrop_path'] ?? null, nullable: true),
            posterPath: Type::string($data['poster_path'] ?? null, nullable: true),
            firstAirDate: empty($data['first_air_date']) ? null : CarbonImmutable::parse(Type::string($data['first_air_date'])),
            genreIds: Type::integers($data['genre_ids'] ?? []),
            originCountry: Type::countries($data['origin_country'] ?? []),
            popularity: Type::number($data['popularity'] ?? null, nullable: true),
            voteAverage: Type::number($data['vote_average'] ?? null, nullable: true),
            voteCount: Type::integer($data['vote_count'] ?? null, nullable: true),
        );
    }
}
