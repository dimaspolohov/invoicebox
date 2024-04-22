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
    protected OrganizationService $organizationService;
    protected AirportService $airportService;
    protected AdditionalServiceService $additionalServicesService;
    protected RatesService $ratesService;

    protected bool $loadMedia = false;
    protected bool $loadAdditionalServices = false;
    protected bool $loadRates = false;

    public function __construct()
    {
        $this->baseUrl = config('app.airports_api.base_url') . 'resources';
        $this->mediaService = new MediaService();
        $this->organizationService = new OrganizationService();
        $this->airportService = new AirportService();
        $this->additionalServicesService = new AdditionalServiceService();
        $this->ratesService = new RatesService();
    }

    public function get(string $code): ?Resource
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->get($this->baseUrl . '/' . $code);

        if($response->status() >= 400)
        {
            return null;
        }

        return $this->buildResource($response->json());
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
            terminal: $args['terminal'],
            location: $args['location'],
            schedule: $args['schedule'],
            description: $args['description'],
            features: $args['features'],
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

        if($this->loadRates)
        {
            $rates = $this->ratesService->getAll($resource->code);
            if($rates)
            {
                $resource->addRates($rates);
            }
        }

        if($airport = $args['airport'] ?? null)
        {
            $airport = $this->airportService->get($airport['id']);
            $resource->setAirport($airport);
        }

        if($organization = $args['organization'] ?? null)
        {
            $organization = $this->organizationService->get($organization['id']);
            $resource->setOrganization($organization);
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

    public function withRates($load = true): self
    {
        $this->loadRates = $load;
        return $this;
    }
}