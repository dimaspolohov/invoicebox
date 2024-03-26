<?php

namespace Tests\Feature;

use App\Services\AirportApi\ApiService;
use Tests\TestCase;

class ManagesTokenTest extends TestCase
{
    public function test_can_get_token(): void
    {
        $service = new ApiService(config('app.airports_api.auth_base_url'));

        $token = $service->getToken();

        $this->assertNotNull($token);
    }
}
