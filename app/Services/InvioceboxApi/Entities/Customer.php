<?php

namespace App\Services\InvioceboxApi\Entities;

class Customer
{
    public function __construct(
        public string $name,
        public string $phone,
        public string $email,
        public ?string $inn = '',
        public ?string $address = '',
        public string $type = 'legal',
    )
    {
    }
}