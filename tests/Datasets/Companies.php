<?php

namespace Tests\Datasets;

final class Companies
{
    public static function company_ids(): iterable
    {
        foreach (collect([
            5,
            420,
            222330,
            562,
            3627,
            7394,
            14654,
            19177,
            23243,
            176762,
            7505,
            53462,
        ])->unique()->sort()->values() as $value) {
            yield [$value];
        }
    }
}
