<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Movies;

use Astrotomic\Tmdb\Data\AlternativeTitle;
use Astrotomic\Tmdb\Values\Country;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetAlternativeTitlesRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id, public readonly ?Country $country = null) {}

    public function resolveEndpoint(): string
    {
        return "/movie/{$this->id}/alternative_titles";
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'country' => $this->country?->alpha2,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function createDtoFromResponse(Response $response): AlternativeTitle
    {
        return AlternativeTitle::fromArray($response->json());
    }
}
