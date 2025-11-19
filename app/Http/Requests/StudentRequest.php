<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRequest extends FormRequest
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
        return [
            'namestd' => 'required|string|max: 255',
            'datestd' => 'required|date',
            'codestd' => 'required|unique:students|max:11',
            'class_id' => 'required|exists:classes,class_id',
            'image_path' => $this->isMethod('post') ? 'required|image' : 'nullable|image|mimes:jpg,png,jpeg|max:5048',
        ];
    }
}
