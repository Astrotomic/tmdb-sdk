<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Data\ImageList;
use Astrotomic\Tmdb\Data\Person;
use Astrotomic\Tmdb\Data\TranslationList;
use Astrotomic\Tmdb\Requests\People\GetDetailsRequest;
use Astrotomic\Tmdb\Requests\People\GetImagesRequest;
use Astrotomic\Tmdb\Requests\People\GetTranslationsRequest;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Http\BaseResource;

class People extends BaseResource
{
    public function getDetails(int $id): Person
    {
        return Type::dto($this->connector->send(
            new GetDetailsRequest($id)
        )->dto(), Person::class);
    }
    public function getImages(int $id): ImageList
    {
        return Type::dto($this->connector->send(
            new GetImagesRequest($id)
        )->dto(), ImageList::class);
    }

    public function getTranslations(int $id): TranslationList
    {
        return Type::dto($this->connector->send(
            new GetTranslationsRequest($id)
        )->dto(), TranslationList::class);
    }
}
