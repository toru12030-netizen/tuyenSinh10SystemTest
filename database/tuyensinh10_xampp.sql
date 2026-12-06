-- =============================================================================
-- HỆ THỐNG QUẢN LÝ TUYỂN SINH VÀO LỚP 10 (TUYENSINH10)
-- TẬP TIN DATABASE IMPORT DÙNG TRỰC TIẾP TRÊN XAMPP (PHPMYADMIN / MYSQL)
-- Hỗ trợ MySQL 5.7+, MySQL 8.0+ và MariaDB 10.x+
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `tuyensinh10` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `tuyensinh10`;

SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------------------------------
-- 1. BẢNG KỲ TUYỂN SINH & ĐỢT TUYỂN SINH
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `DotTuyenSinh`;
DROP TABLE IF EXISTS `KyTuyenSinh`;

CREATE TABLE `KyTuyenSinh` (
    `MaKy` VARCHAR(50) NOT NULL PRIMARY KEY,
    `TenKy` VARCHAR(255) NOT NULL,
    `NamTuyenSinh` INT NOT NULL,
    `TrangThai` VARCHAR(50) DEFAULT 'DangDienRa' COMMENT 'ChuaBatDau, DangDienRa, DaKetThuc'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `DotTuyenSinh` (
    `MaDot` VARCHAR(50) NOT NULL PRIMARY KEY,
    `TenDot` VARCHAR(255) NOT NULL,
    `LoaiDot` VARCHAR(50) NOT NULL COMMENT 'Dot1_ChinhThuc, Dot2_BoSung',
    `NgayBatDau` DATE NOT NULL,
    `NgayKetThuc` DATE NOT NULL,
    `TrangThai` VARCHAR(50) DEFAULT 'DangMo' COMMENT 'DangMo, DaDong',
    `MaKy` VARCHAR(50) NOT NULL,
    CONSTRAINT `FK_DotTuyenSinh_KyTuyenSinh` FOREIGN KEY (`MaKy`) REFERENCES `KyTuyenSinh`(`MaKy`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. BẢNG TÀI KHOẢN & NHẬT KÝ HỆ THỐNG
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `NhatKyHeThong`;
DROP TABLE IF EXISTS `TaiKhoan`;

CREATE TABLE `TaiKhoan` (
    `MaTaiKhoan` VARCHAR(50) NOT NULL PRIMARY KEY,
    `TenDangNhap` VARCHAR(100) NOT NULL UNIQUE,
    `MatKhauBam` VARCHAR(255) NOT NULL,
    `VaiTro` VARCHAR(50) NOT NULL COMMENT 'Admin, SoGDDT, THCS, THPT, ThuKyCoiThi, ThuKyChamThi, ThuKyPhucKhao, ThiSinh',
    `QuyenTruyCap` VARCHAR(255) DEFAULT 'ALL',
    `Email` VARCHAR(150),
    `Sdt` VARCHAR(20),
    `TrangThai` VARCHAR(50) DEFAULT 'KichHoat' COMMENT 'KichHoat, BiKhoa',
    `NgayCap` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `NhatKyHeThong` (
    `MaNhatKy` VARCHAR(50) NOT NULL PRIMARY KEY,
    `HanhDong` VARCHAR(255) NOT NULL,
    `ThoiGian` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `MaTaiKhoan` VARCHAR(50),
    `DoiTuongTacDong` VARCHAR(100),
    `MaDoiTuong` VARCHAR(100),
    `DuLieuCu` TEXT,
    `DuLieuMoi` TEXT,
    `LyDo` TEXT,
    `FileMinhChung` VARCHAR(255),
    CONSTRAINT `FK_NhatKy_TaiKhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `TaiKhoan`(`MaTaiKhoan`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 3. BẢNG ĐƠN VỊ, TRƯỜNG THPT, CHỈ TIÊU & ĐIỂM CHUẨN
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `DiemChuan`;
DROP TABLE IF EXISTS `ChiTieuTuyenSinh`;
DROP TABLE IF EXISTS `TruongTHPT`;
DROP TABLE IF EXISTS `DonVi`;

CREATE TABLE `DonVi` (
    `MaDonVi` VARCHAR(50) NOT NULL PRIMARY KEY,
    `TenDonVi` VARCHAR(255) NOT NULL,
    `LoaiDonVi` VARCHAR(50) NOT NULL COMMENT 'So, THPT, THCS',
    `DiaChi` VARCHAR(255),
    `KhuVuc` VARCHAR(100),
    `SDT` VARCHAR(20),
    `Email` VARCHAR(150),
    `TrangThai` VARCHAR(50) DEFAULT 'HoatDong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `TruongTHPT` (
    `MaTruong` VARCHAR(50) NOT NULL PRIMARY KEY,
    `TongChiTieu` INT DEFAULT 0,
    `TrangThaiHoatDong` VARCHAR(50) DEFAULT 'HoatDong',
    CONSTRAINT `FK_TruongTHPT_DonVi` FOREIGN KEY (`MaTruong`) REFERENCES `DonVi`(`MaDonVi`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ChiTieuTuyenSinh` (
    `MaChiTieu` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaTruong` VARCHAR(50) NOT NULL,
    `NamHoc` INT NOT NULL,
    `TongChiTieu` INT NOT NULL,
    `LoaiDien` VARCHAR(50) NOT NULL COMMENT 'Thuong, Chuyen, TuyenThang',
    `SoLuong` INT NOT NULL,
    `TrangThai` VARCHAR(50) DEFAULT 'HieuLuc',
    CONSTRAINT `FK_ChiTieu_TruongTHPT` FOREIGN KEY (`MaTruong`) REFERENCES `TruongTHPT`(`MaTruong`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `DiemChuan` (
    `MaDiemChuan` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaTruong` VARCHAR(50) NOT NULL,
    `LoaiDien` VARCHAR(50) NOT NULL DEFAULT 'Thuong',
    `ThuTuNguyenVong` INT NOT NULL COMMENT '1, 2, 3',
    `MucDiem` DECIMAL(5,2) NOT NULL,
    `TrangThai` VARCHAR(50) DEFAULT 'ChinhThuc',
    CONSTRAINT `FK_DiemChuan_TruongTHPT` FOREIGN KEY (`MaTruong`) REFERENCES `TruongTHPT`(`MaTruong`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 4. BẢNG CÁN BỘ & ĐIỂM THI, HỘI ĐỒNG THI, PHÒNG THI, MÔN THI, LỊCH THI, COI THI
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `PhanCongCoiThi`;
DROP TABLE IF EXISTS `LichThi`;
DROP TABLE IF EXISTS `MonThi`;
DROP TABLE IF EXISTS `PhongThi`;
DROP TABLE IF EXISTS `ThanhVienHoiDong`;
DROP TABLE IF EXISTS `HoiDongThi`;
DROP TABLE IF EXISTS `DiemThi`;
DROP TABLE IF EXISTS `CanBo`;

CREATE TABLE `CanBo` (
    `MaCanBo` VARCHAR(50) NOT NULL PRIMARY KEY,
    `HoTen` VARCHAR(150) NOT NULL,
    `Sdt` VARCHAR(20),
    `Email` VARCHAR(150),
    `MonGiangDay` VARCHAR(100),
    `ChucVuCongTac` VARCHAR(100),
    `TrangThai` VARCHAR(50) DEFAULT 'SanSang',
    `MaTaiKhoan` VARCHAR(50),
    `MaDonVi` VARCHAR(50),
    CONSTRAINT `FK_CanBo_TaiKhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `TaiKhoan`(`MaTaiKhoan`) ON DELETE SET NULL,
    CONSTRAINT `FK_CanBo_DonVi` FOREIGN KEY (`MaDonVi`) REFERENCES `DonVi`(`MaDonVi`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `DiemThi` (
    `MaDiemThi` VARCHAR(50) NOT NULL PRIMARY KEY,
    `TenDiemThi` VARCHAR(255) NOT NULL,
    `DiaDiem` VARCHAR(255) NOT NULL,
    `SoPhongThi` INT DEFAULT 0,
    `TrangThai` VARCHAR(50) DEFAULT 'HoatDong'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `HoiDongThi` (
    `MaHoiDong` VARCHAR(50) NOT NULL PRIMARY KEY,
    `TenHoiDong` VARCHAR(255) NOT NULL,
    `LoaiHoiDong` VARCHAR(50) NOT NULL COMMENT 'CoiThi, ChamThi, PhucKhao',
    `SoQuyetDinh` VARCHAR(100),
    `ThoiGianBatDau` DATETIME,
    `ThoiGianKetThuc` DATETIME,
    `MaDiemThi` VARCHAR(50),
    `TrangThai` VARCHAR(50) DEFAULT 'ThanhLap',
    CONSTRAINT `FK_HoiDongThi_DiemThi` FOREIGN KEY (`MaDiemThi`) REFERENCES `DiemThi`(`MaDiemThi`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ThanhVienHoiDong` (
    `MaThanhVien` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaHoiDong` VARCHAR(50) NOT NULL,
    `MaCanBo` VARCHAR(50) NOT NULL,
    `VaiTroTrongHoiDong` VARCHAR(100) NOT NULL COMMENT 'ChuTich, PhoChuTich, ThuKy, UyVien',
    `GhiChu` TEXT,
    CONSTRAINT `FK_TVHD_HoiDong` FOREIGN KEY (`MaHoiDong`) REFERENCES `HoiDongThi`(`MaHoiDong`) ON DELETE CASCADE,
    CONSTRAINT `FK_TVHD_CanBo` FOREIGN KEY (`MaCanBo`) REFERENCES `CanBo`(`MaCanBo`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `PhongThi` (
    `MaPhongThi` VARCHAR(50) NOT NULL PRIMARY KEY,
    `TenPhong` VARCHAR(100) NOT NULL,
    `MaDiemThi` VARCHAR(50) NOT NULL,
    `SucChua` INT DEFAULT 24,
    `TrangThai` VARCHAR(50) DEFAULT 'KhaDung',
    CONSTRAINT `FK_PhongThi_DiemThi` FOREIGN KEY (`MaDiemThi`) REFERENCES `DiemThi`(`MaDiemThi`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `MonThi` (
    `MaMonThi` VARCHAR(50) NOT NULL PRIMARY KEY,
    `TenMonThi` VARCHAR(150) NOT NULL,
    `HeSo` DECIMAL(3,1) DEFAULT 1.0,
    `TrangThaiKhoaDiem` VARCHAR(50) DEFAULT 'DangMo' COMMENT 'DangMo, DaKhoa',
    `TrangThaiCongBo` VARCHAR(50) DEFAULT 'ChuaCongBo' COMMENT 'ChuaCongBo, DaCongBo',
    `TienDoNhapDiem` DECIMAL(5,2) DEFAULT 0.0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `LichThi` (
    `MaLichThi` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaMonThi` VARCHAR(50) NOT NULL,
    `NgayThi` DATE NOT NULL,
    `BuoiThi` VARCHAR(50) NOT NULL COMMENT 'Sang, Chieu',
    `ThoiGianBatDau` TIME NOT NULL,
    `ThoiLuongPhut` INT NOT NULL,
    CONSTRAINT `FK_LichThi_MonThi` FOREIGN KEY (`MaMonThi`) REFERENCES `MonThi`(`MaMonThi`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `PhanCongCoiThi` (
    `MaPhanCong` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaCanBo` VARCHAR(50) NOT NULL,
    `MaPhongThi` VARCHAR(50) NOT NULL,
    `MaLichThi` VARCHAR(50) NOT NULL,
    `VaiTroCoiThi` VARCHAR(50) NOT NULL COMMENT 'GiamThi_1, GiamThi_2, GiamSat',
    `TrangThai` VARCHAR(50) DEFAULT 'DaPhanCong',
    `LyDoHuy` TEXT,
    CONSTRAINT `FK_PCCT_CanBo` FOREIGN KEY (`MaCanBo`) REFERENCES `CanBo`(`MaCanBo`) ON DELETE CASCADE,
    CONSTRAINT `FK_PCCT_PhongThi` FOREIGN KEY (`MaPhongThi`) REFERENCES `PhongThi`(`MaPhongThi`) ON DELETE CASCADE,
    CONSTRAINT `FK_PCCT_LichThi` FOREIGN KEY (`MaLichThi`) REFERENCES `LichThi`(`MaLichThi`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 5. BẢNG THÍ SINH, HỒ SƠ & NGUYỆN VỌNG
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `NguyenVong`;
DROP TABLE IF EXISTS `YeuCauChinhSuaHoSo`;
DROP TABLE IF EXISTS `HoSoThiSinh`;
DROP TABLE IF EXISTS `ThiSinh`;

CREATE TABLE `ThiSinh` (
    `MaThiSinh` VARCHAR(50) NOT NULL PRIMARY KEY,
    `HoTen` VARCHAR(150) NOT NULL,
    `NgaySinh` DATE NOT NULL,
    `GioiTinh` VARCHAR(10) NOT NULL,
    `CCCD` VARCHAR(20) UNIQUE NOT NULL,
    `DiaChi` VARCHAR(255),
    `Email` VARCHAR(150),
    `Sdt` VARCHAR(20),
    `MaTaiKhoan` VARCHAR(50),
    CONSTRAINT `FK_ThiSinh_TaiKhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `TaiKhoan`(`MaTaiKhoan`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `HoSoThiSinh` (
    `MaHoSo` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaThiSinh` VARCHAR(50) NOT NULL UNIQUE,
    `MaTruongTHCS` VARCHAR(50) NOT NULL,
    `LopHoc` VARCHAR(50),
    `SoBaoDanh` VARCHAR(50) UNIQUE,
    `DangKyDuThi` BOOLEAN DEFAULT TRUE,
    `HinhThucDangKy` VARCHAR(50) DEFAULT 'DuThi' COMMENT 'DuThi, TuyenThang',
    `TrangThaiHoSo` VARCHAR(50) DEFAULT 'DaDuyet' COMMENT 'ChoDuyet, DaDuyet, TuChoi',
    `DiemUuTien` DECIMAL(4,2) DEFAULT 0.0,
    `DiemTrungBinhLop9` DECIMAL(4,2) DEFAULT 0.0,
    `MaPhongThi` VARCHAR(50),
    CONSTRAINT `FK_HoSo_ThiSinh` FOREIGN KEY (`MaThiSinh`) REFERENCES `ThiSinh`(`MaThiSinh`) ON DELETE CASCADE,
    CONSTRAINT `FK_HoSo_TruongTHCS` FOREIGN KEY (`MaTruongTHCS`) REFERENCES `DonVi`(`MaDonVi`) ON DELETE CASCADE,
    CONSTRAINT `FK_HoSo_PhongThi` FOREIGN KEY (`MaPhongThi`) REFERENCES `PhongThi`(`MaPhongThi`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `YeuCauChinhSuaHoSo` (
    `MaYeuCau` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaHoSo` VARCHAR(50) NOT NULL,
    `NoiDungYeuCau` TEXT NOT NULL,
    `TrangThai` VARCHAR(50) DEFAULT 'ChoDuyet' COMMENT 'ChoDuyet, DaDuyet, TuChoi',
    `NgayTao` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `NgayXuLy` DATETIME,
    `NguoiXuLy` VARCHAR(50),
    CONSTRAINT `FK_YCCSHS_HoSo` FOREIGN KEY (`MaHoSo`) REFERENCES `HoSoThiSinh`(`MaHoSo`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `NguyenVong` (
    `MaNguyenVong` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaThiSinh` VARCHAR(50) NOT NULL,
    `MaTruong` VARCHAR(50) NOT NULL,
    `ThuTuNguyenVong` INT NOT NULL COMMENT '1, 2, 3',
    `LoaiDien` VARCHAR(50) DEFAULT 'Thuong' COMMENT 'Thuong, Chuyen',
    `TrangThai` VARCHAR(50) DEFAULT 'HopLe',
    CONSTRAINT `FK_NguyenVong_ThiSinh` FOREIGN KEY (`MaThiSinh`) REFERENCES `ThiSinh`(`MaThiSinh`) ON DELETE CASCADE,
    CONSTRAINT `FK_NguyenVong_TruongTHPT` FOREIGN KEY (`MaTruong`) REFERENCES `TruongTHPT`(`MaTruong`) ON DELETE CASCADE,
    CONSTRAINT `UQ_ThiSinh_ThuTu` UNIQUE (`MaThiSinh`, `ThuTuNguyenVong`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 6. BẢNG BÀI THI, PHÁCH, ĐIỂM, ĐIỀU CHỈNH & PHÚC KHẢO
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `PhucKhao`;
DROP TABLE IF EXISTS `LichSuDieuChinhDiem`;
DROP TABLE IF EXISTS `PhanCongChamThi`;
DROP TABLE IF EXISTS `BaiThi`;
DROP TABLE IF EXISTS `BiBaiThi`;

CREATE TABLE `BiBaiThi` (
    `MaBi` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaThung` VARCHAR(50) NOT NULL,
    `MaMonThi` VARCHAR(50) NOT NULL,
    `TrangThaiNiemPhong` VARCHAR(50) DEFAULT 'NiemPhong' COMMENT 'NiemPhong, DaMo, HoanTat',
    `SoLuongBaiThiThucTe` INT DEFAULT 0,
    `TrangThaiPhach` VARCHAR(50) DEFAULT 'DaDanhPhach',
    `TienDoNhapDiem` DECIMAL(5,2) DEFAULT 0.0,
    CONSTRAINT `FK_BiBaiThi_MonThi` FOREIGN KEY (`MaMonThi`) REFERENCES `MonThi`(`MaMonThi`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `BaiThi` (
    `MaBaiThi` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaBi` VARCHAR(50) NOT NULL,
    `MaPhach` VARCHAR(50) NOT NULL UNIQUE,
    `SoBaoDanh` VARCHAR(50) NOT NULL,
    `DiemVong1` DECIMAL(4,2),
    `DiemVong2` DECIMAL(4,2),
    `DiemVong3` DECIMAL(4,2),
    `DiemSo` DECIMAL(4,2),
    `TrangThaiNhapDiem` VARCHAR(50) DEFAULT 'ChuaNhap' COMMENT 'ChuaNhap, NhapV1, NhapV2, KhopDiem, LechDiem',
    `ThoiGianCapPhach` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `ThoiGianNhapDiem` DATETIME,
    `ThoiGianCapNhat` DATETIME,
    CONSTRAINT `FK_BaiThi_BiBaiThi` FOREIGN KEY (`MaBi`) REFERENCES `BiBaiThi`(`MaBi`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `PhanCongChamThi` (
    `MaPhanCongCham` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaBi` VARCHAR(50) NOT NULL,
    `MaCanBo` VARCHAR(50) NOT NULL,
    `LanCham` INT NOT NULL COMMENT '1 hoặc 2',
    `TrangThai` VARCHAR(50) DEFAULT 'DaPhanCong',
    `LyDoHuy` TEXT,
    `ThoiGianPhanCong` DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `FK_PCCT_Bi` FOREIGN KEY (`MaBi`) REFERENCES `BiBaiThi`(`MaBi`) ON DELETE CASCADE,
    CONSTRAINT `FK_PCCT_CB` FOREIGN KEY (`MaCanBo`) REFERENCES `CanBo`(`MaCanBo`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `LichSuDieuChinhDiem` (
    `MaDieuChinh` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaBaiThi` VARCHAR(50) NOT NULL,
    `DiemCu` DECIMAL(4,2) NOT NULL,
    `DiemMoi` DECIMAL(4,2) NOT NULL,
    `LyDo` TEXT NOT NULL,
    `ThoiGianDieuChinh` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `MaTaiKhoan` VARCHAR(50),
    `FileMinhChung` VARCHAR(255),
    CONSTRAINT `FK_LSDD_BaiThi` FOREIGN KEY (`MaBaiThi`) REFERENCES `BaiThi`(`MaBaiThi`) ON DELETE CASCADE,
    CONSTRAINT `FK_LSDD_TaiKhoan` FOREIGN KEY (`MaTaiKhoan`) REFERENCES `TaiKhoan`(`MaTaiKhoan`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `PhucKhao` (
    `MaPhucKhao` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaThiSinh` VARCHAR(50) NOT NULL,
    `MaMonThi` VARCHAR(50) NOT NULL,
    `NgayDangKy` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `TrangThai` VARCHAR(50) DEFAULT 'ChoXuLy' COMMENT 'ChoXuLy, DangCham, DaCoKetQua, TuChoi',
    `DiemTruocPhucKhao` DECIMAL(4,2) NOT NULL,
    `DiemSauPhucKhao` DECIMAL(4,2),
    `GhiChu` TEXT,
    `ThoiGianNhapKetQua` DATETIME,
    `MaCanBo` VARCHAR(50),
    CONSTRAINT `FK_PhucKhao_ThiSinh` FOREIGN KEY (`MaThiSinh`) REFERENCES `ThiSinh`(`MaThiSinh`) ON DELETE CASCADE,
    CONSTRAINT `FK_PhucKhao_MonThi` FOREIGN KEY (`MaMonThi`) REFERENCES `MonThi`(`MaMonThi`) ON DELETE CASCADE,
    CONSTRAINT `FK_PhucKhao_CanBo` FOREIGN KEY (`MaCanBo`) REFERENCES `CanBo`(`MaCanBo`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 7. BẢNG XÉT TUYỂN & NHẬP HỌC
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `XacNhanNhapHoc`;
DROP TABLE IF EXISTS `KetQuaXetTuyen`;

CREATE TABLE `KetQuaXetTuyen` (
    `MaKetQuaXetTuyen` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaThiSinh` VARCHAR(50) NOT NULL,
    `MaTruong` VARCHAR(50) NOT NULL,
    `MaNguyenVong` VARCHAR(50),
    `DiemXetTuyen` DECIMAL(5,2) NOT NULL,
    `KetQua` VARCHAR(50) NOT NULL COMMENT 'TrungTuyenNV1, TrungTuyenNV2, TrungTuyenNV3, TrungTuyenBoSung, KhongTrungTuyen',
    `TrangThaiDuyet` VARCHAR(50) DEFAULT 'ChoDuyet' COMMENT 'ChoDuyet, DaDuyet',
    `TrangThaiCongBo` VARCHAR(50) DEFAULT 'ChuaCongBo' COMMENT 'ChuaCongBo, DaCongBo',
    `NgayCongBo` DATETIME,
    `DotXetTuyen` VARCHAR(50) DEFAULT 'ChinhThuc' COMMENT 'ChinhThuc, BoSung',
    CONSTRAINT `FK_KQXT_ThiSinh` FOREIGN KEY (`MaThiSinh`) REFERENCES `ThiSinh`(`MaThiSinh`) ON DELETE CASCADE,
    CONSTRAINT `FK_KQXT_TruongTHPT` FOREIGN KEY (`MaTruong`) REFERENCES `TruongTHPT`(`MaTruong`) ON DELETE CASCADE,
    CONSTRAINT `FK_KQXT_NguyenVong` FOREIGN KEY (`MaNguyenVong`) REFERENCES `NguyenVong`(`MaNguyenVong`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `XacNhanNhapHoc` (
    `MaXacNhan` VARCHAR(50) NOT NULL PRIMARY KEY,
    `MaThiSinh` VARCHAR(50) NOT NULL UNIQUE,
    `MaKetQuaXetTuyen` VARCHAR(50) NOT NULL,
    `TrangThaiXacNhan` VARCHAR(50) NOT NULL COMMENT 'DaNhapHoc, KhongNhapHoc',
    `ThoiGianXacNhan` DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `FK_XNNH_ThiSinh` FOREIGN KEY (`MaThiSinh`) REFERENCES `ThiSinh`(`MaThiSinh`) ON DELETE CASCADE,
    CONSTRAINT `FK_XNNH_KQXT` FOREIGN KEY (`MaKetQuaXetTuyen`) REFERENCES `KetQuaXetTuyen`(`MaKetQuaXetTuyen`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================================
-- DỮ LIỆU SEED MẪU ĐẦY ĐỦ (CHO TẤT CẢ 8 VAI TRÒ & NGHIỆP VỤ)
-- Mật khẩu mặc định cho tất cả các tài khoản: '123'
-- Hash bcrypt tương thích chuẩn PHP password_hash: $2y$10$...
-- =============================================================================

-- 1. Kỳ & Đợt tuyển sinh
INSERT INTO `KyTuyenSinh` (`MaKy`, `TenKy`, `NamTuyenSinh`, `TrangThai`) VALUES
('KY-2026', 'Kỳ thi Tuyển sinh vào lớp 10 năm học 2026 - 2027', 2026, 'DangDienRa');

INSERT INTO `DotTuyenSinh` (`MaDot`, `TenDot`, `LoaiDot`, `NgayBatDau`, `NgayKetThuc`, `TrangThai`, `MaKy`) VALUES
('DOT-01', 'Đợt 1: Tuyển sinh chính thức', 'Dot1_ChinhThuc', '2026-06-01', '2026-07-15', 'DangMo', 'KY-2026'),
('DOT-02', 'Đợt 2: Xét tuyển bổ sung', 'Dot2_BoSung', '2026-07-20', '2026-08-05', 'ChuaMo', 'KY-2026');

-- 2. Đơn vị cơ sở (Sở GD&ĐT, THPT, THCS)
INSERT INTO `DonVi` (`MaDonVi`, `TenDonVi`, `LoaiDonVi`, `DiaChi`, `KhuVuc`, `SDT`, `Email`, `TrangThai`) VALUES
('SO-TPHCM', 'Sở Giáo dục và Đào tạo TP.HCM', 'So', '66-68 Lê Thánh Tôn, Bến Nghé, Quận 1', 'KhuVuc_1', '02838291023', 'sgddt@tphcm.gov.vn', 'HoatDong'),
('THPT-01', 'THPT Chuyên Lê Hồng Phong', 'THPT', '235 Nguyễn Văn Cừ, Phường 4, Quận 5', 'KhuVuc_1', '02838398506', 'thpt.lehongphong@hcm.edu.vn', 'HoatDong'),
('THPT-02', 'THPT Nguyễn Thị Minh Khai', 'THPT', '275 Điện Biên Phủ, Phường 7, Quận 3', 'KhuVuc_1', '02839301490', 'thpt.minhkhai@hcm.edu.vn', 'HoatDong'),
('THPT-03', 'THPT Gia Định', 'THPT', '44 Đinh Tiên Hoàng, Phường 1, Bình Thạnh', 'KhuVuc_1', '02838412648', 'thpt.giadinh@hcm.edu.vn', 'HoatDong'),
('THCS-01', 'THCS Võ Trường Toản', 'THCS', '11 Nguyễn Bỉnh Khiêm, Bến Nghé, Quận 1', 'KhuVuc_1', '02838291880', 'thcs.votruongtoan@hcm.edu.vn', 'HoatDong'),
('THCS-02', 'THCS Trần Văn Ơn', 'THCS', '161B Nguyễn Văn Thủ, Đa Kao, Quận 1', 'KhuVuc_1', '02838222378', 'thcs.tranvanon@hcm.edu.vn', 'HoatDong');

-- 3. Trường THPT & Chỉ tiêu tuyển sinh
INSERT INTO `TruongTHPT` (`MaTruong`, `TongChiTieu`, `TrangThaiHoatDong`) VALUES
('THPT-01', 750, 'HoatDong'),
('THPT-02', 680, 'HoatDong'),
('THPT-03', 700, 'HoatDong');

INSERT INTO `ChiTieuTuyenSinh` (`MaChiTieu`, `MaTruong`, `NamHoc`, `TongChiTieu`, `LoaiDien`, `SoLuong`, `TrangThai`) VALUES
('CT-01', 'THPT-01', 2026, 750, 'Thuong', 700, 'HieuLuc'),
('CT-02', 'THPT-01', 2026, 750, 'TuyenThang', 50, 'HieuLuc'),
('CT-03', 'THPT-02', 2026, 680, 'Thuong', 650, 'HieuLuc'),
('CT-04', 'THPT-02', 2026, 680, 'TuyenThang', 30, 'HieuLuc'),
('CT-05', 'THPT-03', 2026, 700, 'Thuong', 680, 'HieuLuc'),
('CT-06', 'THPT-03', 2026, 700, 'TuyenThang', 20, 'HieuLuc');

-- 4. Môn thi
INSERT INTO `MonThi` (`MaMonThi`, `TenMonThi`, `HeSo`, `TrangThaiKhoaDiem`, `TrangThaiCongBo`, `TienDoNhapDiem`) VALUES
('TOAN', 'Toán', 1.0, 'DangMo', 'DaCongBo', 100.0),
('VAN', 'Ngữ Văn', 1.0, 'DangMo', 'DaCongBo', 100.0),
('ANH', 'Ngoại Ngữ (Tiếng Anh)', 1.0, 'DangMo', 'DaCongBo', 100.0);

-- 5. Tài khoản người dùng (8 vai trò chuẩn, mật khẩu '123' bcrypt: $2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e)
INSERT INTO `TaiKhoan` (`MaTaiKhoan`, `TenDangNhap`, `MatKhauBam`, `VaiTro`, `QuyenTruyCap`, `Email`, `Sdt`, `TrangThai`) VALUES
('TK-ADMIN', 'admin_system', '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e', 'Admin', 'ALL', 'admin@sgddt.hcm.edu.vn', '0901234567', 'KichHoat'),
('TK-SOGDDT', 'canbo_sogddt', '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e', 'SoGDDT', 'MANAGEMENT', 'phongkhaothi@sgddt.hcm.edu.vn', '0902345678', 'KichHoat'),
('TK-THCS01', 'thcs_votruongtoan', '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e', 'THCS', 'THCS_DATA', 'thcs.votruongtoan@hcm.edu.vn', '0903456789', 'KichHoat'),
('TK-THPT01', 'thpt_lehongphong', '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e', 'THPT', 'THPT_DATA', 'thpt.lehongphong@hcm.edu.vn', '0904567890', 'KichHoat'),
('TK-COITHI', 'thuky_coithi', '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e', 'ThuKyCoiThi', 'EXAM_PROCTOR', 'coithi.hcm@sgddt.edu.vn', '0905123456', 'KichHoat'),
('TK-CHAMTHI', 'thuky_chamthi', '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e', 'ThuKyChamThi', 'GRADING_ENTRY', 'chamthi.hcm@sgddt.edu.vn', '0905678901', 'KichHoat'),
('TK-PHUCKHAO', 'thuky_phuckhao', '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e', 'ThuKyPhucKhao', 'APPEAL_MANAGEMENT', 'phuckhao.hcm@sgddt.edu.vn', '0905987654', 'KichHoat'),
('TK-STUDENT01', '100101', '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e', 'ThiSinh', 'STUDENT_PORTAL', 'minh.nguyen@gmail.com', '0906789012', 'KichHoat'),
('TK-STUDENT02', '100102', '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e', 'ThiSinh', 'STUDENT_PORTAL', 'tuyet.tran@gmail.com', '0907890123', 'KichHoat'),
('TK-STUDENT03', '100103', '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e', 'ThiSinh', 'STUDENT_PORTAL', 'bao.le@gmail.com', '0908901234', 'KichHoat');

-- 6. Điểm thi & Cán bộ
INSERT INTO `DiemThi` (`MaDiemThi`, `TenDiemThi`, `DiaDiem`, `SoPhongThi`, `TrangThai`) VALUES
('DT-01', 'Điểm thi THPT Trưng Vương', '03 Nguyễn Bỉnh Khiêm, Bến Nghé, Quận 1', 25, 'HoatDong'),
('DT-02', 'Điểm thi THPT Bùi Thị Xuân', '73 Bùi Thị Xuân, Phạm Ngũ Lão, Quận 1', 30, 'HoatDong');

INSERT INTO `CanBo` (`MaCanBo`, `HoTen`, `Sdt`, `Email`, `MonGiangDay`, `ChucVuCongTac`, `TrangThai`, `MaTaiKhoan`, `MaDonVi`) VALUES
('CB-01', 'Nguyễn Văn Hùng', '0912345678', 'hung.nv@sgddt.hcm.edu.vn', 'Toán', 'Chuyên viên Khảo thí', 'SanSang', 'TK-SOGDDT', 'SO-TPHCM'),
('CB-02', 'Trần Thị Mai', '0913456789', 'mai.tt@thcs.vtt.edu.vn', 'Ngữ Văn', 'Giáo viên Chủ nhiệm', 'SanSang', 'TK-THCS01', 'THCS-01'),
('CB-03', 'Lê Hoàng Long', '0914567890', 'long.lh@thpt.lhp.edu.vn', 'Toán', 'Tổ trưởng chuyên môn', 'SanSang', 'TK-CHAMTHI', 'THPT-01'),
('CB-04', 'Phạm Minh Trí', '0915678901', 'tri.pm@thpt.ntmk.edu.vn', 'Tiếng Anh', 'Giáo viên', 'SanSang', 'TK-COITHI', 'THPT-02'),
('CB-05', 'Võ Thị Thanh', '0916789012', 'thanh.vt@sgddt.hcm.edu.vn', 'Ngữ Văn', 'Chuyên viên', 'SanSang', 'TK-PHUCKHAO', 'SO-TPHCM');

-- 7. Hội đồng thi & Phòng thi
INSERT INTO `HoiDongThi` (`MaHoiDong`, `TenHoiDong`, `LoaiHoiDong`, `SoQuyetDinh`, `ThoiGianBatDau`, `ThoiGianKetThuc`, `MaDiemThi`, `TrangThai`) VALUES
('HD-COI-01', 'Hội đồng coi thi Điểm THPT Trưng Vương', 'CoiThi', 'QD-2026/SGD-CT', '2026-06-05 07:00:00', '2026-06-07 17:00:00', 'DT-01', 'ThanhLap'),
('HD-CHAM-01', 'Hội đồng chấm thi Tuyển sinh 10 TP.HCM', 'ChamThi', 'QD-2026/SGD-CMT', '2026-06-08 08:00:00', '2026-06-18 17:00:00', 'DT-01', 'ThanhLap'),
('HD-PK-01', 'Hội đồng phúc khảo bài thi Tuyển sinh 10', 'PhucKhao', 'QD-2026/SGD-PK', '2026-06-25 08:00:00', '2026-07-05 17:00:00', 'DT-01', 'ThanhLap');

INSERT INTO `PhongThi` (`MaPhongThi`, `TenPhong`, `MaDiemThi`, `SucChua`, `TrangThai`) VALUES
('PT-01', 'Phòng thi 01 - Tầng 1', 'DT-01', 24, 'KhaDung'),
('PT-02', 'Phòng thi 02 - Tầng 1', 'DT-01', 24, 'KhaDung'),
('PT-03', 'Phòng thi 03 - Tầng 2', 'DT-01', 24, 'KhaDung');

-- 8. Lịch thi & Phân công coi thi
INSERT INTO `LichThi` (`MaLichThi`, `MaMonThi`, `NgayThi`, `BuoiThi`, `ThoiGianBatDau`, `ThoiLuongPhut`) VALUES
('LT-VAN', 'VAN', '2026-06-06', 'Sang', '08:00:00', 120),
('LT-ANH', 'ANH', '2026-06-06', 'Chieu', '14:00:00', 90),
('LT-TOAN', 'TOAN', '2026-06-07', 'Sang', '08:00:00', 120);

INSERT INTO `PhanCongCoiThi` (`MaPhanCong`, `MaCanBo`, `MaPhongThi`, `MaLichThi`, `VaiTroCoiThi`, `TrangThai`, `LyDoHuy`) VALUES
('PC-01', 'CB-02', 'PT-01', 'LT-VAN', 'GiamThi_1', 'DaPhanCong', NULL),
('PC-02', 'CB-04', 'PT-01', 'LT-VAN', 'GiamThi_2', 'DaPhanCong', NULL),
('PC-03', 'CB-03', 'PT-02', 'LT-TOAN', 'GiamThi_1', 'DaPhanCong', NULL);

-- 9. Thí sinh, Hồ sơ & Nguyện vọng
INSERT INTO `ThiSinh` (`MaThiSinh`, `HoTen`, `NgaySinh`, `GioiTinh`, `CCCD`, `DiaChi`, `Email`, `Sdt`, `MaTaiKhoan`) VALUES
('TS-001', 'Nguyễn Hoàng Minh', '2011-03-15', 'Nam', '079208001234', '12 Nguyễn Bỉnh Khiêm, Quận 1', 'minh.nguyen@gmail.com', '0906789012', 'TK-STUDENT01'),
('TS-002', 'Trần Thị Ánh Tuyết', '2011-07-22', 'Nu', '079308005678', '45 Lê Duẩn, Quận 1', 'tuyet.tran@gmail.com', '0907890123', 'TK-STUDENT02'),
('TS-003', 'Lê Quốc Bảo', '2011-11-05', 'Nam', '079208009012', '88 Nam Kỳ Khởi Nghĩa, Quận 3', 'bao.le@gmail.com', '0908901234', 'TK-STUDENT03'),
('TS-004', 'Võ Thị Mỹ Duyên', '2011-05-18', 'Nu', '079308003456', '20 Hai Bà Trưng, Quận 1', 'myduyen.vo@gmail.com', '0908123456', NULL),
('TS-005', 'Hoàng Nhật Quang', '2011-09-09', 'Nam', '079208007890', '15 CMT8, Quận 3', 'quang.hoang@gmail.com', '0908234567', NULL),
('TS-006', 'Đặng Mai Phương', '2011-02-14', 'Nu', '079308008899', '100 Pastuer, Quận 1', 'phuong.dang@gmail.com', '0908345678', NULL);

INSERT INTO `HoSoThiSinh` (`MaHoSo`, `MaThiSinh`, `MaTruongTHCS`, `LopHoc`, `SoBaoDanh`, `DangKyDuThi`, `HinhThucDangKy`, `TrangThaiHoSo`, `DiemUuTien`, `DiemTrungBinhLop9`, `MaPhongThi`) VALUES
('HS-001', 'TS-001', 'THCS-01', '9A1', '100101', TRUE, 'DuThi', 'DaDuyet', 1.5, 8.8, 'PT-01'),
('HS-002', 'TS-002', 'THCS-01', '9A2', '100102', TRUE, 'DuThi', 'DaDuyet', 0.0, 9.2, 'PT-01'),
('HS-003', 'TS-003', 'THCS-01', '9A3', '100103', TRUE, 'DuThi', 'DaDuyet', 0.5, 8.4, 'PT-01'),
('HS-004', 'TS-004', 'THCS-02', '9B1', '100104', TRUE, 'DuThi', 'DaDuyet', 0.0, 9.0, 'PT-02'),
('HS-005', 'TS-005', 'THCS-02', '9B2', '100105', TRUE, 'DuThi', 'DaDuyet', 0.5, 8.1, 'PT-02'),
('HS-006', 'TS-006', 'THCS-01', '9A1', '100106', TRUE, 'DuThi', 'DaDuyet', 0.0, 8.7, 'PT-02');

-- Nguyện vọng dự tuyển
INSERT INTO `NguyenVong` (`MaNguyenVong`, `MaThiSinh`, `MaTruong`, `ThuTuNguyenVong`, `LoaiDien`, `TrangThai`) VALUES
('NV-001-1', 'TS-001', 'THPT-01', 1, 'Thuong', 'HopLe'),
('NV-001-2', 'TS-001', 'THPT-02', 2, 'Thuong', 'HopLe'),
('NV-001-3', 'TS-001', 'THPT-03', 3, 'Thuong', 'HopLe'),
('NV-002-1', 'TS-002', 'THPT-01', 1, 'Thuong', 'HopLe'),
('NV-002-2', 'TS-002', 'THPT-02', 2, 'Thuong', 'HopLe'),
('NV-002-3', 'TS-002', 'THPT-03', 3, 'Thuong', 'HopLe'),
('NV-003-1', 'TS-003', 'THPT-02', 1, 'Thuong', 'HopLe'),
('NV-003-2', 'TS-003', 'THPT-03', 2, 'Thuong', 'HopLe'),
('NV-004-1', 'TS-004', 'THPT-01', 1, 'Thuong', 'HopLe'),
('NV-004-2', 'TS-004', 'THPT-03', 2, 'Thuong', 'HopLe'),
('NV-005-1', 'TS-005', 'THPT-02', 1, 'Thuong', 'HopLe'),
('NV-005-2', 'TS-005', 'THPT-03', 2, 'Thuong', 'HopLe'),
('NV-006-1', 'TS-006', 'THPT-03', 1, 'Thuong', 'HopLe');

-- 10. Bì bài thi, Mã phách và Điểm số bài thi
INSERT INTO `BiBaiThi` (`MaBi`, `MaThung`, `MaMonThi`, `TrangThaiNiemPhong`, `SoLuongBaiThiThucTe`, `TrangThaiPhach`, `TienDoNhapDiem`) VALUES
('BI-TOAN-01', 'THUNG-01', 'TOAN', 'HoanTat', 6, 'DaDanhPhach', 100.0),
('BI-VAN-01', 'THUNG-01', 'VAN', 'HoanTat', 6, 'DaDanhPhach', 100.0),
('BI-ANH-01', 'THUNG-01', 'ANH', 'HoanTat', 6, 'DaDanhPhach', 100.0);

INSERT INTO `BaiThi` (`MaBaiThi`, `MaBi`, `MaPhach`, `SoBaoDanh`, `DiemVong1`, `DiemVong2`, `DiemVong3`, `DiemSo`, `TrangThaiNhapDiem`, `ThoiGianCapPhach`, `ThoiGianNhapDiem`, `ThoiGianCapNhat`) VALUES
-- Toán
('BT-TOAN-101', 'BI-TOAN-01', 'PH-T-8801', '100101', 9.00, 9.00, NULL, 9.00, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-TOAN-102', 'BI-TOAN-01', 'PH-T-8802', '100102', 9.50, 9.50, NULL, 9.50, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-TOAN-103', 'BI-TOAN-01', 'PH-T-8803', '100103', 7.50, 7.50, NULL, 7.50, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-TOAN-104', 'BI-TOAN-01', 'PH-T-8804', '100104', 8.50, 8.50, NULL, 8.50, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-TOAN-105', 'BI-TOAN-01', 'PH-T-8805', '100105', 6.50, 6.50, NULL, 6.50, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-TOAN-106', 'BI-TOAN-01', 'PH-T-8806', '100106', 8.00, 8.00, NULL, 8.00, 'KhopDiem', NOW(), NOW(), NOW()),
-- Văn
('BT-VAN-101', 'BI-VAN-01', 'PH-V-7701', '100101', 8.50, 8.50, NULL, 8.50, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-VAN-102', 'BI-VAN-01', 'PH-V-7702', '100102', 9.00, 9.00, NULL, 9.00, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-VAN-103', 'BI-VAN-01', 'PH-V-7703', '100103', 7.00, 7.00, NULL, 7.00, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-VAN-104', 'BI-VAN-01', 'PH-V-7704', '100104', 8.00, 8.00, NULL, 8.00, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-VAN-105', 'BI-VAN-01', 'PH-V-7705', '100105', 7.50, 7.50, NULL, 7.50, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-VAN-106', 'BI-VAN-01', 'PH-V-7706', '100106', 7.50, 7.50, NULL, 7.50, 'KhopDiem', NOW(), NOW(), NOW()),
-- Anh
('BT-ANH-101', 'BI-ANH-01', 'PH-A-6601', '100101', 9.50, 9.50, NULL, 9.50, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-ANH-102', 'BI-ANH-01', 'PH-A-6602', '100102', 9.75, 9.75, NULL, 9.75, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-ANH-103', 'BI-ANH-01', 'PH-A-6603', '100103', 8.00, 8.00, NULL, 8.00, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-ANH-104', 'BI-ANH-01', 'PH-A-6604', '100104', 9.00, 9.00, NULL, 9.00, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-ANH-105', 'BI-ANH-01', 'PH-A-6605', '100105', 7.00, 7.00, NULL, 7.00, 'KhopDiem', NOW(), NOW(), NOW()),
('BT-ANH-106', 'BI-ANH-01', 'PH-A-6606', '100106', 8.50, 8.50, NULL, 8.50, 'KhopDiem', NOW(), NOW(), NOW());

-- 11. Điểm chuẩn & Kết quả xét tuyển mẫu ban đầu
INSERT INTO `DiemChuan` (`MaDiemChuan`, `MaTruong`, `LoaiDien`, `ThuTuNguyenVong`, `MucDiem`, `TrangThai`) VALUES
('DC-01-1', 'THPT-01', 'Thuong', 1, 26.50, 'ChinhThuc'),
('DC-01-2', 'THPT-01', 'Thuong', 2, 27.50, 'ChinhThuc'),
('DC-01-3', 'THPT-01', 'Thuong', 3, 28.50, 'ChinhThuc'),
('DC-02-1', 'THPT-02', 'Thuong', 1, 24.00, 'ChinhThuc'),
('DC-02-2', 'THPT-02', 'Thuong', 2, 25.00, 'ChinhThuc'),
('DC-02-3', 'THPT-02', 'Thuong', 3, 26.00, 'ChinhThuc'),
('DC-03-1', 'THPT-03', 'Thuong', 1, 22.00, 'ChinhThuc'),
('DC-03-2', 'THPT-03', 'Thuong', 2, 23.00, 'ChinhThuc'),
('DC-03-3', 'THPT-03', 'Thuong', 3, 24.00, 'ChinhThuc');

INSERT INTO `KetQuaXetTuyen` (`MaKetQuaXetTuyen`, `MaThiSinh`, `MaTruong`, `MaNguyenVong`, `DiemXetTuyen`, `KetQua`, `TrangThaiDuyet`, `TrangThaiCongBo`, `NgayCongBo`, `DotXetTuyen`) VALUES
('KQ-001', 'TS-001', 'THPT-01', 'NV-001-1', 28.50, 'TrungTuyenNV1', 'DaDuyet', 'DaCongBo', NOW(), 'ChinhThuc'),
('KQ-002', 'TS-002', 'THPT-01', 'NV-002-1', 28.25, 'TrungTuyenNV1', 'DaDuyet', 'DaCongBo', NOW(), 'ChinhThuc'),
('KQ-003', 'TS-003', 'THPT-02', 'NV-003-1', 23.00, 'TrungTuyenNV1', 'DaDuyet', 'DaCongBo', NOW(), 'ChinhThuc'),
('KQ-004', 'TS-004', 'THPT-01', 'NV-004-1', 25.50, 'KhongTrungTuyen', 'DaDuyet', 'DaCongBo', NOW(), 'ChinhThuc'),
('KQ-005', 'TS-005', 'THPT-02', 'NV-005-1', 21.50, 'KhongTrungTuyen', 'DaDuyet', 'DaCongBo', NOW(), 'ChinhThuc'),
('KQ-006', 'TS-006', 'THPT-03', 'NV-006-1', 24.00, 'TrungTuyenNV1', 'DaDuyet', 'DaCongBo', NOW(), 'ChinhThuc');

-- 12. Xác nhận nhập học
INSERT INTO `XacNhanNhapHoc` (`MaXacNhan`, `MaThiSinh`, `MaKetQuaXetTuyen`, `TrangThaiXacNhan`, `ThoiGianXacNhan`) VALUES
('NNH-001', 'TS-001', 'KQ-001', 'DaNhapHoc', NOW());

-- 13. Nhật ký hệ thống mẫu
INSERT INTO `NhatKyHeThong` (`MaNhatKy`, `HanhDong`, `ThoiGian`, `MaTaiKhoan`, `DoiTuongTacDong`, `MaDoiTuong`, `DuLieuCu`, `DuLieuMoi`, `LyDo`, `FileMinhChung`) VALUES
('NK-001', 'KhoiTaoHeThong', NOW(), 'TK-ADMIN', 'HeThong', 'SYS-INIT', NULL, 'Khoi tao he thong thanh cong', 'Cai dat ban dau', NULL),
('NK-002', 'CongBoDiemThi', NOW(), 'TK-SOGDDT', 'MonThi', 'ALL', 'ChuaCongBo', 'DaCongBo', 'Hoan tat nhap diem toan tinh', NULL),
('NK-003', 'ChayXetTuyen', NOW(), 'TK-SOGDDT', 'XetTuyen', 'DOT-01', NULL, 'Chay thuat toan xet tuyen chinh thuc dot 1', 'Theo quy che tuyen sinh', NULL);
