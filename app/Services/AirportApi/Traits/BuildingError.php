<?php

namespace App\Services\AirportApi\Traits;

trait BuildingError
{
    protected array $errors = [];
    public function addError(string $key, $value): void
    {
        $this->errors[$key] = $value;
    }

    public function getErrors(): string
    {
        return implode(', ', $this->errors);
    }
}
