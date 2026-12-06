<div class="card">
    <div class="card-header">
        <h3 class="card-title">📜 Nhật Ký Hệ Thống (Audit Logging)</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Thời Gian</th>
                    <th>Tài Khoản</th>
                    <th>Vai Trò</th>
                    <th>Hành Động</th>
                    <th>Đối Tượng</th>
                    <th>Mã Đối Tượng</th>
                    <th>Lý Do / Chi Tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $l): ?>
                <tr>
                    <td><?= htmlspecialchars($l['ThoiGian']) ?></td>
                    <td><strong><?= htmlspecialchars($l['TenDangNhap'] ?? 'System') ?></strong></td>
                    <td><span class="badge badge-role"><?= htmlspecialchars($l['VaiTro'] ?? 'SYSTEM') ?></span></td>
                    <td><span class="badge badge-info"><?= htmlspecialchars($l['HanhDong']) ?></span></td>
                    <td><?= htmlspecialchars($l['DoiTuongTacDong']) ?></td>
                    <td><code><?= htmlspecialchars($l['MaDoiTuong']) ?></code></td>
                    <td><?= htmlspecialchars($l['LyDo'] ?? '') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
