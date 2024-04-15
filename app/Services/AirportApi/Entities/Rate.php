<?php

namespace App\Services\AirportApi\Entities;

class Rate
{
    public function __construct(
        public string $id,
        public string $code,
        public string $name,
        public string $type,
        public string $kind,
        public string $flightDirection,
        public string $bookableFrom,
        public string $bookableTill,
        public string $validFrom,
        public string $validTill,
        public string $validFromTime,
        public string $validTillTime,
        public array $validDays,
        public array $costs,
    )
    {
    }
}