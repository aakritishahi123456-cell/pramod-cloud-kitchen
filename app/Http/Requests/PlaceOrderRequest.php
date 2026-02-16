<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class PlaceOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isCustomer();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'address' => 'required|string|min:10|max:500',
            'delivery_instructions' => 'nullable|string|max:200',
            'payment_method' => 'required|in:cod',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'address.required' => 'Please tell us exactly where to drop the food.',
            'address.min' => 'Address is too short. Please include landmarks (e.g., Hostel Gate, Room #).',
            'address.max' => 'Address is too long. Please keep it under 500 characters.',
            'delivery_instructions.max' => 'Delivery instructions should be under 200 characters.',
            'payment_method.required' => 'Please select a payment method.',
            'payment_method.in' => 'Invalid payment method selected.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->user() && $this->user()->cart()->items()->count() === 0) {
                $validator->errors()->add('cart', 'Your cart is empty. Please add items before placing an order.');
            }
        });
    }
}
