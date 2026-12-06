<?php
/**
 * MODEL: CÁN BỘ & GIÁO VIÊN (CanBo)
 */
class CanBo {
    public static function all() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT cb.*, dv.TenDonVi, tk.TenDangNhap, tk.VaiTro
                FROM CanBo cb
                LEFT JOIN DonVi dv ON cb.MaDonVi = dv.MaDonVi
                LEFT JOIN TaiKhoan tk ON cb.MaTaiKhoan = tk.MaTaiKhoan
                ORDER BY cb.HoTen";
        return $db->query($sql)->fetchAll();
    }

    public static function create($data) {
        $db = DB::getInstance();
        if (!$db) return false;
        $sql = "INSERT INTO CanBo (MaCanBo, HoTen, Sdt, Email, MonGiangDay, ChucVuCongTac, TrangThai, MaTaiKhoan, MaDonVi)
                VALUES (:MaCanBo, :HoTen, :Sdt, :Email, :MonGiangDay, :ChucVuCongTac, 'SanSang', :MaTaiKhoan, :MaDonVi)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            'MaCanBo' => $data['MaCanBo'],
            'HoTen' => $data['HoTen'],
            'Sdt' => $data['Sdt'] ?? null,
            'Email' => $data['Email'] ?? null,
            'MonGiangDay' => $data['MonGiangDay'] ?? null,
            'ChucVuCongTac' => $data['ChucVuCongTac'] ?? null,
            'MaTaiKhoan' => !empty($data['MaTaiKhoan']) ? $data['MaTaiKhoan'] : null,
            'MaDonVi' => !empty($data['MaDonVi']) ? $data['MaDonVi'] : null
        ]);
    }
}
