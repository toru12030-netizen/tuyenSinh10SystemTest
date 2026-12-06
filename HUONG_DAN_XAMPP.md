# HƯỚNG DẪN CÀI ĐẶT & CHẠY HỆ THỐNG TUYỂN SINH 10 TRÊN XAMPP
**(Mô hình MVC chuẩn theo bài viết Viblo: `https://viblo.asia/p/tat-tan-tat-ve-mo-hinh-mvc-Rk74avjAJeO`)**

---

## 📁 1. CÂY CẤU TRÚC THƯ MỤC CHUẨN MVC

```text
tuyenSinh10System/
├── assets/                     # Tài nguyên tĩnh Front-end
│   ├── css/
│   │   └── style.css           # Giao diện responsive, sạch đẹp, hiện đại
│   └── js/
│       ├── regex_validator.js  # QUY ĐỊNH TOÀN BỘ CÁC REGEX CHO FRONT-END
│       └── main.js             # Real-time regex check, popup modal, sự kiện UI
├── controllers/                # Tầng Controller (Điều phối xử lý nghiệp vụ)
│   ├── base_controller.php     # Controller cơ sở chứa hàm render view chuẩn Viblo
│   ├── pages_controller.php    # Điều hướng trang tĩnh & thông báo 404
│   ├── auth_controller.php     # Đăng nhập, đăng xuất, nút đăng nhập nhanh 8 vai trò
│   ├── admin_controller.php    # Quản lý tài khoản, trường học, chỉ tiêu, audit logs
│   ├── sogddt_controller.php   # Điểm thi, hội đồng thi, phách, thuật toán xét tuyển, thống kê
│   ├── thcs_controller.php     # Quản lý hồ sơ học sinh THCS lớp 9
│   ├── thpt_controller.php     # Tra cứu kết quả, danh sách trúng tuyển, xét tuyển bổ sung
│   ├── coithi_controller.php   # Phân công cán bộ coi thi, cảnh báo trùng lịch
│   ├── chamthi_controller.php  # Nhập điểm theo phách, khóa điểm môn thi
│   ├── phuckhao_controller.php # Tiếp nhận & cập nhật điểm phúc khảo
│   └── thisinh_controller.php  # Hồ sơ, nguyện vọng NV1-NV2-NV3, điểm thi, nhập học, phúc khảo
├── models/                     # Tầng Model (Giao tiếp CSDL qua DB::getInstance())
│   ├── tai_khoan.php
│   ├── don_vi.php
│   ├── chi_tieu.php
│   ├── can_bo.php
│   ├── thi_sinh.php
│   ├── nguyen_vong.php
│   ├── bai_thi.php
│   ├── coi_thi.php
│   ├── phuc_khao.php
│   ├── xet_tuyen.php           # Cài đặt thuật toán xét tuyển tự động (TH1, TH2, TH3)
│   └── nhat_ky.php
├── views/                      # Tầng View (Giao diện hiển thị HTML/PHP)
│   ├── layouts/
│   │   └── application.php     # Layout tổng thể chứa <?= $content ?>
│   ├── pages/
│   │   └── error.php           # Trang báo lỗi 404
│   ├── auth/
│   │   └── login.php           # Giao diện đăng nhập kèm 8 nút bấm nhanh kiểm thử
│   ├── admin/                  # Giao diện Quản trị viên
│   ├── sogddt/                 # Giao diện Sở GD&ĐT
│   ├── thcs/                   # Giao diện Trường THCS
│   ├── thpt/                   # Giao diện Trường THPT
│   ├── coithi/                 # Giao diện Hội đồng coi thi
│   ├── chamthi/                # Giao diện Hội đồng chấm thi
│   ├── phuckhao/               # Giao diện Hội đồng phúc khảo
│   └── thisinh/                # Giao diện Thí sinh / Phụ huynh
├── database/
│   └── tuyensinh10_xampp.sql   # FILE SQL NHẬP TRỰC TIẾP VÀO XAMPP PHPMYADMIN
├── connection.php              # Lớp DB Singleton kết nối PDO MySQL XAMPP
├── routes.php                  # Bảng điều hướng Controller & Action
└── index.php                   # Điểm vào duy nhất (Single Entry Point) của mô hình
```

---

## 🗄️ 2. CÁCH ĐƯA DATA TRỰC TIẾP VÀO XAMPP

1. Mở **XAMPP Control Panel** và nhấn **Start** cho 2 module:
   - **Apache**
   - **MySQL**
2. Mở trình duyệt và truy cập vào trang quản lý: `http://localhost/phpmyadmin/`
3. Nhấp vào tab **Import** (Nhập):
   - Bấm **Choose File** (Chọn tệp).
   - Chọn đường dẫn đến tệp: `database/tuyensinh10_xampp.sql`.
   - Nhấn nút **Import** (Thực hiện) ở cuối trang.
4. *Tập tin SQL đã tự động tạo CSDL `tuyensinh10`, khởi tạo 27 bảng có khóa ngoại toàn vẹn và nạp đầy đủ dữ liệu mẫu cho cả 8 vai trò người dùng.*

---

## 🚀 3. CÁCH CHẠY ỨNG DỤNG TRÊN XAMPP

