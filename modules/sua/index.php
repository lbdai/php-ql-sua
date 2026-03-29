<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/pagination.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function generateProductCode(PDO $pdo): string
{
    $stmt = $pdo->query('SELECT id FROM sua ORDER BY id DESC LIMIT 1');
    $lastId = (int) ($stmt->fetchColumn() ?: 0);
    $nextId = $lastId + 1;

    do {
        $code = 'SUA' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
        $check = $pdo->prepare('SELECT 1 FROM sua WHERE ma_sua = :ma_sua LIMIT 1');
        $check->execute([':ma_sua' => $code]);
        $exists = (bool) $check->fetchColumn();
        $nextId++;
    } while ($exists);

    return $code;
}

function handleImageUpload(?array $file, ?string $oldImage = null): ?string
{
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        return $oldImage;
    }

    $uploadDir = __DIR__ . '/../../uploads/sua/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        return $oldImage;
    }

    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        return $oldImage;
    }

    $ext = match($file['type']) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        default => 'jpg'
    };

    $filename = uniqid('sua_', true) . '.' . $ext;
    $filepath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        // Delete old image if exists
        if ($oldImage && file_exists($uploadDir . $oldImage)) {
            unlink($uploadDir . $oldImage);
        }
        return $filename;
    }

    return $oldImage;
}

$pdo = db();
$status = $_GET['status'] ?? '';
$q = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));

$stmtBrands = $pdo->query('SELECT id, ten_hang FROM hang_sua ORDER BY ten_hang ASC');
$brands = $stmtBrands->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    $maSua = strtoupper(trim($_POST['ma_sua'] ?? ''));

    $tenSua = trim($_POST['ten_sua'] ?? '');
    $hangSuaId = (int) ($_POST['hang_sua_id'] ?? 0);
    $loaiSua = trim($_POST['loai_sua'] ?? '');
    $trongLuong = (int) ($_POST['trong_luong_gram'] ?? 0);
    $donGia = (float) ($_POST['don_gia'] ?? 0);
    $hanSuDung = trim($_POST['han_su_dung'] ?? '');
    $moTa = trim($_POST['mo_ta'] ?? '');

    if ($tenSua === '' || $hangSuaId <= 0) {
        header('Location: index.php?status=invalid');
        exit;
    }

    // Handle image upload
    $hinhAnh = null;
    if ($action === 'save') {
        $hinhAnh = handleImageUpload($_FILES['hinh_anh'] ?? null, null);
    } elseif ($action === 'update' && $id > 0) {
        $stmtOld = $pdo->prepare('SELECT hinh_anh FROM sua WHERE id = :id');
        $stmtOld->execute([':id' => $id]);
        $oldHinh = $stmtOld->fetchColumn();
        $hinhAnh = handleImageUpload($_FILES['hinh_anh'] ?? null, $oldHinh);
    }

    $payload = [
        ':ten_sua' => $tenSua,
        ':hang_sua_id' => $hangSuaId,
        ':loai_sua' => $loaiSua !== '' ? $loaiSua : null,
        ':trong_luong_gram' => $trongLuong > 0 ? $trongLuong : null,
        ':don_gia' => $donGia,
        ':han_su_dung' => $hanSuDung !== '' ? $hanSuDung : null,
        ':mo_ta' => $moTa !== '' ? $moTa : null,
    ];

    if ($hinhAnh) {
        $payload[':hinh_anh'] = $hinhAnh;
    }

    if ($action === 'save') {
        $maSua = $maSua !== '' ? $maSua : generateProductCode($pdo);

        $stmtCheckCode = $pdo->prepare('SELECT 1 FROM sua WHERE ma_sua = :ma_sua LIMIT 1');
        $stmtCheckCode->execute([':ma_sua' => $maSua]);
        if ($stmtCheckCode->fetchColumn()) {
            header('Location: index.php?status=duplicate_code');
            exit;
        }

        $payload[':ma_sua'] = $maSua;
        $stmt = $pdo->prepare('INSERT INTO sua (ma_sua, ten_sua, hang_sua_id, loai_sua, trong_luong_gram, don_gia, han_su_dung, mo_ta' . ($hinhAnh ? ', hinh_anh' : '') . ') VALUES (:ma_sua, :ten_sua, :hang_sua_id, :loai_sua, :trong_luong_gram, :don_gia, :han_su_dung, :mo_ta' . ($hinhAnh ? ', :hinh_anh' : '') . ')');
        $stmt->execute($payload);
        header('Location: index.php?status=created');
        exit;
    }

    if ($action === 'update' && $id > 0) {
        if ($maSua !== '') {
            $stmtCheckCode = $pdo->prepare('SELECT 1 FROM sua WHERE ma_sua = :ma_sua AND id != :id LIMIT 1');
            $stmtCheckCode->execute([':ma_sua' => $maSua, ':id' => $id]);
            if ($stmtCheckCode->fetchColumn()) {
                header('Location: index.php?status=duplicate_code');
                exit;
            }
            $payload[':ma_sua'] = $maSua;
        }

        $payload[':id'] = $id;
        $setSql = 'UPDATE sua SET ma_sua = COALESCE(:ma_sua, ma_sua), ten_sua = :ten_sua, hang_sua_id = :hang_sua_id, loai_sua = :loai_sua, trong_luong_gram = :trong_luong_gram, don_gia = :don_gia, han_su_dung = :han_su_dung, mo_ta = :mo_ta';
        if ($hinhAnh) {
            $setSql .= ', hinh_anh = :hinh_anh';
        }
        $setSql .= ' WHERE id = :id';
        $stmt = $pdo->prepare($setSql);
        $stmt->execute($payload);
        header('Location: index.php?status=updated');
        exit;
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];
    if ($deleteId > 0) {
        // Get image info before deleting
        $stmt = $pdo->prepare('SELECT hinh_anh FROM sua WHERE id = :id');
        $stmt->execute([':id' => $deleteId]);
        $result = $stmt->fetch();
        
        // Delete image file if exists
        if ($result && $result['hinh_anh']) {
            $imagePath = __DIR__ . '/../../uploads/sua/' . $result['hinh_anh'];
            if (file_exists($imagePath)) {
                @unlink($imagePath);
            }
        }
        
        $stmt = $pdo->prepare('DELETE FROM sua WHERE id = :id');
        $stmt->execute([':id' => $deleteId]);
        header('Location: index.php?status=deleted');
        exit;
    }
}

