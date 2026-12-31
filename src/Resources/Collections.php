<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Collections\CollectionCollection;
use Astrotomic\Tmdb\Data\Collection;
use Astrotomic\Tmdb\Requests\Collections\GetDetailsRequest;
use Astrotomic\Tmdb\Requests\Collections\GetSearchRequest;
use Astrotomic\Tmdb\Support\Payload;
use Saloon\Http\BaseResource;

class Collections extends BaseResource
{
    public function getDetails(int $id): Collection
    {
        return Payload::dto($this->connector->send(
            new GetDetailsRequest($id)
        )->dto(), Collection::class);
    }

    public function getSearch(string $query, bool $includeAdult = false): CollectionCollection
    {
        return Payload::dto($this->connector->send(
            new GetSearchRequest($query, $includeAdult)
        )->dto(), CollectionCollection::class);
    }
}
