<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Data\Credit;
use Astrotomic\Tmdb\Requests\Credits\GetDetailsRequest;
use Astrotomic\Tmdb\Support\Payload;
use Saloon\Http\BaseResource;

class Credits extends BaseResource
{
    public function getDetails(string $id): Credit
    {
        return Payload::dto($this->connector->send(
            new GetDetailsRequest($id)
        )->dto(), Credit::class);
    }
}
