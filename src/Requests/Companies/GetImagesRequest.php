<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Companies;

use Astrotomic\Tmdb\Data\ImageList;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetImagesRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id) {}

    public function resolveEndpoint(): string
    {
        return "/company/{$this->id}/images";
    }

    public function createDtoFromResponse(Response $response): ImageList
    {
        return ImageList::fromArray($response->json());
    }
}
