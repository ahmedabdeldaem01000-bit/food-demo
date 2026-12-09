<?php

declare(strict_types=1);

return [
    'images' => [
        'product' => [
            'max_dimension' => 1200,
            'max_upload_kilobytes' => 5120,
            'max_upload_width' => 1200,
            'max_upload_height' => 1200,
        ],
        'avatar' => [
            'max_dimension' => 800,
            'max_upload_kilobytes' => 2048,
            'max_upload_width' => 3000,
            'max_upload_height' => 3000,
        ],
        'category' => [
            'max_dimension' => 960,
            'max_upload_kilobytes' => 3072,
            'max_upload_width' => 960,
            'max_upload_height' => 960,
        ],
        'jpeg_quality' => 78,
        'webp_quality' => 76,
        'png_compression' => 8,
    ],
];
