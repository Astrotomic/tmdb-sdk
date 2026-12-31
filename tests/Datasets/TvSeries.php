<?php

namespace Tests\Datasets;

final class TvSeries
{
    public static function tv_series_ids(): iterable
    {
        foreach (collect([
            1399,
            1408,
            71712,
            1622,
            71790,
            76479,
            60735,
            2691,
            2224,
            94997,
            32726,
            44217,
            918,
            63770,
            62313,
            59941,
            209867,
            1396,
            37854,
        ])->unique()->sort()->values() as $value) {
            yield [$value];
        }
    }
}
