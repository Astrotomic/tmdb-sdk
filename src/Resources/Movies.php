<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Collections\CountryWatchProviderCollection;
use Astrotomic\Tmdb\Collections\MediaListCollection;
use Astrotomic\Tmdb\Collections\MovieCollection;
use Astrotomic\Tmdb\Collections\ReviewCollection;
use Astrotomic\Tmdb\Collections\VideoCollection;
use Astrotomic\Tmdb\Data\AccountState;
use Astrotomic\Tmdb\Data\AlternativeTitle;
use Astrotomic\Tmdb\Data\ApiStatus;
use Astrotomic\Tmdb\Data\ChangeList;
use Astrotomic\Tmdb\Data\CreditList;
use Astrotomic\Tmdb\Data\ExternalIds;
use Astrotomic\Tmdb\Data\ImageList;
use Astrotomic\Tmdb\Data\KeywordList;
use Astrotomic\Tmdb\Data\Movie;
use Astrotomic\Tmdb\Data\ReleaseDateList;
use Astrotomic\Tmdb\Data\TranslationList;
use Astrotomic\Tmdb\Enums\MovieAppendToResponse;
use Astrotomic\Tmdb\Requests\Movies\AddRatingRequest;
use Astrotomic\Tmdb\Requests\Movies\DeleteRatingRequest;
use Astrotomic\Tmdb\Requests\Movies\GetAccountStatesRequest;
use Astrotomic\Tmdb\Requests\Movies\GetAlternativeTitlesRequest;
use Astrotomic\Tmdb\Requests\Movies\GetChangesRequest;
use Astrotomic\Tmdb\Requests\Movies\GetCreditsRequest;
use Astrotomic\Tmdb\Requests\Movies\GetDetailsRequest;
use Astrotomic\Tmdb\Requests\Movies\GetExternalIdsRequest;
use Astrotomic\Tmdb\Requests\Movies\GetImagesRequest;
use Astrotomic\Tmdb\Requests\Movies\GetKeywordsRequest;
use Astrotomic\Tmdb\Requests\Movies\GetLatestRequest;
use Astrotomic\Tmdb\Requests\Movies\GetListsRequest;
use Astrotomic\Tmdb\Requests\Movies\GetNowPlayingRequest;
use Astrotomic\Tmdb\Requests\Movies\GetPopularRequest;
use Astrotomic\Tmdb\Requests\Movies\GetRecommendationsRequest;
use Astrotomic\Tmdb\Requests\Movies\GetReleaseDatesRequest;
use Astrotomic\Tmdb\Requests\Movies\GetReviewsRequest;
use Astrotomic\Tmdb\Requests\Movies\GetSearchRequest;
use Astrotomic\Tmdb\Requests\Movies\GetSimilarRequest;
use Astrotomic\Tmdb\Requests\Movies\GetTopRatedRequest;
use Astrotomic\Tmdb\Requests\Movies\GetTranslationsRequest;
use Astrotomic\Tmdb\Requests\Movies\GetUpcomingRequest;
use Astrotomic\Tmdb\Requests\Movies\GetVideosRequest;
use Astrotomic\Tmdb\Requests\Movies\GetWatchProvidersRequest;
use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Country;
use Astrotomic\Tmdb\Values\Language;
use Astrotomic\Tmdb\Values\Locale;
use Saloon\Http\BaseResource;

class Movies extends BaseResource
{
    public function getDetails(int $id, MovieAppendToResponse ...$appendToResponse): Movie
    {
        return Type::dto($this->connector->send(
            new GetDetailsRequest($id, ...$appendToResponse)
        )->dto(), Movie::class);
    }

