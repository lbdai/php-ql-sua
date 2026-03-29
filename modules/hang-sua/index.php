<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/pagination.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function generateBrandCode(PDO $pdo): string
{
    $stmt = $pdo->query('SELECT id FROM hang_sua ORDER BY id DESC LIMIT 1');
    $lastId = (int) ($stmt->fetchColumn() ?: 0);
    $nextId = $lastId + 1;

    do {
        $code = 'HS' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
        $check = $pdo->prepare('SELECT 1 FROM hang_sua WHERE ma_hs = :ma_hs LIMIT 1');
        $check->execute([':ma_hs' => $code]);
        $exists = (bool) $check->fetchColumn();
        $nextId++;
    } while ($exists);

    return $code;
}

$pdo = db();
$status = $_GET['status'] ?? '';
$q = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    $maHang = strtoupper(trim($_POST['ma_hs'] ?? ''));
    $tenHang = trim($_POST['ten_hang'] ?? '');
    $diaChi = trim($_POST['dia_chi'] ?? '');
    $dienThoai = trim($_POST['dien_thoai'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($tenHang === '') {
        header('Location: index.php?status=invalid');
        exit;
    }

    if ($action === 'save') {
        $maHang = $maHang !== '' ? $maHang : generateBrandCode($pdo);

        $stmtCheckCode = $pdo->prepare('SELECT 1 FROM hang_sua WHERE ma_hs = :ma_hs LIMIT 1');
        $stmtCheckCode->execute([':ma_hs' => $maHang]);
        if ($stmtCheckCode->fetchColumn()) {
            header('Location: index.php?status=duplicate_code');
            exit;
        }

        $stmt = $pdo->prepare('INSERT INTO hang_sua (ma_hs, ten_hang, dia_chi, dien_thoai, email) VALUES (:ma_hs, :ten_hang, :dia_chi, :dien_thoai, :email)');
        $stmt->execute([
            ':ma_hs' => $maHang,
            ':ten_hang' => $tenHang,
            ':dia_chi' => $diaChi !== '' ? $diaChi : null,
            ':dien_thoai' => $dienThoai !== '' ? $dienThoai : null,
            ':email' => $email !== '' ? $email : null,
        ]);
        header('Location: index.php?status=created');
        exit;
    }

    if ($action === 'update' && $id > 0) {
        if ($maHang === '') {
            header('Location: index.php?status=invalid_code');
            exit;
        }

        $stmtCheckCode = $pdo->prepare('SELECT 1 FROM hang_sua WHERE ma_hs = :ma_hs AND id <> :id LIMIT 1');
        $stmtCheckCode->execute([
            ':ma_hs' => $maHang,
            ':id' => $id,
        ]);
        if ($stmtCheckCode->fetchColumn()) {
            header('Location: index.php?status=duplicate_code');
            exit;
        }

        $stmt = $pdo->prepare('UPDATE hang_sua SET ma_hs = :ma_hs, ten_hang = :ten_hang, dia_chi = :dia_chi, dien_thoai = :dien_thoai, email = :email WHERE id = :id');
        $stmt->execute([
            ':id' => $id,
            ':ma_hs' => $maHang,
            ':ten_hang' => $tenHang,
            ':dia_chi' => $diaChi !== '' ? $diaChi : null,
            ':dien_thoai' => $dienThoai !== '' ? $dienThoai : null,
            ':email' => $email !== '' ? $email : null,
        ]);
        header('Location: index.php?status=updated');
        exit;
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];

    if ($deleteId > 0) {
        try {
            $stmt = $pdo->prepare('DELETE FROM hang_sua WHERE id = :id');
            $stmt->execute([':id' => $deleteId]);
            header('Location: index.php?status=deleted');
            exit;
        } catch (PDOException $exception) {
            header('Location: index.php?status=delete_error');
            exit;
        }
    }
}

$editing = null;
$editId = (int) ($_GET['edit'] ?? 0);
if ($editId > 0) {
    $stmtEdit = $pdo->prepare('SELECT * FROM hang_sua WHERE id = :id');
    $stmtEdit->execute([':id' => $editId]);
    $editing = $stmtEdit->fetch();
}

$params = [];
$whereClause = '';
if ($q !== '') {
    $whereClause = ' WHERE ten_hang LIKE :q_ten_hang OR dien_thoai LIKE :q_dien_thoai OR email LIKE :q_email';
    $searchTerm = '%' . $q . '%';
    $params[':q_ten_hang'] = $searchTerm;
    $params[':q_dien_thoai'] = $searchTerm;
    $params[':q_email'] = $searchTerm;
}

$stmtCount = $pdo->prepare('SELECT COUNT(*) FROM hang_sua' . $whereClause);
$stmtCount->execute($params);
$totalItems = (int) $stmtCount->fetchColumn();

$paginator = new Paginator($totalItems, $page);

$sqlList = 'SELECT * FROM hang_sua' . $whereClause . ' ORDER BY id DESC LIMIT ' . (int)$paginator->perPage . ' OFFSET ' . (int)$paginator->offset;
$stmtList = $pdo->prepare($sqlList);
if ($q !== '') {
    $stmtList->bindValue(':q_ten_hang', $searchTerm, PDO::PARAM_STR);
    $stmtList->bindValue(':q_dien_thoai', $searchTerm, PDO::PARAM_STR);
    $stmtList->bindValue(':q_email', $searchTerm, PDO::PARAM_STR);
}
$stmtList->execute();
$items = $stmtList->fetchAll();

$messages = [
    'created' => ['success', 'Đã thêm hãng sữa thành công.'],
    'updated' => ['success', 'Đã cập nhật thông tin hãng sữa.'],
    'deleted' => ['success', 'Đã xóa hãng sữa.'],
    'invalid' => ['danger', 'Tên hãng sữa là bắt buộc.'],
    'invalid_code' => ['danger', 'Mã hãng là bắt buộc khi cập nhật.'],
    'duplicate_code' => ['danger', 'Mã hãng đã tồn tại. Vui lòng nhập mã khác.'],
    'delete_error' => ['danger', 'Không thể xóa hãng sữa này vì đang có sản phẩm sữa liên kết.'],
];

$pageTitle = 'Thông tin hãng sữa';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <h1 class="h3 mb-0">Thông tin hãng sữa</h1>
    <a class="btn btn-outline-primary" href="<?= url('index.php') ?>">Về trang chủ</a>
</div>

<?php if (isset($messages[$status])): ?>
    <div class="alert alert-<?= e($messages[$status][0]) ?>"><?= e($messages[$status][1]) ?></div>
<?php endif; ?>

<?php $isFormOpen = $editing !== null; ?>
<div class="d-lg-none mb-3">
    <button
        type="button"
        id="mobileOpenBrandForm"
        class="btn btn-primary w-100"
        <?= $isFormOpen ? 'style="display:none;"' : '' ?>
    >
        Thêm mới
    </button>
</div>

<div class="row g-4">
    <div class="col-lg-4 milk-form-panel <?= $isFormOpen ? 'is-open' : '' ?>" id="brandFormPanel">
        <div class="panel">
            <div class="panel-header d-flex justify-content-between align-items-center gap-2">
                <h2 class="h5 mb-0"><?= $editing ? 'Cập nhật' : 'Thêm mới' ?></h2>
                <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" id="mobileCloseBrandForm">Đóng</button>
            </div>
            <div class="panel-body">
                <form method="post">
                    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'save' ?>">
                    <input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label">Mã hãng</label>
                        <input
                            type="text"
                            name="ma_hs"
                            class="form-control"
                            value="<?= e($editing['ma_hs'] ?? '') ?>"
                            placeholder="Để trống để tự động tạo"
                        >
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tên hãng sữa *</label>
                        <input type="text" name="ten_hang" class="form-control" required value="<?= e($editing['ten_hang'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <input type="text" name="dia_chi" class="form-control" value="<?= e($editing['dia_chi'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Điện thoại</label>
                        <input type="text" name="dien_thoai" class="form-control" value="<?= e($editing['dien_thoai'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= e($editing['email'] ?? '') ?>">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><?= $editing ? 'Lưu cập nhật' : 'Thêm mới' ?></button>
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
                <h2 class="h5 mb-0">Danh sách hãng sữa</h2>
                <form method="get" class="d-flex gap-2">
                    <input type="text" name="q" class="form-control" placeholder="Tìm kiếm" value="<?= e($q) ?>">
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
                                        <h3 class="milk-mobile-title mb-1"><?= e($item['ten_hang']) ?></h3>
                                        <span class="badge text-bg-light border"><?= e($item['ma_hs'] ?? '') ?></span>
                                    </div>
                                    <div class="milk-mobile-meta">
                                        <div><span>Điện thoại:</span> <?= e($item['dien_thoai'] ?? '') ?></div>
                                        <div><span>Email:</span> <?= e($item['email'] ?? '') ?></div>
                                        <div><span>Địa chỉ:</span> <?= e($item['dia_chi'] ?? '') ?></div>
                                    </div>
                                    <div class="milk-mobile-actions mt-3">
                                        <a class="btn btn-sm btn-warning" href="?<?= e(http_build_query(['edit' => $item['id'], 'page' => $paginator->page, 'q' => $q])) ?>">Sửa</a>
                                        <a class="btn btn-sm btn-danger" href="?<?= e(http_build_query(['delete' => $item['id'], 'page' => $paginator->page, 'q' => $q])) ?>" onclick="return confirm('Bạn chắc chắn muốn xóa?');">Xóa</a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Mã hãng</th>
                                <th>Tên hãng</th>
                                <th>Điện thoại</th>
                                <th>Hòm thư</th>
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
                                    <td><?= e($item['ma_hs'] ?? '') ?></td>
                                    <td>
                                        <strong><?= e($item['ten_hang']) ?></strong>
                                        <div class="small text-muted"><?= e($item['dia_chi'] ?? '') ?></div>
                                    </td>
                                    <td><?= e($item['dien_thoai'] ?? '') ?></td>
                                    <td><?= e($item['email'] ?? '') ?></td>
                                    <td class="text-nowrap">
                                        <a class="btn btn-sm btn-warning" href="?<?= e(http_build_query(['edit' => $item['id'], 'page' => $paginator->page, 'q' => $q])) ?>">Sửa</a>
                                        <a class="btn btn-sm btn-danger" href="?<?= e(http_build_query(['delete' => $item['id'], 'page' => $paginator->page, 'q' => $q])) ?>" onclick="return confirm('Bạn chắc chắn muốn xóa?');">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?= renderPaginationControls($paginator, $q, [], 'Phân trang hãng sữa') ?>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var panel = document.getElementById('brandFormPanel');
    var openButton = document.getElementById('mobileOpenBrandForm');
    var closeButton = document.getElementById('mobileCloseBrandForm');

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
