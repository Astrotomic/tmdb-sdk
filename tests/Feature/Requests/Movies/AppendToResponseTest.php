<?php

namespace Tests\Feature\Requests\Movies;

use Astrotomic\Tmdb\Data\AlternativeTitle;
use Astrotomic\Tmdb\Data\CreditList;
use Astrotomic\Tmdb\Data\ExternalIds;
use Astrotomic\Tmdb\Data\Movie;
use Astrotomic\Tmdb\Data\PersonCredit;
use Astrotomic\Tmdb\Data\Title;
use Astrotomic\Tmdb\Data\Video;
use Astrotomic\Tmdb\Enums\MovieAppendToResponse;
use Astrotomic\Tmdb\Requests\Movies\GetDetailsRequest;
use Astrotomic\Tmdb\TMDB;
use PHPUnit\Framework\TestCase;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Http\PendingRequest;
use TypeError;

final class AppendToResponseTest extends TestCase
{
    public function test_query_without_appends(): void
    {
        self::assertSame([], (new GetDetailsRequest(550))->defaultQuery());
    }

    public function test_each_append_option(): void
    {
        foreach (MovieAppendToResponse::cases() as $append) {
            self::assertSame(
                ['append_to_response' => $append->value],
                (new GetDetailsRequest(550, $append))->defaultQuery()
            );
        }
    }

    public function test_multiple_appends_are_serialized_once(): void
    {
        $request = new GetDetailsRequest(
            550,
            MovieAppendToResponse::VIDEOS,
            MovieAppendToResponse::CREDITS,
            MovieAppendToResponse::VIDEOS,
            MovieAppendToResponse::EXTERNAL_IDS,
            MovieAppendToResponse::ALTERNATIVE_TITLES,
        );

        self::assertSame(['append_to_response' => 'videos,credits,external_ids,alternative_titles'], $request->defaultQuery());
    }

    public function test_raw_string_is_rejected(): void
    {
        $this->expectException(TypeError::class);

        new GetDetailsRequest(550, 'videos');
    }

    public function test_unrequested_appends_are_null(): void
    {
        $movie = Movie::fromArray($this->moviePayload());

        self::assertNull($movie->videos);
        self::assertNull($movie->credits);
        self::assertNull($movie->externalIds);
        self::assertNull($movie->alternativeTitles);
    }

    public function test_requested_empty_appends_are_not_null(): void
    {
        $movie = Movie::fromArray($this->moviePayload() + [
            'videos' => ['results' => []],
            'credits' => ['cast' => [], 'crew' => []],
            'external_ids' => [],
            'alternative_titles' => ['titles' => []],
        ]);

        self::assertNotNull($movie->videos);
        self::assertCount(0, $movie->videos);
        self::assertInstanceOf(CreditList::class, $movie->credits);
        self::assertCount(0, $movie->credits->cast);
        self::assertCount(0, $movie->credits->crew);
        self::assertInstanceOf(ExternalIds::class, $movie->externalIds);
        self::assertSame(550, $movie->externalIds->id);
        self::assertNull($movie->externalIds->imdbId);
        self::assertInstanceOf(AlternativeTitle::class, $movie->alternativeTitles);
        self::assertSame([], $movie->alternativeTitles->titles);
    }

    public function test_resource_sends_and_hydrates_all_appends(): void
    {
        $person = [
            'id' => 42,
            'credit_id' => 'credit-42',
            'name' => 'Example Person',
            'original_name' => 'Example Person',
            'gender' => 0,
            'profile_path' => null,
        ];

        $payload = $this->moviePayload() + [
            'videos' => ['results' => [[
                'iso_639_1' => 'en',
                'iso_3166_1' => 'US',
                'name' => 'Trailer',
                'key' => 'example',
                'site' => 'YouTube',
                'size' => 1080,
                'type' => 'Trailer',
                'official' => true,
                'published_at' => '2025-01-01T00:00:00.000Z',
                'id' => 'video-1',
            ]]],
            'credits' => [
                'cast' => [$person + ['character' => 'Example Character']],
                'crew' => [$person + ['department' => 'Directing']],
            ],
            'external_ids' => ['imdb_id' => 'tt0137523', 'wikidata_id' => 'Q123'],
            'alternative_titles' => ['titles' => [[
                'iso_3166_1' => 'DE',
                'title' => 'Alternative Title',
                'type' => null,
            ]]],
        ];

        $tmdb = new TMDB('test-token');
        $tmdb->withMockClient(new MockClient([
            GetDetailsRequest::class => static function (PendingRequest $request) use ($payload): MockResponse {
                self::assertSame('videos,credits,external_ids,alternative_titles', $request->query()->get('append_to_response'));

                return MockResponse::make($payload, 200);
            },
        ]));

        $movie = $tmdb->movies()->getDetails(
            550,
            MovieAppendToResponse::VIDEOS,
            MovieAppendToResponse::CREDITS,
            MovieAppendToResponse::EXTERNAL_IDS,
            MovieAppendToResponse::ALTERNATIVE_TITLES,
        );

        self::assertSame(550, $movie->id);
        self::assertNotNull($movie->videos);
        self::assertCount(1, $movie->videos);
        $video = $movie->videos->first();
        self::assertInstanceOf(Video::class, $video);
        self::assertSame('example', $video->key);
        self::assertSame(1080, $video->size);
        self::assertTrue($video->official);

        self::assertInstanceOf(CreditList::class, $movie->credits);
        self::assertSame(550, $movie->credits->id);
        $cast = $movie->credits->cast->first();
        $crew = $movie->credits->crew->first();
        self::assertInstanceOf(PersonCredit::class, $cast);
        self::assertSame('Example Character', $cast->character);
        self::assertInstanceOf(PersonCredit::class, $crew);
        self::assertSame('Directing', $crew->department?->value);

        self::assertInstanceOf(ExternalIds::class, $movie->externalIds);
        self::assertSame(550, $movie->externalIds->id);
        self::assertSame('tt0137523', $movie->externalIds->imdbId);
        self::assertSame('Q123', $movie->externalIds->wikidataId);
        self::assertNull($movie->externalIds->twitterId);

        self::assertInstanceOf(AlternativeTitle::class, $movie->alternativeTitles);
        self::assertSame(550, $movie->alternativeTitles->id);
        self::assertCount(1, $movie->alternativeTitles->titles);
        self::assertInstanceOf(Title::class, $movie->alternativeTitles->titles[0]);
        self::assertSame('Alternative Title', $movie->alternativeTitles->titles[0]->title);
    }

    private function moviePayload(): array
    {
        return [
            'adult' => false,
            'backdrop_path' => null,
            'id' => 550,
            'original_language' => 'en',
            'original_title' => 'Fight Club',
            'overview' => null,
            'poster_path' => null,
            'title' => 'Fight Club',
        ];
    }
}
