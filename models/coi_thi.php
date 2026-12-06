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

    public static function createCouncil($data) {
        $fail = fn($message) => ['success' => false, 'message' => $message];
        $required = ['MaHoiDong', 'TenHoiDong', 'LoaiHoiDong', 'SoQuyetDinh', 'ThoiGianBatDau', 'ThoiGianKetThuc', 'MaDiemThi'];
        foreach ($required as $field) {
            if (!isset($data[$field]) || !is_string($data[$field]) || trim($data[$field]) === '') {
                return $fail('Vui lòng nhập đầy đủ thông tin hội đồng thi.');
            }
        }
        if (!preg_match('/^[A-Za-z0-9_-]{1,50}$/D', $data['MaHoiDong'])
            || mb_strlen($data['TenHoiDong']) > 255 || mb_strlen($data['SoQuyetDinh']) > 100
            || !in_array($data['LoaiHoiDong'], ['CoiThi', 'ChamThi', 'PhucKhao'], true)) {
            return $fail('Thông tin hội đồng thi không hợp lệ.');
        }
        $dates = [];
        foreach (['ThoiGianBatDau', 'ThoiGianKetThuc'] as $field) {
            $value = str_replace('T', ' ', $data[$field]);
            $format = strlen($value) === 16 ? 'Y-m-d H:i' : 'Y-m-d H:i:s';
            $date = DateTime::createFromFormat('!' . $format, $value);
            if (!$date || $date->format($format) !== $value) return $fail('Thời gian hội đồng thi không hợp lệ.');
            $dates[$field] = $date->format('Y-m-d H:i:s');
        }
        if ($dates['ThoiGianKetThuc'] <= $dates['ThoiGianBatDau']) return $fail('Thời gian kết thúc phải sau thời gian bắt đầu.');
        $db = DB::getInstance();
        if (!$db) return $fail('Không thể kết nối cơ sở dữ liệu.');
        try {
            $db->beginTransaction();
            // Khóa điểm thi để hai yêu cầu đồng thời không tạo cùng hội đồng.
            $site = $db->prepare("SELECT MaDiemThi FROM DiemThi WHERE MaDiemThi = ? AND TrangThai = 'HoatDong' FOR UPDATE");
            $site->execute([$data['MaDiemThi']]);
            if (!$site->fetch()) { $db->rollBack(); return $fail('Điểm thi không tồn tại hoặc không hoạt động.'); }
            $duplicate = $db->prepare('SELECT 1 FROM HoiDongThi WHERE MaHoiDong = :id
                OR (LoaiHoiDong = :type AND MaDiemThi = :site AND SoQuyetDinh = :decision) LIMIT 1');
            $duplicate->execute(['id' => $data['MaHoiDong'], 'type' => $data['LoaiHoiDong'],
                'site' => $data['MaDiemThi'], 'decision' => $data['SoQuyetDinh']]);
            if ($duplicate->fetchColumn()) { $db->rollBack(); return $fail('Hội đồng thi đã tồn tại.'); }
            $stmt = $db->prepare("INSERT INTO HoiDongThi
                (MaHoiDong, TenHoiDong, LoaiHoiDong, SoQuyetDinh, ThoiGianBatDau, ThoiGianKetThuc, MaDiemThi, TrangThai)
                VALUES (:id, :name, :type, :decision, :start, :end, :site, 'ThanhLap')");
            $stmt->execute(['id' => $data['MaHoiDong'], 'name' => $data['TenHoiDong'], 'type' => $data['LoaiHoiDong'],
                'decision' => $data['SoQuyetDinh'], 'start' => $dates['ThoiGianBatDau'],
                'end' => $dates['ThoiGianKetThuc'], 'site' => $data['MaDiemThi']]);
            $db->commit();
            return ['success' => true, 'message' => 'Thành lập hội đồng thi thành công.'];
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            return $fail($e->getCode() === '23000' ? 'Hội đồng thi đã tồn tại hoặc dữ liệu tham chiếu không hợp lệ.' : 'Không thể thành lập hội đồng thi. Vui lòng thử lại.');
        }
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
        $sql = "SELECT pc.* FROM PhanCongCoiThi pc JOIN LichThi currentSchedule ON pc.MaLichThi = currentSchedule.MaLichThi
                JOIN LichThi targetSchedule ON targetSchedule.MaLichThi = :lt
                WHERE pc.MaCanBo = :cb AND pc.TrangThai = 'DaPhanCong'
                AND currentSchedule.NgayThi = targetSchedule.NgayThi
                AND currentSchedule.ThoiGianBatDau < ADDTIME(targetSchedule.ThoiGianBatDau, SEC_TO_TIME(targetSchedule.ThoiLuongPhut * 60))
                AND targetSchedule.ThoiGianBatDau < ADDTIME(currentSchedule.ThoiGianBatDau, SEC_TO_TIME(currentSchedule.ThoiLuongPhut * 60))";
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
        try {
            $stmt = $db->prepare("DELETE FROM PhanCongCoiThi WHERE MaPhanCong = :id");
            return $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') return false;
            throw $e;
        }
    }
}
