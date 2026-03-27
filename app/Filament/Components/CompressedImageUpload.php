<?php

namespace App\Filament\Components;

use Filament\Forms\Components\FileUpload;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class CompressedImageUpload extends FileUpload
{
    protected int $compressionMaxSizeKB = 200;
    protected int $compressionMaxWidth = 1920;
    protected int $compressionMaxHeight = 1080;
    protected int $compressionQuality = 85;
    protected bool $preserveOriginalName = false;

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

    public function preserveOriginalName(bool $preserve = true): static
    {
        $this->preserveOriginalName = $preserve;
        return $this;
    }

    protected function handleFileUpload(UploadedFile $file): string
    {
        // Check if compression is enabled
        if (!config('image-compression.enabled', true)) {
            return parent::handleFileUpload($file);
        }

        // Get directory from the component
        $directory = $this->getDirectory() ?? 'uploads';

        // Generate filename
        if ($this->preserveOriginalName) {
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '.webp';
        } else {
            $filename = uniqid() . '_' . time() . '.webp';
        }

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

    public static function make(string $name = 'image'): static
    {
        return parent::make($name)
            ->image()
            ->maxSize(10240) // Allow larger uploads, will be compressed
            ->helperText('Images are automatically compressed to ~200KB');
    }
}