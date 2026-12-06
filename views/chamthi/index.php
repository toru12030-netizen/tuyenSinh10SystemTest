<div class="card">
    <div class="card-header">
        <h3 class="card-title">✍️ Danh Sách Môn Thi & Tiến Độ Chấm Thi</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã Môn</th>
                    <th>Tên Môn Thi</th>
                    <th>Hệ Số</th>
                    <th>Tiến Độ Nhập Điểm</th>
                    <th>Trạng Thái Khóa Điểm</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subjects as $sub): ?>
                <tr>
                    <td><code><?= htmlspecialchars($sub['MaMonThi']) ?></code></td>
                    <td><strong><?= htmlspecialchars($sub['TenMonThi']) ?></strong></td>
                    <td><?= htmlspecialchars($sub['HeSo']) ?></td>
                    <td>
                        <div style="background: #e2e8f0; border-radius: 9999px; height: 10px; width: 140px; overflow: hidden; display: inline-block; vertical-align: middle;">
                            <div style="background: var(--primary); height: 100%; width: <?= $sub['TienDoNhapDiem'] ?>%;"></div>
                        </div>
                        <span style="font-weight: 600; margin-left: 8px;"><?= $sub['TienDoNhapDiem'] ?>%</span>
                    </td>
                    <td>
                        <span class="badge <?= $sub['TrangThaiKhoaDiem'] === 'DaKhoa' ? 'badge-danger' : 'badge-success' ?>">
                            <?= htmlspecialchars($sub['TrangThaiKhoaDiem']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($sub['TrangThaiKhoaDiem'] !== 'DaKhoa'): ?>
                        <a href="index.php?controller=chamthi&action=lockSubject&subject=<?= $sub['MaMonThi'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Khóa điểm môn <?= $sub['TenMonThi'] ?>? Sau khi khóa không thể sửa.')">
                            🔒 Khóa Điểm Môn
                        </a>
                        <?php else: ?>
                        <span style="color: #64748b; font-size: 13px;">Đã khóa</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">📝 Bảng Nhập & Khớp Điểm Theo Mã Phách Bài Thi</h3>
    </div>
    <p style="color: #64748b; font-size: 13px; margin-bottom: 16px;">
        * Nhập điểm vòng 1 và vòng 2 theo mã phách (Ẩn thông tin cá nhân thí sinh). Hệ thống tự động so khớp điểm theo quy chế.
    </p>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã Phách</th>
                    <th>Môn Thi</th>
                    <th>Điểm Vòng 1</th>
                    <th>Điểm Vòng 2</th>
                    <th>Điểm Vòng 3 (Trọng tài)</th>
                    <th>Điểm Kết Luận</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($exams as $ex): ?>
                <tr>
                    <td><strong style="color: var(--primary); font-size: 16px;"><?= htmlspecialchars($ex['MaPhach']) ?></strong></td>
                    <td><span class="badge badge-info"><?= htmlspecialchars($ex['TenMonThi']) ?></span></td>
                    <td><?= htmlspecialchars($ex['DiemVong1'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($ex['DiemVong2'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($ex['DiemVong3'] ?? '—') ?></td>
                    <td><strong style="color: var(--success); font-size: 16px;"><?= htmlspecialchars($ex['DiemSo'] ?? '—') ?></strong></td>
                    <td>
                        <span class="badge <?= $ex['TrangThaiNhapDiem'] === 'KhopDiem' ? 'badge-success' : 'badge-warning' ?>">
                            <?= htmlspecialchars($ex['TrangThaiNhapDiem']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($ex['TrangThaiKhoaDiem'] === 'DaKhoa'): ?>
                        <span style="color: #64748b; font-size: 13px;">Chỉ xem (đã khóa)</span>
                        <?php else: ?>
                        <button class="btn btn-outline btn-sm" onclick="openScoreModal('<?= $ex['MaBaiThi'] ?>', '<?= $ex['MaPhach'] ?>', '<?= $ex['DiemVong1'] ?? '' ?>', '<?= $ex['DiemVong2'] ?? '' ?>', '<?= $ex['DiemVong3'] ?? '' ?>')">
                            ✏️ Nhập / Sửa Điểm
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL NHẬP ĐIỂM BÀI THI (QUY ĐỊNH REGEX ĐIỂM TỪ 0.00 ĐẾN 10.00) -->
<div id="modalEnterScore" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h4>Nhập Điểm Bài Thi Theo Mã Phách: <span id="modalPhachCode" style="color: var(--primary);"></span></h4>
            <button class="modal-close" onclick="closeModal('modalEnterScore')">&times;</button>
        </div>
        <form action="index.php?controller=chamthi&action=saveScore" method="POST">
            <input type="hidden" name="exam_id" id="inputExamId">
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Điểm vòng 1 (0.00 - 10.00) (*)</label>
                    <input type="text" name="score1" id="inputScore1" class="form-control" required data-validate="score" placeholder="8.50">
                </div>
                <div class="form-group">
                    <label class="form-label">Điểm vòng 2 (0.00 - 10.00) (*)</label>
                    <input type="text" name="score2" id="inputScore2" class="form-control" required data-validate="score" placeholder="8.50">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Điểm vòng 3 (Trọng tài nếu lệch > 0.5)</label>
                <input type="text" name="score3" id="inputScore3" class="form-control" data-validate="score" placeholder="Bỏ trống nếu không lệch điểm">
            </div>

            <div class="form-group">
                <label class="form-label">Lý do điều chỉnh / Ghi chú</label>
                <input type="text" name="reason" class="form-control" value="Khớp điểm theo biên bản chấm thi">
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEnterScore')">Hủy bỏ</button>
                <button type="submit" class="btn btn-primary">Lưu Điểm Bài Thi</button>
            </div>
        </form>
    </div>
</div>

<script>
function openScoreModal(examId, phach, s1, s2, s3) {
    document.getElementById('inputExamId').value = examId;
    document.getElementById('modalPhachCode').textContent = phach;
    document.getElementById('inputScore1').value = s1;
    document.getElementById('inputScore2').value = s2;
    document.getElementById('inputScore3').value = s3;
    openModal('modalEnterScore');
}
</script>
