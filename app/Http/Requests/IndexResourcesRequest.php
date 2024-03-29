<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexResourcesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'take' => 'nullable|integer',
            'skip' => 'nullable|integer',
            'pattern' => 'nullable|string',
        ];
    }
}
