<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Data\Person;
use Astrotomic\Tmdb\Requests\People\GetDetailsRequest;
use Astrotomic\Tmdb\Support\Payload;
use Saloon\Http\BaseResource;

class People extends BaseResource
{
    public function getDetails(int $id): Person
    {
        return Payload::dto($this->connector->send(
            new GetDetailsRequest($id)
        )->dto(), Person::class);
    }
}
