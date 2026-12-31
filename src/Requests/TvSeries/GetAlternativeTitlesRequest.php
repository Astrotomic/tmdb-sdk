<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\TvSeries;

use Astrotomic\Tmdb\Data\AlternativeTitle;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetAlternativeTitlesRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id) {}

    public function resolveEndpoint(): string
    {
        return "/tv/{$this->id}/alternative_titles";
    }

    public function createDtoFromResponse(Response $response): AlternativeTitle
    {
        return AlternativeTitle::fromArray($response->json());
    }
}
