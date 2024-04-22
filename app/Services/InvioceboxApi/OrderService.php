<?php

namespace App\Services\InvioceboxApi;

use Invoicebox\Invoicebox;
use Invoicebox\V3\Models\OrderData;
use \Invoicebox\V3\Models\Customer;
use App\Services\InvioceboxApi\Entities\Order;

class OrderService
{
    public function __construct(
        protected readonly Invoicebox $invoicebox,
    )
    {
    }

    public function get(string $id)
    {
        return $this->invoicebox->Order()->getOrder($id);
    }

    public function create(Order $order)
    {
        $orderData = new OrderData();

        try {
            $orderData->setMerchantId($order->merchantId);
            $orderData->setOrderId($order->orderId);

            if(!empty($order->orderContainerId)){
                $orderData->setParentId($order->orderContainerId);
            }

            $orderData->setCurrency($order->currency);
            $orderData->setLanguage($order->language);
            $orderData->setExpirationDate($order->getExpiryDate());

            $customerItem = new Customer();
            $customerItem->setName($order->customer->name);
            $customerItem->setPhone($order->customer->phone);
            $customerItem->setEmail($order->customer->email);
            $customerItem->setInn($order->customer->inn);
            $customerItem->setAddress($order->customer->address);
            $customerItem->setType($order->customer->type);
            $orderData->setCustomerData($customerItem);

            $orderData->setUrls([
                "notificationUrl" => $order->returnUrl,
                "successUrl" => $order->successUrl,
                "failUrl" => $order->failUrl,
                "returnUrl" => $order->returnUrl,
            ]);

            return $this->invoicebox->Order()->createOrder($orderData);
        }catch (\Exception $e){

        }

    }
}