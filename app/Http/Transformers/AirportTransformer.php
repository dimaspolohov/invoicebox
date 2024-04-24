<?php

namespace App\Http\Transformers;

use App\Services\AirportApi\Entities\Airport;

class AirportTransformer extends Transformer
{
    public function transform(Airport $item): array
    {
        return [
            'id' => $item->id,
            'code' => $item->code,
            'name' => $item->name,
            'zone' => $item->zone,
        ];
    }
}
