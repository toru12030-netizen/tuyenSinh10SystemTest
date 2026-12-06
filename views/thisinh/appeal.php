<div class="card">
    <div class="card-header">
        <h3 class="card-title">📝 Đăng Ký & Theo Dõi Đơn Phúc Khảo Bài Thi</h3>
        <button class="btn btn-primary btn-sm" onclick="openModal('modalSendAppeal')">+ Nộp Đơn Phúc Khảo</button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã Đơn</th>
                    <th>Môn Phúc Khảo</th>
                    <th>Ngày Nộp</th>
                    <th>Điểm Trước Phúc Khảo</th>
                    <th>Điểm Sau Phúc Khảo</th>
                    <th>Trạng Thái</th>
                    <th>Ghi Chú Của Hội Đồng</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($appeals)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #94a3b8; padding: 24px;">Bạn chưa nộp đơn phúc khảo môn thi nào.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($appeals as $pk): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($pk['MaPhucKhao']) ?></code></td>
                        <td><strong><?= htmlspecialchars($pk['TenMonThi']) ?></strong></td>
                        <td><?= htmlspecialchars($pk['NgayDangKy']) ?></td>
                        <td><?= htmlspecialchars($pk['DiemTruocPhucKhao']) ?></td>
                        <td>
                            <strong style="color: var(--success); font-size: 16px;">
                                <?= htmlspecialchars($pk['DiemSauPhucKhao'] ?? 'Đang chấm lại') ?>
                            </strong>
                        </td>
                        <td>
                            <span class="badge <?= $pk['TrangThai'] === 'DaCoKetQua' ? 'badge-success' : 'badge-warning' ?>">
                                <?= htmlspecialchars($pk['TrangThai']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($pk['GhiChu'] ?? '') ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL NỘP ĐƠN PHÚC KHẢO (QUY ĐỊNH REGEX ĐIỂM) -->
<div id="modalSendAppeal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Nộp Đơn Phúc Khảo Bài Thi Tuyển Sinh</h4>
            <button class="modal-close" onclick="closeModal('modalSendAppeal')">&times;</button>
        </div>
        <form action="index.php?controller=thisinh&action=sendAppeal" method="POST">
            <div class="form-group">
                <label class="form-label">Chọn môn thi cần phúc khảo (*)</label>
                <select name="subject" class="form-control" required id="selectAppealSubject">
                    <?php foreach ($subjects as $s): ?>
                    <option value="<?= $s['MaMonThi'] ?>"><?= htmlspecialchars($s['TenMonThi']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Điểm hiện tại công bố (*)</label>
                <input type="text" name="current_score" class="form-control" required data-validate="score" placeholder="Ví dụ: 8.50">
            </div>

            <div class="form-group">
                <label class="form-label">Lý do đề nghị phúc khảo (*)</label>
                <textarea name="reason" class="form-control" rows="3" required placeholder="Ghi rõ lý do (ví dụ: Em nhận thấy câu 3 làm đúng đáp án nhưng bị trừ điểm nhầm, em xin chấm lại...)"></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalSendAppeal')">Hủy bỏ</button>
                <button type="submit" class="btn btn-primary">Gửi Đơn Phúc Khảo</button>
            </div>
        </form>
    </div>
</div>
