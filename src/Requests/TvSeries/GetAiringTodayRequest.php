<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\TvSeries;

use Astrotomic\Tmdb\Collections\TvSeriesSummaryCollection;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetAiringTodayRequest extends Request implements Paginatable
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly ?string $timezone = null, public readonly ?int $page = null) {}

    public function resolveEndpoint(): string
    {
        return '/tv/airing_today';
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'timezone' => $this->timezone,
            'page' => $this->page,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function createDtoFromResponse(Response $response): TvSeriesSummaryCollection
    {
        return TvSeriesSummaryCollection::fromArray(Type::rows($response->json('results')));
    }
}