$editing = null;
$editId = (int) ($_GET['edit'] ?? 0);
if ($editId > 0) {
    $stmtEdit = $pdo->prepare('SELECT * FROM sua WHERE id = :id');
    $stmtEdit->execute([':id' => $editId]);
    $editing = $stmtEdit->fetch();
}

$params = [];
$whereClause = '';
if ($q !== '') {
    $whereClause = ' WHERE s.ten_sua LIKE :q_ten_sua OR h.ten_hang LIKE :q_ten_hang OR s.loai_sua LIKE :q_loai_sua';
    $keyword = '%' . $q . '%';
    $params = [
        ':q_ten_sua' => $keyword,
        ':q_ten_hang' => $keyword,
        ':q_loai_sua' => $keyword,
    ];
}

$stmtCount = $pdo->prepare('SELECT COUNT(*) FROM sua s INNER JOIN hang_sua h ON h.id = s.hang_sua_id' . $whereClause);
$stmtCount->execute($params);
$totalItems = (int) $stmtCount->fetchColumn();

$paginator = new Paginator($totalItems, $page);

$sqlList = 'SELECT s.*, h.ten_hang FROM sua s INNER JOIN hang_sua h ON h.id = s.hang_sua_id' . $whereClause . ' ORDER BY s.id DESC LIMIT ' . (int)$paginator->perPage . ' OFFSET ' . (int)$paginator->offset;
$stmtList = $pdo->prepare($sqlList);
if ($q !== '') {
    $stmtList->bindValue(':q_ten_sua', '%' . $q . '%', PDO::PARAM_STR);
    $stmtList->bindValue(':q_ten_hang', '%' . $q . '%', PDO::PARAM_STR);
    $stmtList->bindValue(':q_loai_sua', '%' . $q . '%', PDO::PARAM_STR);
}
$stmtList->execute();
$items = $stmtList->fetchAll();


$messages = [
    'created' => ['success', 'Đã thêm sữa thành công.'],
    'updated' => ['success', 'Đã cập nhật thông tin sữa.'],
    'deleted' => ['success', 'Đã xóa sữa.'],
    'invalid' => ['danger', 'Tên sữa và hãng sữa là bắt buộc.'],
    'duplicate_code' => ['danger', 'Mã sữa đã tồn tại, vui lòng nhập mã khác.'],
];

$pageTitle = 'Thông tin sữa';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <h1 class="h3 mb-0">Quản lý danh mục sữa</h1>
    <a class="btn btn-outline-primary" href="<?= url('index.php') ?>">Về trang chủ</a>
