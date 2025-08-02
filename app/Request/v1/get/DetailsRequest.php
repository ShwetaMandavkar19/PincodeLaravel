<?php

namespace App\Request\V1\get;

use Illuminate\Foundation\Http\FormRequest;

class DetailsRequest extends FormRequest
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
            'pincode'     => 'required|string',
            'country'  => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'pincode.required' => 'Pincode is required.',
            'country.required' => 'Country Name is required.',
        ];
    }
}
