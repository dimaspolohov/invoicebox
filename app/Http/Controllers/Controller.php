<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Routing\ResponseFactory;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function item(
        object|array $item,
        callable|string|object $transformer,
    ): Response|JsonResponse
    {
        $transformer = new $transformer();

        return $this->response($transformer->transform($item));
    }

    protected function collection(
        object $items,
        callable|string|object $transformer,
    ): Response|JsonResponse
    {
        $transformer = new $transformer();

        $response = ['data' => []];
        foreach ($items as $item)
        {
            $response['data'][] = $transformer->transform($item);
        }

        return $this->response($response);
    }

    protected function response(array|object $data = null): Response|JsonResponse
    {
        $response = app(ResponseFactory::class)->json($data);

        if ($data === null)
        {
            $response = $response->setContent(null);
        }

        return $response;
    }
}
