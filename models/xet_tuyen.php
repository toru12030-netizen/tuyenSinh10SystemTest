<?php
/**
 * MODEL: XÉT TUYỂN & NHẬP HỌC (KetQuaXetTuyen, DiemChuan, XacNhanNhapHoc)
 * Triển khai thuật toán xét tuyển tự động theo đúng đặc tả tuyển sinh lớp 10:
 * - TH1: N1 >= 0.5 * C (50% NV1, 30% NV2, 20% NV3)
 * - TH2: N1 < 0.5 * C (Lấy toàn bộ N1, delta bù sang NV2 & NV3 theo tỷ lệ 60/40)
 * - TH3: Vét cạn NV3 và xét bổ sung
 */
class XetTuyen {
    public static function getAllResults($filter = []) {
        $db = DB::getInstance();
        if (!$db) return [];
        $sql = "SELECT kq.*, ts.HoTen, ts.CCCD, hs.SoBaoDanh, hs.LopHoc, dvTHCS.TenDonVi AS TruongTHCS,
                       dvTHPT.TenDonVi AS TruongTrungTuyen, xn.TrangThaiXacNhan
                FROM KetQuaXetTuyen kq
                JOIN ThiSinh ts ON kq.MaThiSinh = ts.MaThiSinh
                JOIN HoSoThiSinh hs ON ts.MaThiSinh = hs.MaThiSinh
                LEFT JOIN DonVi dvTHCS ON hs.MaTruongTHCS = dvTHCS.MaDonVi
                LEFT JOIN DonVi dvTHPT ON kq.MaTruong = dvTHPT.MaDonVi
                LEFT JOIN XacNhanNhapHoc xn ON kq.MaKetQuaXetTuyen = xn.MaKetQuaXetTuyen
                WHERE 1=1";
        $params = [];
        if (!empty($filter['MaTruong'])) {
            $sql .= " AND kq.MaTruong = :MaTruong";
            $params['MaTruong'] = $filter['MaTruong'];
        }
        if (!empty($filter['KetQua'])) {
            $sql .= " AND kq.KetQua LIKE :KetQua";
            $params['KetQua'] = $filter['KetQua'] === 'TrungTuyen' ? 'TrungTuyen%' : $filter['KetQua'];
        }
        $sql .= " ORDER BY kq.DiemXetTuyen DESC, ts.HoTen ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getResultByCandidateId($maThiSinh) {
        $db = DB::getInstance();
        if (!$db) return null;
        $sql = "SELECT kq.*, dv.TenDonVi AS TenTruongTHPT, xn.TrangThaiXacNhan, xn.ThoiGianXacNhan
                FROM KetQuaXetTuyen kq
                LEFT JOIN DonVi dv ON kq.MaTruong = dv.MaDonVi
                LEFT JOIN XacNhanNhapHoc xn ON kq.MaKetQuaXetTuyen = xn.MaKetQuaXetTuyen
                WHERE kq.MaThiSinh = :id AND kq.TrangThaiCongBo = 'DaCongBo'
                LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute(['id' => $maThiSinh]);
        return $stmt->fetch() ?: null;
    }

