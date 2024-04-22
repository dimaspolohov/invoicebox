<?php

namespace App\Services\InvioceboxApi\Entities;

use DateTime;

class Order
{
    public function __construct(
        public string $orderId,
        public string $merchantId,
        public string $currency,
        public string $language,
        public string $successUrl,
        public string $returnUrl,
        public string $expirationIncrement,
        public Customer $customer,
        public ?string $orderContainerId = '',
        public ?string $notificationUrl = '',
        public ?string $failUrl = '',
    )
    {
    }

    /**
     * @throws \Exception
     */
    public function getExpiryDate(): DateTime
    {
        return new DateTime(date('d-m-Y', strtotime($this->expirationIncrement)));
    }
}