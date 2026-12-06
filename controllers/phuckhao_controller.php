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
            $newScore = floatval($_POST['new_score'] ?? 0.0);
            $note = trim($_POST['note'] ?? 'Cập nhật điểm đối thoại hội đồng');
            $officerId = trim($_POST['officer_id'] ?? 'CB-05');

            if (PhucKhao::updateResult($pkId, $newScore, $note, $officerId)) {
                NhatKy::log('CapNhatPhucKhao', $user['MaTaiKhoan'], 'PhucKhao', $pkId, null, 'Diem moi: ' . $newScore, $note);
                $this->setFlash('success', 'Đã cập nhật kết quả phúc khảo thành công!');
            } else {
                $this->setFlash('danger', 'Lỗi cập nhật kết quả phúc khảo.');
            }
        }
        $this->redirect('phuckhao', 'index');
    }
}
