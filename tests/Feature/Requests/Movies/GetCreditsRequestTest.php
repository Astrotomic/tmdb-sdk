<?php

namespace Tests\Feature\Requests\Movies;

use Astrotomic\Tmdb\Data\PersonCredit;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\Movies;
use Tests\TestCase;

final class GetCreditsRequestTest extends TestCase
{
    #[Group('movies')]
    #[Group('getCredits')]
    #[DataProviderExternal(Movies::class, 'movie_ids')]
    public function test_response(int $id): void
    {
        $data = $this->tmdb->movies()->getCredits($id);

        self::assertIsInt($data->id);
        self::assertContainsOnlyInstancesOf(PersonCredit::class, $data->cast);
        self::assertContainsOnlyInstancesOf(PersonCredit::class, $data->crew);
    }
}
