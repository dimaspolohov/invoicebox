<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderCreateRequest;
use App\Services\AirportApi\Entities\Contact;
use App\Services\AirportApi\Entities\Flight;
use App\Services\AirportApi\Entities\Passanger;
use App\Services\AirportApi\OrderService;
use App\Services\AirportApi\Entities\OrderRequest;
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

    public function create(OrderCreateRequest $request)
    {
        $order = $this->orderService->buildOrderRequest($request)->create();

        $IBOrder = $this->IBOrderService->create(new IBOrder(
            orderId: 'Order ID', // Из Апи аэропортов получить
            merchantId: config('app.invoicebox.shop_id'),
            currency: 'RUB',
            language: 'ru',
            successUrl: route('success'),
            returnUrl: route('home'),
            expirationIncrement: '+1 week',
            customer: new Customer(
                name: $request->contactName,
                phone: $request->contactPhone,
                email: $request->contactEmail,
                type: 'legal' // legal - частное лицо / private - юр. лицо
            ),
            orderContainerId: $request->orderContainerId,
        ));
    }
}
