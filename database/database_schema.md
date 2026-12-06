# THIẾT KẾ CƠ SỞ DỮ LIỆU (DATABASE SCHEMA - 24 BẢNG)

Hệ thống sử dụng cơ sở dữ liệu quan hệ (MySQL / PostgreSQL). Dưới đây là danh sách 24 bảng và các thuộc tính chi tiết theo sơ đồ Domain Diagram:

## 1. Nhóm Quản trị & Hệ thống
- **KyTuyenSinh**: `MaKy` (PK), `TenKy`, `NamTuyenSinh`, `TrangThai`
- **DotTuyenSinh**: `MaDot` (PK), `TenDot`, `LoaiDot`, `NgayBatDau`, `NgayKetThuc`, `TrangThai`, `MaKy` (FK)
- **TaiKhoan**: `MaTaiKhoan` (PK), `TenDangNhap` (Unique), `MatKhauBam`, `VaiTro`, `QuyenTruyCap`, `Email`, `Sdt`, `TrangThai`, `NgayCap`
- **NhatKyHeThong**: `MaNhatKy` (PK), `HanhDong`, `ThoiGian`, `MaTaiKhoan` (FK), `DoiTuongTacDong`, `MaDoiTuong`

## 2. Nhóm Tổ chức & Trường học
- **DonVi**: `MaDonVi` (PK), `TenDonVi`, `LoaiDonVi` (THCS/THPT/So), `DiaChi`, `KhuVuc`, `SDT`, `Email`, `TrangThai`
- **TruongTHPT** (Kế thừa/Liên kết DonVi): `MaTruong` (PK, FK DonVi), `TongChiTieu`, `TrangThaiHoatDong`
- **ChiTieuTuyenSinh**: `MaChiTieu` (PK), `MaTruong` (FK), `NamHoc`, `TongChiTieu`, `LoaiDien`, `SoLuong`, `TrangThai`
- **DiemChuan**: `MaDiemChuan` (PK), `MaTruong` (FK), `LoaiDien`, `ThuTuNguyenVong`, `MucDiem`, `TrangThai`

## 3. Nhóm Nhân sự & Hội đồng
- **CanBo**: `MaCanBo` (PK), `HoTen`, `Sdt`, `Email`, `MonGiangDay`, `ChucVuCongTac`, `TrangThai`, `MaTaiKhoan` (FK)
- **DiemThi**: `MaDiemThi` (PK), `TenDiemThi`, `DiaDiem`, `SoPhongThi`, `TrangThai`
- **HoiDongThi**: `MaHoiDong` (PK), `TenHoiDong`, `LoaiHoiDong` (Coi thi / Chấm thi / Phúc khảo), `SoQuyetDinh`, `ThoiGianBatDau`, `ThoiGianKetThuc`, `MaDiemThi` (FK), `TrangThai`
- **ThanhVienHoiDong**: `MaThanhVien` (PK), `MaHoiDong` (FK), `MaCanBo` (FK), `ChucVu`
- **PhongThi**: `MaPhongThi` (PK), `TenPhongThi`, `SucChua`, `SoGiamThiQuyDinh`, `MaDiemThi` (FK)
- **LichThi**: `MaLichThi` (PK), `NgayThi`, `BuoiThi`, `GioBatDau`, `GioKetThuc`, `MaMonThi` (FK), `MaHoiDong` (FK)
- **PhanCongCoiThi**: `MaPhanCongCoiThi` (PK), `MaCanBo` (FK), `MaHoiDong` (FK), `MaLichThi` (FK), `MaPhongThi` (FK), `NhiemVu` (Giám thị 1/2, Giám sát), `KhuVucGiamSat`, `TrangThai`, `LyDoHuy`, `ThoiGianPhanCong`

## 4. Nhóm Thí sinh, Hồ sơ & Nguyện vọng
- **ThiSinh**: `MaThiSinh` (PK), `HoTen`, `NgaySinh`, `GioiTinh`, `CCCD`, `DiaChi`, `Email`, `Sdt`, `MaTaiKhoan` (FK)
- **HoSoThiSinh**: `MaHoSo` (PK), `MaThiSinh` (FK), `LopHoc`, `SoBaoDanh`, `DangKyDuThi`, `HinhThucDangKy`, `NgayDangKy`, `TrangThaiHoSo`, `DiemUuTien`
- **YeuCauChinhSuaHoSo**: `MaYeuCau` (PK), `MaHoSo` (FK), `NoiDungChinhSua`, `GiaTriCu`, `GiaTriMoi`, `NgayGui`, `TrangThai`
- **NguyenVong**: `MaNguyenVong` (PK), `MaThiSinh` (FK), `MaTruong` (FK), `ThuTuNguyenVong` (1, 2, 3), `LoaiDien`, `NgayDangKy`, `TrangThai`

## 5. Nhóm Chấm thi, Phách & Điểm
- **MonThi**: `MaMonThi` (PK), `TenMonThi`, `TrangThaiKhoaDiem`, `ThoiGianKhoa`, `TrangThaiCongBo`, `TienDoNhapDiem`
- **BiBaiThi**: `MaBi` (PK), `MaThung`, `MaMonThi` (FK), `TrangThaiNiemPhong`, `SoLuongBaiThiThucTe`, `TrangThaiPhach`, `TienDoNhapDiem`
- **BaiThi**: `MaBaiThi` (PK), `MaBi` (FK), `MaPhach` (Unique, Bảo mật), `SoBaoDanh` (Ẩn khi in bàn giao), `DiemSo`, `TrangThaiNhapDiem`, `ThoiGianCapPhach`, `ThoiGianNhapDiem`, `ThoiGianCapNhat`
- **PhanCongChamThi**: `MaPhanCongCham` (PK), `MaBi` (FK), `MaCanBo` (FK), `LanCham` (1 hoặc 2), `TrangThai`, `LyDoHuy`, `ThoiGianPhanCong`
- **LichSuDieuChinhDiem**: `MaDieuChinh` (PK), `MaBaiThi` (FK), `DiemCu`, `DiemMoi`, `LyDo`, `ThoiGianDieuChinh`, `MaTaiKhoan` (FK)
- **PhucKhao**: `MaPhucKhao` (PK), `MaThiSinh` (FK), `MaMonThi` (FK), `NgayDangKy`, `TrangThai`, `DiemTruocPhucKhao`, `DiemSauPhucKhao`, `GhiChu`, `ThoiGianNhapKetQua`, `MaCanBo` (FK)

## 6. Nhóm Xét tuyển & Nhập học
- **KetQuaXetTuyen**: `MaKetQuaXetTuyen` (PK), `MaThiSinh` (FK), `MaTruong` (FK), `MaNguyenVong` (FK), `DiemXetTuyen`, `KetQua` (Trúng tuyển NV1/NV2/NV3/Bổ sung), `TrangThaiDuyet`, `TrangThaiCongBo`, `NgayCongBo`, `DotXetTuyen` (Chính thức / Bổ sung)
- **XacNhanNhapHoc**: `MaXacNhan` (PK), `MaThiSinh` (FK), `MaKetQuaXetTuyen` (FK), `TrangThaiXacNhan` (Đã nhập học / Không nhập học), `ThoiGianXacNhan`
