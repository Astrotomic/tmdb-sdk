<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\TvSeries;

use Astrotomic\Tmdb\Data\AggregateCreditList;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetAggregateCreditsRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id) {}

    public function resolveEndpoint(): string
    {
        return "/tv/{$this->id}/aggregate_credits";
    }

    public function createDtoFromResponse(Response $response): AggregateCreditList
    {
        return AggregateCreditList::fromArray($response->json());
    }
}
