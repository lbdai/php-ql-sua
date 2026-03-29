<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/pagination.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function generateCustomerCode(PDO $pdo): string
{
    $stmt = $pdo->query('SELECT id FROM khach_hang ORDER BY id DESC LIMIT 1');
    $lastId = (int) ($stmt->fetchColumn() ?: 0);
    $nextId = $lastId + 1;

    do {
        $code = 'KH' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
        $check = $pdo->prepare('SELECT 1 FROM khach_hang WHERE ma_kh = :ma_kh LIMIT 1');
        $check->execute([':ma_kh' => $code]);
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

    $hoTen = trim($_POST['ho_ten'] ?? '');
    $gioiTinh = $_POST['gioi_tinh'] ?? 'Khac';
    $ngaySinh = trim($_POST['ngay_sinh'] ?? '');
    $diaChi = trim($_POST['dia_chi'] ?? '');
    $dienThoai = trim($_POST['dien_thoai'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($hoTen === '') {
        header('Location: index.php?status=invalid');
        exit;
    }

    if (!in_array($gioiTinh, ['Nam', 'Nu', 'Khac'], true)) {
        $gioiTinh = 'Khac';
    }

    $payload = [
        ':ho_ten' => $hoTen,
        ':gioi_tinh' => $gioiTinh,
        ':ngay_sinh' => $ngaySinh !== '' ? $ngaySinh : null,
        ':dia_chi' => $diaChi !== '' ? $diaChi : null,
        ':dien_thoai' => $dienThoai !== '' ? $dienThoai : null,
        ':email' => $email !== '' ? $email : null,
    ];

    if ($action === 'save') {
        $payload[':ma_kh'] = generateCustomerCode($pdo);
        $stmt = $pdo->prepare('INSERT INTO khach_hang (ma_kh, ho_ten, gioi_tinh, ngay_sinh, dia_chi, dien_thoai, email) VALUES (:ma_kh, :ho_ten, :gioi_tinh, :ngay_sinh, :dia_chi, :dien_thoai, :email)');
        $stmt->execute($payload);
        header('Location: index.php?status=created');
        exit;
    }

    if ($action === 'update' && $id > 0) {
        $payload[':id'] = $id;
        $stmt = $pdo->prepare('UPDATE khach_hang SET ho_ten = :ho_ten, gioi_tinh = :gioi_tinh, ngay_sinh = :ngay_sinh, dia_chi = :dia_chi, dien_thoai = :dien_thoai, email = :email WHERE id = :id');
        $stmt->execute($payload);
        header('Location: index.php?status=updated');
        exit;
    }
}

if (isset($_GET['delete'])) {
    $deleteId = (int) $_GET['delete'];
    if ($deleteId > 0) {
        $stmt = $pdo->prepare('DELETE FROM khach_hang WHERE id = :id');
        $stmt->execute([':id' => $deleteId]);
        header('Location: index.php?status=deleted');
        exit;
    }
}

$editing = null;
$editId = (int) ($_GET['edit'] ?? 0);
if ($editId > 0) {
    $stmtEdit = $pdo->prepare('SELECT * FROM khach_hang WHERE id = :id');
    $stmtEdit->execute([':id' => $editId]);
    $editing = $stmtEdit->fetch();
}

$whereClause = '';
if ($q !== '') {
    $whereClause = ' WHERE k.ho_ten LIKE :q_name OR k.dien_thoai LIKE :q_phone OR k.email LIKE :q_email';
}

$stmtCount = $pdo->prepare('SELECT COUNT(*) FROM khach_hang k' . $whereClause);
if ($q !== '') {
    $searchTerm = '%' . $q . '%';
    $stmtCount->bindValue(':q_name', $searchTerm, PDO::PARAM_STR);
    $stmtCount->bindValue(':q_phone', $searchTerm, PDO::PARAM_STR);
    $stmtCount->bindValue(':q_email', $searchTerm, PDO::PARAM_STR);
}
$stmtCount->execute();
$totalItems = (int) $stmtCount->fetchColumn();

$paginator = new Paginator($totalItems, $page);

$sqlList = 'SELECT k.id, k.ma_kh, k.ho_ten, k.gioi_tinh, k.ngay_sinh, k.dia_chi, k.dien_thoai, k.email FROM khach_hang k' . $whereClause . ' ORDER BY k.id DESC LIMIT ' . (int)$paginator->perPage . ' OFFSET ' . (int)$paginator->offset;
$stmtList = $pdo->prepare($sqlList);
if ($q !== '') {
    $searchTerm = '%' . $q . '%';
    $stmtList->bindValue(':q_name', $searchTerm, PDO::PARAM_STR);
    $stmtList->bindValue(':q_phone', $searchTerm, PDO::PARAM_STR);
    $stmtList->bindValue(':q_email', $searchTerm, PDO::PARAM_STR);
}
$stmtList->execute();
$items = $stmtList->fetchAll();

$messages = [
    'created' => ['success', 'Đã thêm khách hàng thành công.'],
    'updated' => ['success', 'Đã cập nhật thông tin khách hàng.'],
    'deleted' => ['success', 'Đã xoá khách hàng.'],
    'invalid' => ['danger', 'Họ tên khách hàng là bắt buộc.'],
];

$pageTitle = 'Quản lý khách hàng';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
    <h1 class="h3 mb-0">Quản lý thông tin khách hàng</h1>
    <a class="btn btn-outline-primary" href="<?= url('index.php') ?>">Về trang chủ</a>
</div>

<?php if (isset($messages[$status])): ?>
    <div class="alert alert-<?= e($messages[$status][0]) ?>"><?= e($messages[$status][1]) ?></div>
<?php endif; ?>

<?php $isFormOpen = $editing !== null; ?>
<div class="d-lg-none mb-3">
    <button
        type="button"
        id="mobileOpenCustomerForm"
        class="btn btn-primary w-100"
        <?= $isFormOpen ? 'style="display:none;"' : '' ?>
    >
        Thêm mới
    </button>
</div>

<div class="row g-4">
    <div class="col-lg-4 milk-form-panel <?= $isFormOpen ? 'is-open' : '' ?>" id="customerFormPanel">
        <div class="panel">
            <div class="panel-header d-flex justify-content-between align-items-center gap-2">
                <h2 class="h5 mb-0"><?= $editing ? 'Cập nhật khách hàng' : 'Thêm khách hàng mới' ?></h2>
                <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" id="mobileCloseCustomerForm">Đóng</button>
            </div>
            <div class="panel-body">
                <form method="post">
                    <input type="hidden" name="action" value="<?= $editing ? 'update' : 'save' ?>">
                    <input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">

                    <div class="mb-3">
                        <label class="form-label">Họ tên *</label>
                        <input type="text" name="ho_ten" class="form-control" required value="<?= e($editing['ho_ten'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giới tính</label>
                        <select name="gioi_tinh" class="form-select">
                            <?php $selectedGender = $editing['gioi_tinh'] ?? 'Khac'; ?>
                            <option value="Nam" <?= $selectedGender === 'Nam' ? 'selected' : '' ?>>Nam</option>
                            <option value="Nu" <?= $selectedGender === 'Nu' ? 'selected' : '' ?>>Nữ</option>
                            <option value="Khac" <?= $selectedGender === 'Khac' ? 'selected' : '' ?>>Khác</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày sinh</label>
                        <input type="date" name="ngay_sinh" class="form-control" value="<?= e($editing['ngay_sinh'] ?? '') ?>">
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
                <h2 class="h5 mb-0">Danh sách khách hàng</h2>
                <form method="get" class="d-flex gap-2">
                    <input type="text" name="q" class="form-control" placeholder="Tìm tên, SDT, email" value="<?= e($q) ?>">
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
                                <?php $genderLabel = ($item['gioi_tinh'] ?? 'Khac') === 'Nu' ? 'Nữ' : ((($item['gioi_tinh'] ?? 'Khac') === 'Khac') ? 'Khác' : 'Nam'); ?>
                                <article class="milk-mobile-item">
                                    <div class="milk-mobile-head">
                                        <h3 class="milk-mobile-title mb-1"><?= e($item['ho_ten']) ?></h3>
                                        <span class="badge text-bg-light border"><?= e($item['ma_kh'] ?? '') ?></span>
                                    </div>
                                    <div class="milk-mobile-meta">
                                        <div><span>Giới tính:</span> <?= e($genderLabel) ?></div>
                                        <div><span>Ngày sinh:</span> <?= e($item['ngay_sinh'] ?? '') ?></div>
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
                                <th>Mã KH</th>
                                <th>Họ tên</th>
                                <th>Liên hệ</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!$items): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Chưa có dữ liệu.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= e($item['ma_kh'] ?? '') ?></td>
                                    <td>
                                        <strong><?= e($item['ho_ten']) ?></strong>
                                        <?php $genderLabel = ($item['gioi_tinh'] ?? 'Khac') === 'Nu' ? 'Nữ' : ((($item['gioi_tinh'] ?? 'Khac') === 'Khac') ? 'Khác' : 'Nam'); ?>
                                        <div class="small text-muted">Giới tính: <?= e($genderLabel) ?> | Ngày sinh: <?= e($item['ngay_sinh'] ?? '') ?></div>
                                    </td>
                                    <td>
                                        <div><?= e($item['dien_thoai'] ?? '') ?></div>
                                        <div class="small text-muted"><?= e($item['email'] ?? '') ?></div>
                                    </td>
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

                <?= renderPaginationControls($paginator, $q, [], 'Phân trang khách hàng') ?>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var panel = document.getElementById('customerFormPanel');
    var openButton = document.getElementById('mobileOpenCustomerForm');
    var closeButton = document.getElementById('mobileCloseCustomerForm');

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
