<?php

namespace App\Services\AirportApi\Entities;

class Order
{
    public function __construct(
        public string $contactName,
        public int $total,
        public string $status,
        public Resource $resource,
        public ?int $id,
    ) {
    }

    public function isPayed(): bool
    {
        if ($this->status == 'Paid' || $this->status == 'Confirmed') {
            return true;
        }
        return false;
    }
}
