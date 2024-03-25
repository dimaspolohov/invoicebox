<?php

namespace App\Services\AirportApi;

use App\Services\AirportApi\Traits\ManagesToken;

class ApiService
{
    use ManagesToken;
    
    public function __construct(
        protected string $baseUrl
    )
    {
    }

    protected function prepareQueryString(array $params): string
    {
        return '?' . http_build_query($params);
    }

    protected function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    protected function getHeaders(): array
    {
        return ['Authorization' => 'Bearer '. $this->getToken()];
    }
}