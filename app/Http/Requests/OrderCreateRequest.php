<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'resourceID' => 'string',
            'resourceAirport' => 'string',
            'orderContainerId' => 'nullable|string',
            'contactName' => 'nullable|string',
            'contactEmail' => 'nullable|string',
            'contactPhone' => 'nullable|string',
            'flightNumber' => 'nullable|string',
            'arrivalTime' => 'nullable|string',
            'arrivalAirport' => 'nullable|string',
            'departureTime' => 'nullable|string',
            'departureAirport' => 'nullable|string',
            'underName' => 'nullable|string',
        ];
    }
}
