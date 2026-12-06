<div class="card">
    <div class="card-header">
        <h3 class="card-title">🏛️ Danh Sách Điểm Thi Tuyển Sinh</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã Điểm Thi</th>
                    <th>Tên Điểm Thi</th>
                    <th>Địa Điểm</th>
                    <th>Số Phòng Thi</th>
                    <th>Trạng Thái</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sites as $s): ?>
                <tr>
                    <td><code><?= htmlspecialchars($s['MaDiemThi']) ?></code></td>
                    <td><strong><?= htmlspecialchars($s['TenDiemThi']) ?></strong></td>
                    <td><?= htmlspecialchars($s['DiaDiem']) ?></td>
                    <td><?= htmlspecialchars($s['SoPhongThi']) ?> phòng</td>
                    <td><span class="badge badge-success"><?= htmlspecialchars($s['TrangThai']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">📋 Danh Sách Hội Đồng Thi (Coi thi, Chấm thi, Phúc khảo)</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã Hội Đồng</th>
                    <th>Tên Hội Đồng</th>
                    <th>Loại Hội Đồng</th>
                    <th>Số Quyết Định</th>
                    <th>Thời Gian Bắt Đầu</th>
                    <th>Thời Gian Kết Thúc</th>
                    <th>Trạng Thái</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($councils as $c): ?>
                <tr>
                    <td><code><?= htmlspecialchars($c['MaHoiDong']) ?></code></td>
                    <td><strong><?= htmlspecialchars($c['TenHoiDong']) ?></strong></td>
                    <td>
                        <span class="badge <?= $c['LoaiHoiDong'] === 'ChamThi' ? 'badge-primary' : ($c['LoaiHoiDong'] === 'CoiThi' ? 'badge-info' : 'badge-warning') ?>">
                            <?= htmlspecialchars($c['LoaiHoiDong']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($c['SoQuyetDinh']) ?></td>
                    <td><?= htmlspecialchars($c['ThoiGianBatDau']) ?></td>
                    <td><?= htmlspecialchars($c['ThoiGianKetThuc']) ?></td>
                    <td><span class="badge badge-success"><?= htmlspecialchars($c['TrangThai']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
