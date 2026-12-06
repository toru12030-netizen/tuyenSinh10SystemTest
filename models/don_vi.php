<?php
/**
 * MODEL: ĐƠN VỊ & TRƯỜNG HỌC (DonVi, TruongTHPT)
 */
class DonVi {
    public static function all() {
        $db = DB::getInstance();
        if (!$db) return [];
        return $db->query("SELECT * FROM DonVi ORDER BY LoaiDonVi, TenDonVi")->fetchAll();
    }

    public static function getByLoai($loai) {
        $db = DB::getInstance();
        if (!$db) return [];
        $stmt = $db->prepare("SELECT * FROM DonVi WHERE LoaiDonVi = :loai ORDER BY TenDonVi");
        $stmt->execute(['loai' => $loai]);
        return $stmt->fetchAll();
    }

    public static function getTHPTWithQuota() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT d.*, t.TongChiTieu, t.TrangThaiHoatDong 
                FROM DonVi d
                JOIN TruongTHPT t ON d.MaDonVi = t.MaTruong
                WHERE d.LoaiDonVi = 'THPT'
                ORDER BY d.TenDonVi";
        return $db->query($sql)->fetchAll();
    }

    public static function create($data) {
        $db = DB::getInstance();
        if (!$db) return false;
        try {
            $db->beginTransaction();
            $stmt1 = $db->prepare("INSERT INTO DonVi (MaDonVi, TenDonVi, LoaiDonVi, DiaChi, KhuVuc, SDT, Email, TrangThai)
                                   VALUES (:MaDonVi, :TenDonVi, :LoaiDonVi, :DiaChi, :KhuVuc, :SDT, :Email, 'HoatDong')");
            $stmt1->execute([
                'MaDonVi' => $data['MaDonVi'],
                'TenDonVi' => $data['TenDonVi'],
                'LoaiDonVi' => $data['LoaiDonVi'],
                'DiaChi' => $data['DiaChi'] ?? '',
                'KhuVuc' => $data['KhuVuc'] ?? 'KhuVuc_1',
                'SDT' => $data['SDT'] ?? '',
                'Email' => $data['Email'] ?? ''
            ]);

            if ($data['LoaiDonVi'] === 'THPT') {
                $stmt2 = $db->prepare("INSERT INTO TruongTHPT (MaTruong, TongChiTieu, TrangThaiHoatDong)
                                       VALUES (:MaTruong, :TongChiTieu, 'HoatDong')");
                $stmt2->execute([
                    'MaTruong' => $data['MaDonVi'],
                    'TongChiTieu' => intval($data['TongChiTieu'] ?? 0)
                ]);
            }
            $db->commit();
            return true;
        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }

    public static function delete($id) {
        $db = DB::getInstance();
        if (!$db) return false;
        try {
            $stmt = $db->prepare("DELETE FROM DonVi WHERE MaDonVi = :id");
            return $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') return false;
            throw $e;
        }
    }
}
