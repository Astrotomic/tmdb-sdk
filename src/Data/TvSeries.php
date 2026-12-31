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
use Astrotomic\Tmdb\Support\Type;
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
            adult: Type::boolean($data['adult']),
            backdropPath: Type::string($data['backdrop_path'], nullable: true),
            createdBy: PersonCreditCollection::fromArray(Type::rows($data['created_by'] ?? null)),
            episodeRuntime: array_map(fn (int $minutes) => CarbonInterval::minutes($minutes)->cascade(), Type::integers($data['episode_run_time'])),
            firstAirDate: empty($data['first_air_date']) ? null : CarbonImmutable::parse(Type::string($data['first_air_date'])),
            genres: GenreCollection::fromArray(Type::rows($data['genres'] ?? null)),
            homepage: Type::string($data['homepage'] ?? null, nullable: true),
            id: Type::integer($data['id']),
            inProduction: Type::boolean($data['in_production']),
            languages: Type::strings($data['languages']),
            lastAirDate: empty($data['last_air_date']) ? null : CarbonImmutable::parse(Type::string($data['last_air_date'])),
            lastEpisodeToAir: empty($data['last_episode_to_air']) ? null : TvEpisode::fromArray(Type::arrayValue($data['last_episode_to_air'])),
            name: Type::string($data['name']),
            nextEpisodeToAir: empty($data['next_episode_to_air']) ? null : TvEpisode::fromArray(Type::arrayValue($data['next_episode_to_air'])),
            networks: NetworkCollection::fromArray(Type::rows($data['networks'] ?? null)),
            numberOfEpisodes: Type::integer($data['number_of_episodes']),
            numberOfSeasons: Type::integer($data['number_of_seasons']),
            originCountry: Type::strings($data['origin_country']),
            originalLanguage: Type::string($data['original_language']),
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
