<?php

namespace App\Services\AirportApi;

use App\Services\AirportApi\Entities\Resource;
use App\Services\AirportApi\Traits\HasRate;
use Illuminate\Support\Facades\Http;

class OrderService extends ApiService
{
    use HasRate;

    public function __construct()
    {
        $this->baseUrl = config('app.airports_api.base_url') . 'orders';
    }

    public function create(array $params): ?Resource
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->post($this->baseUrl . $this->prepareQueryString($this->getQueryParameters()), $params);

        dd($response);

        if($response->status() >= 400)
        {
            return null;
        }

        $resource =  $this->buildResource($response->json());

        return $resource;
    }

    function getQueryParameters(): array
    {
        return $this->getParams();
    }
}