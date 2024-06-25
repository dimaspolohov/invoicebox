<?php

namespace App\Http\Controllers;

use Exception;
use App\Http\Requests\OrderCreateRequest;
use App\Services\AirportApi\OrderService;
use App\Services\InvioceboxApi\Entities\Customer;
use App\Services\InvioceboxApi\Entities\Order as IBOrder;
use App\Services\InvioceboxApi\OrderService as IBOrderService;
use Illuminate\Http\JsonResponse;
use Invoicebox\Contracts\Models\OrderResponseInterface;

class OrderController extends Controller
{
    public function __construct(
        protected readonly OrderService $orderService,
        protected readonly IBOrderService $IBOrderService,
    ) {
    }

    /**
     * @throws Exception
     */
    public function create(OrderCreateRequest $request): JsonResponse
    {
        try {
            $order = $this->orderService->buildOrderRequest($request)->create();
        } catch (Exception $exception) {
            throw new Exception('Ошибка создания заказа в AllAirports: ' . $exception->getMessage());
        }

        if (!empty($order->id)) {
            try {
                $IBOrder = $this->IBOrderService->create(new IBOrder(
                    merchantId: config('app.invoicebox.shop_id'),
                    airportOrder: $order,
                    currency: config('app.invoicebox.currency'),
                    language: config('app.invoicebox.language'),
                    description: 'Оплата бизнес-зала по заказу №' . $order->id,
                    type: config('app.invoicebox.order_type'),
                    paymentType: config('app.invoicebox.payment_type'),
                    successUrl: route('order.show', ['orderId' => $order->id]),
                    notificationUrl: route('order.confirm', ['orderId' => $order->id]),
                    returnUrl: route('home'),
                    failUrl: route('order.show', ['orderId' => $order->id]),
                    expirationIncrement: config('app.invoicebox.expiration_increment'),
                    customer: new Customer(
                        name: $request->contactName,
                        phone: $request->contactPhone,
                        email: $request->contactEmail,
                        type: 'private' // legal - юр. лицо / private - частное лицо
                    ),
                    vatAmount: 20,
                    vatCode: config('app.invoicebox.vat_code'),
                    measure: config('app.invoicebox.measure'),
                    measureCode: config('app.invoicebox.measure_code'),
                    orderContainerId: $request->orderContainerId,
                ));

                return response()->json([
                    'url' => $IBOrder->getPaymentLink()
                ]);
            } catch (Exception $exception) {
                throw new Exception(
                    'Ошибка создания заказа в Инвойсбокс: ' .
                    $exception->getMessage(),
                    $exception->getCode()
                );
            }
        } else {
            throw new Exception('Заказ в AllAirports не имеет ID');
        }
    }
}
