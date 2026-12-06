<div class="card">
    <div class="card-header">
        <h3 class="card-title">🎯 Xét Tuyển Bổ Sung Lớp 10 (Đợt 2)</h3>
    </div>
    <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">
        Danh sách các thí sinh chưa trúng tuyển đợt 1, đủ điều kiện tham gia xét tuyển bổ sung vào các trường THPT còn chỉ tiêu trống.
    </p>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>SBD</th>
                    <th>Họ và Tên</th>
                    <th>CCCD</th>
                    <th>Điểm Xét Tuyển</th>
                    <th>Trường THCS</th>
                    <th>Hành Động Xét Bổ Sung</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($failedCandidates)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #94a3b8; padding: 24px;">Không có thí sinh nào cần xét bổ sung.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($failedCandidates as $fc): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($fc['SoBaoDanh']) ?></code></td>
                        <td><strong><?= htmlspecialchars($fc['HoTen']) ?></strong></td>
                        <td><?= htmlspecialchars($fc['CCCD']) ?></td>
                        <td><strong style="color: var(--primary); font-size: 15px;"><?= htmlspecialchars($fc['DiemXetTuyen']) ?></strong></td>
                        <td><?= htmlspecialchars($fc['TruongTHCS'] ?? '') ?></td>
                        <td>
                            <form action="index.php?controller=thpt&action=runSupplementary" method="POST" style="display: inline-flex; gap: 8px;">
                                <input type="hidden" name="candidate_id" value="<?= $fc['MaThiSinh'] ?>">
                                <input type="hidden" name="school_id" value="<?= $currentSchool ?>">
                                <button type="submit" class="btn btn-warning btn-sm" onclick="return confirm('Tuyển bổ sung thí sinh <?= htmlspecialchars($fc['HoTen']) ?> vào trường?')">
                                    + Tiếp Nhận Bổ Sung
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
