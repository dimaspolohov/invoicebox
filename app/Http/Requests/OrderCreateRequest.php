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
            'resourceID' => 'nullable|string',
            'orderContainerId' => 'nullable|string',
            'cityID' => 'nullable|string',
            'contactName' => 'nullable|string',
            'contactEmail' => 'nullable|string',
            'contactPhone' => 'nullable|string',
        ];
    }
}
