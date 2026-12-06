<?php
/**
 * MODEL: BÀI THI, PHÁCH & ĐIỂM SỐ (BaiThi, BiBaiThi, MonThi)
 */
class BaiThi {
    public static function getAllSubjects() {
        $db = DB::getInstance();
        if (!$db) return [];
        return $db->query("SELECT * FROM MonThi ORDER BY MaMonThi")->fetchAll();
    }

    public static function getAllBags() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT b.*, m.TenMonThi 
                FROM BiBaiThi b
                JOIN MonThi m ON b.MaMonThi = m.MaMonThi
                ORDER BY b.MaMonThi, b.MaBi";
        return $db->query($sql)->fetchAll();
    }

    public static function getExamsByBag($maBi) {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT bt.*, b.MaMonThi, m.TenMonThi
                FROM BaiThi bt
                JOIN BiBaiThi b ON bt.MaBi = b.MaBi
                JOIN MonThi m ON b.MaMonThi = m.MaMonThi
                WHERE bt.MaBi = :maBi
                ORDER BY bt.MaPhach";
        $stmt = $db->prepare($sql);
        $stmt->execute(['maBi' => $maBi]);
        return $stmt->fetchAll();
    }

    public static function getAllExamsWithPhach() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT bt.*, b.MaMonThi, m.TenMonThi, ts.HoTen, hs.SoBaoDanh
                FROM BaiThi bt
                JOIN BiBaiThi b ON bt.MaBi = b.MaBi
                JOIN MonThi m ON b.MaMonThi = m.MaMonThi
                LEFT JOIN HoSoThiSinh hs ON bt.SoBaoDanh = hs.SoBaoDanh
                LEFT JOIN ThiSinh ts ON hs.MaThiSinh = ts.MaThiSinh
                ORDER BY bt.MaPhach";
        return $db->query($sql)->fetchAll();
    }

    public static function getScoresBySBD($sbd) {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT bt.*, m.TenMonThi, m.HeSo, m.TrangThaiCongBo
                FROM BaiThi bt
                JOIN BiBaiThi b ON bt.MaBi = b.MaBi
                JOIN MonThi m ON b.MaMonThi = m.MaMonThi
                WHERE bt.SoBaoDanh = :sbd
                ORDER BY m.MaMonThi";
        $stmt = $db->prepare($sql);
        $stmt->execute(['sbd' => $sbd]);
        return $stmt->fetchAll();
    }

    public static function updateScore($maBaiThi, $score1, $score2, $score3 = null, $reason = '') {
        $db = DB::getInstance();
        if (!$db) return false;

        $s1 = floatval($score1);
        $s2 = floatval($score2);
        $finalScore = null;
        $status = 'KhopDiem';

        // Quy chế lệch điểm: nếu |s1 - s2| <= 0.5 => lấy trung bình; nếu > 0.5 và có s3 => tính theo trọng tài
        if (abs($s1 - $s2) <= 0.5) {
            $finalScore = round(($s1 + $s2) / 2, 2);
            $status = 'KhopDiem';
        } else {
            if ($score3 !== null && $score3 !== '') {
                $s3 = floatval($score3);
                $finalScore = $s3;
                $status = 'KhopDiem';
            } else {
                $status = 'LechDiem';
                $finalScore = round(($s1 + $s2) / 2, 2);
            }
        }

        $sql = "UPDATE BaiThi SET 
                DiemVong1 = :s1, 
                DiemVong2 = :s2, 
                DiemVong3 = :s3, 
                DiemSo = :finalScore, 
                TrangThaiNhapDiem = :status,
                ThoiGianNhapDiem = NOW(),
                ThoiGianCapNhat = NOW()
                WHERE MaBaiThi = :id";

        $stmt = $db->prepare($sql);
        return $stmt->execute([
            's1' => $s1,
            's2' => $s2,
            's3' => ($score3 !== null && $score3 !== '') ? floatval($score3) : null,
            'finalScore' => $finalScore,
            'status' => $status,
            'id' => $maBaiThi
        ]);
    }

    public static function lockSubject($maMonThi) {
        $db = DB::getInstance();
        if (!$db) return false;
        $stmt = $db->prepare("UPDATE MonThi SET TrangThaiKhoaDiem = 'DaKhoa', TienDoNhapDiem = 100.0 WHERE MaMonThi = :m");
        return $stmt->execute(['m' => $maMonThi]);
    }
}
