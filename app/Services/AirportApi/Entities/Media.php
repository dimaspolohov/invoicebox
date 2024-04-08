<?php

namespace App\Services\AirportApi\Entities;

class Media
{
    public function __construct(
        public string $id,
        public string $name,
        public string $fileId,
        public int $index,
        public string $path,
        public ?string $description = null,
    )
    {
    }
}