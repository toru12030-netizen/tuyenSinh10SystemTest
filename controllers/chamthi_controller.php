<?php
/**
 * CONTROLLER: HỘI ĐỒNG CHẤM THI (ChamThiController)
 */
require_once('models/bai_thi.php');
require_once('models/nhat_ky.php');

class ChamThiController extends BaseController {
    public function __construct() {
        $this->folder = 'chamthi';
    }

    public function index() {
        $user = $this->requireAuth(['ThuKyChamThi', 'HoiDongCham', 'Admin', 'SoGDDT']);
        $subjects = BaiThi::getAllSubjects();
        $bags = BaiThi::getAllBags();
        $exams = BaiThi::getAllExamsWithPhach();

        $this->render('index', [
            'title' => 'Hội Đồng Chấm Thi - Nhập Điểm Theo Phách',
            'subjects' => $subjects,
            'bags' => $bags,
            'exams' => $exams
        ]);
    }

    public function scores() {
        $user = $this->requireAuth(['ThuKyChamThi', 'HoiDongCham', 'Admin']);
        $bagId = $_GET['bag_id'] ?? 'BI-TOAN-01';
        $exams = BaiThi::getExamsByBag($bagId);
        $bags = BaiThi::getAllBags();

        $this->render('index', [
            'title' => 'Chi Tiết Bì Bài Thi: ' . $bagId,
            'exams' => $exams,
            'bags' => $bags,
            'subjects' => BaiThi::getAllSubjects(),
            'currentBag' => $bagId
        ]);
    }

    public function saveScore() {
        $user = $this->requireAuth(['ThuKyChamThi', 'HoiDongCham', 'Admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $examId = $_POST['exam_id'] ?? '';
            $s1 = $_POST['score1'] ?? '';
            $s2 = $_POST['score2'] ?? '';
            $s3 = isset($_POST['score3']) && $_POST['score3'] !== '' ? $_POST['score3'] : null;
            $reason = trim($_POST['reason'] ?? 'Nhập điểm vòng 1 & 2');

            if (BaiThi::updateScore($examId, $s1, $s2, $s3, $reason)) {
                NhatKy::log('NhapDieuChinhDiem', $user['MaTaiKhoan'], 'BaiThi', $examId, null, "V1: $s1, V2: $s2, V3: $s3", $reason);
                $this->setFlash('success', 'Đã lưu điểm bài thi mã ' . $examId . ' thành công!');
            } else {
                $this->setFlash('danger', BaiThi::getLastError());
            }
        }
        $this->redirect('chamthi', 'index');
    }

    public function lockSubject() {
        $user = $this->requireAuth(['ThuKyChamThi', 'HoiDongCham', 'Admin']);
        $subject = $_GET['subject'] ?? '';
        if ($subject) {
            if (BaiThi::lockSubject($subject)) {
                NhatKy::log('KhoaDiemMonThi', $user['MaTaiKhoan'], 'MonThi', $subject, 'DangMo', 'DaKhoa', 'Hoàn tất nhập điểm môn');
                $this->setFlash('success', 'Đã khóa điểm môn thi: ' . $subject);
            } else {
                $this->setFlash('danger', BaiThi::getLastError());
            }
        }
        $this->redirect('chamthi', 'index');
    }
}
