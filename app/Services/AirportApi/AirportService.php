<?php

namespace App\Services\AirportApi;

use App\Services\AirportApi\Entities\Airport;
use App\Services\AirportApi\Entities\City;
use App\Services\AirportApi\Entities\Organization;
use Illuminate\Support\Facades\Http;
use App\Services\AirportApi\Traits\HasPagination;
use App\Services\AirportApi\Traits\HasFilter;

class AirportService extends ApiService
{
    use HasPagination, HasFilter;

    protected CityService $cityService;

    public function __construct()
    {
        $this->baseUrl = config('app.airports_api.base_url') . 'airports';

        $this->cityService = new CityService();
    }

    public function get(string $code): ?Airport
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->get($this->baseUrl . '/' . $code);;
        
        if($response->status() >= 400)
        {
            return null;
        }

        return new Airport(
            id: $response['id'],
            code: $response['code'],
            name: $response['name'],
            zone: $response['zone'],
            city: $this->cityService->get($response['city']['id'])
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
            $organizations[] = new Airport(
                id: $o['id'],
                code: $o['code'],
                name: $o['name'],
                zone: $o['zone'],
                city: new City(
                    id: $o['city']['id'],
                )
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