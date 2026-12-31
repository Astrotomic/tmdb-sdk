<?php

namespace Tests\Feature\Requests\Collections;

use Astrotomic\Tmdb\Data\Collection;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\Collections;
use Tests\TestCase;

final class GetDetailsRequestTest extends TestCase
{
    #[Group('collections')]
    #[Group('getDetails')]
    #[DataProviderExternal(Collections::class, 'collection_ids')]
    public function test_response(int $id): void
    {
        $data = $this->tmdb->collections()->getDetails($id);

        self::assertInstanceOf(Collection::class, $data);
    }
}
