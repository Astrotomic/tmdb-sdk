<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Data;

use Astrotomic\Tmdb\Collections\CompanyCollection;
use Astrotomic\Tmdb\Collections\CountryCollection;
use Astrotomic\Tmdb\Collections\GenreCollection;
use Astrotomic\Tmdb\Collections\LanguageCollection;
use Astrotomic\Tmdb\Collections\NetworkCollection;
use Astrotomic\Tmdb\Collections\PersonCreditCollection;
use Astrotomic\Tmdb\Collections\TvSeasonCollection;
use Astrotomic\Tmdb\Enums\TvSeriesStatus;
use Astrotomic\Tmdb\Enums\TvSeriesType;
use Astrotomic\Tmdb\Images\Backdrop;
use Astrotomic\Tmdb\Images\Poster;
use Astrotomic\Tmdb\Support\Payload;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterval;

readonly class TvSeries
{
    /**
     * @param  array<array-key, CarbonInterval>  $episodeRuntime
     * @param  array<array-key, string>  $originCountry
     * @param  array<array-key, string>  $languages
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
        public string $originalLanguage,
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
    ) {}

    public static function fromArray(array $data): self
    {
        return new static(
            adult: Payload::boolean($data['adult']),
            backdropPath: Payload::nullableString($data['backdrop_path']),
            createdBy: PersonCreditCollection::fromArray(Payload::rows($data['created_by'] ?? null)),
            episodeRuntime: array_map(fn (int $minutes) => CarbonInterval::minutes($minutes)->cascade(), Payload::integers($data['episode_run_time'])),
            firstAirDate: empty($data['first_air_date']) ? null : CarbonImmutable::parse(Payload::string($data['first_air_date'])),
            genres: GenreCollection::fromArray(Payload::rows($data['genres'] ?? null)),
            homepage: Payload::nullableString($data['homepage'] ?? null),
            id: Payload::integer($data['id']),
            inProduction: Payload::boolean($data['in_production']),
            languages: Payload::strings($data['languages']),
            lastAirDate: empty($data['last_air_date']) ? null : CarbonImmutable::parse(Payload::string($data['last_air_date'])),
            lastEpisodeToAir: empty($data['last_episode_to_air']) ? null : TvEpisode::fromArray(Payload::arrayValue($data['last_episode_to_air'])),
            name: Payload::string($data['name']),
            nextEpisodeToAir: empty($data['next_episode_to_air']) ? null : TvEpisode::fromArray(Payload::arrayValue($data['next_episode_to_air'])),
            networks: NetworkCollection::fromArray(Payload::rows($data['networks'] ?? null)),
            numberOfEpisodes: Payload::integer($data['number_of_episodes']),
            numberOfSeasons: Payload::integer($data['number_of_seasons']),
            originCountry: Payload::strings($data['origin_country']),
            originalLanguage: Payload::string($data['original_language']),
            originalName: Payload::string($data['original_name']),
            overview: Payload::nullableString($data['overview']),
            popularity: Payload::number($data['popularity']),
            posterPath: Payload::nullableString($data['poster_path']),
            productionCompanies: CompanyCollection::fromArray(Payload::rows($data['production_companies'] ?? null)),
            productionCountries: CountryCollection::fromArray(Payload::rows($data['production_countries'] ?? null)),
            seasons: TvSeasonCollection::fromArray(Payload::rows($data['seasons'] ?? null)),
            spokenLanguages: LanguageCollection::fromArray(Payload::rows($data['spoken_languages'] ?? null)),
            status: empty($data['status']) ? null : TvSeriesStatus::from(Payload::enumValue($data['status'])),
            tagline: Payload::nullableString($data['tagline'] ?? null),
            type: empty($data['type']) ? null : TvSeriesType::from(Payload::enumValue($data['type'])),
            voteAverage: Payload::number($data['vote_average']),
            voteCount: Payload::integer($data['vote_count']),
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
