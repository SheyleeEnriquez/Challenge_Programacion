<?php

return [
    'app' => [
        'name' => 'Employee Challenge',
        'env' => 'local',
        'debug' => true,
        'base_url' => 'http://localhost:8000',
        'api_base_url' => 'http://localhost:8000/api',
        'timezone' => 'America/Guayaquil',
    ],

    'database' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'dbname' => 'employee_challenge',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],

    'uploads' => [
        'directory' => __DIR__ . '/../../public/uploads/',
        'max_size_bytes' => 2 * 1024 * 1024,
        'allowed_extensions' => ['jpg', 'jpeg', 'png'],
    ],
];