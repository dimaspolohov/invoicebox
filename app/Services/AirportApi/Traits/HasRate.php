<?php

namespace App\Services\AirportApi\Traits;

trait HasRate
{
    protected array $params = [];

    public function setRate(): void
    {
        $this->params['rate'] = 'true';
    }

    public function getParams(): array
    {
        return $this->params;
    }

    abstract public function getQueryParameters(): array;
}
