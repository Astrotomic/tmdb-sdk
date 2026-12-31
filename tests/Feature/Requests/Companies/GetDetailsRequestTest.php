<?php

namespace Tests\Feature\Requests\Companies;

use Astrotomic\Tmdb\Data\Company;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use PHPUnit\Framework\Attributes\Group;
use Tests\Datasets\Companies;
use Tests\TestCase;

final class GetDetailsRequestTest extends TestCase
{
    #[Group('companies')]
    #[Group('getDetails')]
    #[DataProviderExternal(Companies::class, 'company_ids')]
    public function test_response(int $id): void
    {
        $data = $this->tmdb->companies()->getDetails($id);

        self::assertInstanceOf(Company::class, $data);
    }
}
