<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\WatchProviders;

use Astrotomic\Tmdb\Collections\WatchProviderCollection;
use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

/**
 * @link https://developer.themoviedb.org/reference/watch-providers-movie-list
 */
class GetMovieProvidersRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly ?Country $watchRegion = null) {}

    public function defaultQuery(): array
    {
        return $this->watchRegion === null ? [] : ['watch_region' => $this->watchRegion?->alpha2];
    }

    public function resolveEndpoint(): string
    {
        return '/watch/providers/movie';
    }

    public function createDtoFromResponse(Response $response): WatchProviderCollection
    {
        return WatchProviderCollection::fromArray(Type::rows($response->json('results')));
    }
}
