<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Maximum File Size (KB)
    |--------------------------------------------------------------------------
    |
    | The maximum file size in kilobytes for compressed images.
    | Images will be compressed to stay under this limit.
    | Default: 200KB
    |
    */
    'max_size_kb' => env('IMAGE_MAX_SIZE_KB', 200),

    /*
    |--------------------------------------------------------------------------
    | Maximum Width
    |--------------------------------------------------------------------------
    |
    | Maximum width in pixels for resized images.
    | Images wider than this will be proportionally scaled down.
    | Default: 1920px (Full HD)
    |
    */
    'max_width' => env('IMAGE_MAX_WIDTH', 1920),

    /*
    |--------------------------------------------------------------------------
    | Maximum Height
    |--------------------------------------------------------------------------
    |
    | Maximum height in pixels for resized images.
    | Images taller than this will be proportionally scaled down.
    | Default: 1080px (Full HD)
    |
    */
    'max_height' => env('IMAGE_MAX_HEIGHT', 1080),

    /*
    |--------------------------------------------------------------------------
    | Initial Quality
    |--------------------------------------------------------------------------
    |
    | Initial quality setting for WebP compression (1-100).
    | Quality will be reduced iteratively until size target is met.
    | Default: 85
    |
    */
    'quality' => env('IMAGE_QUALITY', 85),

    /*
    |--------------------------------------------------------------------------
    | Enable Compression
    |--------------------------------------------------------------------------
    |
    | Enable or disable automatic image compression.
    | Set to false to store original images without compression.
    |
    */
    'enabled' => env('IMAGE_COMPRESSION_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Convert to WebP
    |--------------------------------------------------------------------------
    |
    | Convert all uploaded images to WebP format for better compression.
    | WebP provides superior compression while maintaining quality.
    |
    */
    'convert_to_webp' => env('IMAGE_CONVERT_WEBP', true),
];