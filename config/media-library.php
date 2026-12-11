<?php

return [
    /*
     * The disk on which to store added files and derived images by default.
     */
    'disk_name' => env('MEDIA_DISK', 'public'),

    /*
     * The maximum file size of an item in bytes (5MB per EduVerity spec).
     */
    'max_file_size' => 1024 * 1024 * 5,

    /*
     * Shared hosting friendly: run image conversions synchronously by default.
     */
    'queue_connection_name' => env('QUEUE_CONNECTION', 'sync'),
    'queue_name' => env('MEDIA_QUEUE', ''),
    'queue_conversions_by_default' => env('QUEUE_CONVERSIONS_BY_DEFAULT', false),
    'queue_conversions_after_database_commit' => true,

    'media_model' => Spatie\MediaLibrary\MediaCollections\Models\Media::class,
    'media_observer' => Spatie\MediaLibrary\MediaCollections\Models\Observers\MediaObserver::class,
    'use_default_collection_serialization' => false,

    'image_driver' => env('IMAGE_DRIVER', 'gd'),
];
