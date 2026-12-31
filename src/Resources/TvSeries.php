<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Data\TvSeries as TvSeriesData;
use Astrotomic\Tmdb\Requests\TvSeries\GetDetailsRequest;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Http\BaseResource;

class TvSeries extends BaseResource
{
    public function getDetails(int $id): TvSeriesData
    {
        return Type::dto($this->connector->send(
            new GetDetailsRequest($id)
        )->dto(), TvSeriesData::class);
    }
}
