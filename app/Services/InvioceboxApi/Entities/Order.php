<?php

namespace App\Services\InvioceboxApi\Entities;

class Order
{
    public function __construct(
        public string $orderId,

        public string $merchantId,
        public string $currency,
        public string $language,
        public string $successUrl,
        public string $returnUrl,
        public \DateTime $expirationDay,
        public Customer $customer,
        public ?string $orderContainerId = '',
        public ?string $notificationUrl = '',
        public ?string $failUrl = '',
    )
    {
    }
}