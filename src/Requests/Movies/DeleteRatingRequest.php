<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Movies;

use Astrotomic\Tmdb\Data\ApiStatus;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class DeleteRatingRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::DELETE;

    public function __construct(public readonly int $id, public readonly ?string $sessionId = null, public readonly ?string $guestSessionId = null) {}

    public function resolveEndpoint(): string
    {
        return "/movie/{$this->id}/rating";
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'session_id' => $this->sessionId,
            'guest_session_id' => $this->guestSessionId,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function createDtoFromResponse(Response $response): ApiStatus
    {
        return ApiStatus::fromArray($response->json());
    }
}
