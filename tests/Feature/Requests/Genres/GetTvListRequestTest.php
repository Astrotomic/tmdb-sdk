<?php

namespace Tests\Feature\Requests\Genres;

use Astrotomic\Tmdb\Collections\GenreCollection;
use Astrotomic\Tmdb\Data\Genre;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

final class GetTvListRequestTest extends TestCase
{
    #[Group('genres')]
    #[Group('getTvList')]
    public function test_response(): void
    {
        $data = $this->tmdb->genres()->getTvList();

        self::assertInstanceOf(GenreCollection::class, $data);
        self::assertContainsOnlyInstancesOf(Genre::class, $data);
    }
}
