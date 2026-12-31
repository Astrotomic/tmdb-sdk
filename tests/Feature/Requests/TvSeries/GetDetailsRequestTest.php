<?php

namespace Tests\Feature\Requests\TvSeries;

use Astrotomic\Tmdb\Data\TvSeries;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\TvSeries;
use Tests\TestCase;

final class GetDetailsRequestTest extends TestCase
{
    #[Group('tvSeries')]
    #[Group('getDetails')]
    #[DataProviderExternal(TvSeries::class, 'tv_series_ids')]
    public function testResponse(int $id): void
    {
        $data = $this->tmdb->tvSeries()->getDetails($id);

        self::assertInstanceOf(TvSeries::class, $data);
    }
}
