<?php
/**
 * MODEL: THÍ SINH & HỒ SƠ DỰ THI (ThiSinh, HoSoThiSinh)
 */
class ThiSinh {
    public static function all($filter = []) {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT ts.*, hs.MaHoSo, hs.MaTruongTHCS, hs.LopHoc, hs.SoBaoDanh, hs.DangKyDuThi, 
                       hs.HinhThucDangKy, hs.TrangThaiHoSo, hs.DiemUuTien, hs.DiemTrungBinhLop9,
                       dv.TenDonVi AS TenTruongTHCS, pt.TenPhong AS TenPhongThi, dt.TenDiemThi
                FROM ThiSinh ts
                LEFT JOIN HoSoThiSinh hs ON ts.MaThiSinh = hs.MaThiSinh
                LEFT JOIN DonVi dv ON hs.MaTruongTHCS = dv.MaDonVi
                LEFT JOIN PhongThi pt ON hs.MaPhongThi = pt.MaPhongThi
                LEFT JOIN DiemThi dt ON pt.MaDiemThi = dt.MaDiemThi
                WHERE 1=1";
        $params = [];
        if (!empty($filter['MaTruongTHCS'])) {
            $sql .= " AND hs.MaTruongTHCS = :MaTruongTHCS";
            $params['MaTruongTHCS'] = $filter['MaTruongTHCS'];
        }
        if (!empty($filter['Keyword'])) {
            $sql .= " AND (ts.HoTen LIKE :kw OR ts.CCCD LIKE :kw OR hs.SoBaoDanh LIKE :kw)";
            $params['kw'] = '%' . $filter['Keyword'] . '%';
        }
        $sql .= " ORDER BY hs.SoBaoDanh ASC, ts.HoTen ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $db = DB::getInstance();
        if (!$db) return null;
        $sql = "SELECT ts.*, hs.MaHoSo, hs.MaTruongTHCS, hs.LopHoc, hs.SoBaoDanh, hs.DangKyDuThi, 
                       hs.HinhThucDangKy, hs.TrangThaiHoSo, hs.DiemUuTien, hs.DiemTrungBinhLop9,
                       dv.TenDonVi AS TenTruongTHCS, pt.TenPhong AS TenPhongThi, dt.TenDiemThi
                FROM ThiSinh ts
                LEFT JOIN HoSoThiSinh hs ON ts.MaThiSinh = hs.MaThiSinh
                LEFT JOIN DonVi dv ON hs.MaTruongTHCS = dv.MaDonVi
                LEFT JOIN PhongThi pt ON hs.MaPhongThi = pt.MaPhongThi
                LEFT JOIN DiemThi dt ON pt.MaDiemThi = dt.MaDiemThi
                WHERE ts.MaThiSinh = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function findByUserId($userId) {
        $db = DB::getInstance();
        if (!$db) return null;
        $sql = "SELECT ts.*, hs.MaHoSo, hs.MaTruongTHCS, hs.LopHoc, hs.SoBaoDanh, hs.DangKyDuThi, 
                       hs.HinhThucDangKy, hs.TrangThaiHoSo, hs.DiemUuTien, hs.DiemTrungBinhLop9,
                       dv.TenDonVi AS TenTruongTHCS, pt.TenPhong AS TenPhongThi, dt.TenDiemThi
                FROM ThiSinh ts
                LEFT JOIN HoSoThiSinh hs ON ts.MaThiSinh = hs.MaThiSinh
                LEFT JOIN DonVi dv ON hs.MaTruongTHCS = dv.MaDonVi
                LEFT JOIN PhongThi pt ON hs.MaPhongThi = pt.MaPhongThi
                LEFT JOIN DiemThi dt ON pt.MaDiemThi = dt.MaDiemThi
                WHERE ts.MaTaiKhoan = :userId";
        $stmt = $db->prepare($sql);
        $stmt->execute(['userId' => $userId]);
        return $stmt->fetch() ?: null;
    }

    private static function validData($tsData, $hsData) {
        $date = DateTime::createFromFormat('!Y-m-d', $tsData['NgaySinh'] ?? '');
        return trim($tsData['HoTen'] ?? '') !== ''
            && $date && $date->format('Y-m-d') === $tsData['NgaySinh']
            && preg_match('/^[0-9]{12}$/D', $tsData['CCCD'] ?? '')
            && in_array($tsData['GioiTinh'] ?? '', ['Nam', 'Nu', 'Khac'], true)
            && is_numeric($hsData['DiemUuTien'] ?? null) && $hsData['DiemUuTien'] >= 0 && $hsData['DiemUuTien'] <= 5
            && is_numeric($hsData['DiemTrungBinhLop9'] ?? null) && $hsData['DiemTrungBinhLop9'] >= 0 && $hsData['DiemTrungBinhLop9'] <= 10;
    }

    public static function create($tsData, $hsData) {
        if (!self::validData($tsData, $hsData) || !preg_match('/^[0-9]{6}$/D', $hsData['SoBaoDanh'] ?? '')) return false;
        $db = DB::getInstance();
        if (!$db) return false;
        try {
            $db->beginTransaction();
            // 1. Tạo tài khoản đăng nhập thí sinh (SBD làm username, MK mặc định: 123)
            require_once('models/tai_khoan.php');
            $accountId = 'TK-TS-' . $tsData['MaThiSinh'];
            $created = TaiKhoan::create([
                'MaTaiKhoan' => $accountId,
                'TenDangNhap' => $hsData['SoBaoDanh'],
                'MatKhau' => '123',
                'VaiTro' => 'ThiSinh',
                'QuyenTruyCap' => 'STUDENT_PORTAL',
                'Email' => $tsData['Email'] ?? null,
                'Sdt' => $tsData['Sdt'] ?? null
            ]);

            if (!$created) { $db->rollBack(); return false; }

            // 2. Tạo bản ghi ThiSinh
            $stmt1 = $db->prepare("INSERT INTO ThiSinh (MaThiSinh, HoTen, NgaySinh, GioiTinh, CCCD, DiaChi, Email, Sdt, MaTaiKhoan)
                                   VALUES (:MaThiSinh, :HoTen, :NgaySinh, :GioiTinh, :CCCD, :DiaChi, :Email, :Sdt, :MaTaiKhoan)");
            $stmt1->execute([
                'MaThiSinh' => $tsData['MaThiSinh'],
                'HoTen' => $tsData['HoTen'],
                'NgaySinh' => $tsData['NgaySinh'],
                'GioiTinh' => $tsData['GioiTinh'],
                'CCCD' => $tsData['CCCD'],
                'DiaChi' => $tsData['DiaChi'] ?? '',
                'Email' => $tsData['Email'] ?? '',
                'Sdt' => $tsData['Sdt'] ?? '',
                'MaTaiKhoan' => $accountId
            ]);

            // 3. Tạo bản ghi HoSoThiSinh
            $stmt2 = $db->prepare("INSERT INTO HoSoThiSinh (MaHoSo, MaThiSinh, MaTruongTHCS, LopHoc, SoBaoDanh, DangKyDuThi, HinhThucDangKy, TrangThaiHoSo, DiemUuTien, DiemTrungBinhLop9)
                                   VALUES (:MaHoSo, :MaThiSinh, :MaTruongTHCS, :LopHoc, :SoBaoDanh, :DangKyDuThi, :HinhThucDangKy, 'DaDuyet', :DiemUuTien, :DiemTrungBinhLop9)");
            $stmt2->execute([
                'MaHoSo' => $hsData['MaHoSo'],
                'MaThiSinh' => $tsData['MaThiSinh'],
                'MaTruongTHCS' => $hsData['MaTruongTHCS'],
                'LopHoc' => $hsData['LopHoc'],
                'SoBaoDanh' => $hsData['SoBaoDanh'],
                'DangKyDuThi' => !empty($hsData['DangKyDuThi']) ? 1 : 0,
                'HinhThucDangKy' => $hsData['HinhThucDangKy'] ?? 'DuThi',
                'DiemUuTien' => floatval($hsData['DiemUuTien'] ?? 0.0),
                'DiemTrungBinhLop9' => floatval($hsData['DiemTrungBinhLop9'] ?? 0.0)
            ]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }

    public static function update($maThiSinh, $tsData, $hsData) {
        if (!self::validData($tsData, $hsData)) return false;
        $db = DB::getInstance();
        if (!$db) return false;
        try {
            $db->beginTransaction();
            $stmt1 = $db->prepare("UPDATE ThiSinh SET HoTen = :HoTen, NgaySinh = :NgaySinh, GioiTinh = :GioiTinh, CCCD = :CCCD, DiaChi = :DiaChi, Email = :Email, Sdt = :Sdt WHERE MaThiSinh = :id");
            $stmt1->execute([
                'HoTen' => $tsData['HoTen'],
                'NgaySinh' => $tsData['NgaySinh'],
                'GioiTinh' => $tsData['GioiTinh'],
                'CCCD' => $tsData['CCCD'],
                'DiaChi' => $tsData['DiaChi'] ?? '',
                'Email' => $tsData['Email'] ?? '',
                'Sdt' => $tsData['Sdt'] ?? '',
                'id' => $maThiSinh
            ]);

            $stmt2 = $db->prepare("UPDATE HoSoThiSinh SET LopHoc = :LopHoc, DiemUuTien = :DiemUuTien, DiemTrungBinhLop9 = :DiemTrungBinhLop9 WHERE MaThiSinh = :id");
            $stmt2->execute([
                'LopHoc' => $hsData['LopHoc'],
                'DiemUuTien' => floatval($hsData['DiemUuTien'] ?? 0.0),
                'DiemTrungBinhLop9' => floatval($hsData['DiemTrungBinhLop9'] ?? 0.0),
                'id' => $maThiSinh
            ]);

            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }

    public static function delete($maThiSinh) {
        $db = DB::getInstance();
        if (!$db) return false;
        try {
            $stmt = $db->prepare("DELETE FROM ThiSinh WHERE MaThiSinh = :id");
            return $stmt->execute(['id' => $maThiSinh]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') return false;
            throw $e;
        }
    }
}
