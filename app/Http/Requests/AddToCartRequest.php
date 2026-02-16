<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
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
            'menu_item_id' => 'required|integer|exists:menu_items,id',
            'quantity' => 'required|integer|min:1|max:10',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'menu_item_id.required' => 'Please select a menu item.',
            'menu_item_id.exists' => 'Selected menu item is not available.',
            'quantity.required' => 'Please specify quantity.',
            'quantity.min' => 'Quantity must be at least 1.',
            'quantity.max' => 'Maximum quantity per item is 10.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->menu_item_id) {
                $menuItem = \App\Models\MenuItem::find($this->menu_item_id);
                if ($menuItem && !$menuItem->is_available) {
                    $validator->errors()->add('menu_item_id', 'This item is currently unavailable.');
                }
            }
        });
    }
}
