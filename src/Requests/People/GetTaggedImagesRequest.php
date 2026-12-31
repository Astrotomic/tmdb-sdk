<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\People;

use Astrotomic\Tmdb\Collections\TaggedImageCollection;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\Paginatable;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetTaggedImagesRequest extends Request implements Paginatable
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id, public readonly ?int $page = null) {}

    public function resolveEndpoint(): string
    {
        return "/person/{$this->id}/tagged_images";
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'page' => $this->page,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function createDtoFromResponse(Response $response): TaggedImageCollection
    {
        return TaggedImageCollection::fromArray(Type::rows($response->json('results')));
    }
}
