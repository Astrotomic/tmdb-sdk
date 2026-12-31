<?php

namespace Tests\Feature\Requests\TvSeries;

use Astrotomic\Tmdb\Data\TvSeries;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\TvSeries as TvSeriesDataset;
use Tests\TestCase;

final class GetDetailsRequestTest extends TestCase
{
    #[Group('tvSeries')]
    #[Group('getDetails')]
    #[DataProviderExternal(TvSeriesDataset::class, 'tv_series_ids')]
    public function test_response(int $id): void
    {
        $data = $this->tmdb->tvSeries()->getDetails($id);

        self::assertInstanceOf(TvSeries::class, $data);
    }
}
