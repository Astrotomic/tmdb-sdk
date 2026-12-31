<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Companies;

use Astrotomic\Tmdb\Collections\CompanyCollection;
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

    public function __construct(public readonly string $search, public readonly ?int $page = null) {}

    public function resolveEndpoint(): string
    {
        return '/search/company';
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'query' => $this->search,
            'page' => $this->page,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function createDtoFromResponse(Response $response): CompanyCollection
    {
        return CompanyCollection::fromArray(Type::rows($response->json('results')));
    }
}
