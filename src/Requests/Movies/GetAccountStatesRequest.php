<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Movies;

use Astrotomic\Tmdb\Data\AccountState;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetAccountStatesRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id, public readonly ?string $sessionId = null, public readonly ?string $guestSessionId = null) {}

    public function resolveEndpoint(): string
    {
        return "/movie/{$this->id}/account_states";
    }

    public function defaultQuery(): array
    {
        return array_filter([
            'session_id' => $this->sessionId,
            'guest_session_id' => $this->guestSessionId,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function createDtoFromResponse(Response $response): AccountState
    {
        return AccountState::fromArray($response->json());
    }
}
