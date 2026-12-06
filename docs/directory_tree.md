# CẤU TRÚC THƯ MỤC DỰ ÁN (PROJECT DIRECTORY TREE)

Dự án được tổ chức theo mô hình Monorepo hoặc Client-Server tách biệt. Dưới đây là cấu trúc thư mục chuẩn để Codex tiến hành sinh mã nguồn:

```text
tuyen-sinh-lop10/
│
├── backend/                  # Node.js / Express.js API Server
│   ├── src/
│   │   ├── config/           # Cấu hình DB (MySQL), JWT, Environment
│   │   ├── controllers/      # Xử lý logic nghiệp vụ cho từng Use Case
│   │   │   ├── auth.controller.js
│   │   │   ├── admin.controller.js
│   │   │   ├── thcs.controller.js
│   │   │   ├── thiSinh.controller.js
│   │   │   ├── hoiDongThi.controller.js
│   │   │   ├── chamThi.controller.js
│   │   │   ├── phucKhao.controller.js
│   │   │   └── xetTuyen.controller.js
│   │   ├── middleware/       # Xác thực JWT, kiểm tra RBAC, Validate dữ liệu
│   │   │   ├── auth.middleware.js
│   │   │   ├── role.middleware.js
│   │   │   └── validator.middleware.js
│   │   ├── models/           # Định nghĩa ORM / Raw SQL queries cho 24 bảng
│   │   │   ├── db.js
│   │   │   ├── taiKhoan.model.js
│   │   │   ├── thiSinh.model.js
│   │   │   ├── hoSo.model.js
│   │   │   ├── phach.model.js
│   │   │   ├── diemThi.model.js
│   │   │   └── xetTuyen.model.js
│   │   ├── routes/           # Định nghĩa các tuyến đường API RESTful
│   │   │   ├── auth.routes.js
│   │   │   ├── admin.routes.js
│   │   │   ├── thcs.routes.js
│   │   │   ├── thiSinh.routes.js
│   │   │   ├── exam.routes.js
│   │   │   └── xetTuyen.routes.js
│   │   ├── services/         # Thuật toán xét tuyển, sinh mã phách ngẫu nhiên
│   │   │   ├── admission.service.js
│   │   │   ├── phach.service.js
│   │   │   └── report.service.js
│   │   └── server.js         # Entry point của ứng dụng Back-end
│   ├── .env                  # Biến môi trường (DB_HOST, JWT_SECRET,...)
│   └── package.json
│
├── frontend/                 # React.js / Next.js Client Application
│   ├── public/               # Static assets, logo IUH, icons
│   ├── src/
│   │   ├── assets/           # CSS, images
│   │   ├── components/       # UI Reusable components (Tables, Modals, Forms, Navbar)
│   │   ├── context/          # Auth Context, Notification Context
│   │   ├── layouts/          # MainLayout, AdminLayout, StudentLayout, TeacherLayout
│   │   ├── pages/            # Views theo phân quyền
│   │   │   ├── auth/         # Login, Logout
│   │   │   ├── admin/        # QuanLyTaiKhoan, QuanLyNhanSu, QuanLyTruong, QuanLyChiTieu
│   │   │   ├── thcs/         # QuanLyHoSoThiSinh
│   │   │   ├── soGddt/       # ThanhLapDiemThi, ThanhLapHoiDong, QuanLyPhach, XetTuyen, BaoCao
│   │   │   ├── hoiDong/      # PhanCongCoiThi, NhapDiem, QuanLyChamThi, PhucKhao
│   │   │   └── student/      # XemHoSo, DangKyNguyenVong, TraCuuDiem, PhucKhao, NhapHoc
│   │   ├── services/         # Axios API clients
│   │   ├── utils/            # Helper functions, formatters
│   │   ├── App.jsx           # Root component & React Router config
│   │   └── main.jsx          # Entry point Front-end
│   └── package.json
│
└── database/                 # Cơ sở dữ liệu
    ├── schema.sql            # Script tạo 24 bảng, khóa ngoại, indexes
    └── seed.sql              # Dữ liệu mẫu (Quản trị viên, trường THPT, môn thi)
```
