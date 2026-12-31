<?php

namespace Tests\Datasets;

final class Collections
{
    public static function collection_ids(): iterable
    {
        foreach (collect([
            1010712,
            529892,
            558216,
            531330,
            531241,
            544669,
            618529,
            2150,
            256322,
            173710,
            386382,
            10,
            230,
        ])->unique()->sort()->values() as $value) {
            yield [$value];
        }
    }

    public static function collection_titles(): iterable
    {
        foreach (collect([
            'Iron Man',
            'Minions',
            'Shrek',
        ])->unique()->sort()->values() as $value) {
            yield [$value];
        }
    }
}
