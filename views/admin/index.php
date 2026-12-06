<div class="grid-stats">
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div>
            <div class="stat-value"><?= $userCount ?></div>
            <div class="stat-label">Tài khoản người dùng</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏫</div>
        <div>
            <div class="stat-value"><?= $schoolCount ?></div>
            <div class="stat-label">Đơn vị & Trường học</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🎓</div>
        <div>
            <div class="stat-value"><?= $candidateCount ?></div>
            <div class="stat-label">Hồ sơ thí sinh dự thi</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">⚙️</div>
        <div>
            <div class="stat-value">MySQL</div>
            <div class="stat-label">Cơ sở dữ liệu XAMPP</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">📜 Hoạt Động Gần Đây Trên Hệ Thống</h3>
        <a href="index.php?controller=admin&action=logs" class="btn btn-outline btn-sm">Xem tất cả nhật ký</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Thời gian</th>
                    <th>Người thực hiện</th>
                    <th>Hành động</th>
                    <th>Đối tượng</th>
                    <th>Nội dung / Lý do</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentLogs as $log): ?>
                <tr>
                    <td><?= htmlspecialchars($log['ThoiGian']) ?></td>
                    <td><strong><?= htmlspecialchars($log['TenDangNhap'] ?? 'System') ?></strong></td>
                    <td><span class="badge badge-info"><?= htmlspecialchars($log['HanhDong']) ?></span></td>
                    <td><?= htmlspecialchars($log['DoiTuongTacDong']) ?>: <?= htmlspecialchars($log['MaDoiTuong']) ?></td>
                    <td><?= htmlspecialchars($log['LyDo'] ?? '') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
