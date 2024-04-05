<?php

namespace App\Services;

use Invoicebox\Invoicebox;

class OrderService
{
    public function __construct(
        protected readonly Invoicebox $invoicebox,
    )
    {
    }

    public function getOrder(string $id)
    {
        return $this->invoicebox->Order()->getOrder($id);        
    }
}