<?php
/**
 * CONTROLLER: PHÂN HỆ SỞ GIÁO DỤC VÀ ĐÀO TẠO (SoGddtController)
 */
require_once('models/don_vi.php');
require_once('models/coi_thi.php');
require_once('models/bai_thi.php');
require_once('models/xet_tuyen.php');
require_once('models/chi_tieu.php');
require_once('models/thi_sinh.php');
require_once('models/nhat_ky.php');

class SoGddtController extends BaseController {
    public function __construct() {
        $this->folder = 'sogddt';
    }

    public function index() {
        $user = $this->requireAuth(['SoGDDT', 'Admin']);
        $sites = CoiThi::getAllSites();
        $councils = CoiThi::getAllCouncils();
        $candidates = ThiSinh::all();
        $results = XetTuyen::getAllResults();

        $this->render('index', [
            'title' => 'Sở GD&ĐT - Tổng Quan Quản Lý Tuyển Sinh 10',
            'siteCount' => count($sites),
            'councilCount' => count($councils),
            'candidateCount' => count($candidates),
            'admittedCount' => count(array_filter($results, fn($r) => str_starts_with($r['KetQua'], 'TrungTuyen')))
        ]);
    }

    public function councils() {
        $this->requireAuth(['SoGDDT', 'Admin']);
        $sites = CoiThi::getAllSites();
        $councils = CoiThi::getAllCouncils();
        $rooms = CoiThi::getAllRooms();
        $oldCouncil = $_SESSION['old_council'] ?? [];
        unset($_SESSION['old_council']);
        $_SESSION['council_csrf'] = $_SESSION['council_csrf'] ?? bin2hex(random_bytes(32));

        $this->render('councils', [
            'title' => 'Thành Lập Điểm Thi & Hội Đồng Thi',
            'sites' => $sites,
            'councils' => $councils,
            'rooms' => $rooms,
            'oldCouncil' => $oldCouncil,
            'councilToken' => $_SESSION['council_csrf'],
            'councilError' => !empty($oldCouncil) ? ($_SESSION['flash']['message'] ?? '') : ''
        ]);
    }

    public function createCouncil() {
        $user = $this->requireAuth(['SoGDDT', 'Admin']);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('sogddt', 'councils');
        }
        if (!is_string($_POST['csrf_token'] ?? null) || !isset($_SESSION['council_csrf'])
            || !hash_equals($_SESSION['council_csrf'], $_POST['csrf_token'])) {
            $this->setFlash('danger', 'Phiên biểu mẫu không hợp lệ. Vui lòng thử lại.');
            $this->redirect('sogddt', 'councils');
        }
        $fields = ['council_id' => 'MaHoiDong', 'council_name' => 'TenHoiDong', 'council_type' => 'LoaiHoiDong',
            'decision' => 'SoQuyetDinh', 'start_time' => 'ThoiGianBatDau', 'end_time' => 'ThoiGianKetThuc', 'site_id' => 'MaDiemThi'];
        $data = [];
        foreach ($fields as $input => $column) $data[$column] = is_string($_POST[$input] ?? null) ? trim($_POST[$input]) : '';
        $result = CoiThi::createCouncil($data);
        if ($result['success']) {
            unset($_SESSION['old_council']);
            NhatKy::log('ThanhLapHoiDongThi', $user['MaTaiKhoan'], 'HoiDongThi', $data['MaHoiDong'], null, $data, 'Thành lập hội đồng thi');
        } else {
            $_SESSION['old_council'] = $data;
        }
        $this->setFlash($result['success'] ? 'success' : 'danger', $result['message']);
        $this->redirect('sogddt', 'councils');
    }

    public function phach() {
        $this->requireAuth(['SoGDDT', 'Admin']);
        $bags = BaiThi::getAllBags();
        $exams = BaiThi::getAllExamsWithPhach();

        $this->render('phach', [
            'title' => 'Quản Lý Phách Bài Thi & Thùng Bài Thi',
            'bags' => $bags,
            'exams' => $exams
        ]);
    }

    public function admission() {
        $this->requireAuth(['SoGDDT', 'Admin']);
        $results = XetTuyen::getAllResults();
        $cutoffs = ChiTieu::getAllDiemChuan();

        $this->render('admission', [
            'title' => 'Xét Tuyển Tự Động & Điểm Chuẩn Tuyển Sinh',
            'results' => $results,
            'cutoffs' => $cutoffs
        ]);
    }

    public function runAdmission() {
        $user = $this->requireAuth(['SoGDDT', 'Admin']);
        $res = XetTuyen::runAutomatedAdmission();
        if ($res['success']) {
            NhatKy::log('ChayXetTuyenTuDong', $user['MaTaiKhoan'], 'XetTuyen', 'DOT-01', null, 'Tong thi sinh trung tuyen: ' . $res['totalAdmitted'], 'Thuật toán xét tuyển 3 TH');
            $this->setFlash('success', 'Thuật toán xét tuyển đã chạy thành công! Tổng số thí sinh trúng tuyển: ' . $res['totalAdmitted']);
        } else {
            $this->setFlash('danger', $res['message']);
        }
        $this->redirect('sogddt', 'admission');
    }

    public function publish() {
        $user = $this->requireAuth(['SoGDDT', 'Admin']);
        if (XetTuyen::publishResults()) {
            NhatKy::log('CongBoKetQua', $user['MaTaiKhoan'], 'KetQuaXetTuyen', 'ALL', 'ChuaCongBo', 'DaCongBo', 'Công bố kết quả toàn tỉnh');
            $this->setFlash('success', 'Đã công bố điểm chuẩn và danh sách trúng tuyển đến tất cả thí sinh!');
        } else {
            $this->setFlash('danger', 'Lỗi công bố kết quả.');
        }
        $this->redirect('sogddt', 'admission');
    }

    public function statistics() {
        $this->requireAuth(['SoGDDT', 'Admin']);
        $results = XetTuyen::getAllResults();
        $schools = DonVi::getByLoai('THPT');
        $cutoffs = ChiTieu::getAllDiemChuan();

        $this->render('statistics', [
            'title' => 'Báo Cáo Thống Kê & Phân Tích Điểm Tuyển Sinh',
            'results' => $results,
            'schools' => $schools,
            'cutoffs' => $cutoffs
        ]);
    }
}
