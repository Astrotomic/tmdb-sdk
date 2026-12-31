<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country as CountryValue;
use Astrotomic\Tmdb\Values\Language as LanguageValue;
use Carbon\CarbonImmutable;

readonly class MediaSummary
{
    /**
     * @param  array<array-key, int>  $genreIds
     * @param  array<array-key, CountryValue>  $originCountry
     */
    final public function __construct(
        public int $id,
        public ?string $mediaType,
        public ?string $title,
        public ?string $name,
        public ?string $originalTitle,
        public ?string $originalName,
        public ?LanguageValue $originalLanguage,
        public ?string $overview,
        public ?bool $adult,
        public ?string $backdropPath,
        public ?string $posterPath,
        public ?CarbonImmutable $releaseDate,
        public ?CarbonImmutable $firstAirDate,
        public array $genreIds,
        public array $originCountry,
        public ?float $popularity,
        public ?float $voteAverage,
        public ?int $voteCount,
        public ?bool $video,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            id: Type::integer($data['id']),
            mediaType: Type::string($data['media_type'] ?? null, nullable: true),
            title: Type::string($data['title'] ?? null, nullable: true),
            name: Type::string($data['name'] ?? null, nullable: true),
            originalTitle: Type::string($data['original_title'] ?? null, nullable: true),
            originalName: Type::string($data['original_name'] ?? null, nullable: true),
            originalLanguage: Type::language($data['original_language'] ?? null, nullable: true),
            overview: Type::string($data['overview'] ?? null, nullable: true),
            adult: Type::boolean($data['adult'] ?? null, nullable: true),
            backdropPath: Type::string($data['backdrop_path'] ?? null, nullable: true),
            posterPath: Type::string($data['poster_path'] ?? null, nullable: true),
            releaseDate: empty($data['release_date']) ? null : CarbonImmutable::parse(Type::string($data['release_date'])),
            firstAirDate: empty($data['first_air_date']) ? null : CarbonImmutable::parse(Type::string($data['first_air_date'])),
            genreIds: Type::integers($data['genre_ids'] ?? []),
            originCountry: Type::countries($data['origin_country'] ?? []),
            popularity: Type::number($data['popularity'] ?? null, nullable: true),
            voteAverage: Type::number($data['vote_average'] ?? null, nullable: true),
            voteCount: Type::integer($data['vote_count'] ?? null, nullable: true),
            video: Type::boolean($data['video'] ?? null, nullable: true),
        );
    }
}
