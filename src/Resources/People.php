<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Collections\PersonSummaryCollection;
use Astrotomic\Tmdb\Collections\TaggedImageCollection;
use Astrotomic\Tmdb\Data\ChangeList;
use Astrotomic\Tmdb\Data\ExternalIds;
use Astrotomic\Tmdb\Data\ImageList;
use Astrotomic\Tmdb\Data\Person;
use Astrotomic\Tmdb\Data\PersonFilmography;
use Astrotomic\Tmdb\Data\TranslationList;
use Astrotomic\Tmdb\Enums\PersonAppendToResponse;
use Astrotomic\Tmdb\Requests\People\GetChangesRequest;
use Astrotomic\Tmdb\Requests\People\GetCombinedCreditsRequest;
use Astrotomic\Tmdb\Requests\People\GetDetailsRequest;
use Astrotomic\Tmdb\Requests\People\GetExternalIdsRequest;
use Astrotomic\Tmdb\Requests\People\GetImagesRequest;
use Astrotomic\Tmdb\Requests\People\GetLatestRequest;
use Astrotomic\Tmdb\Requests\People\GetMovieCreditsRequest;
use Astrotomic\Tmdb\Requests\People\GetPopularRequest;
use Astrotomic\Tmdb\Requests\People\GetSearchRequest;
use Astrotomic\Tmdb\Requests\People\GetTaggedImagesRequest;
use Astrotomic\Tmdb\Requests\People\GetTranslationsRequest;
use Astrotomic\Tmdb\Requests\People\GetTvCreditsRequest;
use Astrotomic\Tmdb\Support\Type;
use Saloon\Http\BaseResource;

class People extends BaseResource
{
    public function getDetails(int $id, PersonAppendToResponse ...$appendToResponse): Person
    {
        return Type::dto($this->connector->send(
            new GetDetailsRequest($id, ...$appendToResponse)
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

    public function getChanges(int $id, ?string $startDate = null, ?string $endDate = null, ?int $page = null): ChangeList
    {
        return Type::dto($this->connector->send(
            new GetChangesRequest($id, $startDate, $endDate, $page)
        )->dto(), ChangeList::class);
    }

    public function getCombinedCredits(int $id): PersonFilmography
    {
        return Type::dto($this->connector->send(
            new GetCombinedCreditsRequest($id)
        )->dto(), PersonFilmography::class);
    }

    public function getMovieCredits(int $id): PersonFilmography
    {
        return Type::dto($this->connector->send(
            new GetMovieCreditsRequest($id)
        )->dto(), PersonFilmography::class);
    }

    public function getTvCredits(int $id): PersonFilmography
    {
        return Type::dto($this->connector->send(
            new GetTvCreditsRequest($id)
        )->dto(), PersonFilmography::class);
    }

    public function getExternalIds(int $id): ExternalIds
    {
        return Type::dto($this->connector->send(
            new GetExternalIdsRequest($id)
        )->dto(), ExternalIds::class);
    }

    public function getLatest(): Person
    {
        return Type::dto($this->connector->send(
            new GetLatestRequest
        )->dto(), Person::class);
    }

    public function getPopular(?int $page = null): PersonSummaryCollection
    {
        return Type::dto($this->connector->send(
            new GetPopularRequest($page)
        )->dto(), PersonSummaryCollection::class);
    }

    public function getTaggedImages(int $id, ?int $page = null): TaggedImageCollection
    {
        return Type::dto($this->connector->send(
            new GetTaggedImagesRequest($id, $page)
        )->dto(), TaggedImageCollection::class);
    }

    public function getSearch(string $query, bool $includeAdult = false, ?int $page = null): PersonSummaryCollection
    {
        return Type::dto($this->connector->send(
            new GetSearchRequest($query, $includeAdult, $page)
        )->dto(), PersonSummaryCollection::class);
    }
}
