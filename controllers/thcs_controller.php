<?php
/**
 * CONTROLLER: PHÂN HỆ TRƯỜNG THCS (ThcsController)
 */
require_once('models/thi_sinh.php');
require_once('models/don_vi.php');
require_once('models/nhat_ky.php');

class ThcsController extends BaseController {
    public function __construct() {
        $this->folder = 'thcs';
    }

    public function index() {
        $user = $this->requireAuth(['THCS', 'Admin']);
        $candidates = ThiSinh::all();
        $thcsSchools = DonVi::getByLoai('THCS');

        $this->render('index', [
            'title' => 'Quản Lý Hồ Sơ Thí Sinh Lớp 9',
            'candidates' => $candidates,
            'thcsSchools' => $thcsSchools
        ]);
    }

    public function createCandidate() {
        $user = $this->requireAuth(['THCS', 'Admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tsId = 'TS-' . strtoupper(substr(uniqid(), -4));
            $sbd = trim($_POST['sbd'] ?? '');
            
            $tsData = [
                'MaThiSinh' => $tsId,
                'HoTen' => trim($_POST['fullname'] ?? ''),
                'NgaySinh' => trim($_POST['dob'] ?? '2011-01-01'),
                'GioiTinh' => trim($_POST['gender'] ?? 'Nam'),
                'CCCD' => trim($_POST['cccd'] ?? ''),
                'DiaChi' => trim($_POST['address'] ?? ''),
                'Email' => trim($_POST['email'] ?? ''),
                'Sdt' => trim($_POST['phone'] ?? '')
            ];

            $hsData = [
                'MaHoSo' => 'HS-' . $tsId,
                'MaTruongTHCS' => trim($_POST['thcs_id'] ?? 'THCS-01'),
                'LopHoc' => trim($_POST['class_name'] ?? '9A1'),
                'SoBaoDanh' => $sbd,
                'DangKyDuThi' => true,
                'HinhThucDangKy' => 'DuThi',
                'DiemUuTien' => floatval($_POST['priority_score'] ?? 0.0),
                'DiemTrungBinhLop9' => floatval($_POST['gpa9'] ?? 8.0)
            ];

            if (ThiSinh::create($tsData, $hsData)) {
                NhatKy::log('ThemHoSoThiSinh', $user['MaTaiKhoan'], 'ThiSinh', $tsId, null, $tsData, 'Thêm mới thí sinh');
                $this->setFlash('success', 'Thêm hồ sơ thí sinh ' . $tsData['HoTen'] . ' (SBD: ' . $sbd . ') thành công!');
            } else {
                $this->setFlash('danger', 'Lỗi tạo hồ sơ: CCCD hoặc SBD đã tồn tại trong hệ thống.');
            }
        }
        $this->redirect('thcs', 'index');
    }

    public function editCandidate() {
        $user = $this->requireAuth(['THCS', 'Admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = trim($_POST['candidate_id'] ?? '');
            $tsData = [
                'HoTen' => trim($_POST['fullname'] ?? ''),
                'NgaySinh' => trim($_POST['dob'] ?? '2011-01-01'),
                'GioiTinh' => trim($_POST['gender'] ?? 'Nam'),
                'CCCD' => trim($_POST['cccd'] ?? ''),
                'DiaChi' => trim($_POST['address'] ?? ''),
                'Email' => trim($_POST['email'] ?? ''),
                'Sdt' => trim($_POST['phone'] ?? '')
            ];

            $hsData = [
                'LopHoc' => trim($_POST['class_name'] ?? '9A1'),
                'DiemUuTien' => floatval($_POST['priority_score'] ?? 0.0),
                'DiemTrungBinhLop9' => floatval($_POST['gpa9'] ?? 8.0)
            ];

            if (ThiSinh::update($id, $tsData, $hsData)) {
                NhatKy::log('CapNhatHoSoThiSinh', $user['MaTaiKhoan'], 'ThiSinh', $id, null, $tsData, 'Cập nhật hồ sơ');
                $this->setFlash('success', 'Cập nhật hồ sơ thí sinh thành công.');
            } else {
                $this->setFlash('danger', 'Lỗi cập nhật hồ sơ.');
            }
        }
        $this->redirect('thcs', 'index');
    }

    public function deleteCandidate() {
        $user = $this->requireAuth(['THCS', 'Admin']);
        $id = $_GET['id'] ?? '';
        if ($id) {
            ThiSinh::delete($id);
            NhatKy::log('XoaHoSoThiSinh', $user['MaTaiKhoan'], 'ThiSinh', $id, null, null, 'Xóa thí sinh');
            $this->setFlash('success', 'Đã xóa hồ sơ thí sinh.');
        }
        $this->redirect('thcs', 'index');
    }
}
