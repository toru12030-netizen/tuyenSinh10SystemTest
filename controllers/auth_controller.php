<?php
/**
 * CONTROLLER: XÁC THỰC & ĐĂNG NHẬP (AuthController)
 */
require_once('models/tai_khoan.php');
require_once('models/nhat_ky.php');

class AuthController extends BaseController {
    public function __construct() {
        $this->folder = 'auth';
    }

    public function login() {
        if (isset($_SESSION['user'])) {
            $role = $_SESSION['user']['VaiTro'];
            $target = match ($role) {
                'Admin' => 'admin',
                'SoGDDT' => 'sogddt',
                'THCS' => 'thcs',
                'THPT' => 'thpt',
                'ThuKyCoiThi', 'HoiDongThi' => 'coithi',
                'ThuKyChamThi', 'HoiDongCham' => 'chamthi',
                'ThuKyPhucKhao', 'HoiDongPhucKhao' => 'phuckhao',
                'ThiSinh' => 'thisinh',
                default => 'auth'
            };
            $this->redirect($target, 'index');
        }

        $this->render('login', ['title' => 'Đăng Nhập - Hệ Thống Tuyển Sinh Lớp 10']);
    }

    public function processLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('auth', 'login');
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $this->setFlash('danger', 'Vui lòng nhập tên đăng nhập và mật khẩu.');
            $this->redirect('auth', 'login');
        }

        $user = TaiKhoan::authenticate($username, $password);
        if (!$user) {
            $this->setFlash('danger', 'Tên đăng nhập hoặc mật khẩu không chính xác.');
            $this->redirect('auth', 'login');
        }

        session_regenerate_id(true);
        unset($user['MatKhauBam']);
        $_SESSION['user'] = $user;
        NhatKy::log('DangNhap', $user['MaTaiKhoan'], 'TaiKhoan', $user['MaTaiKhoan'], null, 'Dang nhap thanh cong', 'Nguoi dung dang nhap');

        $this->setFlash('success', 'Đăng nhập thành công! Chào mừng ' . $user['TenDangNhap']);
        
        $role = $user['VaiTro'];
        $target = match ($role) {
            'Admin' => 'admin',
            'SoGDDT' => 'sogddt',
            'THCS' => 'thcs',
            'THPT' => 'thpt',
            'ThuKyCoiThi', 'HoiDongThi' => 'coithi',
            'ThuKyChamThi', 'HoiDongCham' => 'chamthi',
            'ThuKyPhucKhao', 'HoiDongPhucKhao' => 'phuckhao',
            'ThiSinh' => 'thisinh',
            default => 'auth'
        };
        $this->redirect($target, 'index');
    }

    public function quickLogin() {
        $username = $_GET['user'] ?? '';
        if (empty($username)) {
            $this->redirect('auth', 'login');
        }

        // Tự động đăng nhập với mật khẩu mặc định 123
        $user = TaiKhoan::authenticate($username, '123');
        if ($user) {
            session_regenerate_id(true);
            unset($user['MatKhauBam']);
            $_SESSION['user'] = $user;
            $this->setFlash('success', 'Đã chuyển nhanh sang vai trò: ' . $user['VaiTro']);
            $role = $user['VaiTro'];
            $target = match ($role) {
                'Admin' => 'admin',
                'SoGDDT' => 'sogddt',
                'THCS' => 'thcs',
                'THPT' => 'thpt',
                'ThuKyCoiThi', 'HoiDongThi' => 'coithi',
                'ThuKyChamThi', 'HoiDongCham' => 'chamthi',
                'ThuKyPhucKhao', 'HoiDongPhucKhao' => 'phuckhao',
                'ThiSinh' => 'thisinh',
                default => 'auth'
            };
            $this->redirect($target, 'index');
        }

        $this->setFlash('danger', 'Không tìm thấy tài khoản mẫu: ' . $username);
        $this->redirect('auth', 'login');
    }

    public function logout() {
        if (isset($_SESSION['user'])) {
            NhatKy::log('DangXuat', $_SESSION['user']['MaTaiKhoan'], 'TaiKhoan', $_SESSION['user']['MaTaiKhoan'], null, null, 'Nguoi dung dang xuat');
            unset($_SESSION['user']);
        }
        session_destroy();
        header("Location: index.php?controller=auth&action=login");
        exit;
    }
}
