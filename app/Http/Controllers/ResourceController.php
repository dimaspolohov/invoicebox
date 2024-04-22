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
    )
    {
    }

    public function index(IndexResourcesRequest $request): Factory|View
    {
        if(isset($request->skip))
        {
            $this->resourceService->skip($request->skip);
        }

        if(isset($request->take))
        {
            $this->resourceService->take($request->take);
        }

        $resources = [];

        if(isset($request->pattern) && is_array($request->pattern))
        {
            foreach ($request->pattern as $pattern){
                $this->resourceService->addParam('pattern', $pattern);
                $resourcesNew = $this->resourceService->getAll();
                if(!is_null($resourcesNew)){
                    $resources = array_merge($resources, $resourcesNew);
                }
            }
        }

        if(empty($resources)){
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

        return view('room.index', compact('resource', 'features', 'order'));

        /*return $this->item(
            $resource,
            ResourceTransformer::class
        );*/
    }
}
