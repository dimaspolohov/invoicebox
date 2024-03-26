<?php

namespace App\Http\Controllers;

use App\Http\Transformers\OrganizationTransformer;
use App\Services\AirportApi\OrganizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class OrganizationController extends Controller
{
    public function __construct(
        protected readonly OrganizationService $organizationService,
    )
    {
    }

    public function index(): Response|JsonResponse
    {
        $organizations = $this->organizationService->getAll();

        if(!$organizations)
        {
            return response(null, 404);
        }

        return $this->collection(
            collect($organizations),
            OrganizationTransformer::class
        );
    }

    public function show(string $code): Response|JsonResponse
    {
        $organization = $this->organizationService->get($code);

        if(!$organization)
        {
            return response(null, 404);
        }

        return $this->item(
            $organization,
            OrganizationTransformer::class
        );
    }
}
