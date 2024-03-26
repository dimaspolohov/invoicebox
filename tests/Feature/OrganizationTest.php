<?php

namespace Tests\Feature;

use App\Services\AirportApi\OrganizationService;
use Tests\TestCase;

class OrganizationTest extends TestCase
{
    public function test_can_get_organization_by_code(): void
    {
        $service = new OrganizationService(config('app.airports_api.base_url'));

        $organization = $service->get('AGN0022');

        $this->assertNotNull($organization);
    }

    public function test_can_get_organizations(): void
    {
        $service = new OrganizationService(config('app.airports_api.base_url'));

        $organizations = $service->getAll();

        $this->assertNotNull($organizations);
    }
}
