<div class="card">
    <div class="card-header">
        <h3 class="card-title">📦 Quản Lý Thùng & Bì Bài Thi Đã Niêm Phong</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã Bì</th>
                    <th>Mã Thùng</th>
                    <th>Môn Thi</th>
                    <th>Số Lượng Bài</th>
                    <th>Trạng Thái Phách</th>
                    <th>Tiến Độ Nhập Điểm</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bags as $b): ?>
                <tr>
                    <td><code><?= htmlspecialchars($b['MaBi']) ?></code></td>
                    <td><?= htmlspecialchars($b['MaThung']) ?></td>
                    <td><span class="badge badge-primary"><?= htmlspecialchars($b['TenMonThi']) ?></span></td>
                    <td><?= htmlspecialchars($b['SoLuongBaiThiThucTe']) ?> bài</td>
                    <td><span class="badge badge-success"><?= htmlspecialchars($b['TrangThaiPhach']) ?></span></td>
                    <td>
                        <div style="background: #e2e8f0; border-radius: 9999px; height: 10px; width: 120px; overflow: hidden; display: inline-block; vertical-align: middle;">
                            <div style="background: var(--success); height: 100%; width: <?= $b['TienDoNhapDiem'] ?>%;"></div>
                        </div>
                        <span style="font-weight: 600; margin-left: 6px;"><?= $b['TienDoNhapDiem'] ?>%</span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">📑 Danh Sách Mã Phách Bài Thi Đã Cấp</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã Bài Thi</th>
                    <th>Mã Phách (Ẩn SBD khi chấm)</th>
                    <th>Môn Thi</th>
                    <th>SBD Đối Chiếu</th>
                    <th>Họ Tên Thí Sinh</th>
                    <th>Điểm V1</th>
                    <th>Điểm V2</th>
                    <th>Điểm Kết Luận</th>
                    <th>Trạng Thái</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($exams as $e): ?>
                <tr>
                    <td><code><?= htmlspecialchars($e['MaBaiThi']) ?></code></td>
                    <td><strong style="color: var(--primary); font-size: 15px;"><?= htmlspecialchars($e['MaPhach']) ?></strong></td>
                    <td><span class="badge badge-info"><?= htmlspecialchars($e['TenMonThi']) ?></span></td>
                    <td><?= htmlspecialchars($e['SoBaoDanh']) ?></td>
                    <td><strong><?= htmlspecialchars($e['HoTen'] ?? '') ?></strong></td>
                    <td><?= htmlspecialchars($e['DiemVong1'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($e['DiemVong2'] ?? '—') ?></td>
                    <td><strong style="color: var(--success); font-size: 16px;"><?= htmlspecialchars($e['DiemSo'] ?? '—') ?></strong></td>
                    <td><span class="badge badge-success"><?= htmlspecialchars($e['TrangThaiNhapDiem']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
