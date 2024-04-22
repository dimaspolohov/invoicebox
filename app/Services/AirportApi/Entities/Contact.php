<?php

namespace App\Services\AirportApi\Entities;

class Contact
{
    public function __construct(
        public string $name,
        public string $phone,
        public string $email,
    )
    {
    }
}