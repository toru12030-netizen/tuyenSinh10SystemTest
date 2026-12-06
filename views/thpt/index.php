<div class="card">
    <div class="card-header">
        <h3 class="card-title">🏫 Trường THPT - Tra Cứu Kết Quả Xét Tuyển</h3>
        <div>
            <form method="GET" action="index.php" style="display: flex; gap: 8px;">
                <input type="hidden" name="controller" value="thpt">
                <input type="hidden" name="action" value="index">
                <select name="school_id" class="form-control" onchange="this.form.submit()">
                    <?php foreach ($schools as $s): ?>
                    <option value="<?= $s['MaDonVi'] ?>" <?= ($currentSchool === $s['MaDonVi']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['TenDonVi']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>SBD</th>
                    <th>Họ và Tên</th>
                    <th>CCCD</th>
                    <th>Trường THCS</th>
                    <th>Điểm Xét Tuyển</th>
                    <th>Kết Quả</th>
                    <th>Đợt Tuyển</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($results)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #94a3b8; padding: 24px;">Chưa có dữ liệu xét tuyển cho trường này.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($results as $r): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($r['SoBaoDanh']) ?></code></td>
                        <td><strong><?= htmlspecialchars($r['HoTen']) ?></strong></td>
                        <td><?= htmlspecialchars($r['CCCD']) ?></td>
                        <td><?= htmlspecialchars($r['TruongTHCS'] ?? '') ?></td>
                        <td><strong style="color: var(--primary); font-size: 15px;"><?= htmlspecialchars($r['DiemXetTuyen']) ?></strong></td>
                        <td>
                            <span class="badge <?= str_starts_with($r['KetQua'], 'TrungTuyen') ? 'badge-success' : 'badge-danger' ?>">
                                <?= htmlspecialchars($r['KetQua']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($r['DotXetTuyen']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
