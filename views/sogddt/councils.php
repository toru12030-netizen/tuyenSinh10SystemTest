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
        <button class="btn btn-primary btn-sm" onclick="openModal('modalAddCouncil')">+ Thành Lập Hội Đồng</button>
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

<div id="modalAddCouncil" class="modal-overlay<?= !empty($oldCouncil) ? ' active' : '' ?>">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Thành Lập Hội Đồng Thi</h4>
            <button class="modal-close" onclick="closeModal('modalAddCouncil')">&times;</button>
        </div>
        <?php if (!empty($councilError)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($councilError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <form action="index.php?controller=sogddt&action=createCouncil" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($councilToken) ?>">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Mã hội đồng (*)</label>
                    <input type="text" name="council_id" class="form-control" required maxlength="50" pattern="[A-Za-z0-9_-]+" value="<?= htmlspecialchars($oldCouncil['MaHoiDong'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="HD-COI-02">
                </div>
                <div class="form-group">
                    <label class="form-label">Loại hội đồng (*)</label>
                    <select name="council_type" class="form-control" required>
                        <?php foreach (['CoiThi' => 'Coi thi', 'ChamThi' => 'Chấm thi', 'PhucKhao' => 'Phúc khảo'] as $value => $label): ?>
                        <option value="<?= $value ?>" <?= ($oldCouncil['LoaiHoiDong'] ?? 'CoiThi') === $value ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Tên hội đồng (*)</label>
                <input type="text" name="council_name" class="form-control" required maxlength="255" value="<?= htmlspecialchars($oldCouncil['TenHoiDong'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Số quyết định (*)</label>
                    <input type="text" name="decision" class="form-control" required maxlength="100" value="<?= htmlspecialchars($oldCouncil['SoQuyetDinh'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Điểm thi (*)</label>
                    <select name="site_id" class="form-control" required>
                        <option value="">Chọn điểm thi</option>
                        <?php foreach ($sites as $site): if ($site['TrangThai'] !== 'HoatDong') continue; ?>
                        <option value="<?= htmlspecialchars($site['MaDiemThi']) ?>" <?= ($oldCouncil['MaDiemThi'] ?? '') === $site['MaDiemThi'] ? 'selected' : '' ?>><?= htmlspecialchars($site['TenDiemThi']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Thời gian bắt đầu (*)</label>
                    <input type="datetime-local" name="start_time" class="form-control" required value="<?= htmlspecialchars($oldCouncil['ThoiGianBatDau'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Thời gian kết thúc (*)</label>
                    <input type="datetime-local" name="end_time" class="form-control" required value="<?= htmlspecialchars($oldCouncil['ThoiGianKetThuc'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalAddCouncil')">Hủy bỏ</button>
                <button type="submit" class="btn btn-primary">Thành Lập Hội Đồng</button>
            </div>
        </form>
    </div>
</div>
