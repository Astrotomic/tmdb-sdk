<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\TvSeries;

use Astrotomic\Tmdb\Data\ScreenedEpisodeList;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetScreenedTheatricallyRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    public function __construct(public readonly int $id) {}

    public function resolveEndpoint(): string
    {
        return "/tv/{$this->id}/screened_theatrically";
    }

    public function createDtoFromResponse(Response $response): ScreenedEpisodeList
    {
        return ScreenedEpisodeList::fromArray($response->json());
    }
}
