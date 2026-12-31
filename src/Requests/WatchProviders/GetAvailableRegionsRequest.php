<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\WatchProviders;

use Astrotomic\Tmdb\Collections\RegionCollection;
use Astrotomic\Tmdb\Support\Payload;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

/**
 * @link https://developer.themoviedb.org/reference/watch-providers-available-regions
 */
class GetAvailableRegionsRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/watch/providers/regions';
    }

    public function createDtoFromResponse(Response $response): RegionCollection
    {
        return RegionCollection::fromArray(Payload::rows($response->json('results')));
    }
}
