<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'recipient_name'  => 'required|string|max:255',
            'phone'           => 'required|string|max:20',
            'province_name'   => 'required|string|max:255',
            'city_name'       => 'required|string|max:255',
            'postal_code'     => 'required|string|max:10',
            'address'         => 'required|string|max:1000',
            'courier'         => 'required|string|in:jne,tiki,pos',
            'shipping_service' => 'required|string|max:100',
            'shipping_cost'   => 'required|numeric|min:0',
            'notes'           => 'nullable|array',
            'notes.*'         => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'recipient_name.required'  => 'Recipient name is required.',
            'phone.required'           => 'Phone number is required.',
            'province_name.required'   => 'Please select a province.',
            'city_name.required'       => 'Please select a city.',
            'postal_code.required'     => 'Postal code is required.',
            'address.required'         => 'Complete address is required.',
            'courier.required'         => 'Please select a shipping courier.',
            'courier.in'               => 'Invalid courier selected.',
            'shipping_service.required' => 'Please select a shipping service.',
            'shipping_cost.required'   => 'Shipping cost is missing.',
            'shipping_cost.min'        => 'Shipping cost cannot be negative.',
        ];
    }
}
