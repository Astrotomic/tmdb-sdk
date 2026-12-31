<?php

namespace Tests\Feature\Requests\Movies;

use Astrotomic\Tmdb\Data\Movie;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\Movies;
use Tests\TestCase;

final class GetDetailsRequestTest extends TestCase
{
    #[Group('movies')]
    #[Group('getDetails')]
    #[DataProviderExternal(Movies::class, 'movie_ids')]
    public function test_response(int $id): void
    {
        $data = $this->tmdb->movies()->getDetails($id);

        self::assertInstanceOf(Movie::class, $data);
    }
}
