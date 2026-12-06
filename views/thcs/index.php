<div class="card">
    <div class="card-header">
        <h3 class="card-title">📚 Danh Sách Hồ Sơ Thí Sinh Lớp 9 THCS</h3>
        <button class="btn btn-primary btn-sm" onclick="openModal('modalAddCandidate')">+ Thêm Hồ Sơ Thí Sinh Mới</button>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>SBD</th>
                    <th>Họ và Tên</th>
                    <th>Lớp</th>
                    <th>CCCD</th>
                    <th>Ngày Sinh</th>
                    <th>Giới Tính</th>
                    <th>Trường THCS</th>
                    <th>Điểm UT</th>
                    <th>ĐTB Lớp 9</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($candidates as $c): ?>
                <tr>
                    <td><code><?= htmlspecialchars($c['SoBaoDanh'] ?? 'Chưa cấp') ?></code></td>
                    <td><strong><?= htmlspecialchars($c['HoTen']) ?></strong></td>
                    <td><span class="badge badge-info"><?= htmlspecialchars($c['LopHoc'] ?? '') ?></span></td>
                    <td><?= htmlspecialchars($c['CCCD']) ?></td>
                    <td><?= htmlspecialchars($c['NgaySinh']) ?></td>
                    <td><?= htmlspecialchars($c['GioiTinh']) ?></td>
                    <td><?= htmlspecialchars($c['TenTruongTHCS'] ?? '') ?></td>
                    <td><?= htmlspecialchars($c['DiemUuTien'] ?? '0.0') ?></td>
                    <td><strong style="color: var(--primary);"><?= htmlspecialchars($c['DiemTrungBinhLop9'] ?? '0.0') ?></strong></td>
                    <td><span class="badge badge-success"><?= htmlspecialchars($c['TrangThaiHoSo'] ?? 'DaDuyet') ?></span></td>
                    <td>
                        <a href="index.php?controller=thcs&action=deleteCandidate&id=<?= $c['MaThiSinh'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Bạn có chắc muốn xóa hồ sơ thí sinh này?')">Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL THÊM HỒ SƠ THÍ SINH (QUY ĐỊNH CÁC REGEX CHẶT CHẼ) -->
<div id="modalAddCandidate" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Thêm Hồ Sơ Thí Sinh Dự Thi Lớp 10</h4>
            <button class="modal-close" onclick="closeModal('modalAddCandidate')">&times;</button>
        </div>
        <form action="index.php?controller=thcs&action=createCandidate" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Họ và tên thí sinh (*)</label>
                    <input type="text" name="fullname" class="form-control" required data-validate="fullname" placeholder="Nguyễn Văn A">
                </div>
                <div class="form-group">
                    <label class="form-label">Số báo danh (6 số) (*)</label>
                    <input type="text" name="sbd" class="form-control" required data-validate="sbd" placeholder="100109">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Căn cước công dân (12 số) (*)</label>
                    <input type="text" name="cccd" class="form-control" required data-validate="cccd" placeholder="079208001234">
                </div>
                <div class="form-group">
                    <label class="form-label">Ngày sinh (*)</label>
                    <input type="date" name="dob" class="form-control" required value="2011-05-15">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Giới tính (*)</label>
                    <select name="gender" class="form-control">
                        <option value="Nam">Nam</option>
                        <option value="Nu">Nữ</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Lớp học (bắt đầu bằng 9) (*)</label>
                    <input type="text" name="class_name" class="form-control" required data-validate="class_name" placeholder="9A1">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Trường THCS (*)</label>
                    <select name="thcs_id" class="form-control" required>
                        <?php foreach ($thcsSchools as $ts): ?>
                        <option value="<?= $ts['MaDonVi'] ?>"><?= htmlspecialchars($ts['TenDonVi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Điểm ưu tiên (0 - 5)</label>
                    <input type="text" name="priority_score" class="form-control" value="0.0" data-validate="priority_score">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Điểm TB lớp 9 (0 - 10)</label>
                    <input type="text" name="gpa9" class="form-control" value="8.5" data-validate="gpa">
                </div>
                <div class="form-group">
                    <label class="form-label">Số điện thoại phụ huynh</label>
                    <input type="text" name="phone" class="form-control" data-validate="phone" placeholder="0901234567">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Email liên hệ</label>
                <input type="email" name="email" class="form-control" data-validate="email" placeholder="hocsinh@gmail.com">
            </div>

            <div class="form-group">
                <label class="form-label">Địa chỉ thường trú</label>
                <input type="text" name="address" class="form-control" placeholder="Quận 1, TP.HCM">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddCandidate')">Hủy bỏ</button>
                <button type="submit" class="btn btn-primary">Lưu Hồ Sơ Thí Sinh</button>
            </div>
        </form>
    </div>
</div>
