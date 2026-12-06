<?php
/**
 * MODEL: TÀI KHOẢN (TaiKhoan)
 * Tương tác CSDL qua DB::getInstance() theo chuẩn Viblo MVC
 */
class TaiKhoan {
    private static $lastError = '';

    public static function getLastError() {
        return self::$lastError;
    }

    public static function usernameExists($username) {
        $db = DB::getInstance();
        if (!$db) return false;
        $stmt = $db->prepare('SELECT 1 FROM TaiKhoan WHERE TenDangNhap = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        return $stmt->fetchColumn() !== false;
    }

    public static function authenticate($username, $password) {
        $db = DB::getInstance();
        if (!$db) return null;

        $stmt = $db->prepare("SELECT * FROM TaiKhoan WHERE TenDangNhap = :u AND TrangThai = 'KichHoat' LIMIT 1");
        $stmt->execute(['u' => $username]);
        $user = $stmt->fetch();

        if (!$user) return null;

        $hash = $user['MatKhauBam'];
        $isValid = password_verify($password, $hash);
        // Chỉ chuyển đổi đúng hash mẫu lỗi của bản SQL cũ, không áp dụng cho hash khác.
        $legacySeedHash = '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e';
        if (!$isValid && $hash === $legacySeedHash && $password === '123') {
            $newHash = password_hash($password, PASSWORD_BCRYPT);
            $upgrade = $db->prepare('UPDATE TaiKhoan SET MatKhauBam = :hash WHERE MaTaiKhoan = :id AND MatKhauBam = :old');
            $upgrade->execute(['hash' => $newHash, 'id' => $user['MaTaiKhoan'], 'old' => $hash]);
            $user['MatKhauBam'] = $newHash;
            $isValid = true;
        }

        return $isValid ? $user : null;
    }

    public static function all() {
        $db = DB::getInstance();
        if (!$db) return [];
        $stmt = $db->query("SELECT MaTaiKhoan, TenDangNhap, VaiTro, QuyenTruyCap, Email, Sdt, TrangThai, NgayCap FROM TaiKhoan ORDER BY NgayCap DESC");
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $db = DB::getInstance();
        if (!$db) return null;
        $stmt = $db->prepare("SELECT * FROM TaiKhoan WHERE MaTaiKhoan = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create($data) {
        self::$lastError = '';
        $db = DB::getInstance();
        if (!$db) { self::$lastError = 'Không thể kết nối cơ sở dữ liệu.'; return false; }
        try {
            if (self::usernameExists($data['TenDangNhap'])) {
                self::$lastError = 'Tên đăng nhập đã tồn tại';
                return false;
            }
            $roles = ['Admin', 'SoGDDT', 'THCS', 'THPT', 'ThuKyCoiThi', 'ThuKyChamThi', 'ThuKyPhucKhao', 'ThiSinh', 'HoiDongThi', 'HoiDongCham', 'HoiDongPhucKhao'];
            if (!is_string($data['TenDangNhap']) || !preg_match('/^[a-zA-Z0-9_]{3,30}$/D', $data['TenDangNhap'])
                || !is_string($data['MatKhau']) || strlen($data['MatKhau']) < 3 || strlen($data['MatKhau']) > 50
                || !in_array($data['VaiTro'], $roles, true)) {
                self::$lastError = 'Thông tin tài khoản không hợp lệ.';
                return false;
            }
            $sql = "INSERT INTO TaiKhoan (MaTaiKhoan, TenDangNhap, MatKhauBam, VaiTro, QuyenTruyCap, Email, Sdt, TrangThai)
                    VALUES (:MaTaiKhoan, :TenDangNhap, :MatKhauBam, :VaiTro, :QuyenTruyCap, :Email, :Sdt, :TrangThai)";
            $stmt = $db->prepare($sql);
            return $stmt->execute([
                'MaTaiKhoan' => $data['MaTaiKhoan'],
                'TenDangNhap' => $data['TenDangNhap'],
                'MatKhauBam' => password_hash($data['MatKhau'], PASSWORD_BCRYPT),
                'VaiTro' => $data['VaiTro'],
                'QuyenTruyCap' => $data['QuyenTruyCap'] ?? 'ALL',
                'Email' => $data['Email'] ?? null,
                'Sdt' => $data['Sdt'] ?? null,
                'TrangThai' => $data['TrangThai'] ?? 'KichHoat'
            ]);
        } catch (PDOException $e) {
            self::$lastError = $e->getCode() === '23000' && self::usernameExists($data['TenDangNhap'])
                ? 'Tên đăng nhập đã tồn tại' : 'Không thể tạo tài khoản. Vui lòng kiểm tra dữ liệu và thử lại.';
            return false;
        }
    }

    public static function delete($id) {
        $db = DB::getInstance();
        if (!$db) return false;
        try {
            $stmt = $db->prepare("DELETE FROM TaiKhoan WHERE MaTaiKhoan = :id");
            return $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') return false;
            throw $e;
        }
    }
}
