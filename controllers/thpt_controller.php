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

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $candidateId && $schoolId) {
            $ok = XetTuyen::admitSupplementary($candidateId, $schoolId);
            $this->setFlash($ok ? 'success' : 'danger', $ok
                ? 'Đã xét tuyển bổ sung thành công cho thí sinh vào trường!'
                : 'Không thể xét bổ sung: trường đã đủ chỉ tiêu hoặc thí sinh không đủ điều kiện.');
        }
        $this->redirect('thpt', 'supplementary');
    }
}
