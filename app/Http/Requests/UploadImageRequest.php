<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UploadImageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'image' => [
                'required',
                'file',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:2048', // 2MB max
                'dimensions:min_width=300,min_height=300,max_width=2000,max_height=2000',
            ],
            'menu_item_id' => 'nullable|integer|exists:menu_items,id',
            'is_primary' => 'nullable|boolean',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'image.required' => 'Please select an image to upload.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Only JPEG, PNG, and WebP images are allowed.',
            'image.max' => 'Image size must not exceed 2MB.',
            'image.dimensions' => 'Image dimensions must be between 300x300 and 2000x2000 pixels.',
            'menu_item_id.exists' => 'Selected menu item not found.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->hasFile('image')) {
                $file = $this->file('image');
                
                // Additional security checks
                if (!$this->isValidImageFile($file)) {
                    $validator->errors()->add('image', 'Invalid image file detected.');
                }
            }
        });
    }

    /**
     * Perform additional security validation on the uploaded file.
     */
    private function isValidImageFile($file): bool
    {
        // Check file signature (magic numbers)
        $allowedSignatures = [
            'jpeg' => "\xFF\xD8\xFF",
            'png' => "\x89\x50\x4E\x47\x0D\x0A\x1A\x0A",
            'webp' => "RIFF\x00\x00\x00\x00WEBP",
        ];

        $fileContent = file_get_contents($file->getPathname());
        
        foreach ($allowedSignatures as $format => $signature) {
            if (str_starts_with($fileContent, $signature)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get sanitized filename for storage.
     */
    public function getSanitizedFilename(): string
    {
        $file = $this->file('image');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        
        // Remove special characters and create safe filename
        $filename = pathinfo($originalName, PATHINFO_FILENAME);
        $filename = preg_replace('/[^A-Za-z0-9\-_]/', '', $filename);
        $filename = substr($filename, 0, 50); // Limit length
        $filename = $filename . '_' . time() . '.' . $extension;
        
        return $filename;
    }

    /**
     * Store the uploaded image securely.
     */
    public function storeImage(): string
    {
        $file = $this->file('image');
        $filename = $this->getSanitizedFilename();
        
        // Store in private storage directory
        $path = $file->storeAs('menu-images', $filename, 'private');
        
        return $path;
    }
}
