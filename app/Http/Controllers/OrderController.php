<?php

namespace App\Http\Controllers;

use Exception;
use App\Http\Requests\OrderCreateRequest;
use App\Services\AirportApi\OrderService;
use App\Services\InvioceboxApi\Entities\Customer;
use App\Services\InvioceboxApi\Entities\Order as IBOrder;
use App\Services\InvioceboxApi\OrderService as IBOrderService;

class OrderController extends Controller
{
    public function __construct(
        protected readonly OrderService $orderService,
        protected readonly IBOrderService $IBOrderService,
    )
    {
    }

    /**
     * @throws Exception
     */
    public function create(OrderCreateRequest $request)
    {
        try {
            $order = $this->orderService->buildOrderRequest($request)->create();
        }catch (Exception $exception){
            throw new Exception('Ошибка создания заказа в AllAirports: '.$exception->getMessage());
        }

        if(!empty($order->id)){
            try {
                $IBOrder = $this->IBOrderService->create(new IBOrder(
                    merchantId: config('app.invoicebox.shop_id'),
                    airportOrder: $order,
                    currency: 'RUB',
                    language: 'ru',
                    description: 'Оплата бизнес-зала по заказу №'.$order->id,
                    successUrl: route('success'),
                    type: 'commodity',
                    paymentType: 'full_prepayment',
                    returnUrl: route('home'),
                    expirationIncrement: '+1 week',
                    customer: new Customer(
                        name: $request->contactName,
                        phone: $request->contactPhone,
                        email: $request->contactEmail,
                        type: 'private' // legal - юр. лицо / private - частное лицо
                    ),
                    vatAmount: 0,
                    vatCode: 'VATNONE',
                    measure: 'шт.',
                    measureCode: 796,
                    orderContainerId: $request->orderContainerId,
                ));
            }catch (Exception $exception){
                throw new Exception('Ошибка создания заказа в Инвойсбокс: '.$exception->getMessage(), $exception->getCode());
            }
        }
    }
}
