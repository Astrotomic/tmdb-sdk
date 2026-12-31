<?php

namespace Tests\Datasets;

final class People
{
    public static function person_ids(): iterable
    {
        foreach (collect([
            11669,
            2628,
            55636,
            27319,
            138,
            1424896,
            13304,
            149,
            2080845,
            1389609,
            1206190,
            1599143,
            1542917,
            589970,
            547,
            1547309,
            2014532,
            6384,
        ])->unique()->sort()->values() as $value) {
            yield [$value];
        }
    }
}
