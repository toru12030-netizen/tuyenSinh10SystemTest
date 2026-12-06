<?php
/**
 * CONTROLLER: HỘI ĐỒNG PHÚC KHẢO (PhucKhaoController)
 */
require_once('models/phuc_khao.php');
require_once('models/can_bo.php');
require_once('models/nhat_ky.php');

class PhucKhaoController extends BaseController {
    public function __construct() {
        $this->folder = 'phuckhao';
    }

    public function index() {
        $user = $this->requireAuth(['ThuKyPhucKhao', 'HoiDongPhucKhao', 'Admin', 'SoGDDT']);
        $appeals = PhucKhao::all();
        $officers = CanBo::all();

        $this->render('index', [
            'title' => 'Hội Đồng Phúc Khảo - Xử Lý Điểm Sau Phúc Khảo',
            'appeals' => $appeals,
            'officers' => $officers
        ]);
    }

    public function updateAppeal() {
        $user = $this->requireAuth(['ThuKyPhucKhao', 'HoiDongPhucKhao', 'Admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pkId = trim($_POST['appeal_id'] ?? '');
            $newScore = $_POST['new_score'] ?? '';
            $note = trim($_POST['note'] ?? '');
            $officerId = trim($_POST['officer_id'] ?? '');

            if (PhucKhao::updateResult($pkId, $newScore, $note, $officerId, $user['MaTaiKhoan'])) {
                NhatKy::log('CapNhatPhucKhao', $user['MaTaiKhoan'], 'PhucKhao', $pkId, null, 'Diem moi: ' . $newScore, $note);
                $this->setFlash('success', 'Đã cập nhật kết quả phúc khảo thành công!');
            } else {
                $this->setFlash('danger', PhucKhao::getLastError());
            }
        }
        $this->redirect('phuckhao', 'index');
    }
}