</div>

<?php if (isset($messages[$status])): ?>
    <div class="alert alert-<?= e($messages[$status][0]) ?>"><?= e($messages[$status][1]) ?></div>
<?php endif; ?>

<?php if (!$brands): ?>
    <div class="alert alert-warning">Bạn cần tạo ít nhất một hãng sữa trước khi thêm sản phẩm sữa.</div>
<?php endif; ?>

<?php $isFormOpen = $editing !== null; ?>
<div class="d-lg-none mb-3">
    <button
        type="button"
        id="mobileOpenMilkForm"
        class="btn btn-primary w-100"
        <?= $isFormOpen ? 'style="display:none;"' : '' ?>
        <?= !$brands ? 'disabled' : '' ?>
    >
        Thêm mới
    </button>
</div>

<div class="row g-4">
    <div class="col-lg-4 milk-form-panel <?= $isFormOpen ? 'is-open' : '' ?>" id="milkFormPanel">
        <div class="panel">
            <div class="panel-header d-flex justify-content-between align-items-center gap-2">
                <h2 class="h5 mb-0"><?= $editing ? 'Cập nhật sữa' : 'Thêm sữa mới' ?></h2>
                <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" id="mobileCloseMilkForm">Đóng</button>
            </div>
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'save' ?>">
                    <input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">

                    <div class="mb-3">
                        <label class="form-label">Mã sữa <?= $editing ? '' : '(Bỏ trống để tự động tạo)' ?></label>
                        <input type="text" name="ma_sua" class="form-control" value="<?= e($editing['ma_sua'] ?? '') ?>" <?= !$brands ? 'disabled' : '' ?>>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tên sữa *</label>
                        <input type="text" name="ten_sua" class="form-control" required value="<?= e($editing['ten_sua'] ?? '') ?>" <?= !$brands ? 'disabled' : '' ?>>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hãng sữa *</label>
                        <select name="hang_sua_id" class="form-select" required <?= !$brands ? 'disabled' : '' ?>>
                            <option value="">-- Chọn hãng sữa --</option>
                            <?php $selectedBrand = (int) ($editing['hang_sua_id'] ?? 0); ?>
                            <?php foreach ($brands as $brand): ?>
                                <option value="<?= e($brand['id']) ?>" <?= $selectedBrand === (int) $brand['id'] ? 'selected' : '' ?>><?= e($brand['ten_hang']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Loại sữa</label>
                        <input type="text" name="loai_sua" class="form-control" value="<?= e($editing['loai_sua'] ?? '') ?>" <?= !$brands ? 'disabled' : '' ?>>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Trọng lượng (gram)</label>
                            <input type="number" name="trong_luong_gram" class="form-control" min="0" value="<?= e($editing['trong_luong_gram'] ?? '') ?>" <?= !$brands ? 'disabled' : '' ?>>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Đơn giá (VND)</label>
                            <input type="number" name="don_gia" class="form-control" min="0" step="1000" value="<?= e($editing['don_gia'] ?? '0') ?>" <?= !$brands ? 'disabled' : '' ?>>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hạn sử dụng</label>
                        <input type="date" name="han_su_dung" class="form-control" value="<?= e($editing['han_su_dung'] ?? '') ?>" <?= !$brands ? 'disabled' : '' ?>>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hình ảnh sản phẩm</label>
                        <?php if ($editing && $editing['hinh_anh']): ?>
                            <div class="mb-2">
                                <img src="<?= url('uploads/sua/' . e($editing['hinh_anh'])) ?>" alt="<?= e($editing['ten_sua']) ?>" style="max-width: 100%; max-height: 150px; object-fit: contain;">
                                <div class="small text-muted mt-1">Hình ảnh hiện tại</div>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="hinh_anh" class="form-control" accept="image/*" <?= !$brands ? 'disabled' : '' ?>>
                        <div class="small text-muted mt-1">Hỗ trợ: JPG, PNG, GIF, WebP (tối đa 5MB)</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="mo_ta" rows="3" class="form-control" <?= !$brands ? 'disabled' : '' ?>><?= e($editing['mo_ta'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" <?= !$brands ? 'disabled' : '' ?>><?= $editing ? 'Lưu cập nhật' : 'Thêm mới' ?></button>
                        <?php if ($editing): ?>
                            <a class="btn btn-secondary" href="index.php">Hủy</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header d-flex flex-column flex-md-row justify-content-between gap-2 align-items-md-center">
                <h2 class="h5 mb-0">Danh sách sữa</h2>
                <form method="get" class="d-flex gap-2 milk-filter-form">
                    <input type="text" name="q" class="form-control" placeholder="Tìm tên sữa, hãng, loại" value="<?= e($q) ?>">
                    <button type="submit" class="btn btn-outline-primary">Tìm</button>
                </form>
            </div>
            <div class="panel-body">
                <div class="d-md-none">
                    <?php if (!$items): ?>
                        <div class="text-center text-muted py-3">Chưa có dữ liệu.</div>
                    <?php else: ?>
                        <div class="milk-mobile-list">
                            <?php foreach ($items as $item): ?>
                                <article class="milk-mobile-item">
                                    <div class="milk-mobile-head">
                                        <h3 class="milk-mobile-title mb-1"><?= e($item['ten_sua']) ?></h3>
                                        <span class="badge text-bg-light border">ID: <?= e($item['id']) ?></span>
                                    </div>
                                    <div class="milk-mobile-meta">
                                        <div><span>Hãng:</span> <?= e($item['ten_hang']) ?></div>
                                        <div><span>Loại:</span> <?= e($item['loai_sua'] ?? '') ?></div>
                                        <div><span>Trọng lượng:</span> <?= e($item['trong_luong_gram'] ?? '') ?> gram</div>
                                        <div><span>Giá:</span> <?= number_format((float) $item['don_gia'], 0, ',', '.') ?> VND</div>
                                        <div><span>Hạn sử dụng:</span> <?= e($item['han_su_dung'] ?? '') ?></div>
                                    </div>
                                    <div class="milk-mobile-actions mt-3">
                                        <a class="btn btn-sm btn-info" href="view.php?id=<?= e($item['id']) ?>">Chi tiết</a>
                                        <a class="btn btn-sm btn-warning" href="?<?= e(http_build_query(['edit' => $item['id'], 'page' => $paginator->page, 'q' => $q])) ?>">Sửa</a>
                                        <a class="btn btn-sm btn-danger" href="?<?= e(http_build_query(['delete' => $item['id'], 'page' => $paginator->page, 'q' => $q])) ?>" onclick="return confirm('Bạn chắc chắn muốn xóa?');">Xóa</a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover align-middle milk-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th>Hạn sử dụng</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!$items): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Chưa có dữ liệu.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td data-label="ID"><?= e($item['id']) ?></td>
                                    <td data-label="Sản phẩm">
                                        <strong><?= e($item['ten_sua']) ?></strong>
                                        <div class="small text-muted">Hãng: <?= e($item['ten_hang']) ?> | Loại: <?= e($item['loai_sua'] ?? '') ?></div>
                                        <div class="small text-muted">Trọng lượng: <?= e($item['trong_luong_gram'] ?? '') ?> gram</div>
                                    </td>
                                    <td data-label="Giá"><?= number_format((float) $item['don_gia'], 0, ',', '.') ?> VND</td>
                                    <td data-label="Hạn sử dụng"><?= e($item['han_su_dung'] ?? '') ?></td>
                                    <td data-label="Hành động" class="text-nowrap milk-actions">
                                        <a class="btn btn-sm btn-info" href="view.php?id=<?= e($item['id']) ?>">Chi tiết</a>
                                        <a class="btn btn-sm btn-warning" href="?<?= e(http_build_query(['edit' => $item['id'], 'page' => $paginator->page, 'q' => $q])) ?>">Sửa</a>
                                        <a class="btn btn-sm btn-danger" href="?<?= e(http_build_query(['delete' => $item['id'], 'page' => $paginator->page, 'q' => $q])) ?>" onclick="return confirm('Bạn chắc chắn muốn xóa?');">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?= renderPaginationControls($paginator, $q, [], 'Phân trang sữa') ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var panel = document.getElementById('milkFormPanel');
    var openButton = document.getElementById('mobileOpenMilkForm');
    var closeButton = document.getElementById('mobileCloseMilkForm');

    if (!panel || !openButton || !closeButton) {
        return;
    }

    function syncMobileToggleState() {
        if (panel.classList.contains('is-open')) {
            openButton.style.display = 'none';
            return;
        }

        openButton.style.display = '';
    }

    syncMobileToggleState();

    openButton.addEventListener('click', function () {
        panel.classList.add('is-open');
        syncMobileToggleState();
        panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    closeButton.addEventListener('click', function () {
        panel.classList.remove('is-open');
        syncMobileToggleState();
    });
});
</script>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>


