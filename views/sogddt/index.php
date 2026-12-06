<div class="grid-stats">
    <div class="stat-card">
        <div class="stat-icon">🏛️</div>
        <div>
            <div class="stat-value"><?= $siteCount ?></div>
            <div class="stat-label">Điểm thi trên địa bàn</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div>
            <div class="stat-value"><?= $councilCount ?></div>
            <div class="stat-label">Hội đồng thi thành lập</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👤</div>
        <div>
            <div class="stat-value"><?= $candidateCount ?></div>
            <div class="stat-label">Tổng thí sinh đăng ký</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏆</div>
        <div>
            <div class="stat-value"><?= $admittedCount ?></div>
            <div class="stat-label">Thí sinh đã trúng tuyển</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">⚡ Thao Tác Nghiệp Vụ Trọng Tâm Tuyển Sinh</h3>
    </div>
    <div style="display: flex; gap: 16px; flex-wrap: wrap;">
        <a href="index.php?controller=sogddt&action=admission" class="btn btn-primary" style="padding: 12px 20px;">
            ⚙️ Thuật Toán Xét Tuyển Tự Động (TH1, TH2, TH3)
        </a>
        <a href="index.php?controller=sogddt&action=phach" class="btn btn-outline" style="padding: 12px 20px;">
            📑 Quản Lý Đánh Phách Bài Thi
        </a>
        <a href="index.php?controller=sogddt&action=councils" class="btn btn-outline" style="padding: 12px 20px;">
            📋 Điểm Thi & Hội Đồng Thi
        </a>
        <a href="index.php?controller=sogddt&action=statistics" class="btn btn-outline" style="padding: 12px 20px;">
            📊 Thống Kê Điểm Chuẩn & Báo Cáo
        </a>
    </div>
</div>
