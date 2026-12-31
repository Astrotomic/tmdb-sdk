<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Paginators;

use Illuminate\Support\Collection;
use Saloon\Http\Request;
use Saloon\Http\Response;
use UnexpectedValueException;

class PagedPaginator extends \Saloon\PaginationPlugin\PagedPaginator
{
    protected function isLastPage(Response $response): bool
    {
        return $response->json('page') === $response->json('total_pages');
    }

    protected function getPageItems(Response $response, Request $request): array
    {
        $dto = $response->dto();
        if (! $dto instanceof Collection) {
            throw new UnexpectedValueException('Expected a collection DTO for pagination');
        }

        return $dto->all();
    }
}
