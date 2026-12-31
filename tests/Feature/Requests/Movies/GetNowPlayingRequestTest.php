<?php

namespace Tests\Feature\Requests\Movies;

use Astrotomic\Tmdb\Collections\MovieCollection;
use Astrotomic\Tmdb\Data\Movie;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

final class GetNowPlayingRequestTest extends TestCase
{
    #[Group('movies')]
    #[Group('getNowPlaying')]
    public function test_response(): void
    {
        $data = $this->tmdb->movies()->getNowPlaying();

        self::assertInstanceOf(MovieCollection::class, $data);
        self::assertContainsOnlyInstancesOf(Movie::class, $data);
    }
}
