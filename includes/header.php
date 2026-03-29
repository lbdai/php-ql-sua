<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

$pageTitle = $pageTitle ?? 'Quản lý bán sữa';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/style.css') ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= url('index.php') ?>">Quản lý bán sữa</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-text">Menu</span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?= url('modules/hang-sua/index.php') ?>">Hãng sữa</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('modules/khach-hang/index.php') ?>">Khách hàng</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('modules/sua/index.php') ?>">Sữa</a></li>
            </ul>
        </div>
    </div>
</nav>
<main class="py-4">
    <div class="container">
