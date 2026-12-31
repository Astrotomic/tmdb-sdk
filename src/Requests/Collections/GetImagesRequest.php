<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Collections;

use Astrotomic\Tmdb\Data\ImageList;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetImagesRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id, public readonly ?string $includeImageLanguage = null) {}

    public function resolveEndpoint(): string
    {
        return "/collection/{$this->id}/images";
    }

    public function defaultQuery(): array
    {
        return $this->includeImageLanguage === null ? [] : ['include_image_language' => $this->includeImageLanguage];
    }

    public function createDtoFromResponse(Response $response): ImageList
    {
        return ImageList::fromArray($response->json());
    }
}
