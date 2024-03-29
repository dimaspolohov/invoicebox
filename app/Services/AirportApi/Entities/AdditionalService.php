<?php

namespace App\Services\AirportApi\Entities;

class AdditionalService
{
    public function __construct(
        public string $id,
        public ?string $resourceId,
        public ?array $rates = null,
        public ?string $code = null,
        public ?string $name = null,
        public ?string $kind = null,
        public ?string $type = null,
        public ?string $mode = null,
        public ?string $unit = null,
        public ?string $description = null,
        public ?array $fields = null,
    )
    {
    }
}