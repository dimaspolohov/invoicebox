<?php

namespace App\Http\Controllers;

use App\Http\Transformers\ResourceTransformer;
use App\Services\AirportApi\ResourceService;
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

    public function index(IndexResourcesRequest $request): array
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

        $resources = $this->resourceService->withMedia()->getAll();

        if(!$resources)
        {
            return [];
        }

        return  $resources;

        /*return $this->collection(
            collect($resources),
            ResourceTransformer::class
        );*/
    }

    public function show(string $code): Response|JsonResponse
    {
        $resource = $this->resourceService->get($code);

        if(!$resource)
        {
            return response(null, 404);
        }

        return $this->item(
            $resource,
            ResourceTransformer::class
        );
    }
}
