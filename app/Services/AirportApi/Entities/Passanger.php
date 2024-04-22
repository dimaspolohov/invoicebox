<?php

namespace App\Services\AirportApi\Entities;

class Passanger
{
    public function __construct(
        public string $fullName,
    )
    {
    }

    public function getName()
    {
        return explode(' ', $this->fullName)[0];
    }

    public function getSurname()
    {
        return explode(' ', $this->fullName)[1];
    }
}