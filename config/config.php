<?php

// Verifica se a requisição chegou via HTTPS.
// A Vercel (e outros proxies reversos) termina o SSL antes de repassar
// a requisição ao container, então o PHP não vê $_SERVER['HTTPS'].
// Por isso também checamos o cabeçalho X-Forwarded-Proto.
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

$scheme = $isHttps ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Ambiente local (XAMPP) precisa do subdiretório /cuidar-me/public;
// na Vercel o site fica na raiz do domínio.
$isLocal = in_array($host, ['localhost', '127.0.0.1']);

return [
    'app_name' => 'Cuidar.me',
    'base_url' => $isLocal
        ? 'http://localhost/cuidar-me/public'
        : $scheme . '://' . $host,
    'db' => [
        'host' => $_ENV['DB_HOST'] ?? 'localhost',
        'name' => $_ENV['DB_NAME'] ?? 'cuidarme',
        'user' => $_ENV['DB_USER'] ?? 'root',
        'pass' => $_ENV['DB_PASS'] ?? '',
        'charset' => 'utf8mb4',
    ],
    'session_name' => 'cuidarme_session',
];