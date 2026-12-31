<?php

namespace Tests\Feature\Requests\Credits;

use Astrotomic\Tmdb\Data\Credit;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\Credits;
use Tests\TestCase;

final class GetDetailsRequestTest extends TestCase
{
    #[Group('credits')]
    #[Group('getDetails')]
    #[DataProviderExternal(Credits::class, 'credit_ids')]
    public function test_response(string $id): void
    {
        $data = $this->tmdb->credits()->getDetails($id);

        self::assertInstanceOf(Credit::class, $data);
    }
}
