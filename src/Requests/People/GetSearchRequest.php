<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\People;

use Astrotomic\Tmdb\Collections\PersonSummaryCollection;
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

    public function __construct(public readonly string $search, public readonly bool $includeAdult = false, public readonly ?int $page = null) {}

    public function resolveEndpoint(): string
    {
        return '/search/person';
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'query' => $this->search,
            'include_adult' => $this->includeAdult,
            'page' => $this->page,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function createDtoFromResponse(Response $response): PersonSummaryCollection
    {
        return PersonSummaryCollection::fromArray(Type::rows($response->json('results')));
    }
}
