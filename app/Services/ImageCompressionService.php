<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ImageCompressionService
{
    protected ImageManager $manager;
    protected int $maxSizeKB;
    protected int $maxWidth;
    protected int $maxHeight;
    protected int $quality;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
        $this->maxSizeKB = config('image-compression.max_size_kb', 200);
        $this->maxWidth = config('image-compression.max_width', 1920);
        $this->maxHeight = config('image-compression.max_height', 1080);
        $this->quality = config('image-compression.quality', 85);
    }

    /**
     * Compress an uploaded image file.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string|null $filename
     * @return string Path to the compressed image
     */
    public function compressAndStore(UploadedFile $file, string $directory = 'uploads', ?string $filename = null): string
    {
        // Generate filename if not provided
        if (!$filename) {
            $filename = uniqid() . '_' . time() . '.webp';
        } else {
            // Ensure .webp extension
            $filename = pathinfo($filename, PATHINFO_FILENAME) . '.webp';
        }

        // Read the image
        $image = $this->manager->read($file);

        // Get original dimensions
        $width = $image->width();
        $height = $image->height();

        // Resize if dimensions exceed max
        if ($width > $this->maxWidth || $height > $this->maxHeight) {
            $image->scaleDown($this->maxWidth, $this->maxHeight);
        }

        // Start with initial quality
        $quality = $this->quality;
        $encoded = $image->toWebp(quality: $quality);

        // Iteratively reduce quality to meet size target
        while ($encoded->size() > ($this->maxSizeKB * 1024) && $quality > 20) {
            $quality -= 5;
            $encoded = $image->toWebp(quality: $quality);
        }

        // Store the compressed image
        $path = $directory . '/' . $filename;
        Storage::disk('public')->put($path, $encoded->toString());

        return $path;
    }

    /**
     * Compress an existing image from path.
     *
     * @param string $path
     * @return string Path to the compressed image
     */
    public function compressExisting(string $path): string
    {
        if (!Storage::disk('public')->exists($path)) {
            return $path;
        }

        $fullPath = Storage::disk('public')->path($path);
        $image = $this->manager->read($fullPath);

        // Get original dimensions
        $width = $image->width();
        $height = $image->height();

        // Resize if dimensions exceed max
        if ($width > $this->maxWidth || $height > $this->maxHeight) {
            $image->scaleDown($this->maxWidth, $this->maxHeight);
        }

        // Start with initial quality
        $quality = $this->quality;
        $encoded = $image->toWebp(quality: $quality);

        // Iteratively reduce quality to meet size target
        while ($encoded->size() > ($this->maxSizeKB * 1024) && $quality > 20) {
            $quality -= 5;
            $encoded = $image->toWebp(quality: $quality);
        }

        // Create new filename with .webp extension
        $newPath = pathinfo($path, PATHINFO_DIRNAME) . '/' . pathinfo($path, PATHINFO_FILENAME) . '.webp';

        // Store the compressed image
        Storage::disk('public')->put($newPath, $encoded->toString());

        // Delete original if different path
        if ($newPath !== $path) {
            Storage::disk('public')->delete($path);
        }

        return $newPath;
    }

    /**
     * Get file size in KB.
     *
     * @param string $path
     * @return int
     */
    public function getFileSizeKB(string $path): int
    {
        if (!Storage::disk('public')->exists($path)) {
            return 0;
        }

        return (int) (Storage::disk('public')->size($path) / 1024);
    }

    /**
     * Check if file needs compression.
     *
     * @param string $path
     * @return bool
     */
    public function needsCompression(string $path): bool
    {
        return $this->getFileSizeKB($path) > $this->maxSizeKB;
    }

    /**
     * Create a thumbnail version.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param int $thumbWidth
     * @param int $thumbHeight
     * @return string
     */
    public function createThumbnail(UploadedFile $file, string $directory, int $thumbWidth = 300, int $thumbHeight = 300): string
    {
        $filename = 'thumb_' . uniqid() . '_' . time() . '.webp';

        $image = $this->manager->read($file);
        $image->cover($thumbWidth, $thumbHeight);

        $encoded = $image->toWebp(quality: 80);

        $path = $directory . '/' . $filename;
        Storage::disk('public')->put($path, $encoded->toString());

        return $path;
    }
}