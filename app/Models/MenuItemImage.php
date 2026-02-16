<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MenuItemImage extends Model
{
    protected $fillable = [
        'menu_item_id',
        'image_path',
        'thumbnail_path',
        'is_primary',
        'sort_order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    /**
     * Get the disk where menu images are stored.
     * Configurable via config/filesystems.php or .env FILESYSTEM_DISK
     */
    protected function getStorageDisk(): string
    {
        return config('filesystems.default');
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    /**
     * Generate Public or Signed URL for the main image.
     */
    public function getImageUrlAttribute(): string
    {
        if (!$this->image_path || $this->image_path === 'pending') {
            return '';
        }

        $disk = Storage::disk($this->getStorageDisk());

        // Cloud-ready: Use temporaryUrl if the disk supports it (e.g. S3 with private visibility)
        // or standard url for public disks.
        try {
            if (config('filesystems.disks.' . $this->getStorageDisk() . '.visibility') === 'private') {
                return $disk->temporaryUrl($this->image_path, now()->addMinutes(60));
            }
        } catch (\RuntimeException $e) {
            // Fallback if temporaryUrl is not supported by the driver
        }

        return $disk->url($this->image_path);
    }

    /**
     * Generate URL for the thumbnail.
     */
    public function getThumbnailUrlAttribute(): string
    {
        if (!$this->thumbnail_path) {
            return $this->image_url;
        }

        $disk = Storage::disk($this->getStorageDisk());
        return $disk->url($this->thumbnail_path);
    }

    /**
     * Check if files exist on the configured disk.
     */
    public function exists(): bool
    {
        return Storage::disk($this->getStorageDisk())->exists($this->image_path);
    }
}