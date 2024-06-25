<?php

namespace App\Services\InvioceboxApi;

use Exception;
use Invoicebox\Invoicebox;
use Invoicebox\V3\Models\OrderData;
use Invoicebox\V3\Models\Customer;
use Invoicebox\V3\Models\CartItem;
use App\Services\InvioceboxApi\Entities\Order;
use Invoicebox\Contracts\Models\OrderResponseInterface;

class OrderService
{
    public function __construct(
        protected readonly Invoicebox $invoicebox,
    ) {
    }

    public function get(string $id): OrderResponseInterface
    {
        return $this->invoicebox->Order()->getOrder($id);
    }

    /**
     * @throws Exception
     */
    public function create(Order $order): array|OrderResponseInterface
    {
        $orderData = new OrderData();

        try {
            $orderData->setMerchantId($order->merchantId);
            $orderData->setOrderId($order->airportOrder->id);
            $orderData->setCurrency($order->currency);
            $orderData->setLanguage($order->language);
            $orderData->setExpirationDate($order->getExpiryDate());
            $orderData->setDescription($order->description);
            $orderData->setCustomerData($this->createCustomer($order));
            $orderData->setBasket([$this->createCartItem($order)]);
            $orderData->setTotalAmount($order->airportOrder->total);
            $orderData->setTotalVatAmount($order->vatAmount);

            if (!empty($order->orderContainerId)) {
                $orderData->setParentId($order->orderContainerId);
            }

            $orderData->setUrls([
                "notificationUrl" => $order->notificationUrl,
                "successUrl" => $order->successUrl,
                "failUrl" => $order->failUrl,
                "returnUrl" => $order->returnUrl,
            ]);

            return $this->invoicebox->Order()->createOrder($orderData);
        } catch (\Exception $exception) {
            throw new Exception($exception->getMessage(), $exception->getCode());
        }
    }

    /**
     * @throws Exception
     */
    protected function createCartItem(Order $order): CartItem
    {
        try {
            $basketItem = new CartItem();
            $basketItem->setSKU($order->airportOrder->resource->id);
            $basketItem->setName('Услуга бронирование бизнес-зала ' . $order->airportOrder->resource->name);
            $basketItem->setQuantity(1);
            $basketItem->setItemAmount($order->airportOrder->total);
            $basketItem->setTotalAmount($order->airportOrder->total);
            $basketItem->setItemAmountWithoutVat($order->airportOrder->total);
            $basketItem->setTotalVatAmount($order->vatAmount);
            $basketItem->setVatCode($order->vatCode);
            $basketItem->setMeasure($order->measure);
            $basketItem->setMeasureCode($order->measureCode);
            $basketItem->setType($order->type); // service - сервис, commodity - товар
            $basketItem->setPaymentType($order->paymentType); // full_prepayment, prepayment, advance, full_payment

            return $basketItem;
        } catch (Exception $exception) {
            throw new Exception($exception->getMessage(), $exception->getCode());
        }
    }

    /**
     * @throws Exception
     */
    protected function createCustomer(Order $order): Customer
    {
        try {
            $customerItem = new Customer();
            $customerItem->setName($order->customer->name);
            $customerItem->setPhone($order->customer->phone);
            $customerItem->setEmail($order->customer->email);
            $customerItem->setInn($order->customer->inn);
            $customerItem->setAddress($order->customer->address);
            $customerItem->setType($order->customer->type);

            return $customerItem;
        } catch (Exception $exception) {
            throw new Exception($exception->getMessage(), $exception->getCode());
        }
    }
}
