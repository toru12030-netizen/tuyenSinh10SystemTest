<div class="card">
    <div class="card-header">
        <h3 class="card-title">📈 Quản Lý Chỉ Tiêu Tuyển Sinh Lớp 10</h3>
        <button class="btn btn-primary btn-sm" onclick="openModal('modalAddQuota')">+ Thêm Chỉ Tiêu</button>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã Chỉ Tiêu</th>
                    <th>Trường THPT</th>
                    <th>Năm Học</th>
                    <th>Loại Diện</th>
                    <th>Số Lượng Chỉ Tiêu</th>
                    <th>Trạng Thái</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($quotas as $q): ?>
                <tr>
                    <td><code><?= htmlspecialchars($q['MaChiTieu']) ?></code></td>
                    <td><strong><?= htmlspecialchars($q['TenDonVi']) ?></strong></td>
                    <td><?= htmlspecialchars($q['NamHoc']) ?></td>
                    <td><span class="badge badge-info"><?= htmlspecialchars($q['LoaiDien']) ?></span></td>
                    <td><strong style="color: var(--primary); font-size: 16px;"><?= htmlspecialchars($q['SoLuong']) ?></strong></td>
                    <td><span class="badge badge-success"><?= htmlspecialchars($q['TrangThai']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL THÊM CHỈ TIÊU (REGEX VALIDATION CHO NĂM HỌC) -->
<div id="modalAddQuota" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Thêm Chỉ Tiêu Tuyển Sinh</h4>
            <button class="modal-close" onclick="closeModal('modalAddQuota')">&times;</button>
        </div>
        <form action="index.php?controller=admin&action=createQuota" method="POST">
            <div class="form-group">
                <label class="form-label">Chọn trường THPT (*)</label>
                <select name="school_id" class="form-control" required>
                    <?php foreach ($thptSchools as $s): ?>
                    <option value="<?= $s['MaDonVi'] ?>"><?= htmlspecialchars($s['TenDonVi']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Năm học (*)</label>
                    <input type="text" name="year" class="form-control" value="2026" required data-validate="year">
                </div>
                <div class="form-group">
                    <label class="form-label">Loại diện (*)</label>
                    <select name="quota_type" class="form-control">
                        <option value="Thuong">Thường (Chính thức)</option>
                        <option value="TuyenThang">Tuyển thẳng</option>
                        <option value="Chuyen">Chuyên</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Số lượng chỉ tiêu (*)</label>
                <input type="number" name="quantity" class="form-control" value="650" required min="1">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddQuota')">Hủy bỏ</button>
                <button type="submit" class="btn btn-primary">Lưu Chỉ Tiêu</button>
            </div>
        </form>
    </div>
</div>
