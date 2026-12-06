# BẢO MẬT, PHÂN QUYỀN VÀ GHI NHẬT KÝ HỆ THỐNG

Để đảm bảo tính toàn vẹn, bảo mật và khả năng truy vết (Audit Trail) cho kỳ thi tuyển sinh lớp 10, hệ thống tuân thủ các tiêu chuẩn kỹ thuật sau:

## 1. Bảo mật dữ liệu & Xác thực
- **Mật khẩu (Password Hashing):** Tất cả mật khẩu người dùng lưu trong bảng `TaiKhoan` phải được mã hóa bằng thuật toán **Bcrypt** với số vòng lặp (salt rounds) tối thiểu là 10. Tuyệt đối không lưu mật khẩu dạng văn bản thuần (Plaintext).
- **Xác thực phiên làm việc (JWT):** Sử dụng JSON Web Token với thời gian sống (expiration time) ngắn (ví dụ: 2 giờ) kèm Refresh Token để duy trì phiên làm việc an toàn.
- **Bảo mật mã phách:** Mã phách (`MaPhach`) được sinh ngẫu nhiên, duy nhất và liên kết với bài thi. Khi in danh sách bàn giao hoặc phân công chấm thi, hệ thống tự động ẩn hoàn toàn Số báo danh và Họ tên thí sinh để đảm bảo tính khách quan tuyệt đối.

## 2. Phân quyền truy cập (RBAC)
- Người dùng chỉ được thực hiện các chức năng và truy cập dữ liệu phù hợp với vai trò được cấp (`VaiTro`) và phạm vi quản lý (`DonViCongTac` / `MaDiemThi`).
- Mọi cố gắng truy cập trái phép API sẽ bị từ chối với mã lỗi `403 Forbidden`.

## 3. Khả năng truy vết (Audit Trail)
- Bảng `NhatKyHeThong` ghi nhận tự động mọi thao tác quan trọng:
  - Cấp tài khoản / Khóa tài khoản / Đổi mật khẩu.
  - Phân công coi thi, phân công chấm thi.
  - Điều chỉnh điểm bài thi (lưu điểm cũ, điểm mới, lý do, người thực hiện).
  - Cấp phách và duyệt kết quả xét tuyển.
