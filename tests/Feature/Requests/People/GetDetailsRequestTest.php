<?php

namespace Tests\Feature\Requests\People;

use Astrotomic\Tmdb\Data\Person;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\People;
use Tests\TestCase;

final class GetDetailsRequestTest extends TestCase
{
    #[Group('people')]
    #[Group('getDetails')]
    #[DataProviderExternal(People::class, 'person_ids')]
    public function test_response(int $id): void
    {
        $data = $this->tmdb->people()->getDetails($id);

        self::assertInstanceOf(Person::class, $data);
    }
}
