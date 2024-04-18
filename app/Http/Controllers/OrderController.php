<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderCreateRequest;
use App\Services\AirportApi\OrderService;
use App\Services\InvioceboxApi\Entities\Customer;
use App\Services\InvioceboxApi\Entities\Order;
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
        $this->orderService->addParam('rate', 'true');

        $params = [
            'type' => 'Standard',
            'contract' => [
                'id' => '41d0269c-fa6d-403f-a78a-9523e87cb4c1'
            ],
            'resources' => [
                [
                    'resource' => [
                        'id' => $request->resourceID
                    ],
                    'flights' => [
                        [
                            'city' => [
                                'id' => $request->cityID
                            ],
                            /*'type' => 'Departure',
                            'date' => '2024-05-04T20:15:00.000+03:00',
                            'number' => 'AA12345',*/
                        ]
                    ]
                ]
            ],
            'contactName' => $request->contactName,
            'contactEmail' => $request->contactEmail,
            'contactPhone' => $request->contactPhone,
        ];

        //dd(json_encode($params));

        //$order = $this->orderService->create($params);

        $IBOrder = $this->IBOrderService->create(new Order(
            orderId: 'Order ID',
            merchantId: config('app.invoicebox.shop_id'),
            currency: 'RUB',
            language: 'ru',
            successUrl: route('success'),
            returnUrl: route('home'),
            expirationDay: new \DateTime(date('d-m-Y', strtotime("+1 week"))),
            customer: new Customer(
                name: $request->contactName,
                phone: $request->contactPhone,
                email: $request->contactPhone,
                type: 'legal' // legal - частное лицо / private - юр. лицо
            ),
            orderContainerId: $request->orderContainerId,
        ));
    }
}
