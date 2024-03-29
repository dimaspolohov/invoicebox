<?php

namespace App\Services\AirportApi\Entities;

class Media
{
    public function __construct(
        public string $id,
        public string $name,
        public string $code,
        public string $fileId,
        public int $index,
        public string $description,
        public string $path,
    )
    {
    }
}