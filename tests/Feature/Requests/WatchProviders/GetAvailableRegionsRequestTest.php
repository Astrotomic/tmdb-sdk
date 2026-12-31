<?php

namespace Tests\Feature\Requests\WatchProviders;

use Astrotomic\Tmdb\Collections\RegionCollection;
use Astrotomic\Tmdb\Data\Region;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

final class GetAvailableRegionsRequestTest extends TestCase
{
    #[Group('watchProviders')]
    #[Group('getAvailableRegions')]
    public function test_response(): void
    {
        $data = $this->tmdb->watchProviders()->getAvailableRegions();

        self::assertInstanceOf(RegionCollection::class, $data);
        self::assertContainsOnlyInstancesOf(Region::class, $data);
    }
}
