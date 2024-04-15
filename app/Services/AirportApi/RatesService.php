<?php

namespace App\Services\AirportApi;

use App\Services\AirportApi\Entities\Airport;
use App\Services\AirportApi\Entities\Media;
use App\Services\AirportApi\Entities\Organization;
use App\Services\AirportApi\Entities\Rate;
use App\Services\AirportApi\Entities\Resource;
use Illuminate\Support\Facades\Http;
use App\Services\AirportApi\Traits\HasPagination;
use App\Services\AirportApi\Traits\HasFilter;

class RatesService extends ApiService
{
    use HasPagination, HasFilter;

    protected string $fileBaseUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.airports_api.base_url') . 'resources';
        $this->fileBaseUrl = config('app.airports_api.base_url') . 'files';
    }

    public function getAll(string $code): ?array
    {
        $response = Http::withHeaders($this->getHeaders())
                    ->get($this->baseUrl .'/'. $code . '/rates' . $this->prepareQueryString($this->getQueryParameters()));


        if($response->status() >= 400 || !$response->json('data'))
        {
            return null;
        }

        $rates = [];

        foreach($response['data'] as $m)
        {
            $rates[] = new Rate(
                id: $m['id'],
                code: $m['code'],
                name: $m['name'],
                type: $m['type'],
                kind: $m['kind'],
                flightDirection: $m['flightDirection'],
                bookableFrom: $m['bookableFrom'],
                bookableTill: $m['bookableTill'],
                validFrom: $m['validFrom'],
                validTill: $m['validTill'],
                validFromTime: $m['validFromTime'],
                validTillTime: $m['validTillTime'],
                validDays: $m['validDays'],
                costs: $m['costs'],
            );
        }

        return $rates;
    }

    protected function getQueryParameters(): array
    {
        return array_merge(
            $this->getPaginationOptions(),
            $this->getFilterOptions(),
        );
    }
}