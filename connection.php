<?php
/**
 * LỚP KẾT NỐI DATABASE XAMPP (Chuẩn MVC theo Viblo)
 */
class DB {
    private static $instance = NULL;

    public static function getInstance() {
        if (!isset(self::$instance)) {
            try {
                self::$instance = new PDO(
                    getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=tuyensinh10;charset=utf8mb4',
                    getenv('DB_USER') ?: 'root',
                    getenv('DB_PASSWORD') ?: '',
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                    ]
                );
            } catch (PDOException $ex) {
                // Không ngắt ứng dụng ngay để hiển thị hướng dẫn import XAMPP nếu cần
                return null;
            }
        }
        return self::$instance;
    }
}
