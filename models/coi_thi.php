<?php
/**
 * MODEL: COI THI & HỘI ĐỒNG THI (DiemThi, HoiDongThi, PhongThi, LichThi, PhanCongCoiThi)
 */
class CoiThi {
    public static function getAllSites() {
        $db = DB::getInstance();
        if (!$db) return [];
        return $db->query("SELECT * FROM DiemThi ORDER BY TenDiemThi")->fetchAll();
    }

    public static function getAllCouncils() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT h.*, d.TenDiemThi 
                FROM HoiDongThi h
                LEFT JOIN DiemThi d ON h.MaDiemThi = d.MaDiemThi
                ORDER BY h.ThoiGianBatDau DESC";
        return $db->query($sql)->fetchAll();
    }

    public static function getAllRooms() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT p.*, d.TenDiemThi 
                FROM PhongThi p
                JOIN DiemThi d ON p.MaDiemThi = d.MaDiemThi
                ORDER BY d.TenDiemThi, p.TenPhong";
        return $db->query($sql)->fetchAll();
    }

    public static function getAllSchedules() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT l.*, m.TenMonThi 
                FROM LichThi l
                JOIN MonThi m ON l.MaMonThi = m.MaMonThi
                ORDER BY l.NgayThi, l.ThoiGianBatDau";
        return $db->query($sql)->fetchAll();
    }

    public static function getAllAssignments() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT pc.*, cb.HoTen AS TenCanBo, cb.MonGiangDay, p.TenPhong, dt.TenDiemThi, m.TenMonThi, lt.NgayThi, lt.BuoiThi, lt.ThoiGianBatDau
                FROM PhanCongCoiThi pc
                JOIN CanBo cb ON pc.MaCanBo = cb.MaCanBo
                JOIN PhongThi p ON pc.MaPhongThi = p.MaPhongThi
                JOIN DiemThi dt ON p.MaDiemThi = dt.MaDiemThi
                JOIN LichThi lt ON pc.MaLichThi = lt.MaLichThi
                JOIN MonThi m ON lt.MaMonThi = m.MaMonThi
                ORDER BY lt.NgayThi, lt.ThoiGianBatDau, p.TenPhong";
        return $db->query($sql)->fetchAll();
    }

    public static function checkConflict($maCanBo, $maLichThi) {
        $db = DB::getInstance();
        if (!$db) return false;
        $sql = "SELECT * FROM PhanCongCoiThi WHERE MaCanBo = :cb AND MaLichThi = :lt AND TrangThai = 'DaPhanCong'";
        $stmt = $db->prepare($sql);
        $stmt->execute(['cb' => $maCanBo, 'lt' => $maLichThi]);
        return $stmt->fetch() !== false;
    }

    public static function assignProctor($data) {
        $db = DB::getInstance();
        if (!$db) return ['success' => false, 'message' => 'Lỗi kết nối CSDL'];

        // Kiểm tra trùng lịch
        if (self::checkConflict($data['MaCanBo'], $data['MaLichThi'])) {
            return ['success' => false, 'message' => 'Cảnh báo: Cán bộ này đã được phân công tại một phòng thi khác cùng buổi thi!'];
        }

        $sql = "INSERT INTO PhanCongCoiThi (MaPhanCong, MaCanBo, MaPhongThi, MaLichThi, VaiTroCoiThi, TrangThai)
                VALUES (:MaPhanCong, :MaCanBo, :MaPhongThi, :MaLichThi, :VaiTroCoiThi, 'DaPhanCong')";
        $stmt = $db->prepare($sql);
        $ok = $stmt->execute([
            'MaPhanCong' => $data['MaPhanCong'],
            'MaCanBo' => $data['MaCanBo'],
            'MaPhongThi' => $data['MaPhongThi'],
            'MaLichThi' => $data['MaLichThi'],
            'VaiTroCoiThi' => $data['VaiTroCoiThi'] ?? 'GiamThi_1'
        ]);

        return $ok 
            ? ['success' => true, 'message' => 'Phân công cán bộ coi thi thành công.']
            : ['success' => false, 'message' => 'Lỗi lưu phân công.'];
    }

    public static function deleteAssignment($id) {
        $db = DB::getInstance();
        if (!$db) return false;
        $stmt = $db->prepare("DELETE FROM PhanCongCoiThi WHERE MaPhanCong = :id");
        return $stmt->execute(['id' => $id]);
    }
}
