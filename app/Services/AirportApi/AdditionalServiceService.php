<?php

namespace App\Services\AirportApi;

use App\Services\AirportApi\Entities\AdditionalService;
use Illuminate\Support\Facades\Http;
use App\Services\AirportApi\Traits\HasPagination;
use App\Services\AirportApi\Traits\HasFilter;

class AdditionalServiceService extends ApiService
{
    use HasPagination, HasFilter;

    public function __construct()
    {
        $this->baseUrl = config('app.airports_api.base_url') . 'resources';
    }

    public function getAll(string $code): ?array
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->get($this->baseUrl . $code . '/services' . $this->prepareQueryString($this->getQueryParameters()));

        if($response->status() >= 400 || !$response->json('data'))
        {
            return null;
        }

        $services = [];

        foreach($response['data'] as $s)
        {
            $services[] = new AdditionalService(
                id: $s['id'],
                resourceId: $s['resource']['id'],
                rates: $s['rates'],
                code: $s['code'],
                name: $s['name'],
                kind: $s['kind'],
                type: $s['type'],
                mode: $s['mode'],
                unit: $s['unit'],
                description: $s['discription'],
                fields: $s['fields'] ?? null,
            );
        }

        return $services;
    }

    protected function getQueryParameters(): array
    {
        return array_merge(
            $this->getPaginationOptions(),
            ['as' => 'Detailed'],
            $this->getFilterOptions(),
        );
    }
}