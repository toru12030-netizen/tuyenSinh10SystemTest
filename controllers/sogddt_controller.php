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

        $this->render('councils', [
            'title' => 'Thành Lập Điểm Thi & Hội Đồng Thi',
            'sites' => $sites,
            'councils' => $councils,
            'rooms' => $rooms
        ]);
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
