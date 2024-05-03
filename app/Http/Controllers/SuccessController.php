<?php

namespace App\Http\Controllers;

use Exception;
use App\Services\AirportApi\OrderService;
use App\Http\Requests\OrderNotificationRequest;
use App\Services\InvioceboxApi\OrderService as IBOrderService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class SuccessController extends Controller
{
    public function __construct(
        protected readonly OrderService $orderService,
        protected readonly IBOrderService $IBOrderService,
    ) {
    }

    /**
     * @throws Exception
     */
    public function index(string $orderId, OrderNotificationRequest $request): JsonResponse
    {
        Log::debug('Isset order notification: ' . print_r($request, true));
        try {
            $order = $this->IBOrderService->get($request->id);
            Log::debug('Invoicebox order received: ' . print_r($order, true));

            if ($order->get('status') == 'completed') {
                Log::debug('Invoicebox order status: ' . $order->get('status'));
                $this->orderService->mode('Offline');
                $this->orderService->type('Card');
                $result = $this->orderService->pay($orderId);
                Log::debug('AllAirports order mark as payed: ' . print_r($result, true));
            }
        } catch (Exception $exception) {
            Log::debug($exception->getMessage());
        }

        return response()->json([
            'success' => true
        ]);
    }

    /**
     * @throws Exception
     */
    public function show(string $orderId): Factory|View
    {
        $order = $this->orderService->getOne($orderId);
        if ($order->isPayed()) {
            return view('success', compact('order'));
        } else {
            return view('fail', compact('order'));
        }
    }
}
