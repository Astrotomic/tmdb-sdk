<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\TvSeries;

use Astrotomic\Tmdb\Data\TvSeries;
use Astrotomic\Tmdb\Enums\TvSeriesAppendToResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

/**
 * @link https://developer.themoviedb.org/reference/tv-series-details
 */
class GetDetailsRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    /** @var list<TvSeriesAppendToResponse> */
    public readonly array $appendToResponse;

    public function __construct(public readonly int $id, TvSeriesAppendToResponse ...$appendToResponse)
    {
        $this->appendToResponse = array_values($appendToResponse);
    }

    public function resolveEndpoint(): string
    {
        return "/tv/{$this->id}";
    }

    public function defaultQuery(): array
    {
        if ($this->appendToResponse === []) {
            return [];
        }

        return [
            'append_to_response' => implode(',', array_unique(array_map(
                static fn (TvSeriesAppendToResponse $append): string => $append->value,
                $this->appendToResponse
            ))),
        ];
    }

    public function createDtoFromResponse(Response $response): TvSeries
    {
        return TvSeries::fromArray($response->json());
    }
}
