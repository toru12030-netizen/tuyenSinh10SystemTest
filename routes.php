<?php
/**
 * ĐỊNH TUYẾN ỨNG DỤNG (ROUTES.PHP - Theo chuẩn Viblo MVC)
 */

$controllers = [
    'pages' => ['home', 'error'],
    'auth' => ['login', 'processLogin', 'logout', 'quickLogin'],
    'admin' => ['index', 'users', 'createUser', 'deleteUser', 'schools', 'createSchool', 'deleteSchool', 'quotas', 'createQuota', 'logs'],
    'sogddt' => ['index', 'councils', 'createCouncil', 'phach', 'admission', 'runAdmission', 'publish', 'statistics'],
    'thcs' => ['index', 'createCandidate', 'editCandidate', 'deleteCandidate'],
    'thpt' => ['index', 'results', 'supplementary', 'runSupplementary'],
    'coithi' => ['index', 'assign', 'deleteAssign'],
    'chamthi' => ['index', 'scores', 'saveScore', 'lockSubject'],
    'phuckhao' => ['index', 'updateAppeal'],
    'thisinh' => ['index', 'profile', 'preferences', 'savePreferences', 'scores', 'admission', 'appeal', 'sendAppeal', 'confirmEnrollment']
];

// Kiểm tra xem controller và action có hợp lệ trong danh sách không
if (!is_string($controller) || !is_string($action) || !array_key_exists($controller, $controllers) || !in_array($action, $controllers[$controller], true)) {
    $controller = 'pages';
    $action = 'error';
}

require_once('controllers/base_controller.php');
require_once('controllers/' . $controller . '_controller.php');

$klass = str_replace('_', '', ucwords($controller, '_')) . 'Controller';
$controllerInstance = new $klass();
$controllerInstance->$action();
