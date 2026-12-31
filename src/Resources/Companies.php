<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Collections\CompanyCollection;
use Astrotomic\Tmdb\Data\AlternativeNameList;
use Astrotomic\Tmdb\Data\Company;
use Astrotomic\Tmdb\Data\ImageList;
use Astrotomic\Tmdb\Requests\Companies\GetAlternativeNamesRequest;
use Astrotomic\Tmdb\Requests\Companies\GetDetailsRequest;
use Astrotomic\Tmdb\Requests\Companies\GetImagesRequest;
use Astrotomic\Tmdb\Requests\Companies\GetSearchRequest;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Http\BaseResource;

class Companies extends BaseResource
{
    public function getDetails(int $id): Company
    {
        return Type::dto($this->connector->send(
            new GetDetailsRequest($id)
        )->dto(), Company::class);
    }

    public function getImages(int $id): ImageList
    {
        return Type::dto($this->connector->send(
            new GetImagesRequest($id)
        )->dto(), ImageList::class);
    }

    public function getAlternativeNames(int $id): AlternativeNameList
    {
        return Type::dto($this->connector->send(
            new GetAlternativeNamesRequest($id)
        )->dto(), AlternativeNameList::class);
    }

    public function getSearch(string $query, ?int $page = null): CompanyCollection
    {
        return Type::dto($this->connector->send(
            new GetSearchRequest($query, $page)
        )->dto(), CompanyCollection::class);
    }
}
