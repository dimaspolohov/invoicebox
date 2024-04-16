<?php

namespace App\Services\AirportApi\Traits;

trait HasRate
{
    protected array $params = [];

    public function addParam(string $key, $value): void
    {
        $this->params[$key] = $value;
    }

    public function getParams(): array
    {
        return $this->params;
    }

    abstract function getQueryParameters(): array;
}