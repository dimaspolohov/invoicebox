<?php

namespace App\Services\AirportApi\Entities;

class Organization
{
    public function __construct(
        public string $id,
        public ?string $code = null,
        public ?string $name = null,
        public ?string $type = null,
        public ?City $city = null,
    )
    {
    }
}