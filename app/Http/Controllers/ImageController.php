<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadImageRequest;
use App\Models\MenuItemImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageController extends Controller
{
    /**
     * Upload menu item image
     */
    public function uploadMenuItemImage(UploadImageRequest $request): JsonResponse
    {
        try {
            $path = $request->storeImage();
            
            // Create image record
            $imageData = [
                'menu_item_id' => $request->validated()['menu_item_id'] ?? null,
                'image_path' => $path,
                'is_primary' => $request->validated()['is_primary'] ?? false,
            ];
            
            // If this is marked as primary, unset other primary images for this menu item
            if ($imageData['is_primary'] && $imageData['menu_item_id']) {
                MenuItemImage::where('menu_item_id', $imageData['menu_item_id'])
                    ->update(['is_primary' => false]);
            }
            
            $image = MenuItemImage::create($imageData);
            
            return response()->json([
                'success' => true,
                'message' => 'Image uploaded successfully!',
                'image' => [
                    'id' => $image->id,
                    'url' => $this->getImageUrl($path),
                    'thumbnail_url' => $this->getThumbnailUrl($path),
                    'is_primary' => $image->is_primary,
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Delete menu item image
     */
    public function deleteMenuItemImage(int $imageId): JsonResponse
    {
        try {
            $image = MenuItemImage::findOrFail($imageId);
            
            // Delete from storage
            Storage::disk('private')->delete($image->image_path);
            
            // Delete record
            $image->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully!'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete image: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get secure image URL
     */
    private function getImageUrl(string $path): string
    {
        return route('images.show', ['path' => $path]);
    }
    
    /**
     * Get thumbnail URL
     */
    private function getThumbnailUrl(string $path): string
    {
        return route('images.thumbnail', ['path' => $path]);
    }
    
    /**
     * Serve image securely
     */
    public function showImage(string $path)
    {
        try {
            $imagePath = 'menu-images/' . $path;
            
            if (!Storage::disk('private')->exists($imagePath)) {
                abort(404);
            }
            
            $file = Storage::disk('private')->get($imagePath);
            $mimeType = Storage::disk('private')->mimeType($imagePath);
            
            return response($file, 200, [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'public, max-age=31536000', // 1 year
            ]);
            
        } catch (\Exception $e) {
            abort(404);
        }
    }
    
    /**
     * Serve image thumbnail
     */
    public function showThumbnail(string $path)
    {
        try {
            $imagePath = 'menu-images/' . $path;
            
            if (!Storage::disk('private')->exists($imagePath)) {
                abort(404);
            }
            
            // For now, serve the original image
            // In production, you could implement actual thumbnail generation
            return $this->showImage($path);
            
        } catch (\Exception $e) {
            abort(404);
        }
    }
}
