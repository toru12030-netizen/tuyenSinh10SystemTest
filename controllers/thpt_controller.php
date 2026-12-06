<?php
/**
 * CONTROLLER: PHÂN HỆ TRƯỜNG THPT (ThptController)
 */
require_once('models/don_vi.php');
require_once('models/xet_tuyen.php');
require_once('models/chi_tieu.php');
require_once('models/thi_sinh.php');

class ThptController extends BaseController {
    public function __construct() {
        $this->folder = 'thpt';
    }

    public function index() {
        $user = $this->requireAuth(['THPT', 'Admin']);
        $schoolId = 'THPT-01'; // Mặc định THPT Lê Hồng Phong
        $results = XetTuyen::getAllResults(['MaTruong' => $schoolId]);
        $schoolInfo = DonVi::getByLoai('THPT');

        $this->render('index', [
            'title' => 'Trường THPT - Tra Cứu Kết Quả Tuyển Sinh',
            'results' => $results,
            'schools' => $schoolInfo,
            'currentSchool' => $schoolId
        ]);
    }

    public function results() {
        $user = $this->requireAuth(['THPT', 'Admin']);
        $schoolId = $_GET['school_id'] ?? 'THPT-01';
        $results = XetTuyen::getAllResults(['MaTruong' => $schoolId, 'KetQua' => 'TrungTuyen']);
        $schools = DonVi::getByLoai('THPT');

        $this->render('results', [
            'title' => 'Danh Sách Thí Sinh Trúng Tuyển Vào Trường',
            'results' => $results,
            'schools' => $schools,
            'currentSchool' => $schoolId
        ]);
    }

    public function supplementary() {
        $user = $this->requireAuth(['THPT', 'Admin']);
        $schoolId = $_GET['school_id'] ?? 'THPT-01';
        $schools = DonVi::getByLoai('THPT');
        $allResults = XetTuyen::getAllResults(['KetQua' => 'KhongTrungTuyen']);

        $this->render('supplementary', [
            'title' => 'Xét Tuyển Bổ Sung Vào Lớp 10',
            'schools' => $schools,
            'failedCandidates' => $allResults,
            'currentSchool' => $schoolId
        ]);
    }

    public function runSupplementary() {
        $this->requireAuth(['THPT', 'Admin']);
        $candidateId = $_POST['candidate_id'] ?? '';
        $schoolId = $_POST['school_id'] ?? 'THPT-01';

        if ($candidateId && $schoolId) {
            $db = DB::getInstance();
            $stmt = $db->prepare("UPDATE KetQuaXetTuyen SET MaTruong = :school, KetQua = 'TrungTuyenBoSung', DotXetTuyen = 'BoSung' WHERE MaThiSinh = :id");
            $stmt->execute(['school' => $schoolId, 'id' => $candidateId]);
            $this->setFlash('success', 'Đã xét tuyển bổ sung thành công cho thí sinh vào trường!');
        }
        $this->redirect('thpt', 'supplementary');
    }
}
