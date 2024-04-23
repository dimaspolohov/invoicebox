<?php

namespace App\Services\InvioceboxApi\Entities;

use DateTime;
use \App\Services\AirportApi\Entities\Order as AirportOrder;

class Order
{
    public function __construct(
        public string $merchantId,
        public AirportOrder $airportOrder,
        public string $currency,
        public string $language,
        public string $description,
        public string $successUrl,
        public string $type,
        public string $paymentType,
        public string $returnUrl,
        public string $expirationIncrement,
        public Customer $customer,
        public ?int $vatAmount = 0,
        public ?string $vatCode = '',
        public ?string $measure = '',
        public ?int $measureCode = 796,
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