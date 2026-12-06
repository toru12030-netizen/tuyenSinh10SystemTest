<div class="auth-card">
    <div class="auth-header">
        <div class="logo">🎓</div>
        <h3>TUYỂN SINH VÀO LỚP 10</h3>
        <p>Hệ thống Quản lý Tuyển sinh - Kiến trúc MVC Chuẩn</p>
    </div>

    <form action="index.php?controller=auth&action=processLogin" method="POST">
        <div class="form-group">
            <label class="form-label">Tên đăng nhập / Số báo danh</label>
            <input type="text" name="username" class="form-control" placeholder="Nhập tên đăng nhập hoặc SBD" required data-validate="username">
        </div>

        <div class="form-group">
            <label class="form-label">Mật khẩu</label>
            <input type="password" name="password" class="form-control" placeholder="Mật khẩu mặc định: 123" required data-validate="password">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 8px;">
            🔐 Đăng Nhập Hệ Thống
        </button>
    </form>

    <div class="quick-roles-container">
        <div class="quick-roles-title">⚡ ĐĂNG NHẬP NHANH 8 VAI TRÒ KIỂM THỬ</div>
        <div class="quick-roles-grid">
            <a href="index.php?controller=auth&action=quickLogin&user=admin_system" class="btn-role-quick">
                <span>👑</span> Admin
            </a>
            <a href="index.php?controller=auth&action=quickLogin&user=canbo_sogddt" class="btn-role-quick">
                <span>🏛️</span> Sở GD&ĐT
            </a>
            <a href="index.php?controller=auth&action=quickLogin&user=thcs_votruongtoan" class="btn-role-quick">
                <span>🏫</span> THCS
            </a>
            <a href="index.php?controller=auth&action=quickLogin&user=thpt_lehongphong" class="btn-role-quick">
                <span>🎓</span> THPT
            </a>
            <a href="index.php?controller=auth&action=quickLogin&user=thuky_coithi" class="btn-role-quick">
                <span>📋</span> Coi thi
            </a>
            <a href="index.php?controller=auth&action=quickLogin&user=thuky_chamthi" class="btn-role-quick">
                <span>✍️</span> Chấm thi
            </a>
            <a href="index.php?controller=auth&action=quickLogin&user=thuky_phuckhao" class="btn-role-quick">
                <span>🔍</span> Phúc khảo
            </a>
            <a href="index.php?controller=auth&action=quickLogin&user=100101" class="btn-role-quick">
                <span>👤</span> Thí sinh
            </a>
        </div>
        <p style="font-size: 11px; color: #94a3b8; text-align: center; margin-top: 10px;">
            Mật khẩu dùng chung cho tất cả tài khoản mẫu: <strong>123</strong>
        </p>
    </div>
</div>
