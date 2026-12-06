<?php
/**
 * MODEL: NHẬT KÝ HỆ THỐNG (NhatKyHeThong)
 */
class NhatKy {
    public static function all() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT nk.*, tk.TenDangNhap, tk.VaiTro
                FROM NhatKyHeThong nk
                LEFT JOIN TaiKhoan tk ON nk.MaTaiKhoan = tk.MaTaiKhoan
                ORDER BY nk.ThoiGian DESC
                LIMIT 100";
        return $db->query($sql)->fetchAll();
    }

    public static function log($action, $maTaiKhoan, $doiTuong, $maDoiTuong, $cu = null, $moi = null, $lyDo = '') {
        $db = DB::getInstance();
        if (!$db) return false;
        $sql = "INSERT INTO NhatKyHeThong (MaNhatKy, HanhDong, ThoiGian, MaTaiKhoan, DoiTuongTacDong, MaDoiTuong, DuLieuCu, DuLieuMoi, LyDo)
                VALUES (:MaNK, :Action, NOW(), :MaTK, :DoiTuong, :MaDT, :Cu, :Moi, :LyDo)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            'MaNK' => 'NK-' . uniqid(),
            'Action' => $action,
            'MaTK' => $maTaiKhoan,
            'DoiTuong' => $doiTuong,
            'MaDT' => $maDoiTuong,
            'Cu' => is_array($cu) ? json_encode($cu, JSON_UNESCAPED_UNICODE) : $cu,
            'Moi' => is_array($moi) ? json_encode($moi, JSON_UNESCAPED_UNICODE) : $moi,
            'LyDo' => $lyDo
        ]);
    }
}
