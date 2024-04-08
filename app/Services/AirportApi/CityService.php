<?php

namespace App\Services\AirportApi;

use App\Services\AirportApi\Entities\Airport;
use App\Services\AirportApi\Entities\City;
use App\Services\AirportApi\Entities\Organization;
use Illuminate\Support\Facades\Http;
use App\Services\AirportApi\Traits\HasPagination;
use App\Services\AirportApi\Traits\HasFilter;

class CityService extends ApiService
{
    use HasPagination, HasFilter;

    public function __construct()
    {
        $this->baseUrl = config('app.airports_api.base_url') . 'cities';
    }

    public function get(string $code): ?City
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->get($this->baseUrl . '/' . $code);;
        
        if($response->status() >= 400)
        {
            return null;
        }

        return new City(
            id: $response['id'],
            code: $response['code'],
            name: $response['name'],
            zone: $response['zone'],
            country_id: $response['country']['id'],
        );
    }

    public function getAll(): ?array
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->get($this->baseUrl . $this->prepareQueryString($this->getQueryParameters()));

        if($response->status() >= 400 || !$response->json('data'))
        {
            return null;
        }

        $organizations = [];

        foreach($response['data'] as $o)
        {
            $organizations[] = new City(
                id: $response['id'],
                code: $response['code'],
                name: $response['name'],
                zone: $response['zone'],
                country_id: $response['country']['id'],
            );
        }

        return $organizations;
    }

    protected function getQueryParameters(): array
    {
        return array_merge(
            $this->getPaginationOptions(),
            $this->getFilterOptions(),
        );
    }
}