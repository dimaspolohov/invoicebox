<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'string',
            'status' => 'string',
            'merchantId' => 'string',
            'merchantOrderId' => 'string',
            'merchantOrderIdVisible' => 'nullable|string',
            'amount' => 'nullable|string',
        ];
    }
}
