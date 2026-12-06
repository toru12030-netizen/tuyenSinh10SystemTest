<?php
/**
 * MODEL: CHỈ TIÊU & ĐIỂM CHUẨN (ChiTieuTuyenSinh, DiemChuan)
 */
class ChiTieu {
    public static function all() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT c.*, d.TenDonVi, d.KhuVuc
                FROM ChiTieuTuyenSinh c
                JOIN DonVi d ON c.MaTruong = d.MaDonVi
                ORDER BY c.NamHoc DESC, d.TenDonVi";
        return $db->query($sql)->fetchAll();
    }

    public static function create($data) {
        $db = DB::getInstance();
        if (!$db) return false;
        try {
            $sql = "INSERT INTO ChiTieuTuyenSinh (MaChiTieu, MaTruong, NamHoc, TongChiTieu, LoaiDien, SoLuong, TrangThai)
                    VALUES (:MaChiTieu, :MaTruong, :NamHoc, :TongChiTieu, :LoaiDien, :SoLuong, 'HieuLuc')";
            $stmt = $db->prepare($sql);
            return $stmt->execute([
                'MaChiTieu' => $data['MaChiTieu'],
                'MaTruong' => $data['MaTruong'],
                'NamHoc' => intval($data['NamHoc']),
                'TongChiTieu' => intval($data['TongChiTieu']),
                'LoaiDien' => $data['LoaiDien'] ?? 'Thuong',
                'SoLuong' => intval($data['SoLuong'])
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') return false;
            throw $e;
        }
    }

    public static function getAllDiemChuan() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT dc.*, d.TenDonVi 
                FROM DiemChuan dc
                JOIN DonVi d ON dc.MaTruong = d.MaDonVi
                ORDER BY d.TenDonVi, dc.ThuTuNguyenVong";
        return $db->query($sql)->fetchAll();
    }
}
