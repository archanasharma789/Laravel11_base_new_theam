<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContractRegisterRequest extends FormRequest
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
            'name'=>'required',
            'company_name'=>'required',
            'valid_from' => 'required|date|after_or_equal:today',
            'valid_to'   => 'required|date|after_or_equal:valid_from',
            'services' => 'required|array',
            'services.*.service_id' => 'required',
            'services.*.fee' => 'required|numeric'
        ];
    }
}
