<?php

namespace App\Http\Transformers;

use App\Services\AirportApi\Entities\Resource;

class ResourceTransformer extends Transformer
{
    public function transform(Resource $item): array
    {
        return [
            'id' => $item->id,
            'code' => $item->code,
            'name' => $item->name,
            'type' => $item->type,
            'kind' => $item->kind,
            'mode' => $item->mode,
            'flight_direction' => $item->flightDirection,
            'terminal' => $item->terminal,
            'location' => $item->location,
            'schedule' => $item->schedule,
            'phone' => $item->phone,
            'description' => $item->description,
            'features' => $item->features,
            //'airport' => $item->airport ? $this->includeItem($item->airport, 'airport', AirportTransformer::class) : null,
            //'organization' => $item->organization ? $this->includeItem($item->organization, 'organization', OrganizationTransformer::class) : null,
        ];
    }
}
