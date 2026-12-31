<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\People;

use Astrotomic\Tmdb\Data\ChangeList;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetChangesRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id, public readonly ?string $startDate = null, public readonly ?string $endDate = null, public readonly ?int $page = null) {}

    public function resolveEndpoint(): string
    {
        return "/person/{$this->id}/changes";
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'page' => $this->page,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function createDtoFromResponse(Response $response): ChangeList
    {
        return ChangeList::fromArray($response->json());
    }
}
