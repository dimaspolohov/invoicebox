<?php

namespace App\Http\Transformers;

use App\Services\AirportApi\Entities\Organization;

class OrganizationTransformer extends Transformer
{
    public function transform(Organization $item): array
    {
        return [
            'id' => $item->id,
            'name' => $item->name,
            'city' => $this->includeItem($item, 'city', CityTransformer::class),
        ];
    }
}
