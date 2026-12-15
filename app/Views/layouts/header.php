<?php $config = $config ?? require __DIR__ . '/../../../config/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? $config['app_name']) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= $config['base_url'] ?>/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $config['base_url'] ?>/assets/css/style.css">
</head>
<body>  