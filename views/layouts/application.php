<?php
$user = $_SESSION['user'] ?? null;
$role = $user['VaiTro'] ?? '';
$isLoggedIn = !empty($user);
$dbConnected = (DB::getInstance() !== null);
$flash = $_SESSION['flash'] ?? null;
if (isset($_SESSION['flash'])) {
    unset($_SESSION['flash']);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Hệ Thống Tuyển Sinh Vào Lớp 10') ?></title>
    <!-- CSS Hệ thống -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="<?= $isLoggedIn ? 'app-dashboard' : 'app-auth' ?>">

    <?php if (!$dbConnected): ?>
    <div class="db-alert-banner">
        ⚠️ <strong>Chưa kết nối MySQL XAMPP!</strong> Vui lòng bật module MySQL trong XAMPP và Import tập tin <code>database/tuyensinh10_xampp.sql</code> vào phpMyAdmin.
    </div>
    <?php endif; ?>

    <?php if ($isLoggedIn): ?>
    <div class="app-layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon">🎓</div>
                <div class="brand-info">
                    <span class="brand-title">TUYENSINH10</span>
                    <span class="brand-subtitle">Hệ Thống Lớp 10</span>
                </div>
            </div>

            <div class="user-profile-badge">
                <div class="user-avatar"><?= mb_substr($user['TenDangNhap'] ?? 'U', 0, 1) ?></div>
                <div class="user-meta">
                    <div class="user-name"><?= htmlspecialchars($user['TenDangNhap']) ?></div>
                    <span class="badge badge-role"><?= htmlspecialchars($role) ?></span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <?php if ($role === 'Admin'): ?>
                    <a href="index.php?controller=admin&action=index" class="nav-item <?= ($this->folder === 'admin' && empty($_GET['action'])) ? 'active' : '' ?>">📊 Bảng Điều Khiển</a>
                    <a href="index.php?controller=admin&action=users" class="nav-item <?= ($_GET['action'] ?? '') === 'users' ? 'active' : '' ?>">👥 Quản Lý Tài Khoản</a>
                    <a href="index.php?controller=admin&action=schools" class="nav-item <?= ($_GET['action'] ?? '') === 'schools' ? 'active' : '' ?>">🏫 Quản Lý Trường Học</a>
                    <a href="index.php?controller=admin&action=quotas" class="nav-item <?= ($_GET['action'] ?? '') === 'quotas' ? 'active' : '' ?>">📈 Chỉ Tiêu Tuyển Sinh</a>
                    <a href="index.php?controller=admin&action=logs" class="nav-item <?= ($_GET['action'] ?? '') === 'logs' ? 'active' : '' ?>">📜 Nhật Ký Hệ Thống</a>
                <?php elseif ($role === 'SoGDDT'): ?>
                    <a href="index.php?controller=sogddt&action=index" class="nav-item <?= empty($_GET['action']) || $_GET['action'] === 'index' ? 'active' : '' ?>">🏛️ Tổng Quan Sở GD&ĐT</a>
                    <a href="index.php?controller=sogddt&action=councils" class="nav-item <?= ($_GET['action'] ?? '') === 'councils' ? 'active' : '' ?>">📋 Điểm & Hội Đồng Thi</a>
                    <a href="index.php?controller=sogddt&action=phach" class="nav-item <?= ($_GET['action'] ?? '') === 'phach' ? 'active' : '' ?>">📑 Quản Lý Phách Bài Thi</a>
                    <a href="index.php?controller=sogddt&action=admission" class="nav-item <?= ($_GET['action'] ?? '') === 'admission' ? 'active' : '' ?>">⚙️ Xét Tuyển Tự Động</a>
                    <a href="index.php?controller=sogddt&action=statistics" class="nav-item <?= ($_GET['action'] ?? '') === 'statistics' ? 'active' : '' ?>">📊 Thống Kê Điểm Chuẩn</a>
                <?php elseif ($role === 'THCS'): ?>
                    <a href="index.php?controller=thcs&action=index" class="nav-item active">📚 Quản Lý Hồ Sơ Lớp 9</a>
                <?php elseif ($role === 'THPT'): ?>
                    <a href="index.php?controller=thpt&action=index" class="nav-item <?= empty($_GET['action']) || $_GET['action'] === 'index' ? 'active' : '' ?>">🏫 Tra Cứu Kết Quả</a>
                    <a href="index.php?controller=thpt&action=results" class="nav-item <?= ($_GET['action'] ?? '') === 'results' ? 'active' : '' ?>">🏆 Danh Sách Trúng Tuyển</a>
                    <a href="index.php?controller=thpt&action=supplementary" class="nav-item <?= ($_GET['action'] ?? '') === 'supplementary' ? 'active' : '' ?>">🎯 Xét Tuyển Bổ Sung</a>
                <?php elseif ($role === 'ThuKyCoiThi' || $role === 'HoiDongThi'): ?>
                    <a href="index.php?controller=coithi&action=index" class="nav-item active">📝 Phân Công Coi Thi</a>
                <?php elseif ($role === 'ThuKyChamThi' || $role === 'HoiDongCham'): ?>
                    <a href="index.php?controller=chamthi&action=index" class="nav-item active">✍️ Nhập Điểm Theo Phách</a>
                <?php elseif ($role === 'ThuKyPhucKhao' || $role === 'HoiDongPhucKhao'): ?>
                    <a href="index.php?controller=phuckhao&action=index" class="nav-item active">🔍 Xử Lý Phúc Khảo</a>
                <?php elseif ($role === 'ThiSinh'): ?>
                    <a href="index.php?controller=thisinh&action=index" class="nav-item <?= empty($_GET['action']) || $_GET['action'] === 'index' ? 'active' : '' ?>">🏠 Trang Cá Nhân Thí Sinh</a>
                    <a href="index.php?controller=thisinh&action=preferences" class="nav-item <?= ($_GET['action'] ?? '') === 'preferences' ? 'active' : '' ?>">🎯 Đăng Ký Nguyện Vọng</a>
                    <a href="index.php?controller=thisinh&action=scores" class="nav-item <?= ($_GET['action'] ?? '') === 'scores' ? 'active' : '' ?>">📊 Tra Cứu Điểm Thi</a>
                    <a href="index.php?controller=thisinh&action=admission" class="nav-item <?= ($_GET['action'] ?? '') === 'admission' ? 'active' : '' ?>">🎓 Trúng Tuyển & Nhập Học</a>
                    <a href="index.php?controller=thisinh&action=appeal" class="nav-item <?= ($_GET['action'] ?? '') === 'appeal' ? 'active' : '' ?>">📝 Đơn Phúc Khảo</a>
                <?php endif; ?>

                <div class="sidebar-divider"></div>
                <a href="index.php?controller=auth&action=logout" class="nav-item nav-logout" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?')">🚪 Đăng Xuất</a>
            </nav>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <div class="main-wrapper">
            <header class="topbar">
                <div class="topbar-title">
                    <h4><?= htmlspecialchars($title ?? 'Hệ Thống Tuyển Sinh Lớp 10') ?></h4>
                </div>
                <div class="topbar-actions">
                    <span class="user-greeting">Xin chào, <strong><?= htmlspecialchars($user['TenDangNhap']) ?></strong></span>
                    <a href="index.php?controller=auth&action=logout" class="btn btn-outline btn-sm">Đăng xuất</a>
                </div>
            </header>

            <main class="content-body">
                <?php if ($flash): ?>
                <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
                <?php endif; ?>

                <?= $content ?>
            </main>
        </div>
    </div>
    <?php else: ?>
        <!-- Giao diện khi chưa đăng nhập (Auth Login) -->
        <main class="auth-wrapper">
            <?php if ($flash): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>" style="max-width: 480px; margin: 15px auto;">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    <?php endif; ?>

    <!-- FRONT-END ASSETS: REGEX VALIDATOR & MAIN JS -->
    <script src="assets/js/regex_validator.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
