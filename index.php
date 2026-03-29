<?php

declare(strict_types=1);

$pageTitle = 'Trang chủ - Quản lý bán sữa';
require_once __DIR__ . '/includes/header.php';
?>
<div class="hero-box p-4 p-md-5 rounded-4 mb-4">
    <h1 class="display-6 fw-bold mb-3">Hệ thống quản lý bán sữa</h1>
    <p class="lead mb-0">Quản lý thông tin hãng sữa, khách hàng và danh mục sữa trên một giao diện đơn giản, dễ sử dụng.</p>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <a class="feature-card text-decoration-none" href="<?= url('modules/hang-sua/index.php') ?>">
            <h2>Hãng sữa</h2>
            <p>Thêm, sửa, xóa và tìm kiếm thông tin các hãng sữa.</p>
        </a>
    </div>
    <div class="col-md-4">
        <a class="feature-card text-decoration-none" href="<?= url('modules/khach-hang/index.php') ?>">
            <h2>Khách hàng</h2>
            <p>Quản lý hồ sơ khách hàng để phục vụ bán hàng và chăm sóc.</p>
        </a>
    </div>
    <div class="col-md-4">
        <a class="feature-card text-decoration-none" href="<?= url('modules/sua/index.php') ?>">
            <h2>Sữa</h2>
            <p>Quản lý danh mục sữa theo hãng, giá bán và thông tin sản phẩm.</p>
        </a>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
