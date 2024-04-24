<?php

namespace App\Services\AirportApi\Traits;

trait HasPay
{
    protected string $mode = 'Offline';

    protected string $type = 'Card';

    public function mode(string $value): void
    {
        $this->mode = $value;
    }


    public function type(string $value): void
    {
        $this->type = $value;
    }

    public function getPaymentOptions(): array
    {
        return [
            'type' => $this->type,
            'mode' => $this->mode,
        ];
    }

    abstract public function getQueryParameters(): array;
}
