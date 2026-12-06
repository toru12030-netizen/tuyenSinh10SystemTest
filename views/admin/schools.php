<div class="card">
    <div class="card-header">
        <h3 class="card-title">🏫 Danh Sách Đơn Vị & Trường Học</h3>
        <button class="btn btn-primary btn-sm" onclick="openModal('modalAddSchool')">+ Thêm Trường Học Mới</button>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã Đơn Vị</th>
                    <th>Tên Trường / Cơ Quan</th>
                    <th>Loại</th>
                    <th>Khu Vực</th>
                    <th>Địa Chỉ</th>
                    <th>Số Điện Thoại</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($schools as $s): ?>
                <tr>
                    <td><code><?= htmlspecialchars($s['MaDonVi']) ?></code></td>
                    <td><strong><?= htmlspecialchars($s['TenDonVi']) ?></strong></td>
                    <td>
                        <span class="badge <?= $s['LoaiDonVi'] === 'THPT' ? 'badge-primary' : ($s['LoaiDonVi'] === 'THCS' ? 'badge-info' : 'badge-warning') ?>">
                            <?= htmlspecialchars($s['LoaiDonVi']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($s['KhuVuc'] ?? '') ?></td>
                    <td><?= htmlspecialchars($s['DiaChi'] ?? '') ?></td>
                    <td><?= htmlspecialchars($s['SDT'] ?? '') ?></td>
                    <td><span class="badge badge-success"><?= htmlspecialchars($s['TrangThai']) ?></span></td>
                    <td>
                        <a href="index.php?controller=admin&action=deleteSchool&id=<?= $s['MaDonVi'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Bạn có chắc muốn xóa đơn vị này?')">Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL THÊM TRƯỜNG HỌC MỚI (ÁP DỤNG REGEX VALIDATION) -->
<div id="modalAddSchool" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Thêm Đơn Vị / Trường Học Mới</h4>
            <button class="modal-close" onclick="closeModal('modalAddSchool')">&times;</button>
        </div>
        <form action="index.php?controller=admin&action=createSchool" method="POST">
            <div class="form-group">
                <label class="form-label">Mã trường (*)</label>
                <input type="text" name="school_id" class="form-control" required data-validate="school_id" placeholder="THPT-04 hoặc THCS-03">
            </div>
            <div class="form-group">
                <label class="form-label">Tên trường (*)</label>
                <input type="text" name="school_name" class="form-control" required placeholder="THPT Nguyễn Du">
            </div>
            <div class="form-group">
                <label class="form-label">Loại đơn vị (*)</label>
                <select name="school_type" class="form-control" required>
                    <option value="THPT">Trường THPT</option>
                    <option value="THCS">Trường THCS</option>
                    <option value="So">Sở GD&ĐT</option>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Khu vực</label>
                    <input type="text" name="region" class="form-control" value="KhuVuc_1">
                </div>
                <div class="form-group">
                    <label class="form-label">Tổng chỉ tiêu (nếu là THPT)</label>
                    <input type="number" name="quota" class="form-control" value="600">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="address" class="form-control" placeholder="Quận 1, TP.HCM">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="phone" class="form-control" data-validate="phone" placeholder="0901234567">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" data-validate="email" placeholder="c3.nguyendu@hcm.edu.vn">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddSchool')">Hủy bỏ</button>
                <button type="submit" class="btn btn-primary">Lưu Trường Học</button>
            </div>
        </form>
    </div>
</div>
