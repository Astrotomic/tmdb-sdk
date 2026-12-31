<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Collections\CountryWatchProviderCollection;
use Astrotomic\Tmdb\Collections\MovieCollection;
use Astrotomic\Tmdb\Data\CreditList;
use Astrotomic\Tmdb\Data\Movie;
use Astrotomic\Tmdb\Enums\MovieAppendToResponse;
use Astrotomic\Tmdb\Requests\Movies\GetCreditsRequest;
use Astrotomic\Tmdb\Requests\Movies\GetDetailsRequest;
use Astrotomic\Tmdb\Requests\Movies\GetNowPlayingRequest;
use Astrotomic\Tmdb\Requests\Movies\GetPopularRequest;
use Astrotomic\Tmdb\Requests\Movies\GetRecommendationsRequest;
use Astrotomic\Tmdb\Requests\Movies\GetSearchRequest;
use Astrotomic\Tmdb\Requests\Movies\GetSimilarRequest;
use Astrotomic\Tmdb\Requests\Movies\GetTopRatedRequest;
use Astrotomic\Tmdb\Requests\Movies\GetUpcomingRequest;
use Astrotomic\Tmdb\Requests\Movies\GetWatchProvidersRequest;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Http\BaseResource;

class Movies extends BaseResource
{
    public function getDetails(int $id, MovieAppendToResponse ...$appendToResponse): Movie
    {
        return Type::dto($this->connector->send(
            new GetDetailsRequest($id, ...$appendToResponse)
        )->dto(), Movie::class);
    }

    public function getSimilar(int $id): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetSimilarRequest($id)
        )->dto(), MovieCollection::class);
    }

    public function getRecommendations(int $id): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetRecommendationsRequest($id)
        )->dto(), MovieCollection::class);
    }

    public function getNowPlaying(): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetNowPlayingRequest
        )->dto(), MovieCollection::class);
    }

    public function getPopular(): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetPopularRequest
        )->dto(), MovieCollection::class);
    }

    public function getTopRated(): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetTopRatedRequest
        )->dto(), MovieCollection::class);
    }

    public function getUpcoming(): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetUpcomingRequest
        )->dto(), MovieCollection::class);
    }

    public function getSearch(string $query, ?int $year = null): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetSearchRequest($query, $year)
        )->dto(), MovieCollection::class);
    }

    public function getCredits(int $id): CreditList
    {
        return Type::dto($this->connector->send(
            new GetCreditsRequest($id)
        )->dto(), CreditList::class);
    }

    public function getWatchProviders(int $id): CountryWatchProviderCollection
    {
        return Type::dto($this->connector->send(
            new GetWatchProvidersRequest($id)
        )->dto(), CountryWatchProviderCollection::class);
    }
}
