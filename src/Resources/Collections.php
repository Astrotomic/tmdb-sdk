<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Collections\CollectionCollection;
use Astrotomic\Tmdb\Data\Collection;
use Astrotomic\Tmdb\Data\ImageList;
use Astrotomic\Tmdb\Data\TranslationList;
use Astrotomic\Tmdb\Requests\Collections\GetDetailsRequest;
use Astrotomic\Tmdb\Requests\Collections\GetImagesRequest;
use Astrotomic\Tmdb\Requests\Collections\GetSearchRequest;
use Astrotomic\Tmdb\Requests\Collections\GetTranslationsRequest;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Http\BaseResource;

class Collections extends BaseResource
{
    public function getDetails(int $id): Collection
    {
        return Type::dto($this->connector->send(
            new GetDetailsRequest($id)
        )->dto(), Collection::class);
    }

    public function getSearch(string $query, bool $includeAdult = false, ?int $page = null): CollectionCollection
    {
        return Type::dto($this->connector->send(
            new GetSearchRequest($query, $includeAdult, $page)
        )->dto(), CollectionCollection::class);
    }

    public function getImages(int $id, ?string $includeImageLanguage = null): ImageList
    {
        return Type::dto($this->connector->send(
            new GetImagesRequest($id, $includeImageLanguage)
        )->dto(), ImageList::class);
    }

    public function getTranslations(int $id): TranslationList
    {
        return Type::dto($this->connector->send(
            new GetTranslationsRequest($id)
        )->dto(), TranslationList::class);
    }
}
