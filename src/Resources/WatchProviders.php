<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Collections\RegionCollection;
use Astrotomic\Tmdb\Collections\WatchProviderCollection;
use Astrotomic\Tmdb\Requests\WatchProviders\GetAvailableRegionsRequest;
use Astrotomic\Tmdb\Requests\WatchProviders\GetMovieProvidersRequest;
use Astrotomic\Tmdb\Requests\WatchProviders\GetTvProvidersRequest;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Http\BaseResource;

class WatchProviders extends BaseResource
{
    public function getAvailableRegions(): RegionCollection
    {
        return Type::dto($this->connector->send(
            new GetAvailableRegionsRequest
        )->dto(), RegionCollection::class);
    }

    public function getMovieProviders(): WatchProviderCollection
    {
        return Type::dto($this->connector->send(
            new GetMovieProvidersRequest
        )->dto(), WatchProviderCollection::class);
    }

    public function getTvProviders(): WatchProviderCollection
    {
        return Type::dto($this->connector->send(
            new GetTvProvidersRequest
        )->dto(), WatchProviderCollection::class);
    }
}
