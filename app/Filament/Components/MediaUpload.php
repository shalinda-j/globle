<?php

namespace App\Filament\Components;

use Filament\Forms\Components\FileUpload;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class MediaUpload extends FileUpload
{
    protected int $compressionMaxSizeKB = 200;
    protected int $compressionMaxWidth = 1920;
    protected int $compressionMaxHeight = 1080;
    protected int $compressionQuality = 85;
    protected bool $compressImages = true;

    public function compressionMaxSizeKB(int $kb): static
    {
        $this->compressionMaxSizeKB = $kb;
        return $this;
    }

    public function compressionMaxWidth(int $width): static
    {
        $this->compressionMaxWidth = $width;
        return $this;
    }

    public function compressionMaxHeight(int $height): static
    {
        $this->compressionMaxHeight = $height;
        return $this;
    }

    public function compressionQuality(int $quality): static
    {
        $this->compressionQuality = $quality;
        return $this;
    }

    public function compressImages(bool $compress = true): static
    {
        $this->compressImages = $compress;
        return $this;
    }

    protected function handleFileUpload(UploadedFile $file): string
    {
        $mimeType = $file->getMimeType();
        $directory = $this->getDirectory() ?? 'media';

        // Only compress images
        if (!$this->compressImages || !str_starts_with($mimeType, 'image/') || $mimeType === 'image/svg+xml') {
            return parent::handleFileUpload($file);
        }

        // Check if compression is enabled globally
        if (!config('image-compression.enabled', true)) {
            return parent::handleFileUpload($file);
        }

        // Generate filename with WebP extension for images
        $filename = uniqid() . '_' . time() . '.webp';

        // Compress the image
        $manager = new ImageManager(new Driver());
        $image = $manager->read($file);

        // Get original dimensions
        $width = $image->width();
        $height = $image->height();

        // Resize if dimensions exceed max
        if ($width > $this->compressionMaxWidth || $height > $this->compressionMaxHeight) {
            $image->scaleDown($this->compressionMaxWidth, $this->compressionMaxHeight);
        }

        // Encode to WebP with initial quality
        $quality = $this->compressionQuality;
        $encoded = $image->toWebp(quality: $quality);

        // Iteratively reduce quality to meet size target
        while ($encoded->size() > ($this->compressionMaxSizeKB * 1024) && $quality > 20) {
            $quality -= 5;
            $encoded = $image->toWebp(quality: $quality);
        }

        // Store the compressed image
        $path = $directory . '/' . $filename;
        Storage::disk('public')->put($path, $encoded->toString());

        return $path;
    }

    public static function make(string $name = 'path'): static
    {
        return parent::make($name)
            ->preserveFilenames(false)
            ->maxSize(10240) // Allow larger uploads, will be compressed
            ->acceptedFileTypes([
                'image/jpeg',
                'image/png',
                'image/gif',
                'image/webp',
                'image/svg+xml',
                'application/pdf',
                'video/mp4',
                'video/webm',
                'audio/mpeg',
                'audio/wav',
            ]);
    }
}