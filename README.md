# HỆ THỐNG QUẢN LÝ TUYỂN SINH VÀO LỚP 10 (MVC PHP & XAMPP)

Hệ thống được xây dựng lại theo kiến trúc **Mô hình MVC (Model - View - Controller)** với 1 tệp `index.php` duy nhất (chuẩn cấu trúc theo bài viết Viblo: `https://viblo.asia/p/tat-tan-tat-ve-mo-hinh-mvc-Rk74avjAJeO`), phục vụ kỳ thi tuyển sinh vào lớp 10 THPT.

---

## 🛠️ Công Nghệ Sử Dụng
- **Front-end:** HTML5, CSS3 hiện đại (Responsive & Glassmorphism UI), JavaScript ES6 với bộ quy định **Regular Expressions (Regex)** kiểm tra dữ liệu đầu vào trực tiếp ([regex_validator.js](assets/js/regex_validator.js)).
- **Back-end:** PHP thuần (Native PHP) với kiến trúc MVC, bảo mật prepared statements chống SQL Injection.
- **Cơ sở dữ liệu:** MySQL / MariaDB trên XAMPP (nhập 1 lần qua tệp [database/tuyensinh10_xampp.sql](database/tuyensinh10_xampp.sql)).

---

## 📁 Cấu Trúc Thư Mục Dự Án
```text
├── assets/                     # Front-end Assets
│   ├── css/style.css           # Giao diện chính
│   └── js/
│       ├── regex_validator.js  # TẬP QUY ĐỊNH REGEX CHUẨN FRONT-END
│       └── main.js             # Real-time regex check, modal, UI events
├── controllers/                # Tầng Controllers
│   ├── base_controller.php     # Controller cơ sở
│   ├── auth_controller.php     # Xác thực & 8 nút đăng nhập nhanh
│   ├── admin_controller.php    # Quản trị tài khoản, trường, chỉ tiêu, log
│   ├── sogddt_controller.php   # Sở GD&ĐT: Hội đồng thi, phách, thuật toán xét tuyển
│   ├── thcs_controller.php     # Quản lý hồ sơ học sinh THCS lớp 9
│   ├── thpt_controller.php     # Kết quả, trúng tuyển, xét tuyển bổ sung
│   ├── coithi_controller.php   # Phân công cán bộ coi thi, cảnh báo trùng lịch
│   ├── chamthi_controller.php  # Nhập điểm theo mã phách, khóa điểm môn
│   ├── phuckhao_controller.php # Xử lý phúc khảo
│   └── thisinh_controller.php  # Cổng thí sinh: NV1-NV2-NV3, tra điểm, nhập học
├── models/                     # Tầng Models (Tương tác CSDL qua DB::getInstance())
│   ├── tai_khoan.php
│   ├── don_vi.php
│   ├── chi_tieu.php
│   ├── can_bo.php
│   ├── thi_sinh.php
│   ├── nguyen_vong.php
│   ├── bai_thi.php
│   ├── coi_thi.php
│   ├── phuc_khao.php
│   ├── xet_tuyen.php           # Thuật toán xét tuyển 3 TH (NV1, NV2, NV3)
│   └── nhat_ky.php
├── views/                      # Tầng Views
│   ├── layouts/application.php # Layout chung (Sidebar, Topbar, Content)
│   ├── pages/error.php         # Trang 404
│   ├── auth/login.php          # Đăng nhập với 8 nút vai trò 1-click
│   ├── admin/                  # Views quản trị
│   ├── sogddt/                 # Views Sở GD&ĐT
│   ├── thcs/                   # Views THCS
│   ├── thpt/                   # Views THPT
│   ├── coithi/                 # Views Coi thi
│   ├── chamthi/                # Views Chấm thi
│   ├── phuckhao/               # Views Phúc khảo
│   └── thisinh/                # Views Thí sinh
├── database/
│   └── tuyensinh10_xampp.sql   # TỆP SQL IMPORT TRỰC TIẾP VÀO XAMPP PHPMYADMIN
├── connection.php              # Kết nối PDO CSDL XAMPP (DB::getInstance())
├── routes.php                  # Định tuyến Controller & Action
├── index.php                   # Single Entry Point của toàn bộ hệ thống
└── HUONG_DAN_XAMPP.md          # Hướng dẫn chi tiết cài đặt và vận hành
```

---

## 🚀 Hướng Dẫn Nhanh Khởi Chạy

1. **Bật XAMPP:** Bật **Apache** và **MySQL** trong XAMPP Control Panel.
2. **Import Database:**
   - Vào `http://localhost/phpmyadmin/`
   - Chọn tab **Import** $\rightarrow$ chọn tệp `database/tuyensinh10_xampp.sql` $\rightarrow$ bấm **Import**.
3. **Mở Website:**
   - Đặt thư mục vào `xampp/htdocs/tuyenSinh10` $\rightarrow$ truy cập: `http://localhost/tuyenSinh10/`
   - Hoặc chạy lệnh: `/Applications/XAMPP/xamppfiles/bin/php -S localhost:8000` $\rightarrow$ truy cập: `http://localhost:8000/`
4. **Đăng nhập:** Tất cả các tài khoản mặc định đều có mật khẩu: **`123`** (đã có 8 nút bấm 1-click tại màn hình đăng nhập).
