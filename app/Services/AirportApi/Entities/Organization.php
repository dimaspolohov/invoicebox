<?php

namespace App\Services\AirportApi\Entities;

class Organization
{
    public function __construct(
        public string $id,
        public string $code,
        public string $name,
        public string $type,
        public City $city,
    )
    {
    }
}