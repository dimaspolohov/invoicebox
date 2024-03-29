<?php

namespace App\Services\AirportApi;

use App\Services\AirportApi\Entities\Airport;
use App\Services\AirportApi\Entities\Organization;
use App\Services\AirportApi\Entities\Resource;
use Illuminate\Support\Facades\Http;
use App\Services\AirportApi\Traits\HasPagination;
use App\Services\AirportApi\Traits\HasFilter;
use App\Services\AirportApi\AdditionalServiceService;

class ResourceService extends ApiService
{
    use HasPagination, HasFilter;

    protected MediaService $mediaService;
    protected AdditionalServiceService $additionalServicesService;

    protected bool $loadMedia = false;
    protected bool $loadAdditionalServices = false;

    public function __construct(string $apiBaseUrl)
    {
        $this->baseUrl = $apiBaseUrl . 'resources';
        $this->mediaService = new MediaService($apiBaseUrl);
        $this->additionalServicesService = new AdditionalServiceService($apiBaseUrl);
    }

    public function get(string $code): ?Resource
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
            $resource =  $this->buildResource($r);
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

    protected function buildResource(array $args): Resource
    {
        $resource =  new Resource(
            id: $args['id'],
            code: $args['code'],
            name: $args['name'],
            type: $args['type'],
            kind: $args['kind'],
            mode: $args['mode'],
            flightDirection: $args['flightDirection'],
        );

        if($this->loadMedia)
        {
            $media = $this->mediaService->getAll($resource->code);
            if($media)
            {
                $resource->addMedia($media);
            }
        }

        if($this->loadAdditionalServices)
        {
            $services = $this->additionalServicesService->getAll($resource->code);
            if($services)
            {
                $resource->addAdditionalServices($services);
            }
        }

        if($airport = $args['airport'] ?? null)
        {
            $resource->setAirport(new Airport(
                id: $airport['id'],
                code: $airport['code'] ?? null,
                name: $airport['name'] ?? null,
                zone: $airport['zone'] ?? null,
            ));
        }

        if($organization = $args['organization'] ?? null)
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

    public function withMedia($load = true): self
    {
        $this->loadMedia = $load;
        return $this;
    }

    public function withAdditionalServices($load = true): self
    {
        $this->loadAdditionalServices = $load;
        return $this;
    }
}