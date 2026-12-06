<?php
/**
 * CONTROLLER: HỘI ĐỒNG COI THI (CoiThiController)
 */
require_once('models/coi_thi.php');
require_once('models/can_bo.php');

class CoiThiController extends BaseController {
    public function __construct() {
        $this->folder = 'coithi';
    }

    public function index() {
        $user = $this->requireAuth(['ThuKyCoiThi', 'HoiDongThi', 'Admin', 'SoGDDT']);
        $assignments = CoiThi::getAllAssignments();
        $officers = CanBo::all();
        $rooms = CoiThi::getAllRooms();
        $schedules = CoiThi::getAllSchedules();

        $this->render('index', [
            'title' => 'Phân Công Cán Bộ Coi Thi & Cảnh Báo Trùng Lịch',
            'assignments' => $assignments,
            'officers' => $officers,
            'rooms' => $rooms,
            'schedules' => $schedules
        ]);
    }

    public function assign() {
        $this->requireAuth(['ThuKyCoiThi', 'HoiDongThi', 'Admin']);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'MaPhanCong' => 'PC-' . strtoupper(substr(uniqid(), -6)),
                'MaCanBo' => trim($_POST['officer_id'] ?? ''),
                'MaPhongThi' => trim($_POST['room_id'] ?? ''),
                'MaLichThi' => trim($_POST['schedule_id'] ?? ''),
                'VaiTroCoiThi' => trim($_POST['role'] ?? 'GiamThi_1')
            ];

            $res = CoiThi::assignProctor($data);
            if ($res['success']) {
                $this->setFlash('success', $res['message']);
            } else {
                $this->setFlash('danger', $res['message']);
            }
        }
        $this->redirect('coithi', 'index');
    }

    public function deleteAssign() {
        $this->requireAuth(['ThuKyCoiThi', 'HoiDongThi', 'Admin']);
        $id = $_GET['id'] ?? '';
        if ($id) {
            CoiThi::deleteAssignment($id);
            $this->setFlash('success', 'Đã hủy phân công coi thi.');
        }
        $this->redirect('coithi', 'index');
    }
}
