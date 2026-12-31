<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Collections\CompanyCollection;
use Astrotomic\Tmdb\Collections\CountryCollection;
use Astrotomic\Tmdb\Collections\CountryWatchProviderCollection;
use Astrotomic\Tmdb\Collections\GenreCollection;
use Astrotomic\Tmdb\Collections\LanguageCollection;
use Astrotomic\Tmdb\Collections\MediaListCollection;
use Astrotomic\Tmdb\Collections\MovieCollection;
use Astrotomic\Tmdb\Collections\ReviewCollection;
use Astrotomic\Tmdb\Collections\VideoCollection;
use Astrotomic\Tmdb\Enums\MovieStatus;
use Astrotomic\Tmdb\Images\Backdrop;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Language as LanguageValue;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterval;

readonly class Movie
{
    /**
     * @param  array<array-key, int>  $genreIds
     */
    final public function __construct(
        public bool $adult,
        public ?string $backdropPath,
        public ?Collection $collection,
        public ?int $budget,
        public GenreCollection $genres,
        public ?string $homepage,
        public int $id,
        public ?string $imdbId,
        public ?LanguageValue $originalLanguage,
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
        public ?VideoCollection $videos = null,
        public ?ExternalIds $externalIds = null,
        public ?AlternativeTitle $alternativeTitles = null,
        public ?CreditList $credits = null,
        public ?AccountState $accountStates = null,
        public ?ChangeList $changes = null,
        public ?ImageList $images = null,
        public ?KeywordList $keywords = null,
        public ?MediaListCollection $lists = null,
        public ?ReviewCollection $reviews = null,
        public ?TranslationList $translations = null,
        public ?CountryWatchProviderCollection $watchProviders = null,
        public ?ReleaseDateList $releaseDates = null,
        public ?MovieCollection $similar = null,
        public ?MovieCollection $recommendations = null,
        public array $genreIds = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            adult: Type::boolean($data['adult']),
            backdropPath: Type::string($data['backdrop_path'], nullable: true),
            collection: empty($data['belongs_to_collection']) ? null : Collection::fromArray(Type::arrayValue($data['belongs_to_collection'])),
            budget: Type::integer($data['budget'] ?? null, nullable: true),
            genres: GenreCollection::fromArray(Type::rows($data['genres'] ?? null)),
            homepage: Type::string($data['homepage'] ?? null, nullable: true),
            id: Type::integer($data['id']),
            imdbId: Type::string($data['imdb_id'] ?? null, nullable: true),
            originalLanguage: Type::language($data['original_language'] ?? null, nullable: true),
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
            videos: isset($data['videos']) ? VideoCollection::fromArray(Type::rows(Type::arrayValue($data['videos'])['results'] ?? null)) : null,
            externalIds: isset($data['external_ids']) ? ExternalIds::fromArray(Type::arrayValue($data['external_ids']) + ['id' => $data['id']]) : null,
            alternativeTitles: isset($data['alternative_titles']) ? AlternativeTitle::fromArray(Type::arrayValue($data['alternative_titles']) + ['id' => $data['id']]) : null,
            credits: isset($data['credits']) ? CreditList::fromArray(Type::arrayValue($data['credits']) + ['id' => $data['id']]) : null,
            accountStates: isset($data['account_states']) ? AccountState::fromArray(Type::arrayValue($data['account_states']) + ['id' => $data['id']]) : null,
            changes: isset($data['changes']) ? ChangeList::fromArray(Type::arrayValue($data['changes'])) : null,
            images: isset($data['images']) ? ImageList::fromArray(Type::arrayValue($data['images']) + ['id' => $data['id']]) : null,
            keywords: isset($data['keywords']) ? KeywordList::fromArray(Type::arrayValue($data['keywords']) + ['id' => $data['id']]) : null,
            lists: isset($data['lists']) ? MediaListCollection::fromArray(Type::rows(Type::arrayValue($data['lists'])['results'] ?? null)) : null,
            reviews: isset($data['reviews']) ? ReviewCollection::fromArray(Type::rows(Type::arrayValue($data['reviews'])['results'] ?? null)) : null,
            translations: isset($data['translations']) ? TranslationList::fromArray(Type::arrayValue($data['translations']) + ['id' => $data['id']]) : null,
            watchProviders: isset($data['watch/providers']) ? CountryWatchProviderCollection::fromArray(Type::countryRows(Type::arrayValue($data['watch/providers'])['results'] ?? null)) : null,
            releaseDates: isset($data['release_dates']) ? ReleaseDateList::fromArray(Type::arrayValue($data['release_dates']) + ['id' => $data['id']]) : null,
            similar: isset($data['similar']) ? MovieCollection::fromArray(Type::rows(Type::arrayValue($data['similar'])['results'] ?? null)) : null,
            recommendations: isset($data['recommendations']) ? MovieCollection::fromArray(Type::rows(Type::arrayValue($data['recommendations'])['results'] ?? null)) : null,
            genreIds: Type::integers($data['genre_ids'] ?? []),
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