### Cách A: Chạy qua thư mục `htdocs` của XAMPP (Khuyên dùng)
1. Copy toàn bộ thư mục `tuyenSinh10System-main` vào thư mục:
   - Trên Windows: `C:\xampp\htdocs\tuyenSinh10`
   - Trên macOS: `/Applications/XAMPP/xamppfiles/htdocs/tuyenSinh10`
2. Mở trình duyệt web và truy cập:
   ```text
   http://localhost/tuyenSinh10/
   ```

### Cách B: Chạy nhanh bằng máy chủ PHP có sẵn trong XAMPP
Tại thư mục dự án, chạy lệnh:
```bash
/Applications/XAMPP/xamppfiles/bin/php -S localhost:8000
```
Sau đó truy cập: `http://localhost:8000/`

---

## 🔑 4. DANH SÁCH 8 TÀI KHOẢN MẪU KIỂM THỬ (MẬT KHẨU CHUNG: 123)

Tại màn hình đăng nhập `index.php?controller=auth&action=login`, hệ thống đã trang bị sẵn **8 nút bấm đăng nhập nhanh 1-click**, bạn chỉ cần bấm vào vai trò muốn kiểm thử mà không cần gõ bàn phím:

| Vai trò (Actor) | Tên đăng nhập | Mật khẩu | Chức năng nghiệp vụ chính |
| :--- | :--- | :--- | :--- |
| 👑 **Quản trị viên (Admin)** | `admin_system` | `123` | Quản lý tài khoản 8 vai trò, danh mục trường học, chỉ tiêu tuyển sinh, nhật ký audit log. |
| 🏛️ **Sở GD&ĐT** | `canbo_sogddt` | `123` | Thành lập điểm thi, hội đồng thi, quản lý phách, **chạy thuật toán xét tuyển tự động (TH1, TH2, TH3)**, công bố kết quả toàn tỉnh, báo cáo thống kê. |
| 🏫 **Trường THCS** | `thcs_votruongtoan` | `123` | Quản lý hồ sơ thí sinh lớp 9 (thêm mới với regex CCCD, SBD, ĐTB lớp 9, xóa, sửa). |
| 🎓 **Trường THPT** | `thpt_lehongphong` | `123` | Tra cứu điểm thi, danh sách trúng tuyển theo trường, tiếp nhận xét tuyển bổ sung đợt 2. |
| 📋 **Hội đồng coi thi** | `thuky_coithi` | `123` | Phân công cán bộ coi thi, kiểm tra và tự động **cảnh báo trùng lịch thi**. |
| ✍️ **Hội đồng chấm thi** | `thuky_chamthi` | `123` | Nhập điểm theo mã phách (Toán, Văn, Anh), so khớp độ lệch điểm V1 - V2 - V3, khóa điểm môn. |
| 🔍 **Hội đồng phúc khảo** | `thuky_phuckhao` | `123` | Ghi nhận kết quả chấm lại, nhập điểm sau phúc khảo, lưu biên bản đối thoại. |
| 👤 **Thí sinh / Phụ huynh** | `100101` | `123` | Đăng ký 3 nguyện vọng (NV1, NV2, NV3), tra cứu kết quả thi, xem thông báo trúng tuyển, **xác nhận nhập học trực tuyến**, gửi đơn phúc khảo. |

---

## 🛡️ 5. QUY ĐỊNH CÁC REGULAR EXPRESSIONS (REGEX) Ở FRONT-END

Tập tin `assets/js/regex_validator.js` quy định toàn bộ các mẫu biểu thức chính quy (Regex) và kiểm tra tính hợp lệ trực tiếp khi người dùng nhập liệu:

1. **CCCD / Mã định danh:** `/^[0-9]{12}$/` *(Đúng 12 chữ số)*
2. **Số điện thoại Việt Nam:** `/^(0[3|5|7|8|9])[0-9]{8}$/` *(10 chữ số, đầu số hợp lệ VN)*
3. **Email:** `/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/`
4. **Số báo danh (SBD):** `/^[0-9]{6}$/` *(Đúng 6 chữ số, ví dụ `100101`)*
5. **Điểm thi bài thi:** `/^([0-9](\.[0-9]{1,2})?|10(\.0{1,2})?)$/` *(Từ 0.00 đến 10.00)*
6. **Điểm ưu tiên:** `/^([0-4](\.[0-9]{1,2})?|5(\.0{1,2})?)$/` *(Từ 0.00 đến 5.00)*
7. **Mã đơn vị / Trường:** `/^(THPT|THCS|SO)-[A-Za-z0-9_-]+$/`
8. **Mã cán bộ:** `/^CB-[0-9]{2,}$/`
9. **Mã phách bài thi:** `/^[A-Za-z0-9_-]{3,20}$/`
10. **Tên đăng nhập:** `/^[a-zA-Z0-9_]{3,30}$/`
11. **Mật khẩu:** `/^.{3,50}$/`
12. **Lớp học:** `/^9[A-Za-z0-9]{1,4}$/` *(Ví dụ: 9A1, 9B, 9A12)*
13. **Họ và tên:** Tiếng Việt có dấu, 2 đến 50 ký tự, không chứa ký tự lạ.
