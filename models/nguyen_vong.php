<?php
/**
 * MODEL: NGUYỆN VỌNG DỰ THI (NguyenVong)
 */
class NguyenVong {
    public static function getByCandidateId($maThiSinh) {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT nv.*, d.TenDonVi AS TenTruongTHPT, d.DiaChi, d.KhuVuc, t.TongChiTieu
                FROM NguyenVong nv
                JOIN TruongTHPT t ON nv.MaTruong = t.MaTruong
                JOIN DonVi d ON t.MaTruong = d.MaDonVi
                WHERE nv.MaThiSinh = :id
                ORDER BY nv.ThuTuNguyenVong ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $maThiSinh]);
        return $stmt->fetchAll();
    }

    public static function saveWishes($maThiSinh, $wishes) {
        $db = DB::getInstance();
        if (!$db) return ['success' => false, 'message' => 'Lỗi kết nối CSDL'];

        // Kiểm tra trường trùng lặp giữa các nguyện vọng
        $schoolIds = [];
        $expectedOrder = 1;
        foreach ($wishes as $w) {
            if (empty($w['schoolId'])) continue;
            if ((int)($w['order'] ?? 0) !== $expectedOrder || $expectedOrder > 3) {
                return ['success' => false, 'message' => 'Nguyện vọng phải liên tiếp từ NV1 đến NV3.'];
            }
            $expectedOrder++;
            if (in_array($w['schoolId'], $schoolIds)) {
                return ['success' => false, 'message' => 'Các nguyện vọng không được đăng ký cùng một trường THPT!'];
            }
            $schoolIds[] = $w['schoolId'];
        }

        if (!$schoolIds) return ['success' => false, 'message' => 'Vui lòng chọn nguyện vọng 1.'];
        $check = $db->prepare("SELECT COUNT(*) FROM KetQuaXetTuyen WHERE MaThiSinh = :id AND TrangThaiCongBo = 'DaCongBo'");
        $check->execute(['id' => $maThiSinh]);
        if ($check->fetchColumn()) return ['success' => false, 'message' => 'Không thể thay đổi nguyện vọng sau khi công bố kết quả.'];
        try {
            $db->beginTransaction();
            $stmtDel = $db->prepare("DELETE FROM NguyenVong WHERE MaThiSinh = :id");
            $stmtDel->execute(['id' => $maThiSinh]);

            $stmtIns = $db->prepare("INSERT INTO NguyenVong (MaNguyenVong, MaThiSinh, MaTruong, ThuTuNguyenVong, LoaiDien, TrangThai)
                                     VALUES (:MaNguyenVong, :MaThiSinh, :MaTruong, :ThuTuNguyenVong, :LoaiDien, 'HopLe')");

            foreach ($wishes as $w) {
                if (empty($w['schoolId'])) continue;
                $order = intval($w['order']);
                $code = 'NV-' . $maThiSinh . '-' . $order;
                $stmtIns->execute([
                    'MaNguyenVong' => $code,
                    'MaThiSinh' => $maThiSinh,
                    'MaTruong' => $w['schoolId'],
                    'ThuTuNguyenVong' => $order,
                    'LoaiDien' => $w['type'] ?? 'Thuong'
                ]);
            }

            $db->commit();
            return ['success' => true, 'message' => 'Lưu nguyện vọng thành công.'];
        } catch (Exception $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Lỗi lưu nguyện vọng: ' . $e->getMessage()];
        }
    }
}
