<?php
/**
 * MODEL: BÀI THI, PHÁCH & ĐIỂM SỐ (BaiThi, BiBaiThi, MonThi)
 */
class BaiThi {
    private static $lastError = '';

    public static function getLastError() {
        return self::$lastError;
    }

    public static function isValidScore($score) {
        return is_numeric($score) && is_finite((float)$score) && $score >= 0 && $score <= 10;
    }

    private static function completedCondition() {
        return "bt.TrangThaiNhapDiem = 'KhopDiem'
            AND bt.DiemVong1 BETWEEN 0 AND 10 AND bt.DiemVong2 BETWEEN 0 AND 10
            AND bt.DiemSo BETWEEN 0 AND 10
            AND ((ABS(bt.DiemVong1 - bt.DiemVong2) <= 0.5
                AND bt.DiemSo = ROUND((bt.DiemVong1 + bt.DiemVong2) / 2, 2))
              OR (ABS(bt.DiemVong1 - bt.DiemVong2) > 0.5
                AND bt.DiemVong3 BETWEEN 0 AND 10 AND bt.DiemSo = bt.DiemVong3)
              OR EXISTS (SELECT 1 FROM PhucKhao pk JOIN HoSoThiSinh hs ON pk.MaThiSinh = hs.MaThiSinh
                WHERE hs.SoBaoDanh = bt.SoBaoDanh AND pk.MaMonThi = b.MaMonThi
                  AND pk.TrangThai = 'DaCoKetQua' AND pk.DiemSauPhucKhao = bt.DiemSo))";
    }

    public static function getAllSubjects() {
        $db = DB::getInstance();
        if (!$db) return [];
        $condition = self::completedCondition();
        $sql = "SELECT m.*, COALESCE(p.Total, 0) AS TongBaiThi, COALESCE(p.Completed, 0) AS SoBaiHoanThanh,
                    CASE WHEN p.Total > 0 THEN ROUND(100.0 * p.Completed / p.Total, 2) ELSE 0 END AS TienDoThucTe
                FROM MonThi m LEFT JOIN (
                    SELECT b.MaMonThi, COUNT(*) AS Total,
                        SUM(CASE WHEN $condition THEN 1 ELSE 0 END) AS Completed
                    FROM BaiThi bt JOIN BiBaiThi b ON bt.MaBi = b.MaBi GROUP BY b.MaMonThi
                ) p ON m.MaMonThi = p.MaMonThi ORDER BY m.MaMonThi";
        $subjects = $db->query($sql)->fetchAll();
        foreach ($subjects as &$subject) $subject['TienDoNhapDiem'] = $subject['TienDoThucTe'];
        return $subjects;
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
        $sql = "SELECT bt.*, b.MaMonThi, m.TenMonThi, m.TrangThaiKhoaDiem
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
        $sql = "SELECT bt.*, b.MaMonThi, m.TenMonThi, m.TrangThaiKhoaDiem, ts.HoTen, hs.SoBaoDanh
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
        $sql = "SELECT bt.*, b.MaMonThi, m.TenMonThi, m.TrangThaiKhoaDiem, m.HeSo, m.TrangThaiCongBo
                FROM BaiThi bt
                JOIN BiBaiThi b ON bt.MaBi = b.MaBi
                JOIN MonThi m ON b.MaMonThi = m.MaMonThi
                WHERE bt.SoBaoDanh = :sbd AND m.TrangThaiCongBo = 'DaCongBo'
                ORDER BY m.MaMonThi";
        $stmt = $db->prepare($sql);
        $stmt->execute(['sbd' => $sbd]);
        return $stmt->fetchAll();
    }

