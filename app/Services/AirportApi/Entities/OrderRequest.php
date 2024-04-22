<?php

namespace App\Services\AirportApi\Entities;

use App\Services\AirportApi\Entities\Passanger;
use App\Services\AirportApi\Entities\Contact;

class OrderRequest
{
    public function __construct(
        public string $contractId,
        public string $resourceId,
        public Flight $flight,
        public Passanger $passanger,
        public Contact $contact,
        public string $type = 'Standard',
    )
    {
    }

    public function toArray(): array
    {
        return [ // may be use transformer?
            'contract' => [
                'id' => $this->contractId
            ],
            'type' => $this->type,
            'passengers' => [
                [
                    'givenName' => $this->passanger->getName(),
                    'familyName' => $this->passanger->getSurname(),
                ]
            ],
            'resources' => [
                [
                    'resource' => [
                        'id' => $this->resourceId
                    ],
                    'flights' => [
                        $this->flight->toArray(),
                    ]
                ]
            ],
            'contactName' => $this->contact->name,
            'contactEmail' => $this->contact->email,
            'contactPhone' => $this->contact->phone,
        ];
    }
}