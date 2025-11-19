<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
    if ($this->isMethod('patch') || $this->isMethod('put')) {
        // rules khi update
        return [
            'order_name' => 'sometimes|string',
            'order_date' => 'sometimes|date',
            'total' => 'sometimes|numeric',
            'status' => 'sometimes|string',
        ];
    }

    // rules khi create
    return [
        'order_name' => 'required|string',
        'order_date' => 'required|date',
        'total' => 'required|numeric',
        'status' => 'required|string',
    ];
    }
}
