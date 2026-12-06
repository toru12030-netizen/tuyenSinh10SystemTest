<?php
/**
 * CONTROLLER: PHÂN HỆ QUẢN TRỊ VIÊN (AdminController)
 */
require_once('models/tai_khoan.php');
require_once('models/don_vi.php');
require_once('models/chi_tieu.php');
require_once('models/can_bo.php');
require_once('models/thi_sinh.php');
require_once('models/nhat_ky.php');

class AdminController extends BaseController {
    public function __construct() {
        $this->folder = 'admin';
    }

    public function index() {
        $user = $this->requireAuth(['Admin']);
        $users = TaiKhoan::all();
        $schools = DonVi::all();
        $candidates = ThiSinh::all();
        $logs = NhatKy::all();

        $this->render('index', [
            'title' => 'Quản Trị Hệ Thống - Tổng Quan',
            'userCount' => count($users),
            'schoolCount' => count($schools),
            'candidateCount' => count($candidates),
            'recentLogs' => array_slice($logs, 0, 5)
        ]);
    }

    public function users() {
        $this->requireAuth(['Admin']);
        $users = TaiKhoan::all();
        $oldUser = $_SESSION['old_user'] ?? [];
        unset($_SESSION['old_user']);
        $this->render('users', [
            'title' => 'Quản Lý Tài Khoản Người Dùng',
            'users' => $users,
            'oldUser' => $oldUser,
            'userError' => !empty($oldUser) ? ($_SESSION['flash']['message'] ?? '') : ''
        ]);
    }

    public function createUser() {
        $this->requireAuth(['Admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'MaTaiKhoan' => 'TK-' . strtoupper(substr(uniqid(), -6)),
                'TenDangNhap' => trim($_POST['username'] ?? ''),
                'MatKhau' => $_POST['password'] ?? '',
                'VaiTro' => trim($_POST['role'] ?? 'THCS'),
                'Email' => trim($_POST['email'] ?? ''),
                'Sdt' => trim($_POST['phone'] ?? ''),
                'TrangThai' => 'KichHoat'
            ];

            if (TaiKhoan::create($data)) {
                unset($_SESSION['old_user']);
                $this->setFlash('success', 'Thêm tài khoản mới thành công.');
            } else {
                $_SESSION['old_user'] = array_intersect_key($data, array_flip(['TenDangNhap', 'VaiTro', 'Email', 'Sdt']));
                $this->setFlash('danger', TaiKhoan::getLastError());
            }
        }
        $this->redirect('admin', 'users');
    }

    public function deleteUser() {
        $this->requireAuth(['Admin']);
        $id = $_GET['id'] ?? '';
        if ($id) {
            TaiKhoan::delete($id);
            $this->setFlash('success', 'Đã xóa tài khoản.');
        }
        $this->redirect('admin', 'users');
    }

    public function schools() {
        $this->requireAuth(['Admin']);
        $schools = DonVi::all();
        $this->render('schools', [
            'title' => 'Quản Lý Trường Học & Đơn Vị',
            'schools' => $schools
        ]);
    }

    public function createSchool() {
        $this->requireAuth(['Admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'MaDonVi' => trim($_POST['school_id'] ?? ''),
                'TenDonVi' => trim($_POST['school_name'] ?? ''),
                'LoaiDonVi' => trim($_POST['school_type'] ?? 'THPT'),
                'DiaChi' => trim($_POST['address'] ?? ''),
                'KhuVuc' => trim($_POST['region'] ?? 'KhuVuc_1'),
                'SDT' => trim($_POST['phone'] ?? ''),
                'Email' => trim($_POST['email'] ?? ''),
                'TongChiTieu' => intval($_POST['quota'] ?? 0)
            ];

            if (DonVi::create($data)) {
                $this->setFlash('success', 'Thêm trường học thành công.');
            } else {
                $this->setFlash('danger', 'Mã trường đã tồn tại hoặc lỗi tạo trường.');
            }
        }
        $this->redirect('admin', 'schools');
    }

    public function deleteSchool() {
        $this->requireAuth(['Admin']);
        $id = $_GET['id'] ?? '';
        if ($id) {
            DonVi::delete($id);
            $this->setFlash('success', 'Đã xóa trường học.');
        }
        $this->redirect('admin', 'schools');
    }

    public function quotas() {
        $this->requireAuth(['Admin']);
        $quotas = ChiTieu::all();
        $thptSchools = DonVi::getByLoai('THPT');
        $this->render('quotas', [
            'title' => 'Quản Lý Chỉ Tiêu Tuyển Sinh',
            'quotas' => $quotas,
            'thptSchools' => $thptSchools
        ]);
    }

    public function createQuota() {
        $this->requireAuth(['Admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'MaChiTieu' => 'CT-' . strtoupper(substr(uniqid(), -5)),
                'MaTruong' => trim($_POST['school_id'] ?? ''),
                'NamHoc' => intval($_POST['year'] ?? 2026),
                'TongChiTieu' => intval($_POST['total_quota'] ?? 0),
                'LoaiDien' => trim($_POST['quota_type'] ?? 'Thuong'),
                'SoLuong' => intval($_POST['quantity'] ?? 0)
            ];

            if (ChiTieu::create($data)) {
                $this->setFlash('success', 'Thêm chỉ tiêu tuyển sinh thành công.');
            } else {
                $this->setFlash('danger', 'Lỗi lưu chỉ tiêu.');
            }
        }
        $this->redirect('admin', 'quotas');
    }

    public function logs() {
        $this->requireAuth(['Admin']);
        $logs = NhatKy::all();
        $this->render('logs', [
            'title' => 'Nhật Ký Hệ Thống (Audit Logs)',
            'logs' => $logs
        ]);
    }
}
