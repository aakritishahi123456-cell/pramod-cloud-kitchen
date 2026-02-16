<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateReviewRequest extends FormRequest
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
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'menu_item_id.required' => 'Please select a menu item to review.',
            'menu_item_id.exists' => 'Selected menu item not found.',
            'rating.required' => 'Please provide a rating.',
            'rating.min' => 'Rating must be at least 1 star.',
            'rating.max' => 'Rating cannot exceed 5 stars.',
            'comment.max' => 'Review comment should be under 1000 characters.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->menu_item_id && $this->user()) {
                // Check if user has ordered this item
                $hasOrdered = \App\Domain\Orders\Order::where('user_id', $this->user()->id)
                    ->whereHas('items', function ($query) {
                        $query->where('menu_item_id', $this->menu_item_id);
                    })
                    ->exists();

                if (!$hasOrdered) {
                    $validator->errors()->add('menu_item_id', 'You can only review items you have ordered.');
                }

                // Check if user has already reviewed this item
                $alreadyReviewed = \App\Domain\Reviews\Review::where('user_id', $this->user()->id)
                    ->where('menu_item_id', $this->menu_item_id)
                    ->exists();

                if ($alreadyReviewed) {
                    $validator->errors()->add('menu_item_id', 'You have already reviewed this item.');
                }
            }
        });
    }
}
