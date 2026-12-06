<div class="card">
    <div class="card-header">
        <h3 class="card-title">👥 Quản Lý Tài Khoản (8 Vai Trò)</h3>
        <button class="btn btn-primary btn-sm" onclick="openModal('modalAddUser')">+ Thêm Tài Khoản Mới</button>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã TK</th>
                    <th>Tên Đăng Nhập</th>
                    <th>Vai Trò (Actor)</th>
                    <th>Email</th>
                    <th>Số Điện Thoại</th>
                    <th>Trạng Thái</th>
                    <th>Ngày Cấp</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><code><?= htmlspecialchars($u['MaTaiKhoan']) ?></code></td>
                    <td><strong><?= htmlspecialchars($u['TenDangNhap']) ?></strong></td>
                    <td><span class="badge badge-primary"><?= htmlspecialchars($u['VaiTro']) ?></span></td>
                    <td><?= htmlspecialchars($u['Email'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($u['Sdt'] ?? '—') ?></td>
                    <td>
                        <span class="badge <?= $u['TrangThai'] === 'KichHoat' ? 'badge-success' : 'badge-danger' ?>">
                            <?= htmlspecialchars($u['TrangThai']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($u['NgayCap']) ?></td>
                    <td>
                        <?php if ($u['TenDangNhap'] !== 'admin_system'): ?>
                        <a href="index.php?controller=admin&action=deleteUser&id=<?= $u['MaTaiKhoan'] ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?')">Xóa</a>
                        <?php else: ?>
                        <span style="color: #94a3b8; font-size: 12px;">Hệ thống</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL THÊM TÀI KHOẢN MỚI (ÁP DỤNG REGEX VALIDATION) -->
<div id="modalAddUser" class="modal-overlay<?= !empty($oldUser) ? ' active' : '' ?>">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Thêm Tài Khoản Người Dùng Mới</h4>
            <button class="modal-close" onclick="closeModal('modalAddUser')">&times;</button>
        </div>
        <?php if (!empty($userError)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($userError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form action="index.php?controller=admin&action=createUser" method="POST">
            <div class="form-group">
                <label class="form-label">Tên đăng nhập (*)</label>
                <input type="text" name="username" class="form-control" required data-validate="username" placeholder="Ví dụ: giaovien_toan" value="<?= htmlspecialchars($oldUser['TenDangNhap'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Mật khẩu (*)</label>
                <input type="password" name="password" class="form-control" value="<?= empty($oldUser) ? '123' : '' ?>" required data-validate="password" autocomplete="new-password">
            </div>
            <div class="form-group">
                <label class="form-label">Vai trò (Role) (*)</label>
                <select name="role" class="form-control" required>
                    <option value="Admin" <?= ($oldUser['VaiTro'] ?? 'Admin') === 'Admin' ? 'selected' : '' ?>>Admin (Quản trị viên)</option>
                    <option value="SoGDDT" <?= ($oldUser['VaiTro'] ?? 'Admin') === 'SoGDDT' ? 'selected' : '' ?>>SoGDDT (Cán bộ Sở GD&ĐT)</option>
                    <option value="THCS" <?= ($oldUser['VaiTro'] ?? 'Admin') === 'THCS' ? 'selected' : '' ?>>THCS (Trường THCS)</option>
                    <option value="THPT" <?= ($oldUser['VaiTro'] ?? 'Admin') === 'THPT' ? 'selected' : '' ?>>THPT (Trường THPT)</option>
                    <option value="ThuKyCoiThi" <?= ($oldUser['VaiTro'] ?? 'Admin') === 'ThuKyCoiThi' ? 'selected' : '' ?>>ThuKyCoiThi (Hội đồng coi thi)</option>
                    <option value="ThuKyChamThi" <?= ($oldUser['VaiTro'] ?? 'Admin') === 'ThuKyChamThi' ? 'selected' : '' ?>>ThuKyChamThi (Hội đồng chấm thi)</option>
                    <option value="ThuKyPhucKhao" <?= ($oldUser['VaiTro'] ?? 'Admin') === 'ThuKyPhucKhao' ? 'selected' : '' ?>>ThuKyPhucKhao (Hội đồng phúc khảo)</option>
                    <option value="ThiSinh" <?= ($oldUser['VaiTro'] ?? 'Admin') === 'ThiSinh' ? 'selected' : '' ?>>ThiSinh (Thí sinh / Phụ huynh)</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" data-validate="email" placeholder="email@hcm.edu.vn" value="<?= htmlspecialchars($oldUser['Email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control" data-validate="phone" placeholder="0901234567" value="<?= htmlspecialchars($oldUser['Sdt'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddUser')">Hủy bỏ</button>
                <button type="submit" class="btn btn-primary">Lưu Tài Khoản</button>
            </div>
        </form>
    </div>
</div>
