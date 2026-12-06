<div class="card" style="background: linear-gradient(135deg, #f0fdf4 0%, #e0e7ff 100%); border-color: #c7d2fe;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div>
            <h3 style="font-size: 20px; font-weight: 800; color: #1e1b4b; margin-bottom: 6px;">
                🚀 Thuật Toán Xét Tuyển Tự Động Lớp 10 (Chuẩn TH1, TH2, TH3)
            </h3>
            <p style="font-size: 14px; color: #4338ca; max-width: 750px;">
                Hệ thống tự động phân loại nguyện vọng, xét tuyển theo chỉ tiêu từng trường THPT: lấy 50% NV1, 30% NV2, 20% NV3 (TH1), tự động bù trừ tỷ lệ 60/40 khi NV1 thiếu (TH2), và vét cạn NV3 (TH3).
            </p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="index.php?controller=sogddt&action=runAdmission" 
               class="btn btn-primary" 
               onclick="return confirm('Chạy thuật toán xét tuyển tự động cho toàn bộ kỳ thi?')">
                ⚙️ Chạy Xét Tuyển Tự Động
            </a>
            <a href="index.php?controller=sogddt&action=publish" 
               class="btn btn-success" 
               onclick="return confirm('Công bố kết quả trúng tuyển và điểm chuẩn đến toàn bộ thí sinh?')">
                📢 Công Bố Kết Quả
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">🎯 Điểm Chuẩn Trúng Tuyển Các Trường THPT</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Trường THPT</th>
                    <th>Loại Diện</th>
                    <th>Điểm Chuẩn NV1</th>
                    <th>Điểm Chuẩn NV2</th>
                    <th>Điểm Chuẩn NV3</th>
                    <th>Trạng Thái</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $grouped = [];
                foreach ($cutoffs as $c) {
                    $grouped[$c['TenDonVi']][$c['ThuTuNguyenVong']] = $c['MucDiem'];
                }
                foreach ($grouped as $schoolName => $scores):
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($schoolName) ?></strong></td>
                    <td><span class="badge badge-info">Thường</span></td>
                    <td><strong style="color: var(--primary); font-size: 15px;"><?= $scores[1] ?? '—' ?></strong></td>
                    <td><strong style="color: var(--warning); font-size: 15px;"><?= $scores[2] ?? '—' ?></strong></td>
                    <td><strong style="color: var(--danger); font-size: 15px;"><?= $scores[3] ?? '—' ?></strong></td>
                    <td><span class="badge badge-success">Chính Thức</span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">🏆 Danh Sách Kết Quả Xét Tuyển Toàn Tỉnh</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>SBD</th>
                    <th>Họ và Tên</th>
                    <th>Trường THCS</th>
                    <th>Điểm Xét Tuyển</th>
                    <th>Trường Trúng Tuyển</th>
                    <th>Kết Quả Xét Tuyển</th>
                    <th>Trạng Thái Công Bố</th>
                    <th>Xác Nhận Nhập Học</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $r): ?>
                <tr>
                    <td><code><?= htmlspecialchars($r['SoBaoDanh']) ?></code></td>
                    <td><strong><?= htmlspecialchars($r['HoTen']) ?></strong></td>
                    <td><?= htmlspecialchars($r['TruongTHCS'] ?? '') ?></td>
                    <td><strong style="color: var(--primary); font-size: 16px;"><?= htmlspecialchars($r['DiemXetTuyen']) ?></strong></td>
                    <td><?= htmlspecialchars($r['TruongTrungTuyen'] ?? '—') ?></td>
                    <td>
                        <span class="badge <?= str_starts_with($r['KetQua'], 'TrungTuyen') ? 'badge-success' : 'badge-danger' ?>">
                            <?= htmlspecialchars($r['KetQua']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge <?= $r['TrangThaiCongBo'] === 'DaCongBo' ? 'badge-success' : 'badge-warning' ?>">
                            <?= htmlspecialchars($r['TrangThaiCongBo']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge <?= ($r['TrangThaiXacNhan'] ?? '') === 'DaNhapHoc' ? 'badge-primary' : 'badge-outline' ?>">
                            <?= htmlspecialchars($r['TrangThaiXacNhan'] ?? 'Chưa xác nhận') ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
