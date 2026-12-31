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

class GetSearchRequest extends Request implements Paginatable
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly string $search, public readonly bool $includeAdult = false, public readonly ?int $firstAirDateYear = null, public readonly ?int $year = null, public readonly ?int $page = null) {}

    public function resolveEndpoint(): string
    {
        return '/search/tv';
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'query' => $this->search,
            'include_adult' => $this->includeAdult,
            'first_air_date_year' => $this->firstAirDateYear,
            'year' => $this->year,
            'page' => $this->page,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function createDtoFromResponse(Response $response): TvSeriesSummaryCollection
    {
        return TvSeriesSummaryCollection::fromArray(Type::rows($response->json('results')));
    }
}
