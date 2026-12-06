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

## Kiểm thử tự động

Chạy từ thư mục gốc với PHP 8+ có PDO MySQL và MySQL/MariaDB đang bật:

```sh
DB_DSN='mysql:host=127.0.0.1;dbname=tuyensinh10_test_regression;charset=utf8mb4' /Applications/XAMPP/xamppfiles/bin/php tests/run.php
node tests/frontend.cjs
```

Có thể thay đường dẫn PHP theo máy. Dùng `DB_USER`, `DB_PASSWORD` nếu MySQL yêu cầu tài khoản khác. Ứng dụng cũng hỗ trợ ba biến môi trường này; khi không đặt, kết nối XAMPP mặc định được giữ nguyên.

Bộ test PHP **tạo và nhập lại dữ liệu** trong database thử nghiệm có tên bắt đầu bằng `tuyensinh10_test_`; dữ liệu trong database đó sẽ bị thay thế mỗi lần chạy. Không đặt tên database vận hành theo tiền tố này. Bộ test không sửa database `tuyensinh10` đang dùng. Kiểm thử gồm render các trang của 8 vai trò, phân quyền cơ bản, đăng nhập, hồ sơ, trường/chỉ tiêu, điểm thi, phúc khảo, nguyện vọng, xét tuyển và nhập học. Bộ test JavaScript kiểm tra regex và gửi biểu mẫu có trường tùy chọn; chưa thay thế kiểm thử tương tác trên trình duyệt hoặc kiểm thử tải.

Bản vá dùng hash bcrypt hợp lệ cho tài khoản mẫu. Với database đã nhập bản SQL cũ, hash mẫu lỗi được chuyển sang bcrypt hợp lệ khi đăng nhập đúng mật khẩu mẫu; không cần nhập lại SQL và không đổi mật khẩu đã được đặt riêng.

### Kiểm thử theo yêu cầu 7 lỗi và báo cáo Word

```sh
python3 tests/http_regression.py --label after
node tests/browser_smoke.mjs
python3 tests/build_test_report.py
```

Bộ HTTP gồm **34 kịch bản bổ sung** xây dựng từ yêu cầu, bao phủ 9 nhóm chức năng; không thay thế bộ 34 Test Case chính thức chưa được cung cấp. Các mã UC chưa có đặc tả được ghi rõ trong báo cáo. Bộ test gửi request đến PHP thật, kiểm tra Session, thông báo và dữ liệu MySQL trước/sau. Bộ Chrome chạy biểu mẫu và kiểm tra giao diện trên trình duyệt thật. Cần PHP XAMPP, MySQL, Python3, Node.js có WebSocket và Chrome; đặt `PHP_BIN`, `CHROME_BIN`, `DB_USER`, `DB_PASSWORD` nếu dùng đường dẫn/tài khoản khác mặc định.

Kết quả, request/response và ảnh dữ liệu trước/sau nằm trong `reports/before/`, `reports/after/`; ảnh trình duyệt trong `reports/browser/`. File Word A4 ngang có đúng 8 cột: `reports/Bao_cao_Test_Case.docx`. Chi tiết nguyên nhân, thay đổi, giới hạn và cách demo: `reports/Bao_cao_thay_doi.txt`.

Dùng `python3 tests/http_regression.py --label demo --case 9` để tạo và chạy riêng ca số 9 trong database `tuyensinh10_test_seven_demo`, hoặc chọn số 1–34 để demo lại từng ca. Mỗi lần chạy khởi tạo lại **database thử nghiệm riêng của label đã chọn**. Không chạy ứng dụng vận hành bằng các database có tiền tố test này.

Để tái lập trước đợt sửa 7 lỗi, giải nén `reports/baseline-before-seven-fixes.zip` vào `/tmp/tuyensinh-before-seven-fixes`, sau đó chạy:

```sh
python3 tests/http_regression.py --root /tmp/tuyensinh-before-seven-fixes --label before
```

Bản trước sửa được kỳ vọng còn Fail; bộ test giữ nguyên điều kiện mong đợi cho cả hai phiên bản. Không cần thay đổi cấu trúc database hoặc nhập lại SQL lên dữ liệu đang sử dụng. Repository chưa có chức năng nhập điểm Excel hoặc quy tắc vắng thi; báo cáo nêu rõ phạm vi này.
