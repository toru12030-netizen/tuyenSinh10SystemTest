<?php
/**
 * MODEL: PHÚC KHẢO BÀI THI (PhucKhao)
 */
require_once __DIR__ . '/bai_thi.php';

class PhucKhao {
    private static $lastError = '';

    public static function getLastError() {
        return self::$lastError;
    }

    public static function all() {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT pk.*, ts.HoTen, hs.SoBaoDanh, m.TenMonThi, cb.HoTen AS TenCanBoXuLy
                FROM PhucKhao pk
                JOIN ThiSinh ts ON pk.MaThiSinh = ts.MaThiSinh
                JOIN HoSoThiSinh hs ON ts.MaThiSinh = hs.MaThiSinh
                JOIN MonThi m ON pk.MaMonThi = m.MaMonThi
                LEFT JOIN CanBo cb ON pk.MaCanBo = cb.MaCanBo
                ORDER BY pk.NgayDangKy DESC";
        return $db->query($sql)->fetchAll();
    }

    public static function getByCandidateId($maThiSinh) {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT pk.*, m.TenMonThi
                FROM PhucKhao pk
                JOIN MonThi m ON pk.MaMonThi = m.MaMonThi
                WHERE pk.MaThiSinh = :id
                ORDER BY pk.NgayDangKy DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $maThiSinh]);
        return $stmt->fetchAll();
    }

    public static function create($data) {
        $db = DB::getInstance();
        if (!$db) return false;
        $score = $db->prepare("SELECT bt.DiemSo FROM BaiThi bt
            JOIN BiBaiThi b ON bt.MaBi = b.MaBi JOIN MonThi m ON b.MaMonThi = m.MaMonThi
            JOIN HoSoThiSinh hs ON bt.SoBaoDanh = hs.SoBaoDanh
            WHERE hs.MaThiSinh = :candidate AND b.MaMonThi = :subject
              AND m.TrangThaiCongBo = 'DaCongBo' AND bt.TrangThaiNhapDiem = 'KhopDiem'");
        $score->execute(['candidate' => $data['MaThiSinh'], 'subject' => $data['MaMonThi']]);
        $actualScore = $score->fetchColumn();
        if ($actualScore === false || $actualScore === null) return false;
        $duplicate = $db->prepare("SELECT 1 FROM PhucKhao WHERE MaThiSinh = :candidate AND MaMonThi = :subject");
        $duplicate->execute(['candidate' => $data['MaThiSinh'], 'subject' => $data['MaMonThi']]);
        if ($duplicate->fetchColumn()) return false;
        $sql = "INSERT INTO PhucKhao (MaPhucKhao, MaThiSinh, MaMonThi, TrangThai, DiemTruocPhucKhao, GhiChu)
                VALUES (:MaPhucKhao, :MaThiSinh, :MaMonThi, 'ChoXuLy', :DiemTruoc, :GhiChu)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            'MaPhucKhao' => $data['MaPhucKhao'],
            'MaThiSinh' => $data['MaThiSinh'],
            'MaMonThi' => $data['MaMonThi'],
            'DiemTruoc' => (float)$actualScore,
            'GhiChu' => $data['GhiChu'] ?? ''
        ]);
    }

    public static function updateResult($maPhucKhao, $diemMoi, $ghiChu, $maCanBo, $maTaiKhoan = null) {
        self::$lastError = '';
        if (!BaiThi::isValidScore($diemMoi)) {
            self::$lastError = 'Điểm phúc khảo phải là số từ 0 đến 10.';
            return false;
        }
        if (!is_string($ghiChu) || trim($ghiChu) === '') {
            self::$lastError = 'Vui lòng nhập biên bản hoặc lý do điều chỉnh.';
            return false;
        }
        $db = DB::getInstance();
        if (!$db) { self::$lastError = 'Không thể kết nối cơ sở dữ liệu.'; return false; }
        try {
            $db->beginTransaction();
            $lookup = $db->prepare('SELECT MaThiSinh, MaMonThi, TrangThai FROM PhucKhao WHERE MaPhucKhao = :id FOR UPDATE');
            $lookup->execute(['id' => $maPhucKhao]);
            $appeal = $lookup->fetch();
            if (!$appeal || !in_array($appeal['TrangThai'], ['ChoXuLy', 'DangCham'], true)) {
                $db->rollBack();
                self::$lastError = 'Hồ sơ phúc khảo không tồn tại hoặc không ở trạng thái được ghi nhận kết quả.';
                return false;
            }
            $officer = $db->prepare('SELECT MaCanBo, MaTaiKhoan FROM CanBo WHERE MaCanBo = ?');
            $officer->execute([$maCanBo]);
            $processor = $officer->fetch();
            if (!$processor) {
                $db->rollBack(); self::$lastError = 'Cán bộ xử lý không tồn tại.'; return false;
            }
            $findExam = $db->prepare('SELECT bt.MaBaiThi, bt.DiemSo FROM BaiThi bt
                JOIN BiBaiThi b ON bt.MaBi = b.MaBi JOIN HoSoThiSinh hs ON bt.SoBaoDanh = hs.SoBaoDanh
                WHERE hs.MaThiSinh = :candidate AND b.MaMonThi = :subject FOR UPDATE');
            $findExam->execute(['candidate' => $appeal['MaThiSinh'], 'subject' => $appeal['MaMonThi']]);
            $exams = $findExam->fetchAll();
            if (count($exams) !== 1 || !BaiThi::isValidScore($exams[0]['DiemSo'])) {
                $db->rollBack(); self::$lastError = 'Không tìm thấy duy nhất bài thi có điểm hợp lệ để phúc khảo.'; return false;
            }
            $exam = $exams[0];
            // Phúc khảo hợp lệ được cập nhật cả khi môn đã khóa nhập điểm thông thường.
            $updateExam = $db->prepare("UPDATE BaiThi SET DiemSo = :score, TrangThaiNhapDiem = 'KhopDiem',
                ThoiGianCapNhat = NOW() WHERE MaBaiThi = :id");
            $updateExam->execute(['score' => $diemMoi, 'id' => $exam['MaBaiThi']]);
            $stmt = $db->prepare("UPDATE PhucKhao SET DiemSauPhucKhao = :score, TrangThai = 'DaCoKetQua',
                GhiChu = :note, MaCanBo = :officer, ThoiGianNhapKetQua = NOW() WHERE MaPhucKhao = :id");
            $stmt->execute(['score' => $diemMoi, 'note' => $ghiChu, 'officer' => $maCanBo, 'id' => $maPhucKhao]);
            $history = $db->prepare('INSERT INTO LichSuDieuChinhDiem
                (MaDieuChinh, MaBaiThi, DiemCu, DiemMoi, LyDo, MaTaiKhoan) VALUES (?, ?, ?, ?, ?, ?)');
            $history->execute(['DC-' . bin2hex(random_bytes(12)), $exam['MaBaiThi'], $exam['DiemSo'],
                $diemMoi, 'Phúc khảo ' . $maPhucKhao . ': ' . $ghiChu, $maTaiKhoan ?? $processor['MaTaiKhoan']]);
            $db->commit();
            return true;
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            self::$lastError = 'Không thể ghi nhận kết quả phúc khảo. Vui lòng kiểm tra dữ liệu và thử lại.';
            return false;
        }
    }
}
