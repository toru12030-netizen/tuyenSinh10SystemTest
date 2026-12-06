<div class="card">
    <div class="card-header">
        <h3 class="card-title">📊 Kết Quả Điểm Thi Tuyển Sinh Vào Lớp 10</h3>
        <span class="badge badge-info" style="font-size: 14px;">SBD: <?= htmlspecialchars($student['SoBaoDanh'] ?? '') ?></span>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Môn Thi</th>
                    <th>Hệ Số</th>
                    <th>Điểm Bài Thi</th>
                    <th>Trạng Thái Công Bố</th>
                    <th>Đơn Phúc Khảo</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $totalScore = floatval($student['DiemUuTien'] ?? 0.0);
                if (empty($scores)): 
                ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #94a3b8; padding: 24px;">Điểm bài thi của bạn đang được chấm hoặc chưa công bố.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($scores as $sc): 
                        $totalScore += floatval($sc['DiemSo'] ?? 0);
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($sc['TenMonThi']) ?></strong></td>
                        <td><?= htmlspecialchars($sc['HeSo']) ?></td>
                        <td>
                            <strong style="color: var(--primary); font-size: 18px;">
                                <?= htmlspecialchars($sc['DiemSo'] ?? 'Chưa có') ?>
                            </strong>
                        </td>
                        <td>
                            <span class="badge <?= $sc['TrangThaiCongBo'] === 'DaCongBo' ? 'badge-success' : 'badge-warning' ?>">
                                <?= htmlspecialchars($sc['TrangThaiCongBo']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="index.php?controller=thisinh&action=appeal" class="btn btn-outline btn-sm">
                                📝 Nộp đơn phúc khảo
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="background: #f8fafc; padding: 20px; border-radius: 12px; margin-top: 24px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="font-size: 13px; color: #64748b;">Điểm ưu tiên: <strong><?= $student['DiemUuTien'] ?? '0.0' ?></strong> điểm</div>
            <div style="font-size: 16px; font-weight: 700; color: #1e293b; margin-top: 4px;">Tổng Điểm Xét Tuyển (Toán + Văn + Anh + Điểm UT):</div>
        </div>
        <div style="font-size: 32px; font-weight: 900; color: var(--primary);">
            <?= round($totalScore, 2) ?>
        </div>
    </div>
</div>
