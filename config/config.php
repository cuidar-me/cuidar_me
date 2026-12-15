<?php
return [
    'app_name' => 'Cuidar.me',
    'base_url' => 'http://localhost/cuidar-me/public',
    'db' => [
        'host' => $_ENV['DB_HOST'] ?? 'localhost',
        'name' => $_ENV['DB_NAME'] ?? 'cuidarme',
        'user' => $_ENV['DB_USER'] ?? 'root',
        'pass' => $_ENV['DB_PASS'] ?? '',
        'charset' => 'utf8mb4',
    ],
    'session_name' => 'cuidarme_session',
];