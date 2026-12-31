<?php

namespace Tests\Feature\Requests\Collections;

use Astrotomic\Tmdb\Collections\CollectionCollection;
use Astrotomic\Tmdb\Data\Collection;
use Astrotomic\Tmdb\Requests\Collections\GetSearchRequest;
use Illuminate\Support\LazyCollection;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\Collections;
use Tests\TestCase;

final class GetSearchRequestTest extends TestCase
{
    #[Group('collections')]
    #[Group('search')]
    #[DataProviderExternal(Collections::class, 'collection_titles')]
    public function test_response(string $query): void
    {
        $data = $this->tmdb->collections()->getSearch($query);

        self::assertInstanceOf(CollectionCollection::class, $data);
        self::assertContainsOnlyInstancesOf(Collection::class, $data);
    }

    #[Group('collections')]
    #[Group('search')]
    public function test_pagination(): void
    {
        $items = $this->tmdb->paginate(new GetSearchRequest('america'))->collect();

        self::assertInstanceOf(LazyCollection::class, $items);
        self::assertCount(35, $items);
        self::assertContainsOnlyInstancesOf(Collection::class, $items);
    }
}
