<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Movies;

use Astrotomic\Tmdb\Data\ApiStatus;
use InvalidArgumentException;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class AddRatingRequest extends Request implements HasBody
{
    use CreatesDtoFromResponse;
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(public readonly int $id, public readonly float $value, public readonly ?string $sessionId = null, public readonly ?string $guestSessionId = null)
    {
        if (! is_finite($value) || $value < 0.5 || $value > 10 || floor($value * 2) !== $value * 2) {
            throw new InvalidArgumentException('Rating must be between 0.5 and 10 in half-point increments.');
        }
    }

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

    protected function defaultBody(): array
    {
        return ['value' => $this->value];
    }

    public function createDtoFromResponse(Response $response): ApiStatus
    {
        return ApiStatus::fromArray($response->json());
    }
}
