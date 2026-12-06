<div class="card" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); color: #ffffff;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <span class="badge" style="background: #4f46e5; color: #ffffff; margin-bottom: 8px;">CỔNG THÔNG TIN THÍ SINH</span>
            <h2 style="font-size: 24px; font-weight: 800; margin-bottom: 4px;">
                <?= htmlspecialchars($student['HoTen'] ?? 'Thí sinh') ?>
            </h2>
            <p style="font-size: 14px; color: #c7d2fe;">
                Số Báo Danh: <strong style="color: #ffffff;"><?= htmlspecialchars($student['SoBaoDanh'] ?? '100101') ?></strong> | 
                CCCD: <strong style="color: #ffffff;"><?= htmlspecialchars($student['CCCD'] ?? '') ?></strong> | 
                Lớp: <strong style="color: #ffffff;"><?= htmlspecialchars($student['LopHoc'] ?? '') ?></strong> - <?= htmlspecialchars($student['TenTruongTHCS'] ?? '') ?>
            </p>
        </div>
        <div>
            <a href="index.php?controller=thisinh&action=preferences" class="btn btn-warning" style="font-weight: 700;">
                🎯 Điều Chỉnh Nguyện Vọng
            </a>
        </div>
    </div>
</div>

<div class="grid-stats">
    <div class="stat-card">
        <div class="stat-icon">🎯</div>
        <div>
            <div class="stat-value"><?= count($wishes) ?> / 3</div>
            <div class="stat-label">Nguyện vọng đã đăng ký</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📝</div>
        <div>
            <div class="stat-value"><?= count($scores) ?></div>
            <div class="stat-label">Môn thi đã có điểm</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏆</div>
        <div>
            <div class="stat-value" style="font-size: 18px; color: var(--primary);">
                <?= $admission ? $admission['KetQua'] : 'Đang xét tuyển' ?>
            </div>
            <div class="stat-label">Trạng thái trúng tuyển</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏫</div>
        <div>
            <div class="stat-value" style="font-size: 16px; color: var(--success);">
                <?= $admission['TenTruongTHPT'] ?? 'Chưa công bố' ?>
            </div>
            <div class="stat-label">Trường trúng tuyển</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">🎯 Nguyện Vọng Dự Thi Đã Đăng Ký</h3>
        <a href="index.php?controller=thisinh&action=preferences" class="btn btn-outline btn-sm">Chỉnh sửa</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Thứ Tự</th>
                    <th>Trường THPT</th>
                    <th>Khu Vực</th>
                    <th>Địa Chỉ</th>
                    <th>Loại Diện</th>
                    <th>Trạng Thái</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($wishes)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #94a3b8; padding: 20px;">Bạn chưa đăng ký nguyện vọng.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($wishes as $w): ?>
                    <tr>
                        <td><span class="badge badge-primary">Nguyện Vọng <?= $w['ThuTuNguyenVong'] ?></span></td>
                        <td><strong><?= htmlspecialchars($w['TenTruongTHPT']) ?></strong></td>
                        <td><?= htmlspecialchars($w['KhuVuc']) ?></td>
                        <td><?= htmlspecialchars($w['DiaChi']) ?></td>
                        <td><?= htmlspecialchars($w['LoaiDien']) ?></td>
                        <td><span class="badge badge-success"><?= htmlspecialchars($w['TrangThai']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
