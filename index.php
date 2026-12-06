<?php
/**
 * ĐIỂM VÀO DUY NHẤT CỦA TOÀN BỘ HỆ THỐNG (SINGLE ENTRY POINT - VIBLO MVC)
 * Hệ thống Tuyển sinh vào lớp 10
 */

require_once('connection.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Xác định controller và action từ URL query parameters (?controller=...&action=...)
if (isset($_GET['controller'])) {
    $controller = $_GET['controller'];
    if (isset($_GET['action'])) {
        $action = $_GET['action'];
    } else {
        $action = 'index';
    }
} else {
    // Mặc định điều hướng theo trạng thái đăng nhập
    if (isset($_SESSION['user'])) {
        $role = $_SESSION['user']['VaiTro'] ?? '';
        $controller = match ($role) {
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
        $action = 'index';
    } else {
        $controller = 'auth';
        $action = 'login';
    }
}

require_once('routes.php');
