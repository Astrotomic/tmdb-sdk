<?php

namespace Tests\Feature;

use Astrotomic\Tmdb\Collections\CollectionCollection;
use Astrotomic\Tmdb\Collections\CompanyCollection;
use Astrotomic\Tmdb\Collections\CountryWatchProviderCollection;
use Astrotomic\Tmdb\Collections\MediaListCollection;
use Astrotomic\Tmdb\Collections\MovieCollection;
use Astrotomic\Tmdb\Collections\PersonSummaryCollection;
use Astrotomic\Tmdb\Collections\ReviewCollection;
use Astrotomic\Tmdb\Collections\TaggedImageCollection;
use Astrotomic\Tmdb\Collections\TvSeriesSummaryCollection;
use Astrotomic\Tmdb\Collections\VideoCollection;
use Astrotomic\Tmdb\Collections\WatchProviderCollection;
use Astrotomic\Tmdb\Data\AccountState;
use Astrotomic\Tmdb\Data\AggregateCreditList;
use Astrotomic\Tmdb\Data\AlternativeNameList;
use Astrotomic\Tmdb\Data\AlternativeTitle;
use Astrotomic\Tmdb\Data\ChangeList;
use Astrotomic\Tmdb\Data\ContentRatingList;
use Astrotomic\Tmdb\Data\CreditList;
use Astrotomic\Tmdb\Data\EpisodeGroupList;
use Astrotomic\Tmdb\Data\ExternalIds;
use Astrotomic\Tmdb\Data\ImageList;
use Astrotomic\Tmdb\Data\KeywordList;
use Astrotomic\Tmdb\Data\Movie;
use Astrotomic\Tmdb\Data\Person;
use Astrotomic\Tmdb\Data\PersonFilmography;
use Astrotomic\Tmdb\Data\ReleaseDateList;
use Astrotomic\Tmdb\Data\ScreenedEpisodeList;
use Astrotomic\Tmdb\Data\TranslationList;
use Astrotomic\Tmdb\Data\TvSeries;
use Astrotomic\Tmdb\Enums\MovieAppendToResponse;
use Astrotomic\Tmdb\Enums\PersonAppendToResponse;
use Astrotomic\Tmdb\Enums\TvSeriesAppendToResponse;
use Astrotomic\Tmdb\TMDB;
use Astrotomic\Tmdb\Values\Country;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Saloon\Enums\Method;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;

final class ResourceCoverageTest extends TestCase
{
    #[DataProvider('endpoints')]
    public function test_resource_request(string $resource, string $method, array $arguments, string $path, string $type, string $sample, array $query): void
    {
        $tmdb = new TMDB('test-token');
        $tmdb->withMockClient(new MockClient([
            TMDB::class => static function (PendingRequest $request) use ($path, $query, $sample): MockResponse {
                self::assertSame('/3'.$path, parse_url($request->getUrl(), PHP_URL_PATH));
                foreach ($query as $key => $value) {
                    self::assertSame($value, $request->query()->get($key));
                }

                return MockResponse::make(self::payload($sample), 200);
            },
        ]));

        $result = $tmdb->{$resource}()->{$method}(...$arguments);

        self::assertInstanceOf($type, $result);

        if ($result instanceof Collection) {
            self::assertCount(1, $result);
        }
    }

