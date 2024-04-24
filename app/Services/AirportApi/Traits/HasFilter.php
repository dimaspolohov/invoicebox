<?php

namespace App\Services\AirportApi\Traits;

trait HasFilter
{
    protected array $params = [];

    public function addParam(string $key, $value): void
    {
        $this->params[$key] = $value;
    }

    public function getFilterOptions(): array
    {
        return $this->params;
    }

    abstract public function getQueryParameters(): array;
}