    public static function updateScore($maBaiThi, $score1, $score2, $score3 = null, $reason = '') {
        self::$lastError = '';
        $db = DB::getInstance();
        if (!$db) { self::$lastError = 'Không thể kết nối cơ sở dữ liệu.'; return false; }
        foreach ([$score1, $score2] as $score) {
            if (!self::isValidScore($score)) {
                self::$lastError = 'Điểm bài thi phải là số từ 0 đến 10.';
                return false;
            }
        }
        if ($score3 !== null && $score3 !== '' && !self::isValidScore($score3)) {
            self::$lastError = 'Điểm bài thi phải là số từ 0 đến 10.';
            return false;
        }
        try {
            $subject = $db->prepare('SELECT b.MaMonThi FROM BaiThi bt JOIN BiBaiThi b ON bt.MaBi = b.MaBi WHERE bt.MaBaiThi = ?');
            $subject->execute([$maBaiThi]);
            $subjectId = $subject->fetchColumn();
            if ($subjectId === false) { self::$lastError = 'Không tìm thấy bài thi.'; return false; }
            $db->beginTransaction();
            $lock = $db->prepare('SELECT TrangThaiKhoaDiem FROM MonThi WHERE MaMonThi = ? FOR UPDATE');
            $lock->execute([$subjectId]);
            if ($lock->fetchColumn() !== 'DangMo') {
                $db->rollBack();
                self::$lastError = 'Môn thi đã khóa điểm, không thể cập nhật';
                return false;
            }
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
                    WHERE MaBaiThi = :id AND EXISTS (
                        SELECT 1 FROM BiBaiThi b JOIN MonThi m ON b.MaMonThi = m.MaMonThi
                        WHERE b.MaBi = BaiThi.MaBi AND m.TrangThaiKhoaDiem = 'DangMo'
                    )";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                's1' => $s1,
                's2' => $s2,
                's3' => ($score3 !== null && $score3 !== '') ? floatval($score3) : null,
                'finalScore' => $finalScore,
                'status' => $status,
                'id' => $maBaiThi
            ]);
            $db->commit();
            return true;
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            self::$lastError = 'Không thể lưu điểm bài thi. Vui lòng thử lại.';
            return false;
        }
    }

    public static function lockSubject($maMonThi) {
        self::$lastError = '';
        $db = DB::getInstance();
        if (!$db) { self::$lastError = 'Không thể kết nối cơ sở dữ liệu.'; return false; }
        try {
            $db->beginTransaction();
            $subject = $db->prepare('SELECT TrangThaiKhoaDiem FROM MonThi WHERE MaMonThi = ? FOR UPDATE');
            $subject->execute([$maMonThi]);
            $state = $subject->fetchColumn();
            if ($state === false) {
                $db->rollBack(); self::$lastError = 'Không tìm thấy môn thi.'; return false;
            }
            if ($state === 'DaKhoa') {
                $db->rollBack(); self::$lastError = 'Môn thi đã khóa điểm, không thể cập nhật'; return false;
            }
            $condition = self::completedCondition();
            $progress = $db->prepare("SELECT COUNT(*) AS Total,
                SUM(CASE WHEN $condition THEN 1 ELSE 0 END) AS Completed
                FROM BaiThi bt JOIN BiBaiThi b ON bt.MaBi = b.MaBi WHERE b.MaMonThi = ?");
            $progress->execute([$maMonThi]);
            $counts = $progress->fetch();
            $missing = $db->prepare('SELECT COUNT(*) FROM BiBaiThi b WHERE b.MaMonThi = ?
                AND b.SoLuongBaiThiThucTe > (SELECT COUNT(*) FROM BaiThi bt WHERE bt.MaBi = b.MaBi)');
            $missing->execute([$maMonThi]);
            if ((int)$counts['Total'] === 0 || (int)$counts['Total'] !== (int)$counts['Completed'] || $missing->fetchColumn()) {
                $db->rollBack();
                self::$lastError = 'Chưa hoàn thành nhập điểm, không thể khóa điểm';
                return false;
            }
            $stmt = $db->prepare("UPDATE MonThi SET TrangThaiKhoaDiem = 'DaKhoa', TienDoNhapDiem = 100.0 WHERE MaMonThi = ?");
            $stmt->execute([$maMonThi]);
            $db->commit();
            return true;
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            self::$lastError = 'Không thể khóa điểm. Vui lòng thử lại.';
            return false;
        }
    }
}
