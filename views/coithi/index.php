<div class="card">
    <div class="card-header">
        <h3 class="card-title">📝 Danh Sách Phân Công Cán Bộ Coi Thi</h3>
        <button class="btn btn-primary btn-sm" onclick="openModal('modalAssignProctor')">+ Phân Công Mới</button>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã PC</th>
                    <th>Cán Bộ Coi Thi</th>
                    <th>Môn Giảng Dạy</th>
                    <th>Điểm Thi</th>
                    <th>Phòng Thi</th>
                    <th>Môn Thi</th>
                    <th>Ngày Thi & Buổi</th>
                    <th>Vai Trò</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($assignments as $a): ?>
                <tr>
                    <td><code><?= htmlspecialchars($a['MaPhanCong']) ?></code></td>
                    <td><strong><?= htmlspecialchars($a['TenCanBo']) ?></strong></td>
                    <td><?= htmlspecialchars($a['MonGiangDay'] ?? '') ?></td>
                    <td><?= htmlspecialchars($a['TenDiemThi']) ?></td>
                    <td><span class="badge badge-info"><?= htmlspecialchars($a['TenPhong']) ?></span></td>
                    <td><span class="badge badge-primary"><?= htmlspecialchars($a['TenMonThi']) ?></span></td>
                    <td><?= htmlspecialchars($a['NgayThi']) ?> (<?= $a['BuoiThi'] ?>)</td>
                    <td><?= htmlspecialchars($a['VaiTroCoiThi']) ?></td>
                    <td>
                        <a href="index.php?controller=coithi&action=deleteAssign&id=<?= $a['MaPhanCong'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Hủy phân công coi thi này?')">Hủy</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL PHÂN CÔNG COI THI (CẢNH BÁO TRÙNG LỊCH) -->
<div id="modalAssignProctor" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Phân Công Cán Bộ Coi Thi Mới</h4>
            <button class="modal-close" onclick="closeModal('modalAssignProctor')">&times;</button>
        </div>
        <form action="index.php?controller=coithi&action=assign" method="POST">
            <div class="form-group">
                <label class="form-label">Chọn cán bộ / giáo viên (*)</label>
                <select name="officer_id" class="form-control" required>
                    <?php foreach ($officers as $o): ?>
                    <option value="<?= $o['MaCanBo'] ?>">
                        <?= htmlspecialchars($o['HoTen']) ?> (Môn: <?= $o['MonGiangDay'] ?? 'Tất cả' ?> - <?= $o['TenDonVi'] ?? '' ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Chọn phòng thi (*)</label>
                <select name="room_id" class="form-control" required>
                    <?php foreach ($rooms as $r): ?>
                    <option value="<?= $r['MaPhongThi'] ?>">
                        <?= htmlspecialchars($r['TenPhong']) ?> - <?= htmlspecialchars($r['TenDiemThi']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Chọn lịch thi & buổi thi (*)</label>
                <select name="schedule_id" class="form-control" required>
                    <?php foreach ($schedules as $sc): ?>
                    <option value="<?= $sc['MaLichThi'] ?>">
                        Môn <?= htmlspecialchars($sc['TenMonThi']) ?> (<?= $sc['NgayThi'] ?> - Buổi <?= $sc['BuoiThi'] ?> - <?= $sc['ThoiGianBatDau'] ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Vai trò coi thi (*)</label>
                <select name="role" class="form-control" required>
                    <option value="GiamThi_1">Giám thị 1 (Chính)</option>
                    <option value="GiamThi_2">Giám thị 2</option>
                    <option value="GiamSat">Giám sát hành lang</option>
                </select>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAssignProctor')">Hủy bỏ</button>
                <button type="submit" class="btn btn-primary">Xác Nhận Phân Công</button>
            </div>
        </form>
    </div>
</div>
