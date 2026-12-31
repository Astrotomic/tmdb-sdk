<?php

namespace Tests\Datasets;

final class Credits
{
    public static function credit_ids(): iterable
    {
        foreach (collect([
            '52fe4247c3a36847f8011cf9',
            '52fe4252c3a36847f8015399',
            '52fe425bc3a36847f80181c1',
            '52fe425cc3a36847f801836f',
            '52fe425cc3a36847f80184f5',
            '52fe4283c3a36847f8024c85',
            '52fe42e7c3a36847f802b8a1',
            '52fe42ebc3a36847f802cf67',
        ])->unique()->sort()->values() as $value) {
            yield [$value];
        }
    }
}
