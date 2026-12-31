<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Data\ImageList;
use Astrotomic\Tmdb\Data\TranslationList;
use Astrotomic\Tmdb\Data\TvSeries as TvSeriesData;
use Astrotomic\Tmdb\Requests\TvSeries\GetDetailsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetImagesRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetTranslationsRequest;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Http\BaseResource;

class TvSeries extends BaseResource
{
    public function getDetails(int $id): TvSeriesData
    {
        return Type::dto($this->connector->send(
            new GetDetailsRequest($id)
        )->dto(), TvSeriesData::class);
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
