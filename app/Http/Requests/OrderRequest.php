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
        return [
            //
            'order_name'=>'required|string',
            'order_date'=>'required|date'
               
        ];
    }
    public function withValidator($validator ){
        $data = $this->all();
        return $validator->after(function($validator) use ($data){
                preg_match('/[0-9]/',$data['order_name'], $test);
                if(!$test){
                    $validator->errors()->add('order_name','errors');
                 }   
        });


    }
}
