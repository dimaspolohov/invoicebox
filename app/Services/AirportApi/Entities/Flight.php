<?php

namespace App\Services\AirportApi\Entities;

class Flight
{
    public function __construct(
        public string $number,
        public string $type,
        public string $date,
        public string $cityCode,
    )
    {
    }

    public function toArray(): array
    {
        return [
            'city' => [
                'id' => $this->cityCode
            ],
            'type' => $this->type,
            'date' => $this->date,
            'number' => $this->number,
        ];
    }
}