    public static function runAutomatedAdmission() {
        $db = DB::getInstance();
        if (!$db) return ['success' => false, 'message' => 'Lỗi kết nối CSDL'];

        try {
            $db->beginTransaction();

            // 1. Lấy danh sách điểm tổng hợp của tất cả thí sinh
            $sqlScores = "SELECT ts.MaThiSinh, hs.SoBaoDanh, hs.DiemUuTien,
                          MAX(CASE WHEN b.MaMonThi = 'TOAN' THEN bt.DiemSo END) AS DiemToan,
                          MAX(CASE WHEN b.MaMonThi = 'VAN' THEN bt.DiemSo END) AS DiemVan,
                          MAX(CASE WHEN b.MaMonThi = 'ANH' THEN bt.DiemSo END) AS DiemAnh
                          FROM ThiSinh ts
                          JOIN HoSoThiSinh hs ON ts.MaThiSinh = hs.MaThiSinh
                          LEFT JOIN BaiThi bt ON hs.SoBaoDanh = bt.SoBaoDanh AND bt.TrangThaiNhapDiem = 'KhopDiem'
                          LEFT JOIN BiBaiThi b ON bt.MaBi = b.MaBi
                          WHERE hs.DangKyDuThi = 1 AND hs.TrangThaiHoSo = 'DaDuyet'
                          GROUP BY ts.MaThiSinh, hs.SoBaoDanh, hs.DiemUuTien";
            $candidateScores = $db->query($sqlScores)->fetchAll();

            $scoresMap = [];
            foreach ($candidateScores as $cs) {
                if ($cs['DiemToan'] === null || $cs['DiemVan'] === null || $cs['DiemAnh'] === null) continue;
                $total = floatval($cs['DiemToan']) + floatval($cs['DiemVan']) + floatval($cs['DiemAnh']) + floatval($cs['DiemUuTien']);
                $scoresMap[$cs['MaThiSinh']] = round($total, 2);
            }

            // 2. Lấy danh sách trường THPT và chỉ tiêu thường
            $sqlSchools = "SELECT t.MaTruong, d.TenDonVi, COALESCE(SUM(c.SoLuong), 0) AS ChiTieu
                           FROM TruongTHPT t
                           JOIN DonVi d ON t.MaTruong = d.MaDonVi
                           LEFT JOIN ChiTieuTuyenSinh c ON t.MaTruong = c.MaTruong AND c.LoaiDien = 'Thuong'
                             AND c.TrangThai = 'HieuLuc' AND c.NamHoc = YEAR(CURDATE())
                           WHERE t.TrangThaiHoatDong = 'HoatDong' GROUP BY t.MaTruong, d.TenDonVi";
            $schools = $db->query($sqlSchools)->fetchAll();

            // 3. Lấy toàn bộ nguyện vọng hợp lệ
            $wishes = $db->query("SELECT * FROM NguyenVong WHERE TrangThai = 'HopLe' ORDER BY ThuTuNguyenVong ASC")->fetchAll();

            // Nhóm nguyện vọng theo trường
            $admittedCandidates = []; // [MaThiSinh => ['MaTruong' => ..., 'NV' => ..., 'Diem' => ...]]
            $schoolCutoffs = []; // [MaTruong => ['NV1' => ..., 'NV2' => ..., 'NV3' => ...]]

            // Xét hết NV1 trên toàn bộ trường trước NV2/NV3 để thứ tự trường
            // trong CSDL không làm thí sinh mất nguyện vọng ưu tiên hơn.
            $targets = [];
            $remaining = [];
            foreach ($schools as $school) {
                $id = $school['MaTruong'];
                $quota = max(0, (int) $school['ChiTieu']);
                $n1 = count(array_filter($wishes, fn($w) => $w['MaTruong'] === $id
                    && (int)$w['ThuTuNguyenVong'] === 1 && isset($scoresMap[$w['MaThiSinh']])));
                $first = min($n1, (int)ceil($quota * 0.5));
                $delta = (int)ceil($quota * 0.5) - $first;
                $second = min($quota - $first, (int)ceil($quota * 0.3 + $delta * 0.6));
                $targets[$id] = [1 => $first, 2 => $second, 3 => $quota - $first - $second];
                $remaining[$id] = $quota;
                $schoolCutoffs[$id] = [];
            }
            for ($rank = 1; $rank <= 3; $rank++) {
                foreach ($schools as $school) {
                    $id = $school['MaTruong'];
                    $list = array_values(array_filter($wishes, fn($w) => $w['MaTruong'] === $id
                        && (int)$w['ThuTuNguyenVong'] === $rank
                        && isset($scoresMap[$w['MaThiSinh']]) && !isset($admittedCandidates[$w['MaThiSinh']])));
                    usort($list, fn($a, $b) => ($scoresMap[$b['MaThiSinh']] <=> $scoresMap[$a['MaThiSinh']])
                        ?: strcmp($a['MaThiSinh'], $b['MaThiSinh']));
                    $take = min($remaining[$id], $rank === 3 ? $remaining[$id] : $targets[$id][$rank]);
                    foreach (array_slice($list, 0, $take) as $wish) {
                        $tsId = $wish['MaThiSinh'];
                        $admittedCandidates[$tsId] = ['MaTruong' => $id,
                            'MaNguyenVong' => $wish['MaNguyenVong'], 'NV' => $rank, 'Diem' => $scoresMap[$tsId]];
                        $schoolCutoffs[$id][$rank] = $scoresMap[$tsId];
                        $remaining[$id]--;
                    }
                }
            }

            // 4. Lưu lại Kết quả xét tuyển vào KetQuaXetTuyen
            $db->exec("DELETE FROM KetQuaXetTuyen");
            $stmtKQ = $db->prepare("INSERT INTO KetQuaXetTuyen (MaKetQuaXetTuyen, MaThiSinh, MaTruong, MaNguyenVong, DiemXetTuyen, KetQua, TrangThaiDuyet, TrangThaiCongBo, NgayCongBo, DotXetTuyen)
                                    VALUES (:MaKQ, :MaTS, :MaTruong, :MaNV, :Diem, :KetQua, 'DaDuyet', 'ChuaCongBo', NULL, 'ChinhThuc')");

            $idx = 1;
            // Lưu thí sinh trúng tuyển
            foreach ($admittedCandidates as $tsId => $info) {
                $kqCode = 'TrungTuyenNV' . $info['NV'];
                $stmtKQ->execute([
                    'MaKQ' => 'KQ-' . str_pad($idx++, 3, '0', STR_PAD_LEFT),
                    'MaTS' => $tsId,
                    'MaTruong' => $info['MaTruong'],
                    'MaNV' => $info['MaNguyenVong'],
                    'Diem' => $info['Diem'],
                    'KetQua' => $kqCode
                ]);
            }

            // Lưu thí sinh không trúng tuyển
            foreach ($candidateScores as $cs) {
                $tsId = $cs['MaThiSinh'];
                if (!isset($admittedCandidates[$tsId]) && isset($scoresMap[$tsId])) {
                    // Lấy NV1 của em đó làm trường tham chiếu
                    $refSchool = null;
                    $refNV = null;
                    foreach ($wishes as $w) {
                        if ($w['MaThiSinh'] === $tsId && intval($w['ThuTuNguyenVong']) === 1) {
                            $refSchool = $w['MaTruong'];
                            $refNV = $w['MaNguyenVong'];
                            break;
                        }
                    }
                    if ($refSchool === null) continue;
                    $stmtKQ->execute([
                        'MaKQ' => 'KQ-' . str_pad($idx++, 3, '0', STR_PAD_LEFT),
                        'MaTS' => $tsId,
                        'MaTruong' => $refSchool,
                        'MaNV' => $refNV,
                        'Diem' => $scoresMap[$tsId] ?? 0.0,
                        'KetQua' => 'KhongTrungTuyen'
                    ]);
                }
            }

            // 5. Cập nhật Điểm chuẩn từng trường
            $db->exec("DELETE FROM DiemChuan");
            $stmtDC = $db->prepare("INSERT INTO DiemChuan (MaDiemChuan, MaTruong, LoaiDien, ThuTuNguyenVong, MucDiem, TrangThai)
                                    VALUES (:MaDC, :MaTruong, 'Thuong', :ThuTu, :MucDiem, 'ChinhThuc')");
            $dcIdx = 1;
            foreach ($schoolCutoffs as $schoolId => $cutoffs) {
                foreach ($cutoffs as $order => $score) {
                    $stmtDC->execute([
                        'MaDC' => 'DC-' . str_pad($dcIdx++, 3, '0', STR_PAD_LEFT),
                        'MaTruong' => $schoolId,
                        'ThuTu' => $order,
                        'MucDiem' => $score
                    ]);
                }
            }

            $db->commit();
            return ['success' => true, 'totalAdmitted' => count($admittedCandidates)];
        } catch (Exception $e) {
            $db->rollBack();
            return ['success' => false, 'message' => 'Lỗi xét tuyển: ' . $e->getMessage()];
        }
    }

    public static function admitSupplementary($candidateId, $schoolId) {
        $db = DB::getInstance();
        if (!$db) return false;
        try {
            $db->beginTransaction();
            $school = $db->prepare("SELECT MaTruong FROM TruongTHPT WHERE MaTruong = ? AND TrangThaiHoatDong = 'HoatDong' FOR UPDATE");
            $school->execute([$schoolId]);
            if (!$school->fetch()) { $db->rollBack(); return false; }
            $quota = $db->prepare("SELECT COALESCE(SUM(SoLuong), 0) FROM ChiTieuTuyenSinh
                WHERE MaTruong = ? AND NamHoc = YEAR(CURDATE()) AND LoaiDien = 'Thuong' AND TrangThai = 'HieuLuc'");
            $quota->execute([$schoolId]);
            $used = $db->prepare("SELECT COUNT(*) FROM KetQuaXetTuyen WHERE MaTruong = ? AND KetQua LIKE 'TrungTuyen%'");
            $used->execute([$schoolId]);
            if ((int)$used->fetchColumn() >= (int)$quota->fetchColumn()) { $db->rollBack(); return false; }
            $stmt = $db->prepare("UPDATE KetQuaXetTuyen SET MaTruong = :school, MaNguyenVong = NULL,
                KetQua = 'TrungTuyenBoSung', DotXetTuyen = 'BoSung', TrangThaiCongBo = 'ChuaCongBo', NgayCongBo = NULL
                WHERE MaThiSinh = :id AND KetQua = 'KhongTrungTuyen'");
            $stmt->execute(['school' => $schoolId, 'id' => $candidateId]);
            $ok = $stmt->rowCount() > 0;
            $db->commit();
            return $ok;
        } catch (Exception $e) {
            if ($db->inTransaction()) $db->rollBack();
            return false;
        }
    }

    public static function publishResults() {
        $db = DB::getInstance();
        if (!$db) return false;
        return $db->exec("UPDATE KetQuaXetTuyen SET TrangThaiCongBo = 'DaCongBo', NgayCongBo = NOW()") !== false;
    }

    public static function confirmEnrollment($maThiSinh, $maKQ, $status = 'DaNhapHoc') {
        $db = DB::getInstance();
        if (!$db) return false;
        if (!in_array($status, ['DaNhapHoc', 'KhongNhapHoc'], true)) return false;
        $check = $db->prepare("SELECT 1 FROM KetQuaXetTuyen WHERE MaKetQuaXetTuyen = :id
            AND MaThiSinh = :candidate AND KetQua LIKE 'TrungTuyen%' AND TrangThaiCongBo = 'DaCongBo'");
        $check->execute(['id' => $maKQ, 'candidate' => $maThiSinh]);
        if (!$check->fetchColumn()) return false;
        $sql = "INSERT INTO XacNhanNhapHoc (MaXacNhan, MaThiSinh, MaKetQuaXetTuyen, TrangThaiXacNhan, ThoiGianXacNhan)
                VALUES (:MaXacNhan, :MaThiSinh, :MaKQ, :TrangThai, NOW())
                ON DUPLICATE KEY UPDATE TrangThaiXacNhan = VALUES(TrangThaiXacNhan), MaKetQuaXetTuyen = VALUES(MaKetQuaXetTuyen), ThoiGianXacNhan = NOW()";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            'MaXacNhan' => 'NNH-' . $maThiSinh,
            'MaThiSinh' => $maThiSinh,
            'MaKQ' => $maKQ,
            'TrangThai' => $status
        ]);
    }
}