    public static function endpoints(): iterable
    {
        yield 'collections.getImages' => ['collections', 'getImages', [42], '/collection/42/images', ImageList::class, 'images', []];
        yield 'collections.getTranslations' => ['collections', 'getTranslations', [42], '/collection/42/translations', TranslationList::class, 'translations', []];
        yield 'companies.getImages' => ['companies', 'getImages', [42], '/company/42/images', ImageList::class, 'images', []];
        yield 'movies.getImages' => ['movies', 'getImages', [42], '/movie/42/images', ImageList::class, 'images', []];
        yield 'movies.getTranslations' => ['movies', 'getTranslations', [42], '/movie/42/translations', TranslationList::class, 'translations', []];
        yield 'people.getImages' => ['people', 'getImages', [42], '/person/42/images', ImageList::class, 'images', []];
        yield 'people.getTranslations' => ['people', 'getTranslations', [42], '/person/42/translations', TranslationList::class, 'translations', []];
        yield 'tvSeries.getImages' => ['tvSeries', 'getImages', [42], '/tv/42/images', ImageList::class, 'images', []];
        yield 'tvSeries.getTranslations' => ['tvSeries', 'getTranslations', [42], '/tv/42/translations', TranslationList::class, 'translations', []];
        yield 'companies.getAlternativeNames' => ['companies', 'getAlternativeNames', [42], '/company/42/alternative_names', AlternativeNameList::class, 'alternativeNames', []];
        yield 'movies.getAccountStates' => ['movies', 'getAccountStates', [42, 'session-token'], '/movie/42/account_states', AccountState::class, 'accountStates', ['session_id' => 'session-token']];
        yield 'movies.getAlternativeTitles' => ['movies', 'getAlternativeTitles', [42], '/movie/42/alternative_titles', AlternativeTitle::class, 'movieTitles', []];
        yield 'movies.getChanges' => ['movies', 'getChanges', [42, '2026-01-01', '2026-01-02', 2], '/movie/42/changes', ChangeList::class, 'changes', ['start_date' => '2026-01-01', 'end_date' => '2026-01-02', 'page' => 2]];
        yield 'movies.getExternalIds' => ['movies', 'getExternalIds', [42], '/movie/42/external_ids', ExternalIds::class, 'externalIds', []];
        yield 'movies.getKeywords' => ['movies', 'getKeywords', [42], '/movie/42/keywords', KeywordList::class, 'keywords', []];
        yield 'movies.getLatest' => ['movies', 'getLatest', [], '/movie/latest', Movie::class, 'movie', []];
        yield 'movies.getLists' => ['movies', 'getLists', [42, 2], '/movie/42/lists', MediaListCollection::class, 'lists', ['page' => 2]];
        yield 'movies.getReviews' => ['movies', 'getReviews', [42, 2], '/movie/42/reviews', ReviewCollection::class, 'reviews', ['page' => 2]];
        yield 'movies.getVideos' => ['movies', 'getVideos', [42], '/movie/42/videos', VideoCollection::class, 'videos', []];
        yield 'tvSeries.getAccountStates' => ['tvSeries', 'getAccountStates', [42, 'session-token'], '/tv/42/account_states', AccountState::class, 'accountStates', ['session_id' => 'session-token']];
        yield 'tvSeries.getAlternativeTitles' => ['tvSeries', 'getAlternativeTitles', [42], '/tv/42/alternative_titles', AlternativeTitle::class, 'tvTitles', []];
        yield 'tvSeries.getChanges' => ['tvSeries', 'getChanges', [42, '2026-01-01', '2026-01-02', 2], '/tv/42/changes', ChangeList::class, 'changes', ['start_date' => '2026-01-01', 'end_date' => '2026-01-02', 'page' => 2]];
        yield 'tvSeries.getExternalIds' => ['tvSeries', 'getExternalIds', [42], '/tv/42/external_ids', ExternalIds::class, 'externalIds', []];
        yield 'tvSeries.getKeywords' => ['tvSeries', 'getKeywords', [42], '/tv/42/keywords', KeywordList::class, 'tvKeywords', []];
        yield 'tvSeries.getLatest' => ['tvSeries', 'getLatest', [], '/tv/latest', TvSeries::class, 'tvDetails', []];
        yield 'tvSeries.getLists' => ['tvSeries', 'getLists', [42, 2], '/tv/42/lists', MediaListCollection::class, 'lists', ['page' => 2]];
        yield 'tvSeries.getReviews' => ['tvSeries', 'getReviews', [42, 2], '/tv/42/reviews', ReviewCollection::class, 'reviews', ['page' => 2]];
        yield 'tvSeries.getVideos' => ['tvSeries', 'getVideos', [42], '/tv/42/videos', VideoCollection::class, 'videos', []];
        yield 'movies.getReleaseDates' => ['movies', 'getReleaseDates', [42], '/movie/42/release_dates', ReleaseDateList::class, 'releaseDates', []];
        yield 'tvSeries.getAggregateCredits' => ['tvSeries', 'getAggregateCredits', [42], '/tv/42/aggregate_credits', AggregateCreditList::class, 'aggregateCredits', []];
        yield 'tvSeries.getCredits' => ['tvSeries', 'getCredits', [42], '/tv/42/credits', CreditList::class, 'credits', []];
        yield 'tvSeries.getContentRatings' => ['tvSeries', 'getContentRatings', [42], '/tv/42/content_ratings', ContentRatingList::class, 'contentRatings', []];
        yield 'tvSeries.getEpisodeGroups' => ['tvSeries', 'getEpisodeGroups', [42], '/tv/42/episode_groups', EpisodeGroupList::class, 'episodeGroups', []];
        yield 'tvSeries.getScreenedTheatrically' => ['tvSeries', 'getScreenedTheatrically', [42], '/tv/42/screened_theatrically', ScreenedEpisodeList::class, 'screened', []];
        yield 'tvSeries.getWatchProviders' => ['tvSeries', 'getWatchProviders', [42], '/tv/42/watch/providers', CountryWatchProviderCollection::class, 'watchProviders', []];
        yield 'tvSeries.getAiringToday' => ['tvSeries', 'getAiringToday', ['Europe/Berlin', 2], '/tv/airing_today', TvSeriesSummaryCollection::class, 'tvList', ['timezone' => 'Europe/Berlin', 'page' => 2]];
        yield 'tvSeries.getOnTheAir' => ['tvSeries', 'getOnTheAir', ['Europe/Berlin', 2], '/tv/on_the_air', TvSeriesSummaryCollection::class, 'tvList', ['timezone' => 'Europe/Berlin', 'page' => 2]];
        yield 'tvSeries.getPopular' => ['tvSeries', 'getPopular', [2], '/tv/popular', TvSeriesSummaryCollection::class, 'tvList', ['page' => 2]];
        yield 'tvSeries.getTopRated' => ['tvSeries', 'getTopRated', [2], '/tv/top_rated', TvSeriesSummaryCollection::class, 'tvList', ['page' => 2]];
        yield 'tvSeries.getSimilar' => ['tvSeries', 'getSimilar', [42, 2], '/tv/42/similar', TvSeriesSummaryCollection::class, 'tvList', ['page' => 2]];
        yield 'tvSeries.getRecommendations' => ['tvSeries', 'getRecommendations', [42, 2], '/tv/42/recommendations', TvSeriesSummaryCollection::class, 'tvList', ['page' => 2]];
        yield 'people.getChanges' => ['people', 'getChanges', [42, '2026-01-01', '2026-01-02', 2], '/person/42/changes', ChangeList::class, 'changes', ['start_date' => '2026-01-01', 'end_date' => '2026-01-02', 'page' => 2]];
        yield 'people.getCombinedCredits' => ['people', 'getCombinedCredits', [42], '/person/42/combined_credits', PersonFilmography::class, 'filmography', []];
        yield 'people.getMovieCredits' => ['people', 'getMovieCredits', [42], '/person/42/movie_credits', PersonFilmography::class, 'filmography', []];
        yield 'people.getTvCredits' => ['people', 'getTvCredits', [42], '/person/42/tv_credits', PersonFilmography::class, 'filmography', []];
        yield 'people.getExternalIds' => ['people', 'getExternalIds', [42], '/person/42/external_ids', ExternalIds::class, 'externalIds', []];
        yield 'people.getLatest' => ['people', 'getLatest', [], '/person/latest', Person::class, 'person', []];
        yield 'people.getPopular' => ['people', 'getPopular', [2], '/person/popular', PersonSummaryCollection::class, 'people', ['page' => 2]];
        yield 'people.getTaggedImages' => ['people', 'getTaggedImages', [42, 2], '/person/42/tagged_images', TaggedImageCollection::class, 'taggedImages', ['page' => 2]];
        yield 'companies.getSearch' => ['companies', 'getSearch', ['Example', 2], '/search/company', CompanyCollection::class, 'companies', ['query' => 'Example', 'page' => 2]];
        yield 'people.getSearch' => ['people', 'getSearch', ['Example', true, 2], '/search/person', PersonSummaryCollection::class, 'people', ['query' => 'Example', 'include_adult' => true, 'page' => 2]];
        yield 'tvSeries.getSearch' => ['tvSeries', 'getSearch', ['Example', true, 2020, 2021, 2], '/search/tv', TvSeriesSummaryCollection::class, 'tvList', ['query' => 'Example', 'include_adult' => true, 'first_air_date_year' => 2020, 'year' => 2021, 'page' => 2]];
        yield 'watchProviders.getMovieProviders' => ['watchProviders', 'getMovieProviders', [Country::from('DE')], '/watch/providers/movie', WatchProviderCollection::class, 'providers', ['watch_region' => 'DE']];
        yield 'watchProviders.getTvProviders' => ['watchProviders', 'getTvProviders', [Country::from('DE')], '/watch/providers/tv', WatchProviderCollection::class, 'providers', ['watch_region' => 'DE']];
        yield 'movies.getSimilar' => ['movies', 'getSimilar', [42, 2], '/movie/42/similar', MovieCollection::class, 'movies', ['page' => 2]];
        yield 'movies.getRecommendations' => ['movies', 'getRecommendations', [42, 2], '/movie/42/recommendations', MovieCollection::class, 'movies', ['page' => 2]];
        yield 'movies.getNowPlaying' => ['movies', 'getNowPlaying', [2], '/movie/now_playing', MovieCollection::class, 'movies', ['page' => 2]];
        yield 'movies.getPopular' => ['movies', 'getPopular', [2], '/movie/popular', MovieCollection::class, 'movies', ['page' => 2]];
        yield 'movies.getTopRated' => ['movies', 'getTopRated', [2], '/movie/top_rated', MovieCollection::class, 'movies', ['page' => 2]];
        yield 'movies.getUpcoming' => ['movies', 'getUpcoming', [2], '/movie/upcoming', MovieCollection::class, 'movies', ['page' => 2]];
        yield 'movies.getSearch' => ['movies', 'getSearch', ['Example', 2020, true, 2020, 2], '/search/movie', MovieCollection::class, 'movies', ['query' => 'Example', 'year' => 2020, 'include_adult' => true, 'primary_release_year' => 2020, 'page' => 2]];
        yield 'collections.getSearch' => ['collections', 'getSearch', ['Example', true, 2], '/search/collection', CollectionCollection::class, 'collections', ['query' => 'Example', 'include_adult' => true, 'page' => 2]];
    }

