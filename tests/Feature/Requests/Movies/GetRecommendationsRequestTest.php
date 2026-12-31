<?php

namespace Tests\Feature\Requests\Movies;

use Astrotomic\Tmdb\Collections\MovieCollection;
use Astrotomic\Tmdb\Data\Movie;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\Movies;
use Tests\TestCase;

final class GetRecommendationsRequestTest extends TestCase
{
    #[Group('movies')]
    #[Group('getRecommendations')]
    #[DataProviderExternal(Movies::class, 'movie_ids')]
    public function test_response(int $id): void
    {
        $data = $this->tmdb->movies()->getRecommendations($id);

        self::assertInstanceOf(MovieCollection::class, $data);
        self::assertContainsOnlyInstancesOf(Movie::class, $data);
    }
}
