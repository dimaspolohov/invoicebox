<?php

namespace App\Services\AirportApi\Traits;

use Exception;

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


    public function errorsHandler($response, $message): Exception
    {
        if (!empty($response->json()['errors'])) {
            foreach ($response->json()['errors'] as $key => $error) {
                $this->addError($key, $error[0]);
            }
            return new Exception($this->getErrors());
        } else {
            return new Exception('Error order creation');
        }
    }
}
