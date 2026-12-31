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

class GetRecommendationsRequest extends Request implements Paginatable
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id, public readonly ?int $page = null) {}

    public function resolveEndpoint(): string
    {
        return "/tv/{$this->id}/recommendations";
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'page' => $this->page,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function createDtoFromResponse(Response $response): TvSeriesSummaryCollection
    {
        return TvSeriesSummaryCollection::fromArray(Type::rows($response->json('results')));
    }
}
