<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cloudinary Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your Cloudinary settings. Cloudinary is a cloud
    | media management service that offers comprehensive solutions for
    | image and video upload, storage, management, manipulation, and delivery.
    |
    */

    'cloud_url' => env('CLOUDINARY_URL'),

    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
    'api_key' => env('CLOUDINARY_API_KEY'),
    'api_secret' => env('CLOUDINARY_API_SECRET'),

    'secure' => env('CLOUDINARY_SECURE', true),

    /*
    |--------------------------------------------------------------------------
    | Upload Presets
    |--------------------------------------------------------------------------
    |
    | Define upload presets for different types of uploads.
    |
    */

    'upload_preset' => env('CLOUDINARY_UPLOAD_PRESET'),

    /*
    |--------------------------------------------------------------------------
    | Folder Configuration
    |--------------------------------------------------------------------------
    |
    | Default folders for organizing uploaded assets.
    |
    */

    'folders' => [
        'portfolio' => 'barbero/portfolio',
        'avatars' => 'barbero/avatars',
        'salons' => 'barbero/salons',
    ],

    /*
    |--------------------------------------------------------------------------
    | Image Transformations
    |--------------------------------------------------------------------------
    |
    | Default transformations applied to uploaded images.
    |
    */

    'transformations' => [
        'portfolio' => [
            'thumbnail' => [
                'width' => 300,
                'height' => 300,
                'crop' => 'fill',
                'quality' => 'auto',
            ],
            'medium' => [
                'width' => 800,
                'height' => 800,
                'crop' => 'limit',
                'quality' => 'auto',
            ],
            'large' => [
                'width' => 1200,
                'height' => 1200,
                'crop' => 'limit',
                'quality' => 'auto:best',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed File Types
    |--------------------------------------------------------------------------
    |
    | Restrict uploads to specific file types.
    |
    */

    'allowed_formats' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],

    'max_file_size' => env('CLOUDINARY_MAX_FILE_SIZE', 10485760), // 10MB default
];
