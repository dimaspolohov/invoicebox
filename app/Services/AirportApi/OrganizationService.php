<?php

namespace App\Services\AirportApi;

use App\Services\AirportApi\Entities\City;
use App\Services\AirportApi\Entities\Organization;
use Illuminate\Support\Facades\Http;

class OrganizationService extends ApiService
{

    public function __construct(string $apiBaseUrl)
    {
        $this->baseUrl = $apiBaseUrl . 'organizations';
    }

    protected int $take = 10;

    public function get(string $code): ?Organization
    {
        $response = Http::withHeader('Authorization', 'Bearer '. $this->getToken())
                    ->get($this->baseUrl . '/' . $code);
        
        if($response->status() >= 400)
        {
            return null;
        }

        return new Organization(
            id: $response['id'],
            code: $response['code'],
            name: $response['name'],
            type: $response['type'],
            city: new City(
                id: $response['city']['id'],
            )
        );
    }

    public function getAll(): ?array
    {
        $response = Http::withHeader('Authorization', 'Bearer '. $this->getToken())
                    ->get($this->baseUrl . $this->prepareQueryString(['pattern' => '', 'skip' => 0, 'take' => $this->take]));

        if(!$response->json('data'))
        {
            return null;
        }

        $organizations = [];

        foreach($response['data'] as $o)
        {
            $organizations[] = new Organization(
                id: $o['id'],
                code: $o['code'],
                name: $o['name'],
                type: $o['type'],
                city: new City(
                    id: $o['city']['id'],
                )
            );
        }

        return $organizations;
    }
}