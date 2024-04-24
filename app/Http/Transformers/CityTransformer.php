<?php

namespace App\Http\Transformers;

use App\Services\AirportApi\Entities\City;

class CityTransformer extends Transformer
{
    public function transform(City $item): array
    {
        return [
            'id' => $item->id,
            'name' => $item->name,
        ];
    }
}