    public function getSimilar(int $id, ?int $page = null): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetSimilarRequest($id, $page)
        )->dto(), MovieCollection::class);
    }

    public function getRecommendations(int $id, ?int $page = null): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetRecommendationsRequest($id, $page)
        )->dto(), MovieCollection::class);
    }

    public function getNowPlaying(?int $page = null): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetNowPlayingRequest($page)
        )->dto(), MovieCollection::class);
    }

    public function getPopular(?int $page = null): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetPopularRequest($page)
        )->dto(), MovieCollection::class);
    }

    public function getTopRated(?int $page = null): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetTopRatedRequest($page)
        )->dto(), MovieCollection::class);
    }

    public function getUpcoming(?int $page = null): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetUpcomingRequest($page)
        )->dto(), MovieCollection::class);
    }

    public function getSearch(string $query, ?int $year = null, ?bool $includeAdult = null, ?int $primaryReleaseYear = null, ?int $page = null): MovieCollection
    {
        return Type::dto($this->connector->send(
            new GetSearchRequest($query, $year, $includeAdult, $primaryReleaseYear, $page)
        )->dto(), MovieCollection::class);
    }

    public function getCredits(int $id): CreditList
    {
        return Type::dto($this->connector->send(
            new GetCreditsRequest($id)
        )->dto(), CreditList::class);
    }

    public function getWatchProviders(int $id): CountryWatchProviderCollection
    {
        return Type::dto($this->connector->send(
            new GetWatchProvidersRequest($id)
        )->dto(), CountryWatchProviderCollection::class);
    }

    public function getImages(int $id, Language|Locale|null ...$includeImageLanguage): ImageList
    {
        return Type::dto($this->connector->send(
            new GetImagesRequest($id, ...$includeImageLanguage)
        )->dto(), ImageList::class);
    }

    public function getTranslations(int $id): TranslationList
    {
        return Type::dto($this->connector->send(
            new GetTranslationsRequest($id)
        )->dto(), TranslationList::class);
    }

    public function getAccountStates(int $id, ?string $sessionId = null, ?string $guestSessionId = null): AccountState
    {
        return Type::dto($this->connector->send(
            new GetAccountStatesRequest($id, $sessionId, $guestSessionId)
        )->dto(), AccountState::class);
    }

    public function getAlternativeTitles(int $id, ?Country $country = null): AlternativeTitle
    {
        return Type::dto($this->connector->send(
            new GetAlternativeTitlesRequest($id, $country)
        )->dto(), AlternativeTitle::class);
    }

    public function getChanges(int $id, ?string $startDate = null, ?string $endDate = null, ?int $page = null): ChangeList
    {
        return Type::dto($this->connector->send(
            new GetChangesRequest($id, $startDate, $endDate, $page)
        )->dto(), ChangeList::class);
    }

    public function getExternalIds(int $id): ExternalIds
    {
        return Type::dto($this->connector->send(
            new GetExternalIdsRequest($id)
        )->dto(), ExternalIds::class);
    }

    public function getKeywords(int $id): KeywordList
    {
        return Type::dto($this->connector->send(
            new GetKeywordsRequest($id)
        )->dto(), KeywordList::class);
    }

    public function getLatest(): Movie
    {
        return Type::dto($this->connector->send(
            new GetLatestRequest
        )->dto(), Movie::class);
    }

    public function getLists(int $id, ?int $page = null): MediaListCollection
    {
        return Type::dto($this->connector->send(
            new GetListsRequest($id, $page)
        )->dto(), MediaListCollection::class);
    }

    public function getReviews(int $id, ?int $page = null): ReviewCollection
    {
        return Type::dto($this->connector->send(
            new GetReviewsRequest($id, $page)
        )->dto(), ReviewCollection::class);
    }

    public function getVideos(int $id): VideoCollection
    {
        return Type::dto($this->connector->send(
            new GetVideosRequest($id)
        )->dto(), VideoCollection::class);
    }

    public function getReleaseDates(int $id): ReleaseDateList
    {
        return Type::dto($this->connector->send(
            new GetReleaseDatesRequest($id)
        )->dto(), ReleaseDateList::class);
    }

    public function addRating(int $id, float $value, ?string $sessionId = null, ?string $guestSessionId = null): ApiStatus
    {
        return Type::dto($this->connector->send(
            new AddRatingRequest($id, $value, $sessionId, $guestSessionId)
        )->dto(), ApiStatus::class);
    }

    public function deleteRating(int $id, ?string $sessionId = null, ?string $guestSessionId = null): ApiStatus
    {
        return Type::dto($this->connector->send(
            new DeleteRatingRequest($id, $sessionId, $guestSessionId)
        )->dto(), ApiStatus::class);
    }
}
