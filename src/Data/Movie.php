<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Collections\CompanyCollection;
use Astrotomic\Tmdb\Collections\CountryCollection;
use Astrotomic\Tmdb\Collections\GenreCollection;
use Astrotomic\Tmdb\Collections\LanguageCollection;
use Astrotomic\Tmdb\Enums\MovieStatus;
use Astrotomic\Tmdb\Images\Backdrop;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Payload;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterval;

readonly class Movie
{
    final public function __construct(
        public bool $adult,
        public ?string $backdropPath,
        public ?Collection $collection,
        public ?int $budget,
        public GenreCollection $genres,
        public ?string $homepage,
        public int $id,
        public ?string $imdbId,
        public string $originalLanguage,
        public string $originalTitle,
        public ?string $overview,
        public ?float $popularity,
        public ?string $posterPath,
        public CompanyCollection $productionCompanies,
        public CountryCollection $productionCountries,
        public ?CarbonImmutable $releaseDate,
        public ?int $revenue,
        public ?CarbonInterval $runtime,
        public LanguageCollection $spokenLanguages,
        public ?MovieStatus $status,
        public ?string $tagline,
        public string $title,
        public ?bool $video,
        public ?float $voteAverage,
        public ?int $voteCount,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            adult: Payload::boolean($data['adult']),
            backdropPath: Payload::nullableString($data['backdrop_path']),
            collection: empty($data['belongs_to_collection']) ? null : Collection::fromArray(Payload::arrayValue($data['belongs_to_collection'])),
            budget: Payload::nullableInteger($data['budget'] ?? null),
            genres: GenreCollection::fromArray(Payload::rows($data['genres'] ?? null)),
            homepage: Payload::nullableString($data['homepage'] ?? null),
            id: Payload::integer($data['id']),
            imdbId: Payload::nullableString($data['imdb_id'] ?? null),
            originalLanguage: Payload::string($data['original_language']),
            originalTitle: Payload::string($data['original_title']),
            overview: Payload::nullableString($data['overview']),
            popularity: Payload::nullableNumber($data['popularity'] ?? null),
            posterPath: Payload::nullableString($data['poster_path']),
            productionCompanies: CompanyCollection::fromArray(Payload::rows($data['production_companies'] ?? null)),
            productionCountries: CountryCollection::fromArray(Payload::rows($data['production_countries'] ?? null)),
            releaseDate: empty($data['release_date']) ? null : CarbonImmutable::parse(Payload::string($data['release_date'])),
            revenue: Payload::nullableInteger($data['revenue'] ?? null),
            runtime: empty($data['runtime']) ? null : CarbonInterval::minutes($data['runtime'])->cascade(),
            spokenLanguages: LanguageCollection::fromArray(Payload::rows($data['spoken_languages'] ?? null)),
            status: empty($data['status']) ? null : MovieStatus::from(Payload::enumValue($data['status'])),
            tagline: Payload::nullableString($data['tagline'] ?? null),
            title: Payload::string($data['title']),
            video: Payload::nullableBoolean($data['video'] ?? null),
            voteAverage: Payload::nullableNumber($data['vote_average'] ?? null),
            voteCount: Payload::nullableInteger($data['vote_count'] ?? null),
        );
    }

    public function poster(): Poster
    {
        return new Poster(
            $this->posterPath,
            $this->title
        );
    }

    public function backdrop(): Backdrop
    {
        return new Backdrop(
            $this->backdropPath,
            $this->title
        );
    }
}
