<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Collections;

use Astrotomic\Tmdb\Data\TranslationList;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetTranslationsRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id) {}

    public function resolveEndpoint(): string
    {
        return "/collection/{$this->id}/translations";
    }

    public function createDtoFromResponse(Response $response): TranslationList
    {
        return TranslationList::fromArray($response->json());
    }
}
