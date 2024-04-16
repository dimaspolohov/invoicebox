<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderCreateRequest;
use App\Services\AirportApi\OrderService;
use App\Services\OrderService as IBOrderService;

class OrderController extends Controller
{
    public function __construct(
        protected readonly OrderService $orderService,
    )
    {
    }

    public function create(OrderCreateRequest $request)
    {
        $this->orderService->addParam('rate', 'true');

        $params = [
            'type' => 'Standard',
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
                            'type' => 'Departure',
                            'date' => '2022-03-04T20:15:00+03:00',
                            'number' => 'NDJ37S',
                        ]
                    ]
                ]
            ],
            'contactName' => $request->contactName,
            'contactEmail' => $request->contactEmail,
            'contactPhone' => $request->contactPhone,
        ];

        //dd(json_encode($params));

        $order = $this->orderService->create($params);
    }
}
