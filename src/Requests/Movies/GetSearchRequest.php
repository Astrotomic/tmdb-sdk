<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Movies;

use Astrotomic\Tmdb\Collections\MovieCollection;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;
use Saloon\Traits\Request\CreatesDtoFromResponse;

/**
 * @link https://developer.themoviedb.org/reference/search-movie
 */
class GetSearchRequest extends Request implements Paginatable
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(
        public string $search,
        public ?int $year = null,
        public ?bool $includeAdult = null,
        public ?int $primaryReleaseYear = null,
        public ?int $page = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/search/movie';
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'query' => $this->search,
            'year' => $this->year,
            'include_adult' => $this->includeAdult,
            'primary_release_year' => $this->primaryReleaseYear,
            'page' => $this->page,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function createDtoFromResponse(Response $response): MovieCollection
    {
        return MovieCollection::fromArray(Type::rows($response->json('results')));
    }
}
