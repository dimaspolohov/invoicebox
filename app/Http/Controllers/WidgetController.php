<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexResourcesRequest;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class WidgetController extends Controller
{
    public function __construct(
        protected readonly ResourceController $resourceController,
    )
    {
    }

    public function index(): Factory|View
    {
        return view('index');
    }
}
