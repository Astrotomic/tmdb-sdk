<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\TvSeries;

use Astrotomic\Tmdb\Collections\CountryWatchProviderCollection;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetWatchProvidersRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id) {}

    public function resolveEndpoint(): string
    {
        return "/tv/{$this->id}/watch/providers";
    }

    public function createDtoFromResponse(Response $response): CountryWatchProviderCollection
    {
        return CountryWatchProviderCollection::fromArray(Type::countryRows($response->json('results')));
    }
}
