<?php

namespace App\Services\AirportApi;

use App\Services\AirportApi\Entities\Airport;
use App\Services\AirportApi\Entities\Organization;
use App\Services\AirportApi\Entities\Resource;
use Illuminate\Support\Facades\Http;
use App\Services\AirportApi\Traits\HasPagination;
use App\Services\AirportApi\Traits\HasFilter;

class RateService extends ApiService
{
    use HasPagination, HasFilter;

    public function __construct(string $apiBaseUrl)
    {
        $this->baseUrl = $apiBaseUrl . 'rates';
    }

    public function get(string $code): ?Organization
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->get($this->baseUrl . '/' . $code);
        
        if($response->status() >= 400)
        {
            return null;
        }

        $resource =  new Resource(
            id: $response['id'],
            code: $response['code'],
            name: $response['name'],
            type: $response['type'],
            kind: $response['kind'],
            mode: $response['mode'],
            flightDirection: $response['flightDirection'],
        );

        if($airport = $response['airport'] ?? null)
        {
            $resource->setAirport(new Airport(
                id: $airport['id'],
                code: $airport['code'] ?? null,
                name: $airport['name'] ?? null,
                zone: $airport['zone'] ?? null,
            ));
        }

        if($organization = $response['organization'] ?? null)
        {
            $resource->setOrganization(new Organization(
                id: $organization['id'],
                code: $organization['code'] ?? null,
                name: $organization['name'] ?? null,
                type: $organization['type'] ?? null,
            ));
        }

        return $resource;
    }

    public function getAll(): ?array
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->get($this->baseUrl . $this->prepareQueryString($this->getQueryParameters()));

        if($response->status() >= 400 || !$response->json('data'))
        {
            return null;
        }

        $resources = [];

        foreach($response['data'] as $r)
        {
            $resource =  new Resource(
                id: $r['id'],
                code: $r['code'],
                name: $r['name'],
                type: $r['type'],
                kind: $r['kind'],
                mode: $r['mode'],
                flightDirection: $r['flightDirection'],
            );
    
            if($airport = $r['airport'] ?? null)
            {
                $resource->setAirport(new Airport(
                    id: $airport['id'],
                    code: $airport['code'] ?? null,
                    name: $airport['name'] ?? null,
                    zone: $airport['zone'] ?? null,
                ));
            }
    
            if($organization = $r['organization'] ?? null)
            {
                $resource->setOrganization(new Organization(
                    id: $organization['id'],
                    code: $organization['code'] ?? null,
                    name: $organization['name'] ?? null,
                    type: $organization['type'] ?? null,
                ));
            }

            $resources[] = $resource;
        }

        return $resources;
    }

    protected function getQueryParameters(): array
    {
        return array_merge(
            $this->getPaginationOptions(),
            $this->getFilterOptions(),
        );
    }
}