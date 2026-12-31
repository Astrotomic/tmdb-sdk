<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Data\Company;
use Astrotomic\Tmdb\Requests\Companies\GetDetailsRequest;
use Astrotomic\Tmdb\Support\Payload;
use Saloon\Http\BaseResource;

class Companies extends BaseResource
{
    public function getDetails(int $id): Company
    {
        return Payload::dto($this->connector->send(
            new GetDetailsRequest($id)
        )->dto(), Company::class);
    }
}
