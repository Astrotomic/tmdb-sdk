<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Movies;

use Astrotomic\Tmdb\Data\Movie;
use Astrotomic\Tmdb\Enums\MovieAppendToResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

/**
 * @link https://developer.themoviedb.org/reference/movie-details
 */
class GetDetailsRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    /** @var list<MovieAppendToResponse> */
    public readonly array $appendToResponse;

    public function __construct(public readonly int $id, MovieAppendToResponse ...$appendToResponse)
    {
        $this->appendToResponse = array_values($appendToResponse);
    }

    public function resolveEndpoint(): string
    {
        return "/movie/{$this->id}";
    }

    public function defaultQuery(): array
    {
        if ($this->appendToResponse === []) {
            return [];
        }

        return [
            'append_to_response' => implode(',', array_unique(array_map(
                static fn (MovieAppendToResponse $append): string => $append->value,
                $this->appendToResponse
            ))),
        ];
    }

    public function createDtoFromResponse(Response $response): Movie
    {
        return Movie::fromArray($response->json());
    }
}
