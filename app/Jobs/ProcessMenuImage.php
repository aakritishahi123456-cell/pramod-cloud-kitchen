<?php

namespace App\Jobs;

use App\Models\MenuItemImage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\Encoders\WebpEncoder;

class ProcessMenuImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected MenuItemImage $imageRecord,
        protected string $tempPath
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Use 'local' disk specifically for temp files as they are local to the worker
        $tempDisk = Storage::disk('local');
        
        if (!$tempDisk->exists($this->tempPath)) {
            return;
        }

        // Target disk from configuration
        $targetDiskName = config('filesystems.default');
        $targetDisk = Storage::disk($targetDiskName);

        // Read image data as stream/buffer to avoid direct file path dependency
        $imageData = $tempDisk->get($this->tempPath);
        
        $baseName = Str::random(12) . '-' . time() . '.webp';
        $originalPath = "menu/original/{$baseName}";
        $thumbPath = "menu/thumbs/{$baseName}";

        // 1. Process Original (WebP, Max 1200px)
        $img = Image::read($imageData);
        if ($img->width() > 1200) {
            $img->scale(width: 1200);
        }
        $encodedOriginal = $img->encode(new WebpEncoder(quality: 80));
        
        // Cloud-ready 'put' (works for S3/Local seamlessly)
        $targetDisk->put($originalPath, (string) $encodedOriginal);

        // 2. Process Thumbnail (WebP, 400px)
        $img->scale(width: 400);
        $encodedThumb = $img->encode(new WebpEncoder(quality: 80));
        
        $targetDisk->put($thumbPath, (string) $encodedThumb);

        // 3. Update Database Record
        $this->imageRecord->update([
            'image_path' => $originalPath,
            'thumbnail_path' => $thumbPath,
        ]);

        // 4. Cleanup temp file from local disk
        $tempDisk->delete($this->tempPath);
    }
}