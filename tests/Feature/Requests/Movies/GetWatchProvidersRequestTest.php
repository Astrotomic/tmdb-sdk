<?php

namespace Tests\Feature\Requests\Movies;

use Astrotomic\Tmdb\Collections\CountryWatchProviderCollection;
use Astrotomic\Tmdb\Data\CountryWatchProvider;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\Movies;
use Tests\TestCase;

final class GetWatchProvidersRequestTest extends TestCase
{
    #[Group('movies')]
    #[Group('getWatchProviders')]
    #[DataProviderExternal(Movies::class, 'movie_ids')]
    public function test_response(int $id): void
    {
        $data = $this->tmdb->movies()->getWatchProviders($id);

        self::assertInstanceOf(CountryWatchProviderCollection::class, $data);
        self::assertContainsOnlyInstancesOf(CountryWatchProvider::class, $data);
    }
}
