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
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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
        try {
            $order = $this->IBOrderService->get($request->id);
            if ($order->get('status') == 'completed') {
                Log::debug('Invoicebox order status: ' . $order->get('status'));
                $this->orderService->mode('Offline');
                $this->orderService->type('Card');
                $airportOrder = $this->orderService->pay($orderId);
                if ($airportOrder->isPayed()) {
                    Log::debug('AllAirports order mark as payed: ' . print_r($airportOrder, true));
                }
            }
        } catch (Exception $exception) {
            Log::debug($exception->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage()
            ]);
        }

        return response()->json([
            'status' => 'success'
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


    /**
     * @throws Exception
     */
    public function get(string $orderId): BinaryFileResponse
    {
        return $this->orderService->getVoucher($orderId);
    }
}
