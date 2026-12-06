<div class="card">
    <div class="card-header">
        <h3 class="card-title">📊 Báo Cáo Thống Kê & Phân Tích Điểm Tuyển Sinh</h3>
    </div>
    <div class="grid-stats" style="margin-bottom: 24px;">
        <div class="stat-card">
            <div class="stat-icon">📈</div>
            <div>
                <div class="stat-value"><?= count($results) ?></div>
                <div class="stat-label">Tổng thí sinh được xét</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div>
                <div class="stat-value"><?= count(array_filter($results, fn($r) => str_starts_with($r['KetQua'], 'TrungTuyen'))) ?></div>
                <div class="stat-label">Thí sinh trúng tuyển</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">❌</div>
            <div>
                <div class="stat-value"><?= count(array_filter($results, fn($r) => $r['KetQua'] === 'KhongTrungTuyen')) ?></div>
                <div class="stat-label">Chưa trúng tuyển (Chờ đợt 2)</div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Trường THPT</th>
                    <th>Chỉ Tiêu Tuyển Sinh</th>
                    <th>Đã Trúng Tuyển</th>
                    <th>Chỉ Tiêu Còn Dư</th>
                    <th>Tỷ Lệ Đạt</th>
                    <th>Trạng Thái Tuyển Sinh</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($schools as $sch): 
                    $schResults = array_filter($results, fn($r) => $r['MaTruong'] === $sch['MaDonVi'] && str_starts_with($r['KetQua'], 'TrungTuyen'));
                    $admitted = count($schResults);
                    $quota = 700; // Mặc định chỉ tiêu
                    $remaining = max(0, $quota - $admitted);
                    $rate = round(($admitted / $quota) * 100, 1);
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($sch['TenDonVi']) ?></strong></td>
                    <td><?= $quota ?> học sinh</td>
                    <td><strong style="color: var(--success);"><?= $admitted ?></strong></td>
                    <td><strong style="color: var(--warning);"><?= $remaining ?></strong></td>
                    <td><?= $rate ?>%</td>
                    <td>
                        <span class="badge <?= $remaining === 0 ? 'badge-success' : 'badge-warning' ?>">
                            <?= $remaining === 0 ? 'Đủ chỉ tiêu' : 'Cần xét bổ sung' ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
