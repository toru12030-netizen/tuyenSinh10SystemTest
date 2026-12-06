<div class="card">
    <div class="card-header">
        <h3 class="card-title">🔍 Hội Đồng Phúc Khảo - Xử Lý Đơn & Cập Nhật Điểm</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã Đơn</th>
                    <th>SBD</th>
                    <th>Họ và Tên</th>
                    <th>Môn Thi</th>
                    <th>Điểm Gốc</th>
                    <th>Điểm Sau Phúc Khảo</th>
                    <th>Trạng Thái</th>
                    <th>Cán Bộ Xử Lý</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($appeals)): ?>
                <tr>
                    <td colspan="9" style="text-align: center; color: #94a3b8; padding: 24px;">Hiện chưa có đơn phúc khảo nào cần xử lý.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($appeals as $pk): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($pk['MaPhucKhao']) ?></code></td>
                        <td><?= htmlspecialchars($pk['SoBaoDanh']) ?></td>
                        <td><strong><?= htmlspecialchars($pk['HoTen']) ?></strong></td>
                        <td><span class="badge badge-info"><?= htmlspecialchars($pk['TenMonThi']) ?></span></td>
                        <td><strong style="color: #64748b;"><?= htmlspecialchars($pk['DiemTruocPhucKhao']) ?></strong></td>
                        <td>
                            <strong style="color: var(--success); font-size: 16px;">
                                <?= htmlspecialchars($pk['DiemSauPhucKhao'] ?? 'Chưa chấm') ?>
                            </strong>
                        </td>
                        <td>
                            <span class="badge <?= $pk['TrangThai'] === 'DaCoKetQua' ? 'badge-success' : 'badge-warning' ?>">
                                <?= htmlspecialchars($pk['TrangThai']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($pk['TenCanBoXuLy'] ?? '—') ?></td>
                        <td>
                            <?php if (in_array($pk['TrangThai'], ['ChoXuLy', 'DangCham'], true)): ?>
                            <button class="btn btn-primary btn-sm" onclick="openAppealModal('<?= $pk['MaPhucKhao'] ?>', '<?= $pk['HoTen'] ?>', '<?= $pk['TenMonThi'] ?>', '<?= $pk['DiemTruocPhucKhao'] ?>')">
                                ✍️ Ghi Nhận Điểm
                            </button>
                            <?php else: ?>
                            <span style="color: #64748b; font-size: 13px;">Chỉ xem</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL CẬP NHẬT KẾT QUẢ PHÚC KHẢO (REGEX SCORE) -->
<div id="modalUpdateAppeal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Xử Lý Kết Quả Phúc Khảo: <span id="spanCandidateName" style="color: var(--primary);"></span></h4>
            <button class="modal-close" onclick="closeModal('modalUpdateAppeal')">&times;</button>
        </div>
        <form action="index.php?controller=phuckhao&action=updateAppeal" method="POST">
            <input type="hidden" name="appeal_id" id="inputAppealId">
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Môn thi</label>
                    <input type="text" id="spanSubjectName" class="form-control" readonly style="background: #f1f5f9;">
                </div>
                <div class="form-group">
                    <label class="form-label">Điểm trước phúc khảo</label>
                    <input type="text" id="spanOldScore" class="form-control" readonly style="background: #f1f5f9;">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Điểm sau phúc khảo (0.00 - 10.00) (*)</label>
                <input type="text" name="new_score" class="form-control" required data-validate="score" placeholder="Nhập điểm mới">
            </div>

            <div class="form-group">
                <label class="form-label">Cán bộ chủ trì chấm lại (*)</label>
                <select name="officer_id" class="form-control" required>
                    <?php foreach ($officers as $o): ?>
                    <option value="<?= $o['MaCanBo'] ?>"><?= htmlspecialchars($o['HoTen']) ?> (<?= $o['MonGiangDay'] ?? '' ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Biên bản đối thoại / Lý do điều chỉnh (*)</label>
                <textarea name="note" class="form-control" rows="3" required placeholder="Ghi nhận sai sót cộng điểm hoặc chấm lại bài thi theo đối thoại..."></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalUpdateAppeal')">Hủy bỏ</button>
                <button type="submit" class="btn btn-primary">Lưu Kết Quả Phúc Khảo</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAppealModal(appealId, name, subject, oldScore) {
    document.getElementById('inputAppealId').value = appealId;
    document.getElementById('spanCandidateName').textContent = name;
    document.getElementById('spanSubjectName').value = subject;
    document.getElementById('spanOldScore').value = oldScore;
    openModal('modalUpdateAppeal');
}
</script>
