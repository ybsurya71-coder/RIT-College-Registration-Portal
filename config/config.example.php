<?php
return [
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'college_registration',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => 'RIT Admissions',
        'base_url' => 'http://localhost:8000',
        'upload_dir' => dirname(__DIR__, 2) . '/rit_portal_private_uploads',
        'max_upload_bytes' => 5 * 1024 * 1024,
    ],
];
