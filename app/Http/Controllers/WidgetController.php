<?php

namespace App\Http\Controllers;

use App\Services\AirportApi\OrganizationService;
use App\Services\AirportApi\ResourceService;
use Illuminate\Http\Request;

class WidgetController extends Controller
{
    public function __construct(
        protected readonly OrganizationService $organizationService,
        protected readonly ResourceService $resourceService,
    )
    {
    }

    public function show()
    {
        $resources = $this->resourceService->withMedia()->getAll();
        //$resource = $this->resourceService->withMedia()->get('3M9X');

        return view('index', compact('resources'));
    }

    public function search(Request $request)
    {
        $resources = $this->resourceService->withMedia()->getAll();

        return view('room.items', compact('resources'));
    }
}