    public function test_rating_requests(): void
    {
        foreach (['movies' => 'movie', 'tvSeries' => 'tv'] as $resource => $root) {
            $tmdb = new TMDB('test-token');
            $mock = new MockClient([
                TMDB::class => static function (PendingRequest $request) use ($root): MockResponse {
                    self::assertSame('/3/'.$root.'/42/rating', parse_url($request->getUrl(), PHP_URL_PATH));
                    self::assertSame('session-token', $request->query()->get('session_id'));

                    if ($request->getMethod() === Method::POST) {
                        self::assertSame(['value' => 7.5], $request->body()->all());
                    } else {
                        self::assertSame(Method::DELETE, $request->getMethod());
                    }

                    return MockResponse::make(['status_code' => 1, 'status_message' => 'Success.', 'success' => true], 200);
                },
            ]);
            $tmdb->withMockClient($mock);

            self::assertSame(1, $tmdb->{$resource}()->addRating(42, 7.5, 'session-token')->statusCode);
            self::assertSame(1, $tmdb->{$resource}()->deleteRating(42, 'session-token')->statusCode);
            $mock->assertSentCount(2);
        }
    }

    public function test_invalid_rating_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new TMDB('test-token'))->movies()->addRating(42, 7.3);
    }

    #[DataProvider('appends')]
    public function test_appended_subresource(string $resource, string $root, MovieAppendToResponse|PersonAppendToResponse|TvSeriesAppendToResponse $append, string $base, string $property, string $sample): void
    {
        $tmdb = new TMDB('test-token');
        $tmdb->withMockClient(new MockClient([
            TMDB::class => static function (PendingRequest $request) use ($root, $append, $base, $sample): MockResponse {
                self::assertSame('/3/'.$root.'/42', parse_url($request->getUrl(), PHP_URL_PATH));
                self::assertSame($append->value, $request->query()->get('append_to_response'));

                return MockResponse::make(self::payload($base) + [$append->value => self::payload($sample)], 200);
            },
        ]));

        $details = $tmdb->{$resource}()->getDetails(42, $append);
        self::assertNotNull($details->{$property});

        if ($details->{$property} instanceof Collection) {
            self::assertCount(1, $details->{$property});
        }
    }

    public static function appends(): iterable
    {
        yield 'movies.VIDEOS' => ['movies', 'movie', MovieAppendToResponse::VIDEOS, 'movie', 'videos', 'videos'];
        yield 'movies.CREDITS' => ['movies', 'movie', MovieAppendToResponse::CREDITS, 'movie', 'credits', 'credits'];
        yield 'movies.EXTERNAL_IDS' => ['movies', 'movie', MovieAppendToResponse::EXTERNAL_IDS, 'movie', 'externalIds', 'externalIds'];
        yield 'movies.ALTERNATIVE_TITLES' => ['movies', 'movie', MovieAppendToResponse::ALTERNATIVE_TITLES, 'movie', 'alternativeTitles', 'movieTitles'];
        yield 'movies.ACCOUNT_STATES' => ['movies', 'movie', MovieAppendToResponse::ACCOUNT_STATES, 'movie', 'accountStates', 'accountStates'];
        yield 'movies.CHANGES' => ['movies', 'movie', MovieAppendToResponse::CHANGES, 'movie', 'changes', 'changes'];
        yield 'movies.IMAGES' => ['movies', 'movie', MovieAppendToResponse::IMAGES, 'movie', 'images', 'images'];
        yield 'movies.KEYWORDS' => ['movies', 'movie', MovieAppendToResponse::KEYWORDS, 'movie', 'keywords', 'keywords'];
        yield 'movies.LISTS' => ['movies', 'movie', MovieAppendToResponse::LISTS, 'movie', 'lists', 'lists'];
        yield 'movies.REVIEWS' => ['movies', 'movie', MovieAppendToResponse::REVIEWS, 'movie', 'reviews', 'reviews'];
        yield 'movies.TRANSLATIONS' => ['movies', 'movie', MovieAppendToResponse::TRANSLATIONS, 'movie', 'translations', 'translations'];
        yield 'movies.WATCH_PROVIDERS' => ['movies', 'movie', MovieAppendToResponse::WATCH_PROVIDERS, 'movie', 'watchProviders', 'watchProviders'];
        yield 'movies.RELEASE_DATES' => ['movies', 'movie', MovieAppendToResponse::RELEASE_DATES, 'movie', 'releaseDates', 'releaseDates'];
        yield 'movies.SIMILAR' => ['movies', 'movie', MovieAppendToResponse::SIMILAR, 'movie', 'similar', 'movies'];
        yield 'movies.RECOMMENDATIONS' => ['movies', 'movie', MovieAppendToResponse::RECOMMENDATIONS, 'movie', 'recommendations', 'movies'];
        yield 'tvSeries.VIDEOS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::VIDEOS, 'tvDetails', 'videos', 'videos'];
        yield 'tvSeries.CREDITS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::CREDITS, 'tvDetails', 'credits', 'credits'];
        yield 'tvSeries.EXTERNAL_IDS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::EXTERNAL_IDS, 'tvDetails', 'externalIds', 'externalIds'];
        yield 'tvSeries.ALTERNATIVE_TITLES' => ['tvSeries', 'tv', TvSeriesAppendToResponse::ALTERNATIVE_TITLES, 'tvDetails', 'alternativeTitles', 'tvTitles'];
        yield 'tvSeries.ACCOUNT_STATES' => ['tvSeries', 'tv', TvSeriesAppendToResponse::ACCOUNT_STATES, 'tvDetails', 'accountStates', 'accountStates'];
        yield 'tvSeries.CHANGES' => ['tvSeries', 'tv', TvSeriesAppendToResponse::CHANGES, 'tvDetails', 'changes', 'changes'];
        yield 'tvSeries.IMAGES' => ['tvSeries', 'tv', TvSeriesAppendToResponse::IMAGES, 'tvDetails', 'images', 'images'];
        yield 'tvSeries.KEYWORDS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::KEYWORDS, 'tvDetails', 'keywords', 'tvKeywords'];
        yield 'tvSeries.LISTS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::LISTS, 'tvDetails', 'lists', 'lists'];
        yield 'tvSeries.REVIEWS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::REVIEWS, 'tvDetails', 'reviews', 'reviews'];
        yield 'tvSeries.TRANSLATIONS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::TRANSLATIONS, 'tvDetails', 'translations', 'translations'];
        yield 'tvSeries.WATCH_PROVIDERS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::WATCH_PROVIDERS, 'tvDetails', 'watchProviders', 'watchProviders'];
        yield 'tvSeries.AGGREGATE_CREDITS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::AGGREGATE_CREDITS, 'tvDetails', 'aggregateCredits', 'aggregateCredits'];
        yield 'tvSeries.CONTENT_RATINGS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::CONTENT_RATINGS, 'tvDetails', 'contentRatings', 'contentRatings'];
        yield 'tvSeries.EPISODE_GROUPS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::EPISODE_GROUPS, 'tvDetails', 'episodeGroups', 'episodeGroups'];
        yield 'tvSeries.SCREENED_THEATRICALLY' => ['tvSeries', 'tv', TvSeriesAppendToResponse::SCREENED_THEATRICALLY, 'tvDetails', 'screenedTheatrically', 'screened'];
        yield 'tvSeries.SIMILAR' => ['tvSeries', 'tv', TvSeriesAppendToResponse::SIMILAR, 'tvDetails', 'similar', 'tvList'];
        yield 'tvSeries.RECOMMENDATIONS' => ['tvSeries', 'tv', TvSeriesAppendToResponse::RECOMMENDATIONS, 'tvDetails', 'recommendations', 'tvList'];
        yield 'people.CHANGES' => ['people', 'person', PersonAppendToResponse::CHANGES, 'person', 'changes', 'changes'];
        yield 'people.COMBINED_CREDITS' => ['people', 'person', PersonAppendToResponse::COMBINED_CREDITS, 'person', 'combinedCredits', 'filmography'];
        yield 'people.EXTERNAL_IDS' => ['people', 'person', PersonAppendToResponse::EXTERNAL_IDS, 'person', 'externalIds', 'externalIds'];
        yield 'people.IMAGES' => ['people', 'person', PersonAppendToResponse::IMAGES, 'person', 'images', 'images'];
        yield 'people.MOVIE_CREDITS' => ['people', 'person', PersonAppendToResponse::MOVIE_CREDITS, 'person', 'movieCredits', 'filmography'];
        yield 'people.TAGGED_IMAGES' => ['people', 'person', PersonAppendToResponse::TAGGED_IMAGES, 'person', 'taggedImages', 'taggedImages'];
        yield 'people.TRANSLATIONS' => ['people', 'person', PersonAppendToResponse::TRANSLATIONS, 'person', 'translations', 'translations'];
        yield 'people.TV_CREDITS' => ['people', 'person', PersonAppendToResponse::TV_CREDITS, 'person', 'tvCredits', 'filmography'];
    }

    private static function payload(string $sample): array
    {
        $movie = [
            'id' => 42, 'adult' => false, 'title' => 'Example Movie', 'original_title' => 'Example Movie',
            'original_language' => 'en', 'backdrop_path' => null, 'poster_path' => null, 'overview' => '',
        ];
        $tv = [
            'id' => 42, 'adult' => false, 'name' => 'Example TV', 'original_name' => 'Example TV',
            'original_language' => 'en', 'backdrop_path' => null, 'poster_path' => null, 'overview' => '',
            'first_air_date' => '2020-01-01', 'genre_ids' => [18], 'origin_country' => ['US'],
            'popularity' => 1.0, 'vote_average' => 7.0, 'vote_count' => 1,
        ];
        $person = [
            'id' => 42, 'adult' => false, 'name' => 'Example Person', 'gender' => 0,
            'known_for_department' => 'Acting', 'profile_path' => null, 'popularity' => 1.0,
        ];
        $image = ['file_path' => '/image.png', 'width' => 100, 'height' => 50, 'aspect_ratio' => 2.0, 'iso_639_1' => null];
        $title = ['iso_3166_1' => 'DE', 'title' => 'Beispiel', 'type' => ''];
        $provider = ['provider_id' => 1, 'provider_name' => 'Example', 'display_priority' => 1, 'logo_path' => '/logo.png'];
        $video = ['id' => 'video', 'iso_639_1' => 'en', 'iso_3166_1' => 'US', 'name' => 'Trailer', 'key' => 'abc', 'site' => 'YouTube', 'size' => 1080, 'type' => 'Trailer', 'official' => true, 'published_at' => '2020-01-01T00:00:00Z'];

        return match ($sample) {
            'images' => ['id' => 42, 'posters' => [$image], 'logos' => [$image], 'profiles' => [$image]],
            'translations' => ['id' => 42, 'translations' => [['iso_3166_1' => 'DE', 'iso_639_1' => 'de', 'name' => 'Deutsch', 'english_name' => 'German', 'data' => ['title' => 'Beispiel']]]],
            'alternativeNames' => ['id' => 42, 'results' => [['name' => 'Other name', 'type' => 'former']]],
            'accountStates' => ['id' => 42, 'favorite' => false, 'watchlist' => true, 'rated' => ['value' => 7.5]],
            'movieTitles' => ['id' => 42, 'titles' => [$title]],
            'tvTitles' => ['id' => 42, 'results' => [$title]],
            'changes' => ['changes' => [['key' => 'title', 'items' => [['id' => 'change', 'action' => 'updated', 'time' => '2026-01-01T00:00:00Z', 'value' => 'New title']]]]],
            'externalIds' => ['id' => 42, 'imdb_id' => 'tt0000042'],
            'keywords' => ['id' => 42, 'keywords' => [['id' => 1, 'name' => 'example']]],
            'tvKeywords' => ['id' => 42, 'results' => [['id' => 1, 'name' => 'example']]],
            'movie' => $movie,
            'tvDetails' => $tv + ['episode_run_time' => [], 'in_production' => false, 'languages' => ['en'], 'number_of_episodes' => 1, 'number_of_seasons' => 1],
            'lists' => ['page' => 2, 'results' => [['id' => 1, 'name' => 'Example List']]],
            'reviews' => ['page' => 2, 'results' => [['id' => 'review', 'author' => 'Reviewer', 'author_details' => ['name' => 'Reviewer', 'username' => 'reviewer'], 'content' => 'A review', 'url' => 'https://example.test/review']]],
            'videos' => ['id' => 42, 'results' => [$video]],
            'releaseDates' => ['id' => 42, 'results' => [['iso_3166_1' => 'DE', 'release_dates' => [['certification' => '12', 'release_date' => '2020-01-01T00:00:00Z', 'type' => 3]]]]],
            'aggregateCredits' => ['id' => 42, 'cast' => [$person + ['total_episode_count' => 1, 'roles' => [['credit_id' => 'role', 'character' => 'Character', 'episode_count' => 1]]]], 'crew' => []],
            'credits' => ['id' => 42, 'cast' => [$person + ['credit_id' => 'credit', 'original_name' => 'Example Person', 'character' => 'Character']], 'crew' => []],
            'contentRatings' => ['id' => 42, 'results' => [['iso_3166_1' => 'DE', 'rating' => '12']]],
            'episodeGroups' => ['id' => 42, 'results' => [['id' => 'group', 'name' => 'Group', 'description' => '', 'episode_count' => 1, 'group_count' => 1, 'type' => 1]]],
            'screened' => ['id' => 42, 'results' => [['id' => 1, 'episode_number' => 1, 'season_number' => 1]]],
            'watchProviders' => ['id' => 42, 'results' => ['DE' => ['link' => 'https://example.test/watch', 'ads' => [$provider]]]],
            'tvList' => ['page' => 2, 'results' => [$tv]],
            'filmography' => ['id' => 42, 'cast' => [$movie + ['credit_id' => 'credit', 'character' => 'Character']], 'crew' => []],
            'person' => $person,
            'people' => ['page' => 2, 'results' => [$person + ['known_for' => [$movie]]]],
            'taggedImages' => ['page' => 2, 'results' => [$image + ['id' => 'tag', 'media_type' => 'movie', 'media' => $movie]]],
            'companies' => ['page' => 2, 'results' => [['id' => 42, 'name' => 'Company', 'origin_country' => 'DE', 'logo_path' => null]]],
            'providers' => ['results' => [$provider]],
            'movies' => ['page' => 2, 'results' => [$movie]],
            'collections' => ['page' => 2, 'results' => [['id' => 42, 'name' => 'Collection']]],
        };
    }
}
