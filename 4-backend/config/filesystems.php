<?php

return [

    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL') . '/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        /**
         * KYC documents (Ghana Card, passport, business certificates) are stored
         * here - never on the public disk. Named 'private' rather than reusing
         * Laravel's 'local' disk so the driver can move to S3 later (or anything
         * else) by changing only FILESYSTEM_PRIVATE_DISK, without touching any
         * of the ->store($path, 'private') calls throughout the app.
         */
        'private' => [
            'driver' => env('FILESYSTEM_PRIVATE_DISK', 'local'),
            'root' => storage_path('app/private'),
            'visibility' => 'private',
            'throw' => false,
            'report' => false,
        ],

    ],

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
