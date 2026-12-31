<?php

declare(strict_types=1);

namespace Astrotomic\Tmdb\Resources;

use Astrotomic\Tmdb\Collections\CountryWatchProviderCollection;
use Astrotomic\Tmdb\Collections\MediaListCollection;
use Astrotomic\Tmdb\Collections\ReviewCollection;
use Astrotomic\Tmdb\Collections\TvSeriesSummaryCollection;
use Astrotomic\Tmdb\Collections\VideoCollection;
use Astrotomic\Tmdb\Data\AccountState;
use Astrotomic\Tmdb\Data\AggregateCreditList;
use Astrotomic\Tmdb\Data\AlternativeTitle;
use Astrotomic\Tmdb\Data\ApiStatus;
use Astrotomic\Tmdb\Data\ChangeList;
use Astrotomic\Tmdb\Data\ContentRatingList;
use Astrotomic\Tmdb\Data\CreditList;
use Astrotomic\Tmdb\Data\EpisodeGroupList;
use Astrotomic\Tmdb\Data\ExternalIds;
use Astrotomic\Tmdb\Data\ImageList;
use Astrotomic\Tmdb\Data\KeywordList;
use Astrotomic\Tmdb\Data\ScreenedEpisodeList;
use Astrotomic\Tmdb\Data\TranslationList;
use Astrotomic\Tmdb\Data\TvSeries as TvSeriesData;
use Astrotomic\Tmdb\Enums\TvSeriesAppendToResponse;
use Astrotomic\Tmdb\Requests\TvSeries\AddRatingRequest;
use Astrotomic\Tmdb\Requests\TvSeries\DeleteRatingRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetAccountStatesRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetAggregateCreditsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetAiringTodayRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetAlternativeTitlesRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetChangesRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetContentRatingsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetCreditsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetDetailsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetEpisodeGroupsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetExternalIdsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetImagesRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetKeywordsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetLatestRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetListsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetOnTheAirRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetPopularRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetRecommendationsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetReviewsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetScreenedTheatricallyRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetSearchRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetSimilarRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetTopRatedRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetTranslationsRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetVideosRequest;
use Astrotomic\Tmdb\Requests\TvSeries\GetWatchProvidersRequest;
use Astrotomic\Tmdb\Support\Type;
use Astrotomic\Tmdb\Values\Language;
use Astrotomic\Tmdb\Values\Locale;
use Saloon\Http\BaseResource;

class TvSeries extends BaseResource
{
    public function getDetails(int $id, TvSeriesAppendToResponse ...$appendToResponse): TvSeriesData
    {
        return Type::dto($this->connector->send(
            new GetDetailsRequest($id, ...$appendToResponse)
        )->dto(), TvSeriesData::class);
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

    public function getAlternativeTitles(int $id): AlternativeTitle
    {
        return Type::dto($this->connector->send(
            new GetAlternativeTitlesRequest($id)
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

    public function getLatest(): TvSeriesData
    {
        return Type::dto($this->connector->send(
            new GetLatestRequest
        )->dto(), TvSeriesData::class);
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

    public function getAggregateCredits(int $id): AggregateCreditList
    {
        return Type::dto($this->connector->send(
            new GetAggregateCreditsRequest($id)
        )->dto(), AggregateCreditList::class);
    }

    public function getCredits(int $id): CreditList
    {
        return Type::dto($this->connector->send(
            new GetCreditsRequest($id)
        )->dto(), CreditList::class);
    }

    public function getContentRatings(int $id): ContentRatingList
    {
        return Type::dto($this->connector->send(
            new GetContentRatingsRequest($id)
        )->dto(), ContentRatingList::class);
    }

    public function getEpisodeGroups(int $id): EpisodeGroupList
    {
        return Type::dto($this->connector->send(
            new GetEpisodeGroupsRequest($id)
        )->dto(), EpisodeGroupList::class);
    }

    public function getScreenedTheatrically(int $id): ScreenedEpisodeList
    {
        return Type::dto($this->connector->send(
            new GetScreenedTheatricallyRequest($id)
        )->dto(), ScreenedEpisodeList::class);
    }

    public function getWatchProviders(int $id): CountryWatchProviderCollection
    {
        return Type::dto($this->connector->send(
            new GetWatchProvidersRequest($id)
        )->dto(), CountryWatchProviderCollection::class);
    }

    public function getAiringToday(?string $timezone = null, ?int $page = null): TvSeriesSummaryCollection
    {
        return Type::dto($this->connector->send(
            new GetAiringTodayRequest($timezone, $page)
        )->dto(), TvSeriesSummaryCollection::class);
    }

    public function getOnTheAir(?string $timezone = null, ?int $page = null): TvSeriesSummaryCollection
    {
        return Type::dto($this->connector->send(
            new GetOnTheAirRequest($timezone, $page)
        )->dto(), TvSeriesSummaryCollection::class);
    }

    public function getPopular(?int $page = null): TvSeriesSummaryCollection
    {
        return Type::dto($this->connector->send(
            new GetPopularRequest($page)
        )->dto(), TvSeriesSummaryCollection::class);
    }

    public function getTopRated(?int $page = null): TvSeriesSummaryCollection
    {
        return Type::dto($this->connector->send(
            new GetTopRatedRequest($page)
        )->dto(), TvSeriesSummaryCollection::class);
    }

    public function getSimilar(int $id, ?int $page = null): TvSeriesSummaryCollection
    {
        return Type::dto($this->connector->send(
            new GetSimilarRequest($id, $page)
        )->dto(), TvSeriesSummaryCollection::class);
    }

    public function getRecommendations(int $id, ?int $page = null): TvSeriesSummaryCollection
    {
        return Type::dto($this->connector->send(
            new GetRecommendationsRequest($id, $page)
        )->dto(), TvSeriesSummaryCollection::class);
    }

    public function getSearch(string $query, bool $includeAdult = false, ?int $firstAirDateYear = null, ?int $year = null, ?int $page = null): TvSeriesSummaryCollection
    {
        return Type::dto($this->connector->send(
            new GetSearchRequest($query, $includeAdult, $firstAirDateYear, $year, $page)
        )->dto(), TvSeriesSummaryCollection::class);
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
