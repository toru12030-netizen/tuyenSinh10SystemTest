<?php
// Run only against a disposable database; never import over the application database.
chdir(dirname(__DIR__));
error_reporting(E_ALL);
set_error_handler(function ($level, $message, $file, $line) { throw new ErrorException($message, 0, $level, $file, $line); });
require 'connection.php';
$dsn = getenv('DB_DSN') ?: '';
if (!preg_match('/dbname=(tuyensinh10_test_[a-z0-9_]+)(?:;|$)/', $dsn, $match)) {
    fwrite(STDERR, "Set DB_DSN to a disposable tuyensinh10_test_* database.\n"); exit(1);
}
$server = new PDO(preg_replace('/dbname=[^;]+;?/', '', $dsn), getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '');
$server->exec('CREATE DATABASE IF NOT EXISTS `'.$match[1].'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$db = DB::getInstance();
if (!$db) throw new RuntimeException('Database connection failed');
if (($argv[1] ?? '') === 'page') {
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    $_SESSION = [];
    if ($argv[4] !== '-') {
        $q = $db->prepare('SELECT * FROM TaiKhoan WHERE TenDangNhap = ?'); $q->execute([$argv[4]]);
        $_SESSION['user'] = $q->fetch();
    }
    $controller = $argv[2]; $action = $argv[3];
    ob_start(); require 'routes.php'; $html = ob_get_clean();
    if (strlen($html) < 500) throw new RuntimeException('Empty page');
    exit;
}
$sql = str_replace('`tuyensinh10`', '`'.$match[1].'`', file_get_contents('database/tuyensinh10_xampp.sql'));
$db->exec($sql);
foreach (glob('models/*.php') as $file) require_once $file;
$n = 0;
function check($condition, $label) { global $n; if (!$condition) throw new RuntimeException("FAIL: $label"); $n++; echo "PASS: $label\n"; }
$pages = [
 'admin' => ['admin_system', ['index','users','schools','quotas','logs']],
 'sogddt' => ['sogddt_hcm', ['index','councils','phach','admission','statistics']],
 'thcs' => ['thcs_nguyendu', ['index']],
 'thpt' => ['thpt_lehongphong', ['index','results','supplementary']],
 'coithi' => ['thuky_coithi', ['index']],
 'chamthi' => ['thuky_chamthi', ['index','scores']],
 'phuckhao' => ['thuky_phuckhao', ['index']],
 'thisinh' => ['100101', ['index','profile','preferences','scores','admission','appeal']],
 'auth' => ['-', ['login']], 'pages' => ['-', ['error']]
];
// Resolve role accounts from the fixture instead of depending on display names.
$roles=['admin'=>'Admin','sogddt'=>'SoGDDT','thcs'=>'THCS','thpt'=>'THPT','coithi'=>'ThuKyCoiThi','chamthi'=>'ThuKyChamThi','phuckhao'=>'ThuKyPhucKhao','thisinh'=>'ThiSinh'];
foreach ($pages as $controller => [$username, $actions]) {
    if (isset($roles[$controller])) { $q=$db->prepare('SELECT TenDangNhap FROM TaiKhoan WHERE VaiTro = ? LIMIT 1'); $q->execute([$roles[$controller]]); $username=$q->fetchColumn(); }
    foreach ($actions as $action) {
        $cmd = escapeshellarg(PHP_BINARY).' '.escapeshellarg(__FILE__).' page '.escapeshellarg($controller).' '.escapeshellarg($action).' '.escapeshellarg($username).' 2>&1';
        exec($cmd, $output, $code); check($code === 0, "$controller/$action ".implode("\n",$output)); $output=[];
    }
}
check(TaiKhoan::authenticate('admin_system','123') !== null, 'Seed password works');
$db->exec("UPDATE TaiKhoan SET MatKhauBam = ".$db->quote(password_hash('different-password', PASSWORD_BCRYPT))." WHERE TenDangNhap = 'admin_system'");
check(TaiKhoan::authenticate('admin_system','123') === null, 'Default password cannot bypass changed password');
check(TaiKhoan::authenticate('admin_system','different-password') !== null, 'Changed password works');
$exam=$db->query('SELECT * FROM BaiThi LIMIT 1')->fetch(); $id=$exam['MaBaiThi'];
$db->exec("UPDATE MonThi SET TrangThaiKhoaDiem='DangMo'");
check(!BaiThi::updateScore($id,'abc',8), 'Reject nonnumeric score');
check(!BaiThi::updateScore($id,-1,8), 'Reject negative score');
check(!BaiThi::updateScore($id,8,11), 'Reject score above ten');
check(BaiThi::updateScore($id,8,9,0), 'Accept zero arbitration score');
check((float)$db->query('SELECT DiemSo FROM BaiThi WHERE MaBaiThi='.$db->quote($id))->fetchColumn() === 0.0, 'Persist zero arbitration score');
$db->exec("UPDATE MonThi SET TrangThaiKhoaDiem='DaKhoa'");
check(!BaiThi::updateScore($id,8,8), 'Locked subject rejects edits');
check(!BaiThi::updateScore('missing',8,8), 'Missing exam rejects edits');
$db->exec("UPDATE MonThi SET TrangThaiCongBo='ChuaCongBo'");
check(BaiThi::getScoresBySBD($exam['SoBaoDanh']) === [], 'Unpublished scores stay private');
$db->exec("UPDATE MonThi SET TrangThaiCongBo='DaCongBo'");
check(count(BaiThi::getScoresBySBD($exam['SoBaoDanh'])) > 0, 'Published scores visible');
check(!NguyenVong::saveWishes('TS-001', [['order'=>1,'schoolId'=>'THPT-01'],['order'=>2,'schoolId'=>'THPT-01']])['success'], 'Reject duplicate schools');
check(!XetTuyen::confirmEnrollment('TS-001','missing'), 'Reject invalid enrollment result');
check(!XetTuyen::confirmEnrollment('TS-001','missing','invalid'), 'Reject invalid enrollment status');
$res=XetTuyen::runAutomatedAdmission(); check($res['success'], 'Run admission: '.($res['message'] ?? 'OK'));
check((int)$db->query("SELECT COUNT(*) FROM KetQuaXetTuyen WHERE TrangThaiCongBo='DaCongBo'")->fetchColumn() === 0, 'Admission requires explicit publication');
check(XetTuyen::publishResults(), 'Publish admission');
check(XetTuyen::runAutomatedAdmission()['success'], 'Admission can run again');
$legacy = '$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e';
$q=$db->prepare("UPDATE TaiKhoan SET MatKhauBam=? WHERE TenDangNhap='admin_system'"); $q->execute([$legacy]);
check(TaiKhoan::authenticate('admin_system','wrong')===null, 'Legacy seed rejects wrong password');
$legacyUser=TaiKhoan::authenticate('admin_system','123');
check($legacyUser && password_verify('123',$legacyUser['MatKhauBam']), 'Legacy seed upgrades to valid bcrypt');
$q->execute(['plaintext']);
check(TaiKhoan::authenticate('admin_system','plaintext')===null, 'Reject plaintext password storage');
require_once 'controllers/base_controller.php';
require_once 'controllers/thisinh_controller.php';
class TestRedirect extends RuntimeException {}
class AuthProbe extends BaseController { function redirect($controller,$action='index',$params=[]) { throw new TestRedirect(); } }
$probe=new AuthProbe();
$_SESSION=[];
try { $probe->requireAuth(['Admin']); check(false, 'Anonymous guard'); } catch (TestRedirect $e) { check(true,'Anonymous guard'); }
$_SESSION=['user'=>['VaiTro'=>'ThiSinh','MaTaiKhoan'=>'TK-STUDENT01']];
try { $probe->requireAuth(['Admin']); check(false, 'Role guard'); } catch (TestRedirect $e) { check(true,'Role guard'); }
check($probe->requireAuth(['ThiSinh'])['VaiTro']==='ThiSinh', 'Allowed role guard');
$_SESSION=['user'=>['VaiTro'=>'ThiSinh','MaTaiKhoan'=>'UNLINKED']];
$studentMethod=new ReflectionMethod(ThiSinhController::class,'getStudent');
check($studentMethod->invoke(new ThiSinhController())===null, 'Unlinked account cannot access another student');
$ts=['MaThiSinh'=>'TS-TEST','HoTen'=>'Nguyễn Văn An','NgaySinh'=>'2011-01-01','GioiTinh'=>'Nam','CCCD'=>'079999999999'];
$hs=['MaHoSo'=>'HS-TEST','MaTruongTHCS'=>'THCS-01','LopHoc'=>'9A1','SoBaoDanh'=>'999999','DangKyDuThi'=>true,'DiemUuTien'=>0,'DiemTrungBinhLop9'=>8];
check(ThiSinh::create($ts,$hs), 'Create candidate with linked account and dossier');
check(TaiKhoan::authenticate('999999','123')!==null, 'New candidate can log in');
$ts['HoTen']='Nguyễn Văn Bình';
check(ThiSinh::update('TS-TEST',$ts,$hs), 'Update candidate');
check(ThiSinh::findByUserId('TK-TS-TS-TEST')['HoTen']==='Nguyễn Văn Bình', 'Read updated candidate');
check(ThiSinh::delete('TS-TEST'), 'Delete candidate');
check(TaiKhoan::delete('TK-TS-TS-TEST'), 'Clean candidate account');
check(DonVi::create(['MaDonVi'=>'THPT-TEST','TenDonVi'=>'Trường thử nghiệm','LoaiDonVi'=>'THPT','TongChiTieu'=>5]), 'Create school');
check(ChiTieu::create(['MaChiTieu'=>'CT-TEST','MaTruong'=>'THPT-TEST','NamHoc'=>2026,'TongChiTieu'=>5,'SoLuong'=>5]), 'Create quota');
check(DonVi::delete('THPT-TEST'), 'Delete school with dependent quota');
// Exercise writes against the imported schema, including expected failures.
check(!TaiKhoan::create(['MaTaiKhoan'=>'DUP','TenDangNhap'=>'admin_system','MatKhau'=>'123','VaiTro'=>'Admin']), 'Duplicate username returns failure');
check(!ThiSinh::create(['HoTen'=>'Bad'], []), 'Reject incomplete candidate');
check(!NguyenVong::saveWishes('TS-001', [])['success'], 'Reject missing NV1');
check(!NguyenVong::saveWishes('TS-001', [['order'=>2,'schoolId'=>'THPT-01']])['success'], 'Reject gap in preference ranks');
check(!PhucKhao::updateResult('missing', 8, '', 'CB-01'), 'Reject missing appeal');
check(!PhucKhao::updateResult('missing', 'invalid', '', 'CB-01'), 'Reject nonnumeric appeal score');
$assignment=$db->query('SELECT * FROM PhanCongCoiThi LIMIT 1')->fetch();
check(CoiThi::checkConflict($assignment['MaCanBo'], $assignment['MaLichThi']), 'Detect proctor conflict');
check(PhucKhao::create(['MaPhucKhao'=>'PK-TEST','MaThiSinh'=>'TS-002','MaMonThi'=>'VAN','DiemTruocPhucKhao'=>-100]), 'Create appeal from official score');
$appeal=$db->query("SELECT * FROM PhucKhao WHERE MaPhucKhao='PK-TEST'")->fetch();
check((float)$appeal['DiemTruocPhucKhao'] >= 0, 'Ignore client supplied appeal score');
check(PhucKhao::updateResult($appeal['MaPhucKhao'], 9.25, 'Regression', 'CB-01'), 'Update appeal');
$q=$db->prepare('SELECT bt.DiemSo FROM BaiThi bt JOIN BiBaiThi b ON bt.MaBi=b.MaBi JOIN HoSoThiSinh hs ON bt.SoBaoDanh=hs.SoBaoDanh WHERE hs.MaThiSinh=? AND b.MaMonThi=?');
$q->execute([$appeal['MaThiSinh'], $appeal['MaMonThi']]);
check((float)$q->fetchColumn()===9.25, 'Appeal updates official exam score');
check(!PhucKhao::create(['MaPhucKhao'=>'PK-DUP','MaThiSinh'=>$appeal['MaThiSinh'],'MaMonThi'=>$appeal['MaMonThi']]), 'Reject duplicate appeal');
// Controlled quotas and wishes expose ordering, rounding and carry-over errors.
$db->exec("DELETE FROM KetQuaXetTuyen; DELETE FROM NguyenVong; UPDATE ChiTieuTuyenSinh SET SoLuong=0; UPDATE MonThi SET TrangThaiKhoaDiem='DangMo'; UPDATE BaiThi SET DiemSo=8, TrangThaiNhapDiem='KhopDiem'");
$year=(int)date('Y');
$db->exec("DELETE FROM ChiTieuTuyenSinh");
foreach (['THPT-01'=>1,'THPT-02'=>1,'THPT-03'=>2] as $school=>$quota) {
    $q=$db->prepare("INSERT INTO ChiTieuTuyenSinh (MaChiTieu,MaTruong,NamHoc,TongChiTieu,LoaiDien,SoLuong) VALUES (?,?,?,?,'Thuong',?)");
    $q->execute(['CT-'.$school,$school,$year,$quota,$quota]);
}
foreach ([['TS-001','THPT-02',1],['TS-001','THPT-01',2],['TS-002','THPT-01',1],['TS-003','THPT-03',3]] as $i=>$wish) {
    $q=$db->prepare("INSERT INTO NguyenVong (MaNguyenVong,MaThiSinh,MaTruong,ThuTuNguyenVong,LoaiDien,TrangThai) VALUES (?,?,?,?,'Thuong','HopLe')");
    $q->execute(array_merge(['NV-TEST-'.$i],$wish));
}
check(XetTuyen::runAutomatedAdmission()['success'], 'Admission with small quotas');
$q=$db->query("SELECT MaTruong FROM KetQuaXetTuyen WHERE MaThiSinh='TS-001'");
check($q->fetchColumn()==='THPT-02', 'NV1 wins over earlier school NV2');
check((int)$db->query("SELECT COUNT(*) FROM KetQuaXetTuyen WHERE MaTruong='THPT-01' AND KetQua LIKE 'TrungTuyen%'")->fetchColumn()<=1, 'Never exceed quota one');
check($db->query("SELECT KetQua FROM KetQuaXetTuyen WHERE MaThiSinh='TS-003'")->fetchColumn()==='TrungTuyenNV3', 'Carry unused NV2 capacity to NV3');
check(count(XetTuyen::getAllResults(['KetQua'=>'TrungTuyen']))===3, 'Admitted filter excludes failed candidates');
check(!XetTuyen::admitSupplementary('TS-001','THPT-03'), 'Supplementary cannot move an admitted candidate');
$db->exec("UPDATE BaiThi SET DiemSo=NULL WHERE SoBaoDanh='100103'");
check(XetTuyen::runAutomatedAdmission()['success'], 'Admission tolerates incomplete scores');
check((int)$db->query("SELECT COUNT(*) FROM KetQuaXetTuyen WHERE MaThiSinh='TS-003'")->fetchColumn()===0, 'Incomplete candidate is not admitted with zero-filled marks');
XetTuyen::publishResults();
$result=$db->query("SELECT * FROM KetQuaXetTuyen WHERE MaThiSinh='TS-001'")->fetch();
check(XetTuyen::confirmEnrollment('TS-001',$result['MaKetQuaXetTuyen']), 'Confirm admitted enrollment');
check(XetTuyen::confirmEnrollment('TS-001',$result['MaKetQuaXetTuyen'],'KhongNhapHoc'), 'Update existing enrollment confirmation');
check(!XetTuyen::confirmEnrollment('TS-002',$result['MaKetQuaXetTuyen']), 'Reject another candidate result');
check(!NguyenVong::saveWishes('TS-001',[['order'=>1,'schoolId'=>'THPT-01']])['success'], 'Published results freeze preferences');
$db->exec("UPDATE KetQuaXetTuyen SET KetQua='KhongTrungTuyen' WHERE MaThiSinh='TS-002'");
check(XetTuyen::admitSupplementary('TS-002','THPT-03'), 'Admit eligible supplementary candidate into vacant school');
check($db->query("SELECT TrangThaiCongBo FROM KetQuaXetTuyen WHERE MaThiSinh='TS-002'")->fetchColumn()==='ChuaCongBo', 'Supplementary result requires publication');
$db->exec("UPDATE ChiTieuTuyenSinh SET SoLuong=0");
check(XetTuyen::runAutomatedAdmission()['success'], 'Admission with zero quotas');
check((int)$db->query("SELECT COUNT(*) FROM KetQuaXetTuyen WHERE KetQua LIKE 'TrungTuyen%'")->fetchColumn()===0, 'Zero quota never defaults to 700');
echo "Completed $n checks.\n";
