<?php
/**
 * CONTROLLER CƠ SỞ (BASE CONTROLLER)
 * Theo chuẩn mô hình MVC Viblo (render view file qua layouts/application.php)
 */
class BaseController {
    protected $folder;

    function render($file, $data = array()) {
        $view_file = 'views/' . $this->folder . '/' . $file . '.php';
        if (is_file($view_file)) {
            extract($data);
            ob_start();
            require_once($view_file);
            $content = ob_get_clean();
            require_once('views/layouts/application.php');
        } else {
            header('Location: index.php?controller=pages&action=error');
            exit;
        }
    }

    function redirect($controller, $action = 'index', $params = []) {
        $url = "index.php?controller={$controller}&action={$action}";
        foreach ($params as $k => $v) {
            $url .= "&{$k}=" . urlencode($v);
        }
        header("Location: {$url}");
        exit;
    }

    function json($data, $statusCode = 200) {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    function requireAuth($allowedRoles = []) {
        if (!isset($_SESSION['user'])) {
            $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Vui lòng đăng nhập để tiếp tục.'];
            $this->redirect('auth', 'login');
        }
        $user = $_SESSION['user'];
        if (!empty($allowedRoles) && !in_array($user['VaiTro'], $allowedRoles)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Bạn không có quyền truy cập vào phân hệ này.'];
            $this->redirect('auth', 'login');
        }
        return $user;
    }

    function setFlash($type, $message) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
}
