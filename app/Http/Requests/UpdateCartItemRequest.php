<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartItemRequest extends FormRequest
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
            'cart_item_id' => 'required|integer|exists:cart_items,id',
            'quantity' => 'required|integer|min:0|max:10',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'cart_item_id.required' => 'Cart item is required.',
            'cart_item_id.exists' => 'Cart item not found.',
            'quantity.required' => 'Please specify quantity.',
            'quantity.min' => 'Quantity cannot be negative.',
            'quantity.max' => 'Maximum quantity per item is 10.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->cart_item_id && $this->user()) {
                $cartItem = \App\Domain\Cart\CartItem::find($this->cart_item_id);
                if ($cartItem) {
                    $userCart = $this->user()->cart();
                    if ($cartItem->cart_id !== $userCart->id) {
                        $validator->errors()->add('cart_item_id', 'You can only modify items in your own cart.');
                    }
                }
            }
        });
    }
}
