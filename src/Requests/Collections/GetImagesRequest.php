<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Requests\Collections;

use Astrotomic\Tmdb\Data\ImageList;
use Astrotomic\Tmdb\Values\Language;
use Astrotomic\Tmdb\Values\Locale;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Request\CreatesDtoFromResponse;

class GetImagesRequest extends Request
{
    use CreatesDtoFromResponse;

    protected Method $method = Method::GET;

    /** @var list<Language|Locale|null> */
    public readonly array $includeImageLanguage;

    public function __construct(public readonly int $id, Language|Locale|null ...$includeImageLanguage)
    {
        $this->includeImageLanguage = array_values($includeImageLanguage);
    }

    public function resolveEndpoint(): string
    {
        return "/collection/{$this->id}/images";
    }

    public function defaultQuery(): array
    {
        if ($this->includeImageLanguage === []) {
            return [];
        }

        return [
            'include_image_language' => implode(',', array_unique(array_map(
                static fn (Language|Locale|null $language): string => $language === null ? 'null' : (string) $language,
                $this->includeImageLanguage
            ))),
        ];
    }

    public function createDtoFromResponse(Response $response): ImageList
    {
        return ImageList::fromArray($response->json());
    }
}
