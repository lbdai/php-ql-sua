<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$pdo = db();
$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// Handle edit/delete from view page
if (isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];
    if ($deleteId > 0) {
        $stmt = $pdo->prepare('SELECT hinh_anh FROM sua WHERE id = :id');
        $stmt->execute([':id' => $deleteId]);
        $result = $stmt->fetch();
        if ($result && $result['hinh_anh'] && file_exists(__DIR__ . '/../../uploads/sua/' . $result['hinh_anh'])) {
            unlink(__DIR__ . '/../../uploads/sua/' . $result['hinh_anh']);
        }
        $stmt = $pdo->prepare('DELETE FROM sua WHERE id = :id');
        $stmt->execute([':id' => $deleteId]);
        header('Location: index.php?status=deleted');
        exit;
    }
}

if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    if ($editId > 0) {
        header('Location: index.php?edit=' . $editId);
        exit;
    }
}

$stmt = $pdo->prepare('SELECT s.*, h.ten_hang FROM sua s INNER JOIN hang_sua h ON h.id = s.hang_sua_id WHERE s.id = :id');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit;
}

$pageTitle = e($product['ten_sua']);
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="mb-3">
    <a class="btn btn-outline-primary" href="index.php">← Quay lại</a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel">
            <div class="panel-body">
                <?php if ($product['hinh_anh']): ?>
                    <img src="<?= url('uploads/sua/' . e($product['hinh_anh'])) ?>" alt="<?= e($product['ten_sua']) ?>" class="img-fluid rounded" style="max-height: 400px; object-fit: contain;">
                <?php else: ?>
                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                        <div class="text-muted text-center">
                            <i class="far fa-image fa-3x mb-2"></i>
                            <p>Không có hình ảnh</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="panel">
            <div class="panel-header">
                <h1 class="h3 mb-0"><?= e($product['ten_sua']) ?></h1>
            </div>
            <div class="panel-body">
                <div class="mb-4">
                    <h5 class="text-muted">Mã sản phẩm</h5>
                    <p class="h6 mb-0"><?= e($product['ma_sua']) ?></p>
                </div>

                <div class="mb-4">
                    <h5 class="text-muted">Hãng sữa</h5>
                    <p class="h6 mb-0"><?= e($product['ten_hang']) ?></p>
                </div>

                <?php if ($product['loai_sua']): ?>
                    <div class="mb-4">
                        <h5 class="text-muted">Loại sữa</h5>
                        <p class="h6 mb-0"><?= e($product['loai_sua']) ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($product['trong_luong_gram']): ?>
                    <div class="mb-4">
                        <h5 class="text-muted">Trọng lượng</h5>
                        <p class="h6 mb-0"><?= e($product['trong_luong_gram']) ?> gram</p>
                    </div>
                <?php endif; ?>

                <div class="mb-4">
                    <h5 class="text-muted">Đơn giá</h5>
                    <p class="h3 text-primary mb-0"><?= number_format((float) $product['don_gia'], 0, ',', '.') ?> VND</p>
                </div>

                <?php if ($product['han_su_dung']): ?>
                    <div class="mb-4">
                        <h5 class="text-muted">Hạn sử dụng</h5>
                        <p class="h6 mb-0"><?= e($product['han_su_dung']) ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($product['mo_ta']): ?>
                    <div class="mb-4">
                        <h5 class="text-muted">Mô tả</h5>
                        <p class="mb-0"><?= nl2br(e($product['mo_ta'])) ?></p>
                    </div>
                <?php endif; ?>

                <div class="pt-3 border-top">
                    <a class="btn btn-warning" href="index.php?edit=<?= e($product['id']) ?>">Chỉnh sửa</a>
                    <a class="btn btn-danger" href="index.php?delete=<?= e($product['id']) ?>" onclick="return confirm('Bạn chắc chắn muốn xóa?');">Xóa</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
