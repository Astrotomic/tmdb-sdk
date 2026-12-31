<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Companies;

use Astrotomic\Tmdb\Data\AlternativeNameList;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetAlternativeNamesRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id) {}

    public function resolveEndpoint(): string
    {
        return "/company/{$this->id}/alternative_names";
    }

    public function createDtoFromResponse(Response $response): AlternativeNameList
    {
        return AlternativeNameList::fromArray($response->json());
    }
}
