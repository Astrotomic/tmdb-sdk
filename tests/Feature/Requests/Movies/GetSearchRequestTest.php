<?php

namespace Tests\Feature\Requests\Movies;

use Astrotomic\Tmdb\Collections\MovieCollection;
use Astrotomic\Tmdb\Data\Movie;
use Astrotomic\Tmdb\Requests\Movies\GetSearchRequest;
use Illuminate\Support\LazyCollection;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\Movies;
use Tests\TestCase;

final class GetSearchRequestTest extends TestCase
{
    #[Group('movies')]
    #[Group('search')]
    #[DataProviderExternal(Movies::class, 'movie_titles')]
    public function test_response(string $query): void
    {
        $data = $this->tmdb->movies()->getSearch($query);

        self::assertInstanceOf(MovieCollection::class, $data);
        self::assertContainsOnlyInstancesOf(Movie::class, $data);
    }

    #[Group('movies')]
    #[Group('search')]
    public function test_pagination(): void
    {
        $items = $this->tmdb->paginate(new GetSearchRequest('after', 2020))->collect();

        self::assertInstanceOf(LazyCollection::class, $items);
        self::assertCount(145, $items);
        self::assertContainsOnlyInstancesOf(Movie::class, $items);
    }
}
