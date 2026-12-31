<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\People;

use Astrotomic\Tmdb\Data\Person;
use Astrotomic\Tmdb\Enums\PersonAppendToResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

/**
 * @link https://developer.themoviedb.org/reference/person-details
 */
class GetDetailsRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    /** @var list<PersonAppendToResponse> */
    public readonly array $appendToResponse;

    public function __construct(public readonly int $id, PersonAppendToResponse ...$appendToResponse)
    {
        $this->appendToResponse = array_values($appendToResponse);
    }

    public function resolveEndpoint(): string
    {
        return "/person/{$this->id}";
    }

    public function defaultQuery(): array
    {
        if ($this->appendToResponse === []) {
            return [];
        }

        return [
            'append_to_response' => implode(',', array_unique(array_map(
                static fn (PersonAppendToResponse $append): string => $append->value,
                $this->appendToResponse
            ))),
        ];
    }

    public function createDtoFromResponse(Response $response): Person
    {
        return Person::fromArray($response->json());
    }
}
