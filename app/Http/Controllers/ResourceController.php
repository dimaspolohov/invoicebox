<?php

namespace App\Http\Controllers;

use App\Http\Transformers\ResourceTransformer;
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

        if(isset($request->pattern))
        {
            $this->resourceService->addParam('pattern', $request->pattern);
        }

        $resources = $this->resourceService->getAll();

        return view('room.items', compact('resources'));

        /*return $this->collection(
            collect($resources),
            ResourceTransformer::class
        );*/
    }

    public function show(string $code): Factory|View
    {
        $resource = $this->resourceService->withMedia()->withRates()->withAdditionalServices()->get($code);

        $features = config('features');

        return view('room.index', compact('resource', 'features'));

        /*return $this->item(
            $resource,
            ResourceTransformer::class
        );*/
    }
}
