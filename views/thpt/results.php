<div class="card">
    <div class="card-header">
        <h3 class="card-title">🏆 Danh Sách Thí Sinh Trúng Tuyển Vào Trường</h3>
        <span class="badge badge-success" style="font-size: 14px; padding: 6px 12px;">
            Tổng trúng tuyển: <?= count($results) ?> thí sinh
        </span>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>SBD</th>
                    <th>Họ và Tên</th>
                    <th>CCCD</th>
                    <th>Lớp 9</th>
                    <th>Điểm Xét Tuyển</th>
                    <th>Nguyện Vọng Đỗ</th>
                    <th>Xác Nhận Nhập Học</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($results)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #94a3b8; padding: 24px;">Chưa có thí sinh trúng tuyển nào được ghi nhận.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($results as $r): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($r['SoBaoDanh']) ?></code></td>
                        <td><strong><?= htmlspecialchars($r['HoTen']) ?></strong></td>
                        <td><?= htmlspecialchars($r['CCCD']) ?></td>
                        <td><?= htmlspecialchars($r['LopHoc']) ?></td>
                        <td><strong style="color: var(--primary); font-size: 16px;"><?= htmlspecialchars($r['DiemXetTuyen']) ?></strong></td>
                        <td><span class="badge badge-primary"><?= htmlspecialchars($r['KetQua']) ?></span></td>
                        <td>
                            <span class="badge <?= ($r['TrangThaiXacNhan'] ?? '') === 'DaNhapHoc' ? 'badge-success' : 'badge-warning' ?>">
                                <?= htmlspecialchars($r['TrangThaiXacNhan'] ?? 'Chưa xác nhận') ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
