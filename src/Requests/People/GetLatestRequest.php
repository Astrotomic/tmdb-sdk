<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\People;

use Astrotomic\Tmdb\Data\Person;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetLatestRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/person/latest';
    }

    public function createDtoFromResponse(Response $response): Person
    {
        return Person::fromArray($response->json());
    }
}
