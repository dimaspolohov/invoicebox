<?php

namespace App\Services\AirportApi\Entities;

class Order
{
    public function __construct(
        public string $contactName,
        public int $total,
        public Resource $resource,
        public ?int $id,
    )
    {
    }
}