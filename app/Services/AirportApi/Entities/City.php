<?php

namespace App\Services\AirportApi\Entities;

class City
{
    public function __construct(
        public string $id,
        public ?string $code = '',
        public ?string $name = '',
        public ?string $zone = '',
        public ?string $country_id = '',
    )
    {
    }
}