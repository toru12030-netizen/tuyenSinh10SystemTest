<?php
/**
 * CONTROLLER: PHÂN HỆ THÍ SINH & PHỤ HUYNH (ThiSinhController)
 */
require_once('models/thi_sinh.php');
require_once('models/nguyen_vong.php');
require_once('models/don_vi.php');
require_once('models/bai_thi.php');
require_once('models/xet_tuyen.php');
require_once('models/phuc_khao.php');
require_once('models/nhat_ky.php');

class ThiSinhController extends BaseController {
    public function __construct() {
        $this->folder = 'thisinh';
    }

    private function getStudent() {
        $user = $this->requireAuth(['ThiSinh', 'Admin']);
        $student = ThiSinh::findByUserId($user['MaTaiKhoan']);
        if (!$student) {
            // Mặc định lấy thí sinh đầu tiên để xem demo nếu tài khoản không match
            $all = ThiSinh::all();
            return $all[0] ?? null;
        }
        return $student;
    }

    public function index() {
        $student = $this->getStudent();
        $wishes = $student ? NguyenVong::getByCandidateId($student['MaThiSinh']) : [];
        $scores = $student ? BaiThi::getScoresBySBD($student['SoBaoDanh']) : [];
        $admission = $student ? XetTuyen::getResultByCandidateId($student['MaThiSinh']) : null;

        $this->render('index', [
            'title' => 'Cổng Thông Tin Thí Sinh - Tuyển Sinh Lớp 10',
            'student' => $student,
            'wishes' => $wishes,
            'scores' => $scores,
            'admission' => $admission
        ]);
    }

    public function preferences() {
        $student = $this->getStudent();
        $wishes = $student ? NguyenVong::getByCandidateId($student['MaThiSinh']) : [];
        $schools = DonVi::getByLoai('THPT');

        $this->render('preferences', [
            'title' => 'Đăng Ký & Điều Chỉnh Nguyện Vọng',
            'student' => $student,
            'wishes' => $wishes,
            'schools' => $schools
        ]);
    }

    public function savePreferences() {
        $student = $this->getStudent();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $student) {
            $wishes = [
                ['order' => 1, 'schoolId' => trim($_POST['nv1'] ?? ''), 'type' => 'Thuong'],
                ['order' => 2, 'schoolId' => trim($_POST['nv2'] ?? ''), 'type' => 'Thuong'],
                ['order' => 3, 'schoolId' => trim($_POST['nv3'] ?? ''), 'type' => 'Thuong']
            ];

            $res = NguyenVong::saveWishes($student['MaThiSinh'], $wishes);
            if ($res['success']) {
                $this->setFlash('success', 'Lưu đăng ký 3 nguyện vọng thành công!');
            } else {
                $this->setFlash('danger', $res['message']);
            }
        }
        $this->redirect('thisinh', 'preferences');
    }

    public function scores() {
        $student = $this->getStudent();
        $scores = $student ? BaiThi::getScoresBySBD($student['SoBaoDanh']) : [];

        $this->render('scores', [
            'title' => 'Tra Cứu Kết Quả Điểm Thi',
            'student' => $student,
            'scores' => $scores
        ]);
    }

    public function admission() {
        $student = $this->getStudent();
        $admission = $student ? XetTuyen::getResultByCandidateId($student['MaThiSinh']) : null;

        $this->render('admission', [
            'title' => 'Kết Quả Trúng Tuyển & Xác Nhận Nhập Học',
            'student' => $student,
            'admission' => $admission
        ]);
    }

    public function confirmEnrollment() {
        $student = $this->getStudent();
        $admission = $student ? XetTuyen::getResultByCandidateId($student['MaThiSinh']) : null;
        if ($student && $admission) {
            $status = $_POST['status'] ?? 'DaNhapHoc';
            XetTuyen::confirmEnrollment($student['MaThiSinh'], $admission['MaKetQuaXetTuyen'], $status);
            $this->setFlash('success', 'Xác nhận nhập học thành công!');
        }
        $this->redirect('thisinh', 'admission');
    }

    public function appeal() {
        $student = $this->getStudent();
        $appeals = $student ? PhucKhao::getByCandidateId($student['MaThiSinh']) : [];
        $subjects = BaiThi::getAllSubjects();
        $scores = $student ? BaiThi::getScoresBySBD($student['SoBaoDanh']) : [];

        $this->render('appeal', [
            'title' => 'Đăng Ký & Theo Dõi Đơn Phúc Khảo',
            'student' => $student,
            'appeals' => $appeals,
            'subjects' => $subjects,
            'scores' => $scores
        ]);
    }

    public function sendAppeal() {
        $student = $this->getStudent();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $student) {
            $subject = trim($_POST['subject'] ?? 'TOAN');
            $currentScore = floatval($_POST['current_score'] ?? 0.0);
            $reason = trim($_POST['reason'] ?? '');

            $data = [
                'MaPhucKhao' => 'PK-' . strtoupper(substr(uniqid(), -6)),
                'MaThiSinh' => $student['MaThiSinh'],
                'MaMonThi' => $subject,
                'DiemTruocPhucKhao' => $currentScore,
                'GhiChu' => $reason
            ];

            if (PhucKhao::create($data)) {
                $this->setFlash('success', 'Đã nộp đơn phúc khảo môn ' . $subject . ' thành công!');
            } else {
                $this->setFlash('danger', 'Lỗi nộp đơn phúc khảo.');
            }
        }
        $this->redirect('thisinh', 'appeal');
    }
}
