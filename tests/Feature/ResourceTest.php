<?php

namespace Tests\Feature;

use App\Services\AirportApi\ResourceService;
use Tests\TestCase;

class ResourceTest extends TestCase
{
    public function test_can_get_resources(): void
    {
        $service = new ResourceService(config('app.airports_api.base_url'));

        $resources = $service->getAll();

        $this->assertNotNull($resources);
    }

    public function test_can_get_resource_with_media(): void
    {
        $service = new ResourceService(config('app.airports_api.base_url'));

        $resource = $service->withMedia()->withAdditionalServices()->get('02Q3');

        $this->assertNotNull($resource);
        $this->assertNotNull($resource->getMedia());
    }
}
