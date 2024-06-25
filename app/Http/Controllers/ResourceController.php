<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderCreateRequest;
use App\Http\Transformers\ResourceTransformer;
use App\Services\AirportApi\OrderService;
use App\Services\AirportApi\ResourceService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use App\Http\Requests\IndexResourcesRequest;

class ResourceController extends Controller
{
    public function __construct(
        protected readonly ResourceService $resourceService,
        protected readonly OrderService $orderService,
    ) {
    }

    public function index(IndexResourcesRequest $request): Factory|View
    {
        $this->resourceService->addParam('as', 'Detailed');
        $this->resourceService->addParam('ByKind', 'BusinessLounge');

        if (isset($request->skip)) {
            $this->resourceService->skip($request->skip);
        }

        if (isset($request->take)) {
            $this->resourceService->take($request->take);
        }

        if (isset($request->flightDirection)) {
            $this->resourceService->addParam('byFlightDirection', $request->flightDirection);
        }

        $resources = [];

        if (!empty($request->departureAirport)) {
            $this->resourceService->addParam('byCode', $request->departureAirport);
            $this->resourceService->addParam('byType', ['Departure', 'Any']);
            //$this->resourceService->addParam('byFlightDate', '2024-08-12T17:00:00+03:00');
            $resourcesDeparture = $this->resourceService->getAll();
            if (!is_null($resourcesDeparture)) {
                $resources = array_merge($resources, $resourcesDeparture);
            }
        }

        if (!empty($request->arrivalAirport)) {
            $this->resourceService->addParam('byCode', $request->arrivalAirport);
            $this->resourceService->addParam('byType', 'Arrival', 'Any');
            //$this->resourceService->addParam('byFlightDate', '2024-08-12T18:00:00+03:00');
            $resourcesArrival = $this->resourceService->getAll();
            if (!is_null($resourcesArrival)) {
                $resources = array_merge($resources, $resourcesArrival);
            }
        }

        if (empty($resources)) {
            throw new \Exception('Бизнес залы не найдены');
        }

        return view('room.items', compact('resources'));

        /*return $this->collection(
            collect($resources),
            ResourceTransformer::class
        );*/
    }

    public function show(string $code, OrderCreateRequest $request): Factory|View
    {
        $resource = $this->resourceService->withMedia()->get($code);

        $order = $this->orderService->buildOrderRequest($request)->onlyRate()->create();

        $features = config('features');

        return view('room.index', compact('resource', 'features', 'order', 'request'));

        /*return $this->item(
            $resource,
            ResourceTransformer::class
        );*/
    }
}
