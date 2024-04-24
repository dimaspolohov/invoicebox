<?php

namespace App\Services\AirportApi\Traits;

trait HasPagination
{
    protected int $take = 5;

    protected int $skip = 0;

    public function take(int $take): self
    {
        $this->take = $take;
        return $this;
    }

    public function skip(int $skip): self
    {
        $this->skip = $skip;
        return $this;
    }

    public function getPaginationOptions(): array
    {
        return [
            'take' => $this->take,
            'skip' => $this->skip,
        ];
    }

    abstract public function getQueryParameters(): array;
}
