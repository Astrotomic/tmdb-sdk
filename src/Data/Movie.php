<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Collections\CompanyCollection;
use Astrotomic\Tmdb\Collections\CountryCollection;
use Astrotomic\Tmdb\Collections\GenreCollection;
use Astrotomic\Tmdb\Collections\LanguageCollection;
use Astrotomic\Tmdb\Collections\PersonCreditCollection;
use Astrotomic\Tmdb\Collections\VideoCollection;
use Astrotomic\Tmdb\Enums\MovieStatus;
use Astrotomic\Tmdb\Images\Backdrop;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Type;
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
        public ?VideoCollection $videos,
        public ?ExternalIds $externalIds,
        public ?AlternativeTitle $alternativeTitles,
        public ?array $credits,
    ) {}

    public static function fromArray(array $data): self
    {
        $credits = [];

        if (isset($data['credits'])) {
            $credits['cast'] = empty($data['credits']['cast']) ? null : PersonCreditCollection::fromArray($data['credits']['cast']);
            $credits['crew'] = empty($data['credits']['crew']) ? null : PersonCreditCollection::fromArray($data['credits']['crew']);
        }

        return new static(
            adult: Type::boolean($data['adult']),
            backdropPath: Type::string($data['backdrop_path'], nullable: true),
            collection: empty($data['belongs_to_collection']) ? null : Collection::fromArray(Type::arrayValue($data['belongs_to_collection'])),
            budget: Type::integer($data['budget'] ?? null, nullable: true),
            genres: GenreCollection::fromArray(Type::rows($data['genres'] ?? null)),
            homepage: Type::string($data['homepage'] ?? null, nullable: true),
            id: Type::integer($data['id']),
            imdbId: Type::string($data['imdb_id'] ?? null, nullable: true),
            originalLanguage: Type::string($data['original_language']),
            originalTitle: Type::string($data['original_title']),
            overview: Type::string($data['overview'], nullable: true),
            popularity: Type::number($data['popularity'] ?? null, nullable: true),
            posterPath: Type::string($data['poster_path'], nullable: true),
            productionCompanies: CompanyCollection::fromArray(Type::rows($data['production_companies'] ?? null)),
            productionCountries: CountryCollection::fromArray(Type::rows($data['production_countries'] ?? null)),
            releaseDate: empty($data['release_date']) ? null : CarbonImmutable::parse(Type::string($data['release_date'])),
            revenue: Type::integer($data['revenue'] ?? null, nullable: true),
            runtime: empty($data['runtime']) ? null : CarbonInterval::minutes($data['runtime'])->cascade(),
            spokenLanguages: LanguageCollection::fromArray(Type::rows($data['spoken_languages'] ?? null)),
            status: empty($data['status']) ? null : MovieStatus::from(Type::enumValue($data['status'])),
            tagline: Type::string($data['tagline'] ?? null, nullable: true),
            title: Type::string($data['title']),
            video: Type::boolean($data['video'] ?? null, nullable: true),
            voteAverage: Type::number($data['vote_average'] ?? null, nullable: true),
            voteCount: Type::integer($data['vote_count'] ?? null, nullable: true),
            videos: VideoCollection::fromArray($data['videos']['results'] ?? null),
            externalIds: empty($data['external_ids']) ? null : ExternalIds::fromArray($data['external_ids']),
            alternativeTitles: empty($data['alternative_titles']) ? null : AlternativeTitle::fromArray($data['alternative_titles']),
            credits: empty($credits) ? null : $credits,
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
