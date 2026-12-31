<?php

namespace Tests\Feature\Requests\Movies;

use Astrotomic\Tmdb\Collections\MovieCollection;
use Astrotomic\Tmdb\Data\Movie;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

final class GetUpcomingRequestTest extends TestCase
{
    #[Group('movies')]
    #[Group('getUpcoming')]
    public function test_response(): void
    {
        $data = $this->tmdb->movies()->getUpcoming();

        self::assertInstanceOf(MovieCollection::class, $data);
        self::assertContainsOnlyInstancesOf(Movie::class, $data);
    }
}
