<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Collections\CompanyCollection;
use Astrotomic\Tmdb\Collections\CountryCollection;
use Astrotomic\Tmdb\Collections\CountryWatchProviderCollection;
use Astrotomic\Tmdb\Collections\GenreCollection;
use Astrotomic\Tmdb\Collections\LanguageCollection;
use Astrotomic\Tmdb\Collections\MediaListCollection;
use Astrotomic\Tmdb\Collections\NetworkCollection;
use Astrotomic\Tmdb\Collections\PersonCreditCollection;
use Astrotomic\Tmdb\Collections\ReviewCollection;
use Astrotomic\Tmdb\Collections\TvSeasonCollection;
use Astrotomic\Tmdb\Collections\TvSeriesSummaryCollection;
use Astrotomic\Tmdb\Collections\VideoCollection;
use Astrotomic\Tmdb\Enums\TvSeriesStatus;
use Astrotomic\Tmdb\Enums\TvSeriesType;
use Astrotomic\Tmdb\Images\Backdrop;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country as CountryValue;
use Astrotomic\Tmdb\Values\Language as LanguageValue;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterval;

readonly class TvSeries
{
    /**
     * @param  array<array-key, CarbonInterval>  $episodeRuntime
     * @param  array<array-key, CountryValue>  $originCountry
     * @param  array<array-key, LanguageValue>  $languages
     */
    final public function __construct(
        public bool $adult,
        public ?string $backdropPath,
        public PersonCreditCollection $createdBy,
        public array $episodeRuntime,
        public ?CarbonImmutable $firstAirDate,
        public GenreCollection $genres,
        public ?string $homepage,
        public int $id,
        public bool $inProduction,
        public array $languages,
        public ?CarbonImmutable $lastAirDate,
        public ?TvEpisode $lastEpisodeToAir,
        public string $name,
        public ?TvEpisode $nextEpisodeToAir,
        public NetworkCollection $networks,
        public int $numberOfEpisodes,
        public int $numberOfSeasons,
        public array $originCountry,
        public ?LanguageValue $originalLanguage,
        public string $originalName,
        public ?string $overview,
        public float $popularity,
        public ?string $posterPath,
        public CompanyCollection $productionCompanies,
        public CountryCollection $productionCountries,
        public TvSeasonCollection $seasons,
        public LanguageCollection $spokenLanguages,
        public ?TvSeriesStatus $status,
        public ?string $tagline,
        public ?TvSeriesType $type,
        public float $voteAverage,
        public int $voteCount,
        public ?AccountState $accountStates = null,
        public ?AlternativeTitle $alternativeTitles = null,
        public ?ChangeList $changes = null,
        public ?CreditList $credits = null,
        public ?ExternalIds $externalIds = null,
        public ?ImageList $images = null,
        public ?KeywordList $keywords = null,
        public ?MediaListCollection $lists = null,
        public ?ReviewCollection $reviews = null,
        public ?TranslationList $translations = null,
        public ?VideoCollection $videos = null,
        public ?CountryWatchProviderCollection $watchProviders = null,
        public ?AggregateCreditList $aggregateCredits = null,
        public ?ContentRatingList $contentRatings = null,
        public ?EpisodeGroupList $episodeGroups = null,
        public ?ScreenedEpisodeList $screenedTheatrically = null,
        public ?TvSeriesSummaryCollection $similar = null,
        public ?TvSeriesSummaryCollection $recommendations = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            adult: Type::boolean($data['adult']),
            backdropPath: Type::string($data['backdrop_path'], nullable: true),
            createdBy: PersonCreditCollection::fromArray(Type::rows($data['created_by'] ?? null)),
            episodeRuntime: array_map(fn (int $minutes) => CarbonInterval::minutes($minutes)->cascade(), Type::integers($data['episode_run_time'])),
            firstAirDate: empty($data['first_air_date']) ? null : CarbonImmutable::parse(Type::string($data['first_air_date'])),
            genres: GenreCollection::fromArray(Type::rows($data['genres'] ?? null)),
            homepage: Type::string($data['homepage'] ?? null, nullable: true),
            id: Type::integer($data['id']),
            inProduction: Type::boolean($data['in_production']),
            languages: Type::languages($data['languages']),
            lastAirDate: empty($data['last_air_date']) ? null : CarbonImmutable::parse(Type::string($data['last_air_date'])),
            lastEpisodeToAir: empty($data['last_episode_to_air']) ? null : TvEpisode::fromArray(Type::arrayValue($data['last_episode_to_air'])),
            name: Type::string($data['name']),
            nextEpisodeToAir: empty($data['next_episode_to_air']) ? null : TvEpisode::fromArray(Type::arrayValue($data['next_episode_to_air'])),
            networks: NetworkCollection::fromArray(Type::rows($data['networks'] ?? null)),
            numberOfEpisodes: Type::integer($data['number_of_episodes']),
            numberOfSeasons: Type::integer($data['number_of_seasons']),
            originCountry: Type::countries($data['origin_country']),
            originalLanguage: Type::language($data['original_language'] ?? null, nullable: true),
            originalName: Type::string($data['original_name']),
            overview: Type::string($data['overview'], nullable: true),
            popularity: Type::number($data['popularity']),
            posterPath: Type::string($data['poster_path'], nullable: true),
            productionCompanies: CompanyCollection::fromArray(Type::rows($data['production_companies'] ?? null)),
            productionCountries: CountryCollection::fromArray(Type::rows($data['production_countries'] ?? null)),
            seasons: TvSeasonCollection::fromArray(Type::rows($data['seasons'] ?? null)),
            spokenLanguages: LanguageCollection::fromArray(Type::rows($data['spoken_languages'] ?? null)),
            status: empty($data['status']) ? null : TvSeriesStatus::from(Type::enumValue($data['status'])),
            tagline: Type::string($data['tagline'] ?? null, nullable: true),
            type: empty($data['type']) ? null : TvSeriesType::from(Type::enumValue($data['type'])),
            voteAverage: Type::number($data['vote_average']),
            voteCount: Type::integer($data['vote_count']),
            accountStates: isset($data['account_states']) ? AccountState::fromArray(Type::arrayValue($data['account_states']) + ['id' => $data['id']]) : null,
            alternativeTitles: isset($data['alternative_titles']) ? AlternativeTitle::fromArray(Type::arrayValue($data['alternative_titles']) + ['id' => $data['id']]) : null,
            changes: isset($data['changes']) ? ChangeList::fromArray(Type::arrayValue($data['changes'])) : null,
            credits: isset($data['credits']) ? CreditList::fromArray(Type::arrayValue($data['credits']) + ['id' => $data['id']]) : null,
            externalIds: isset($data['external_ids']) ? ExternalIds::fromArray(Type::arrayValue($data['external_ids']) + ['id' => $data['id']]) : null,
            images: isset($data['images']) ? ImageList::fromArray(Type::arrayValue($data['images']) + ['id' => $data['id']]) : null,
            keywords: isset($data['keywords']) ? KeywordList::fromArray(Type::arrayValue($data['keywords']) + ['id' => $data['id']]) : null,
            lists: isset($data['lists']) ? MediaListCollection::fromArray(Type::rows(Type::arrayValue($data['lists'])['results'] ?? null)) : null,
            reviews: isset($data['reviews']) ? ReviewCollection::fromArray(Type::rows(Type::arrayValue($data['reviews'])['results'] ?? null)) : null,
            translations: isset($data['translations']) ? TranslationList::fromArray(Type::arrayValue($data['translations']) + ['id' => $data['id']]) : null,
            videos: isset($data['videos']) ? VideoCollection::fromArray(Type::rows(Type::arrayValue($data['videos'])['results'] ?? null)) : null,
            watchProviders: isset($data['watch/providers']) ? CountryWatchProviderCollection::fromArray(Type::countryRows(Type::arrayValue($data['watch/providers'])['results'] ?? null)) : null,
            aggregateCredits: isset($data['aggregate_credits']) ? AggregateCreditList::fromArray(Type::arrayValue($data['aggregate_credits']) + ['id' => $data['id']]) : null,
            contentRatings: isset($data['content_ratings']) ? ContentRatingList::fromArray(Type::arrayValue($data['content_ratings']) + ['id' => $data['id']]) : null,
            episodeGroups: isset($data['episode_groups']) ? EpisodeGroupList::fromArray(Type::arrayValue($data['episode_groups']) + ['id' => $data['id']]) : null,
            screenedTheatrically: isset($data['screened_theatrically']) ? ScreenedEpisodeList::fromArray(Type::arrayValue($data['screened_theatrically']) + ['id' => $data['id']]) : null,
            similar: isset($data['similar']) ? TvSeriesSummaryCollection::fromArray(Type::rows(Type::arrayValue($data['similar'])['results'] ?? null)) : null,
            recommendations: isset($data['recommendations']) ? TvSeriesSummaryCollection::fromArray(Type::rows(Type::arrayValue($data['recommendations'])['results'] ?? null)) : null,
        );
    }

    public function poster(): Poster
    {
        return new Poster(
            $this->posterPath,
            $this->name
        );
    }

    public function backdrop(): Backdrop
    {
        return new Backdrop(
            $this->backdropPath,
            $this->name
        );
    }
}
