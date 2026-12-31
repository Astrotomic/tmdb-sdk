<?php

namespace Tests\Feature\Requests\WatchProviders;

use Astrotomic\Tmdb\Collections\WatchProviderCollection;
use Astrotomic\Tmdb\Data\WatchProvider;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

final class GetTvProvidersRequestTest extends TestCase
{
    #[Group('watchProviders')]
    #[Group('getTvProviders')]
    public function test_response(): void
    {
        $data = $this->tmdb->watchProviders()->getTvProviders();

        self::assertInstanceOf(WatchProviderCollection::class, $data);
        self::assertContainsOnlyInstancesOf(WatchProvider::class, $data);
    }
}
