#!/usr/bin/env python3
"""Supplemental cases from the seven-error brief; not the missing original 34 cases."""
import argparse, datetime, hashlib, http.cookiejar, json, os, pathlib, re, socket, subprocess, sys, time
import urllib.request, urllib.parse, urllib.error
ROOT = pathlib.Path(__file__).resolve().parents[1]
PHP = os.environ.get('PHP_BIN', '/Applications/XAMPP/xamppfiles/bin/php')
ARTIFACTS = ROOT / 'reports'
CASES = []

def case(uc, feature, title, actor, setup='', data='', expected=''):
    def wrap(fn):
        CASES.append(dict(uc=uc, feature=feature, title=title, actor=actor, setup=setup, data=data, expected=expected, fn=fn))
        return fn
    return wrap

class Client:
    def __init__(self, app):
        self.app = app; self.cookies = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.cookies))
        self.trace=[]
    def request(self, controller='auth', action='login', data=None, **query):
        url=self.app.url+'/index.php?'+urllib.parse.urlencode(dict(controller=controller, action=action, **query))
        encoded=None if data is None else urllib.parse.urlencode(data).encode()
        try:
            response=self.opener.open(urllib.request.Request(url, data=encoded), timeout=15)
        except urllib.error.HTTPError as e: response=e
        body=response.read().decode('utf-8')
        self.trace.append({'method':'POST' if data is not None else 'GET','request_url':url,
            'status':response.status,'final_url':response.url,'body':body})
        self.app.http.append(self.trace[-1])
        assert response.status < 500, f'HTTP {response.status}: {body[:300]}'
        assert not re.search(r'(?:Fatal error|Warning|Deprecated|Parse error):',body), body[:300]
        return body
    def login(self, username, password='123'):
        return self.request('auth','processLogin',dict(username=username,password=password))
    def session_id(self):
        return next((c.value for c in self.cookies if c.name=='PHPSESSID'), None)

class App:
    def __init__(self, root, label):
        self.root=pathlib.Path(root); self.label=label; self.http=[]; self.observations=[]
        self.database='tuyensinh10_test_seven_'+label
        self.env={**os.environ,'DB_DSN':f'mysql:host=127.0.0.1;dbname={self.database};charset=utf8mb4'}
        with socket.socket() as sock:
            sock.bind(('127.0.0.1',0)); self.port=sock.getsockname()[1]
        self.url=f'http://127.0.0.1:{self.port}'
        self.out=ARTIFACTS/label; self.out.mkdir(parents=True,exist_ok=True)
        self.sessions=self.out/'sessions'; self.sessions.mkdir(exist_ok=True)
        self.log=open(self.out/'php-server.log','w')
        self.server=subprocess.Popen([PHP,'-d','display_errors=1','-d','error_reporting=32767','-d',f'session.save_path={self.sessions}', '-S',f'127.0.0.1:{self.port}','-t',str(self.root)],cwd=self.root,env=self.env,stdout=self.log,stderr=self.log)
        for _ in range(100):
            if self.server.poll() is not None: raise RuntimeError('PHP server failed to start')
            try:
                urllib.request.urlopen(self.url, timeout=.3).read(); break
            except OSError: time.sleep(.05)
        else: raise RuntimeError('PHP server not ready')
    def close(self):
        self.server.terminate(); self.server.wait(timeout=10); self.log.close()
        for file in self.sessions.iterdir(): file.unlink()
        self.sessions.rmdir()
    def db(self,op='sql',**args):
        proc=subprocess.run([PHP,str(ROOT/'tests/db_fixture.php')],input=json.dumps({'op':op,**args}),text=True,capture_output=True,env=self.env,cwd=ROOT)
        if proc.returncode: raise RuntimeError(proc.stderr or proc.stdout)
        return json.loads(proc.stdout)
    def rows(self,sql,params=None): return self.db(sql=sql,params=params or [])['rows']
    def scalar(self,sql,params=None): return next(iter(self.rows(sql,params)[0].values()))
    def note(self,message): self.observations.append(str(message))
    def client(self,username=None):
        c=Client(self)
        if username: c.login(username)
        return c
    def score(self,id='BT-TOAN-101'):
        return self.rows('SELECT * FROM BaiThi WHERE MaBaiThi=?',[id])[0]
    def appeal(self,id='PK-HTTP'):
        return self.rows('SELECT * FROM PhucKhao WHERE MaPhucKhao=?',[id])[0]
    def token(self,client):
        html=client.request('sogddt','councils')
        match=re.search(r'name="csrf_token" value="([^"]+)"',html)
        return match[1] if match else ''

SCORE_DATA=dict(exam_id='BT-TOAN-101',score1='8',score2='8',score3='',reason='Kiểm thử HTTP')
COUNCIL_DATA=dict(council_id='HD-HTTP-01',council_name='Hội đồng coi thi kiểm thử',council_type='CoiThi',decision='QD-HTTP-2026',start_time='2026-06-06T07:00',end_time='2026-06-07T17:00',site_id='DT-02')
APPEAL_SETUP="INSERT INTO PhucKhao (MaPhucKhao,MaThiSinh,MaMonThi,TrangThai,DiemTruocPhucKhao) VALUES ('PK-HTTP','TS-001','TOAN','ChoXuLy',9);"

def post_score(client,**overrides): return client.request('chamthi','saveScore',{**SCORE_DATA,**overrides})
def post_appeal(client,**overrides): return client.request('phuckhao','updateAppeal',dict(appeal_id='PK-HTTP',new_score='8.5',officer_id='CB-05',note='Biên bản PK-HTTP',**overrides))
def expect_same(a,b): assert a==b, 'Database đã thay đổi ngoài mong muốn'

@case('UC02','Quản lý tài khoản','Tạo tài khoản hợp lệ','admin_system',data='username=tc_account_01; password=Test@2026; role=THCS; email=tc@example.com; phone=0901234567',expected='Tạo đúng 1 tài khoản, mật khẩu bcrypt, thông báo thành công.')
def account_create(a,c):
    text=c.request('admin','createUser',dict(username='tc_account_01',password='Test@2026',role='THCS',email='tc@example.com',phone='0901234567'))
    rows=a.rows("SELECT * FROM TaiKhoan WHERE TenDangNhap='tc_account_01'")
    assert len(rows)==1 and rows[0]['VaiTro']=='THCS' and 'Thêm tài khoản mới thành công.' in text
    assert a.db('verify',password='Test@2026',hash=rows[0]['MatKhauBam'])['valid']
    a.note('HTTP 200 sau redirect; tạo 1 tc_account_01/THCS; bcrypt xác minh đúng; thông báo thành công.')

@case('UC02-02','Quản lý tài khoản','Từ chối tên đăng nhập trùng, giữ dữ liệu','admin_system',data='username=admin_system; password=New@2026; role=THCS; email=retain@example.com; phone=0907654321',expected='Thông báo “Tên đăng nhập đã tồn tại”; không INSERT, không đổi tài khoản cũ; giữ username/role/email/phone, mở lại form; không lưu mật khẩu trong Session.')
def account_duplicate(a,c):
    before=a.rows('SELECT * FROM TaiKhoan')
    text=c.request('admin','createUser',dict(username='admin_system',password='New@2026',role='THCS',email='retain@example.com',phone='0907654321'))
    expect_same(before,a.rows('SELECT * FROM TaiKhoan'))
    assert 'Tên đăng nhập đã tồn tại' in text
    assert 'value="retain@example.com"' in text and 'value="0907654321"' in text and 'modal-overlay active' in text
    assert re.search(r'<option value="THCS"\s+selected',text)
    sessions=''.join(p.read_text() for p in a.sessions.iterdir())
    assert 'New@2026' not in sessions
    a.note('HTTP 200; số tài khoản không đổi; thông báo chính xác; giữ dữ liệu không nhạy cảm, modal mở; không lưu mật khẩu nhập lại.')

@case('UC02','Quản lý tài khoản','Thí sinh không có quyền tạo tài khoản','100101',data='username=forbidden_account; password=123; role=Admin',expected='Từ chối quyền; không tạo tài khoản; hiển thị thông báo không có quyền.')
def account_denied(a,c):
    before=a.rows('SELECT * FROM TaiKhoan')
    text=c.request('admin','createUser',dict(username='forbidden_account',password='123',role='Admin'))
    expect_same(before,a.rows('SELECT * FROM TaiKhoan')); assert 'Bạn không có quyền truy cập' in text
    a.note('HTTP redirect về phân hệ thí sinh; báo không có quyền; TaiKhoan không đổi.')

@case('UC13-04','Quản lý điểm bài thi','Từ chối điểm ngoài miền và dữ liệu giả mạo','thuky_chamthi',data='BT-TOAN-101; lần lượt score1=-1,11,abc; score2=11; score3=11; thiếu score1',expected='Mỗi request bị từ chối với lỗi tiếng Việt; cả 3 vòng/điểm kết luận/trạng thái/thời gian không đổi; không log thành công.')
def invalid_score(a,c):
    before=a.score(); logs=a.scalar("SELECT COUNT(*) FROM NhatKyHeThong WHERE HanhDong='NhapDieuChinhDiem'")
    for data in [dict(score1='-1'),dict(score1='11'),dict(score1='abc'),dict(score2='11'),dict(score3='11')]:
        text=post_score(c,**data); expect_same(before,a.score()); assert 'Điểm bài thi phải là số từ 0 đến 10.' in text
    data={**SCORE_DATA};del data['score1'];text=c.request('chamthi','saveScore',data);expect_same(before,a.score());assert 'Điểm bài thi phải là số từ 0 đến 10.' in text
    assert a.scalar("SELECT COUNT(*) FROM NhatKyHeThong WHERE HanhDong='NhapDieuChinhDiem'")==logs
    a.note('6 POST trực tiếp đều bị từ chối; điểm 9.00 và toàn bộ bản ghi BT-TOAN-101 giữ nguyên; không có log thành công.')

@case('UC13','Quản lý điểm bài thi','Nhận điểm biên và thập phân','thuky_chamthi',data='BT-TOAN-101; score1=score2 lần lượt 0,5.5,10; score3 rỗng',expected='Lưu đúng 0,5.50,10.00; trạng thái KhopDiem; thông báo thành công.')
def valid_score(a,c):
    for score in ['0','5.5','10']:
        text=post_score(c,score1=score,score2=score)
        row=a.score();assert float(row['DiemSo'])==float(score) and row['TrangThaiNhapDiem']=='KhopDiem' and 'thành công!' in text
    a.note('3 POST thành công; kiểm tra MySQL lần lượt 0.00,5.50,10.00 và KhopDiem.')

@case('UC13-05','Quản lý điểm bài thi','Môn khóa chỉ xem và chống POST trực tiếp','thuky_chamthi',setup="UPDATE MonThi SET TrangThaiKhoaDiem='DaKhoa' WHERE MaMonThi='TOAN';",data='TOAN=DaKhoa; BT-TOAN-101; POST score1=score2=8',expected='Báo “Môn thi đã khóa điểm, không thể cập nhật”; điểm không đổi; dòng bài thi khóa không có nút sửa.')
def locked_score(a,c):
    before=a.score(); text=post_score(c);expect_same(before,a.score())
    assert 'Môn thi đã khóa điểm, không thể cập nhật' in text
    row=re.search(r'<tr>\s*<td><strong[^>]*>PH-T-8801</strong>[\s\S]*?</tr>',text)
    assert row and 'openScoreModal(' not in row[0] and 'Chỉ xem' in row[0]
    a.note('POST bị từ chối, điểm 9.00 không đổi; dòng PH-T-8801 chỉ xem, không có nút sửa.')

@case('UC13','Quản lý điểm bài thi','Giữ quy tắc khớp, lệch điểm và trọng tài 0','thuky_chamthi',data='BT-TOAN-101; (8,8.5,null), (8,9,null), (8,9,0)',expected='Lần lượt 8.25/KhopDiem; 8.50/LechDiem; 0.00/KhopDiem với DiemVong3=0.')
def rounds(a,c):
    for s1,s2,s3,score,status in [('8','8.5','',8.25,'KhopDiem'),('8','9','',8.5,'LechDiem'),('8','9','0',0,'KhopDiem')]:
        post_score(c,score1=s1,score2=s2,score3=s3);row=a.score();assert float(row['DiemSo'])==score and row['TrangThaiNhapDiem']==status
    assert float(a.score()['DiemVong3'])==0
    a.note('3 kết quả MySQL đúng 8.25/KhopDiem,8.50/LechDiem,0.00/KhopDiem; trọng tài 0 được giữ.')

@case('UC13','Quản lý điểm bài thi','Thí sinh không được sửa điểm','100101',data='POST BT-TOAN-101; score1=score2=8',expected='Không có quyền; bài thi và log sửa điểm không đổi.')
def score_denied(a,c):
    before=a.score();text=post_score(c);expect_same(before,a.score());assert 'Bạn không có quyền truy cập' in text
    a.note('Thông báo không có quyền; bản ghi bài thi giữ nguyên.')

@case('UC17-02','Thành lập hội đồng thi','Tạo hội đồng và dùng được trong danh sách liên quan','canbo_sogddt',data='HD-HTTP-01; CoiThi; QD-HTTP-2026; DT-02; 06/06/2026 07:00–07/06/2026 17:00; KY-2026 (bối cảnh)',expected='Tạo 1 HoiDongThi/ThanhLap liên kết DT-02, hiển thị danh sách; ghi nhật ký người TK-SOGDDT; có thể tham chiếu bằng ThanhVienHoiDong hiện có.')
def council_create(a,c):
    token=a.token(c);text=c.request('sogddt','createCouncil',{**COUNCIL_DATA,'csrf_token':token})
    row=a.rows("SELECT * FROM HoiDongThi WHERE MaHoiDong='HD-HTTP-01'")
    assert len(row)==1 and row[0]['TrangThai']=='ThanhLap' and row[0]['MaDiemThi']=='DT-02'
    assert 'Thành lập hội đồng thi thành công.' in text and 'Hội đồng coi thi kiểm thử' in text
    a.db(sql="INSERT INTO ThanhVienHoiDong (MaThanhVien,MaHoiDong,MaCanBo,VaiTroTrongHoiDong) VALUES ('TV-HTTP','HD-HTTP-01','CB-04','ThuKy')")
    assert a.scalar("SELECT COUNT(*) FROM ThanhVienHoiDong WHERE MaHoiDong='HD-HTTP-01'")==1
    assert a.scalar("SELECT COUNT(*) FROM NhatKyHeThong WHERE HanhDong='ThanhLapHoiDongThi' AND MaTaiKhoan='TK-SOGDDT' AND MaDoiTuong='HD-HTTP-01'")==1
    a.note('HTTP 200; tạo HD-HTTP-01/ThanhLap/DT-02; danh sách hiển thị; FK thành viên TV-HTTP hợp lệ; 1 nhật ký TK-SOGDDT.')

@case('UC17','Thành lập hội đồng thi','Từ chối hội đồng trùng mã và trùng quyết định tại điểm thi','canbo_sogddt',setup="INSERT INTO HoiDongThi (MaHoiDong,TenHoiDong,LoaiHoiDong,SoQuyetDinh,ThoiGianBatDau,ThoiGianKetThuc,MaDiemThi) VALUES ('HD-HTTP-01','Hội đồng kiểm thử','CoiThi','QD-HTTP-2026','2026-06-06 07:00','2026-06-07 17:00','DT-02');",data='HD-HTTP-01 trùng PK; HD-HTTP-02 cùng CoiThi/QD-HTTP-2026/DT-02',expected='Cả hai request từ chối; thông báo hội đồng đã tồn tại; không thêm bản ghi.')
def council_duplicate(a,c):
    before=a.rows('SELECT * FROM HoiDongThi');token=a.token(c)
    for id in ['HD-HTTP-01','HD-HTTP-02']:
        text=c.request('sogddt','createCouncil',{**COUNCIL_DATA,'council_id':id,'csrf_token':token});expect_same(before,a.rows('SELECT * FROM HoiDongThi'));assert 'Hội đồng thi đã tồn tại' in text
    a.note('2 POST trùng bị từ chối; tổng số hội đồng và dữ liệu cũ giữ nguyên.')

@case('UC17','Thành lập hội đồng thi','Kiểm tra trường bắt buộc, FK, loại, thời gian và phiên biểu mẫu','canbo_sogddt',data='HD-HTTP-01; tên rỗng; site=DT-MISSING; end<start; start=2026-02-30T07:00; type=Invalid; csrf=bad',expected='Tất cả bị từ chối với lỗi tiếng Việt, không tạo hội đồng; form lỗi giữ dữ liệu.')
def council_invalid(a,c):
    before=a.rows('SELECT * FROM HoiDongThi');token=a.token(c)
    trials=[dict(council_name=''),dict(site_id='DT-MISSING'),dict(end_time='2026-06-01T07:00'),dict(start_time='2026-02-30T07:00'),dict(council_type='Invalid'),dict(csrf_token='bad')]
    for override in trials:
        text=c.request('sogddt','createCouncil',{**COUNCIL_DATA,'csrf_token':token,**override});expect_same(before,a.rows('SELECT * FROM HoiDongThi'))
        assert c.trace[-1]['status']==200 and 'modalAddCouncil' in text, 'Endpoint tạo hội đồng chưa hoạt động'
        assert any(x in text for x in ['không hợp lệ','không tồn tại','Vui lòng nhập','phải sau'])
    a.note('6 POST không hợp lệ bị từ chối; số hội đồng không đổi; thông báo tiếng Việt theo lỗi.')

@case('UC17','Thành lập hội đồng thi','THCS không có quyền thành lập hội đồng','thcs_votruongtoan',data='POST HD-HTTP-01/CoiThi/DT-02; đầy đủ trường',expected='Bị từ chối quyền tại backend; không tạo hội đồng.')
def council_denied(a,c):
    before=a.rows('SELECT * FROM HoiDongThi');text=c.request('sogddt','createCouncil',COUNCIL_DATA);expect_same(before,a.rows('SELECT * FROM HoiDongThi'));assert 'Bạn không có quyền truy cập' in text
    a.note('THCS bị từ chối; không có hội đồng mới.')

@case('Chưa cung cấp mã UC','Phân công coi thi','Phân công hợp lệ vào lịch không trùng','thuky_coithi',data='CB-05; PT-03; LT-ANH; GiamThi_1',expected='Tạo đúng 1 phân công DaPhanCong và hiển thị thành công.')
def proctor_valid(a,c):
    text=c.request('coithi','assign',dict(officer_id='CB-05',room_id='PT-03',schedule_id='LT-ANH',role='GiamThi_1'))
    assert a.scalar("SELECT COUNT(*) FROM PhanCongCoiThi WHERE MaCanBo='CB-05' AND MaPhongThi='PT-03' AND MaLichThi='LT-ANH' AND TrangThai='DaPhanCong'")==1
    assert 'Phân công cán bộ coi thi thành công.' in text;a.note('Tạo 1 phân công CB-05/PT-03/LT-ANH/DaPhanCong; thông báo thành công.')

@case('Chưa cung cấp mã UC','Phân công coi thi','Từ chối cán bộ trùng lịch','thuky_coithi',data='CB-02 đang ở PT-01/LT-VAN; phân công thêm PT-03/LT-VAN',expected='Cảnh báo trùng lịch; không thêm phân công.')
def proctor_conflict(a,c):
    before=a.rows('SELECT * FROM PhanCongCoiThi');text=c.request('coithi','assign',dict(officer_id='CB-02',room_id='PT-03',schedule_id='LT-VAN',role='GiamThi_1'))
    expect_same(before,a.rows('SELECT * FROM PhanCongCoiThi'));assert 'đã được phân công' in text;a.note('Cảnh báo trùng lịch CB-02/LT-VAN; PhanCongCoiThi không đổi.')

@case('UC01','Đăng nhập','Đăng nhập đúng mật khẩu, Session và vai trò','-',data='admin_system/123; trang admin/index',expected='Tạo Session Admin, đổi session ID, truy cập admin thành công, Session không chứa hash mật khẩu.')
def login_valid(a,c):
    c.request();old=c.session_id();text=c.login('admin_system');new=c.session_id()
    assert old and new and old!=new and 'Quản Trị Hệ Thống' in text
    assert 'Quản Trị Hệ Thống' in c.request('admin','index')
    session=(a.sessions/('sess_'+new)).read_text();assert 'Admin' in session and 'MatKhauBam' not in session
    a.note('Session ID được thay mới; Session chứa Admin, không chứa MatKhauBam; admin/index trả HTTP 200.')

@case('UC01','Đăng nhập','Sai mật khẩu hoặc không có tài khoản','-',data='admin_system/sai; missing_account/123',expected='Báo tên đăng nhập hoặc mật khẩu không chính xác; không tạo Session user; trang Admin vẫn bị chặn.')
def login_invalid(a,c):
    for username,password in [('admin_system','sai'),('missing_account','123')]:
        text=c.login(username,password);assert 'Tên đăng nhập hoặc mật khẩu không chính xác.' in text
        text=c.request('admin','index');assert 'Vui lòng đăng nhập để tiếp tục.' in text
        sid=c.session_id();assert 'user|' not in (a.sessions/('sess_'+sid)).read_text()
    a.note('Cả 2 đăng nhập sai bị từ chối; không có Session user; admin/index chuyển về đăng nhập.')

@case('UC01-05','Đăng nhập','Mật khẩu 123 không vượt qua mật khẩu riêng','-',setup="UPDATE TaiKhoan SET MatKhauBam='$2y$10$e2qJltxm4SGzoWjJQxE7XOD85ejuvC3yJBd5pKwXdmSp/KzlBjSjy' WHERE TenDangNhap='admin_system';",data='admin_system có bcrypt mật khẩu password; thử 123, quickLogin, sau đó password',expected='123 và quickLogin bị từ chối, không có Session user; mật khẩu password đăng nhập đúng Admin.')
def login_changed(a,c):
    assert 'Tên đăng nhập hoặc mật khẩu không chính xác.' in c.login('admin_system','123')
    assert 'user|' not in (a.sessions/('sess_'+c.session_id())).read_text()
    c.request('auth','quickLogin',user='admin_system');assert 'user|' not in (a.sessions/('sess_'+c.session_id())).read_text()
    assert 'Quản Trị Hệ Thống' in c.login('admin_system','password');a.note('123 và đăng nhập nhanh không tạo Session user; password đăng nhập Admin thành công.')

@case('UC01','Đăng nhập','Tài khoản bị khóa không đăng nhập được','-',setup="UPDATE TaiKhoan SET TrangThai='BiKhoa' WHERE TenDangNhap='admin_system';",data='admin_system/123; TrangThai=BiKhoa',expected='Đăng nhập bị từ chối; không tạo Session user, kể cả đúng mật khẩu.')
def login_disabled(a,c):
    assert 'Tên đăng nhập hoặc mật khẩu không chính xác.' in c.login('admin_system');assert 'user|' not in (a.sessions/('sess_'+c.session_id())).read_text();a.note('BiKhoa bị từ chối; Session không có user.')

@case('UC01','Đăng nhập','Chuyển đổi hash mẫu cũ an toàn','-',setup="UPDATE TaiKhoan SET MatKhauBam='$2y$10$w8T9H6V2T5p/7Pq8Qz9jOeh5E6MvYq3wZt0mK5l8y4G1b3a2s5d6e' WHERE TenDangNhap='admin_system';",data='admin_system với đúng hash seed cũ; sai rồi 123',expected='Mật khẩu sai bị chặn; đúng 123 đăng nhập và chuyển đúng hash seed cũ sang bcrypt hợp lệ; không đổi tài khoản khác.')
def login_legacy(a,c):
    assert 'Tên đăng nhập hoặc mật khẩu không chính xác.' in c.login('admin_system','wrong')
    assert 'Quản Trị Hệ Thống' in c.login('admin_system','123');hash=a.scalar("SELECT MatKhauBam FROM TaiKhoan WHERE TenDangNhap='admin_system'")
    assert a.db('verify',password='123',hash=hash)['valid'];a.note('Sai mật khẩu bị chặn; 123 đúng với seed cũ đăng nhập và nâng cấp bcrypt xác minh được.')

CANDIDATE_DATA=dict(fullname='Nguyễn Văn Kiểm',dob='2011-01-01',gender='Nam',cccd='079999888777',address='Địa chỉ test',email='candidate@example.com',phone='0901234567',thcs_id='THCS-01',class_name='9A1',sbd='999998',priority_score='0',gpa9='8')
@case('Chưa cung cấp mã UC','Quản lý hồ sơ thí sinh','Tạo hồ sơ và tài khoản thí sinh','thcs_votruongtoan',data='SBD=999998; CCCD=079999888777; Nguyễn Văn Kiểm; THCS-01; 9A1; 2011-01-01; KY-2026',expected='Tạo đồng thời ThiSinh, HoSoThiSinh và tài khoản đăng nhập liên kết, không có bản ghi rời.')
def candidate_create(a,c):
    text=c.request('thcs','createCandidate',CANDIDATE_DATA)
    rows=a.rows("SELECT ts.MaThiSinh,ts.MaTaiKhoan,hs.MaHoSo,hs.SoBaoDanh,tk.TenDangNhap FROM ThiSinh ts JOIN HoSoThiSinh hs ON ts.MaThiSinh=hs.MaThiSinh JOIN TaiKhoan tk ON ts.MaTaiKhoan=tk.MaTaiKhoan WHERE hs.SoBaoDanh='999998'")
    assert len(rows)==1 and rows[0]['TenDangNhap']=='999998' and 'thành công!' in text;a.note('Tạo đủ 3 bản ghi liên kết; mã phát sinh: '+json.dumps(rows[0],ensure_ascii=False))

@case('Chưa cung cấp mã UC','Quản lý hồ sơ thí sinh','CCCD trùng phải rollback toàn bộ','thcs_votruongtoan',data='Hồ sơ mới SBD=999998 nhưng CCCD=079208001234 trùng TS-001',expected='Từ chối; cả TaiKhoan, ThiSinh và HoSoThiSinh không đổi, không tài khoản rời.')
def candidate_duplicate(a,c):
    before=[a.rows('SELECT * FROM '+t) for t in ['TaiKhoan','ThiSinh','HoSoThiSinh']]
    text=c.request('thcs','createCandidate',{**CANDIDATE_DATA,'cccd':'079208001234'})
    expect_same(before,[a.rows('SELECT * FROM '+t) for t in ['TaiKhoan','ThiSinh','HoSoThiSinh']]);assert 'Lỗi tạo hồ sơ' in text;a.note('CCCD trùng bị từ chối; 3 bảng đều không đổi, transaction rollback.')

@case('Chưa cung cấp mã UC','Quản lý hồ sơ thí sinh','Sửa hồ sơ hợp lệ','thcs_votruongtoan',data='TS-001/HS-001/SBD100101; tên=Nguyễn Văn Cập Nhật; CCCD=079208001234; lớp=9A2; UT=1; GPA=8.5',expected='Cập nhật đúng thí sinh và hồ sơ; giữ SBD và tài khoản liên kết.')
def candidate_edit(a,c):
    data={**CANDIDATE_DATA,'candidate_id':'TS-001','fullname':'Nguyễn Văn Cập Nhật','cccd':'079208001234','class_name':'9A2','priority_score':'1','gpa9':'8.5'}
    c.request('thcs','editCandidate',data)
    row=a.rows("SELECT ts.HoTen,ts.MaTaiKhoan,hs.LopHoc,hs.SoBaoDanh,hs.DiemUuTien FROM ThiSinh ts JOIN HoSoThiSinh hs ON ts.MaThiSinh=hs.MaThiSinh WHERE ts.MaThiSinh='TS-001'")[0]
    assert row['HoTen']==data['fullname'] and row['LopHoc']=='9A2' and row['SoBaoDanh']=='100101' and row['MaTaiKhoan']=='TK-STUDENT01';a.note('TS-001/HS-001 cập nhật tên,lớp; giữ SBD100101/TK-STUDENT01; MySQL đúng.')

@case('Chưa cung cấp mã UC','Quản lý hồ sơ thí sinh','Thí sinh không được sửa hồ sơ qua THCS','100101',data='POST editCandidate TS-001 với dữ liệu hợp lệ',expected='Từ chối quyền, cả ThiSinh và HoSoThiSinh không thay đổi.')
def candidate_denied(a,c):
    before=[a.rows('SELECT * FROM ThiSinh'),a.rows('SELECT * FROM HoSoThiSinh')];text=c.request('thcs','editCandidate',{**CANDIDATE_DATA,'candidate_id':'TS-001'})
    expect_same(before,[a.rows('SELECT * FROM ThiSinh'),a.rows('SELECT * FROM HoSoThiSinh')]);assert 'Bạn không có quyền truy cập' in text;a.note('Thí sinh bị chặn; 2 bảng không thay đổi.')

@case('UC14-03','Quản lý công tác chấm thi','Không khóa khi chưa nhập đủ dù hiển thị 100%','thuky_chamthi',setup="UPDATE BaiThi SET DiemVong2=NULL,DiemSo=NULL,TrangThaiNhapDiem='NhapV1' WHERE MaBaiThi='BT-TOAN-101'; UPDATE MonThi SET TienDoNhapDiem=100 WHERE MaMonThi='TOAN';",data='TOAN; BT-TOAN-101=NhapV1, vòng2/điểm=NULL; MonThi.TienDoNhapDiem=100',expected='Báo “Chưa hoàn thành nhập điểm, không thể khóa điểm”; TOAN vẫn DangMo; không log khóa thành công; tiến độ giao diện tính thực tế 83.33%.')
def lock_incomplete(a,c):
    text=c.request('chamthi','lockSubject',subject='TOAN');assert a.scalar("SELECT TrangThaiKhoaDiem FROM MonThi WHERE MaMonThi='TOAN'")=='DangMo'
    assert 'Chưa hoàn thành nhập điểm, không thể khóa điểm' in text and '83.33%' in text
    assert a.scalar("SELECT COUNT(*) FROM NhatKyHeThong WHERE HanhDong='KhoaDiemMonThi'")==0;a.note('TOAN giữ DangMo; báo đúng lỗi; UI 83.33% thay vì cache100%; không ghi log khóa thành công.')

@case('UC14','Quản lý công tác chấm thi','Không khóa khi còn chênh lệch điểm','thuky_chamthi',setup="UPDATE BaiThi SET DiemVong1=5,DiemVong2=8,DiemVong3=NULL,DiemSo=6.5,TrangThaiNhapDiem='LechDiem' WHERE MaBaiThi='BT-TOAN-101';",data='TOAN; BT-TOAN-101=(5,8,null), LechDiem',expected='Từ chối khóa, trạng thái môn và bài thi giữ nguyên, chờ trọng tài.')
def lock_mismatch(a,c):
    before=a.score();text=c.request('chamthi','lockSubject',subject='TOAN');expect_same(before,a.score());assert a.scalar("SELECT TrangThaiKhoaDiem FROM MonThi WHERE MaMonThi='TOAN'")=='DangMo' and 'Chưa hoàn thành nhập điểm, không thể khóa điểm' in text;a.note('LechDiem chưa có vòng3 bị từ chối khóa; bài thi không đổi, TOAN vẫn DangMo.')

@case('UC14','Quản lý công tác chấm thi','Môn không có bài thi không được khóa','thuky_chamthi',setup="INSERT INTO MonThi (MaMonThi,TenMonThi) VALUES ('EMPTY','Môn thử không có bài');",data='EMPTY; 0 bì, 0 bài thi',expected='Từ chối khóa môn rỗng với lỗi chưa hoàn thành; EMPTY vẫn DangMo.')
def lock_empty(a,c):
    text=c.request('chamthi','lockSubject',subject='EMPTY');assert a.scalar("SELECT TrangThaiKhoaDiem FROM MonThi WHERE MaMonThi='EMPTY'")=='DangMo' and 'Chưa hoàn thành nhập điểm, không thể khóa điểm' in text;a.note('EMPTY/0 bài không khóa được; DangMo và thông báo chính xác.')

@case('UC14','Quản lý công tác chấm thi','Khóa khi toàn bộ bài hoàn thành và chặn sửa tiếp','thuky_chamthi',data='TOAN có 6 bài KhopDiem đủ 2 vòng, điểm hợp lệ; sau đó POST BT-TOAN-101=8',expected='Khóa thành công, lưu DaKhoa/100%, log đúng người; POST sửa sau khóa bị từ chối.')
def lock_complete(a,c):
    text=c.request('chamthi','lockSubject',subject='TOAN');row=a.rows("SELECT * FROM MonThi WHERE MaMonThi='TOAN'")[0]
    assert row['TrangThaiKhoaDiem']=='DaKhoa' and float(row['TienDoNhapDiem'])==100 and 'Đã khóa điểm môn thi: TOAN' in text
    assert a.scalar("SELECT COUNT(*) FROM NhatKyHeThong WHERE HanhDong='KhoaDiemMonThi' AND MaTaiKhoan='TK-CHAMTHI'")==1
    before=a.score();text=post_score(c);expect_same(before,a.score());assert 'Môn thi đã khóa điểm, không thể cập nhật' in text;a.note('6/6 hoàn thành: DaKhoa/100%; 1 log TK-CHAMTHI; POST sau khóa từ chối, điểm không đổi.')

@case('UC14','Quản lý công tác chấm thi','Không tin trạng thái khớp giả hoặc bài còn thiếu','thuky_chamthi',data='TOAN; giả KhopDiem nhưng vòng1=NULL; DiemSo=11; vòng1=5/vòng2=8/vòng3=NULL; bì khai 7 bài chỉ có6; trạng thái VangThi chưa có đặc tả',expected='Mọi tình huống không đủ quy trình đều không khóa. Không tự quy đổi VangThi thành điểm 0 khi schema không có quy tắc vắng thi.')
def lock_false_complete(a,c):
    original=a.score()
    trials=["DiemVong1=NULL", "DiemSo=11", "DiemVong1=5,DiemVong2=8,DiemVong3=NULL", "TrangThaiNhapDiem='VangThi'"]
    for change in trials:
        a.db(sql="UPDATE MonThi SET TrangThaiKhoaDiem='DangMo' WHERE MaMonThi='TOAN'")
        a.db(sql="UPDATE BaiThi SET DiemVong1=9,DiemVong2=9,DiemVong3=NULL,DiemSo=9,TrangThaiNhapDiem='KhopDiem' WHERE MaBaiThi='BT-TOAN-101'")
        a.db(sql="UPDATE BaiThi SET "+change+" WHERE MaBaiThi='BT-TOAN-101'")
        text=c.request('chamthi','lockSubject',subject='TOAN');assert a.scalar("SELECT TrangThaiKhoaDiem FROM MonThi WHERE MaMonThi='TOAN'")=='DangMo' and 'Chưa hoàn thành nhập điểm, không thể khóa điểm' in text
    a.db(sql="UPDATE BaiThi SET DiemVong1=9,DiemVong2=9,DiemVong3=NULL,DiemSo=9,TrangThaiNhapDiem='KhopDiem' WHERE MaBaiThi='BT-TOAN-101'; UPDATE BiBaiThi SET SoLuongBaiThiThucTe=7 WHERE MaBi='BI-TOAN-01'")
    c.request('chamthi','lockSubject',subject='TOAN');assert a.scalar("SELECT TrangThaiKhoaDiem FROM MonThi WHERE MaMonThi='TOAN'")=='DangMo'
    a.note('5 tình huống đều bị chặn; không tự công nhận trạng thái VangThi chưa được đặc tả là hoàn thành.')

@case('Chưa cung cấp mã UC','Xét tuyển','Chạy xét tuyển với dữ liệu mẫu và kiểm tra kết quả','canbo_sogddt',data='KY-2026/DOT-01; 6 thí sinh TS-001..006 đủ 18 bài; 3 THPT; chỉ tiêu seed hiện tại',expected='Chạy thành công, mỗi thí sinh tối đa 1 kết quả, tổng trúng tuyển không vượt chỉ tiêu; chờ công bố riêng theo mã nguồn hiện tại.')
def admission_valid(a,c):
    text=c.request('sogddt','runAdmission');rows=a.rows('SELECT * FROM KetQuaXetTuyen')
    assert 'Thuật toán xét tuyển đã chạy thành công!' in text and len(rows)==6 and len({r['MaThiSinh'] for r in rows})==6 and all(r['TrangThaiCongBo']=='ChuaCongBo' for r in rows)
    assert a.scalar("SELECT COUNT(*) FROM KetQuaXetTuyen WHERE KetQua LIKE 'TrungTuyen%'")<=2030;a.note('Chạy thành công; 6 kết quả duy nhất, không vượt chỉ tiêu; ChuaCongBo. Không sửa thuật toán trong đợt 7 lỗi.')

@case('Chưa cung cấp mã UC','Xét tuyển','THCS không được chạy xét tuyển','thcs_votruongtoan',data='Request sogddt/runAdmission với Session THCS',expected='Từ chối quyền, kết quả và xác nhận nhập học không đổi.')
def admission_denied(a,c):
    before=[a.rows('SELECT * FROM KetQuaXetTuyen'),a.rows('SELECT * FROM XacNhanNhapHoc')];text=c.request('sogddt','runAdmission');expect_same(before,[a.rows('SELECT * FROM KetQuaXetTuyen'),a.rows('SELECT * FROM XacNhanNhapHoc')]);assert 'Bạn không có quyền truy cập' in text;a.note('THCS bị chặn; KetQuaXetTuyen/XacNhanNhapHoc không thay đổi.')

@case('UC15-03','Ghi nhận kết quả phúc khảo','Điểm phúc khảo ngoài miền không thay đổi dữ liệu','thuky_phuckhao',setup=APPEAL_SETUP,data='PK-HTTP/TS-001/TOAN/BT-TOAN-101/ChoXuLy; điểm=-1,11,abc; CB-05',expected='Từng request bị từ chối, báo điểm phúc khảo từ0đến10; điểm gốc9, trạng thái ChoXuLy, người/thời gian/lịch sử đều không đổi.')
def appeal_invalid(a,c):
    before=[a.score(),a.appeal(),a.rows('SELECT * FROM LichSuDieuChinhDiem')]
    for score in ['-1','11','abc']:
        text=c.request('phuckhao','updateAppeal',dict(appeal_id='PK-HTTP',new_score=score,officer_id='CB-05',note='Biên bản PK-HTTP'))
        expect_same(before,[a.score(),a.appeal(),a.rows('SELECT * FROM LichSuDieuChinhDiem')]);assert 'Điểm phúc khảo phải là số từ 0 đến 10.' in text
    a.note('3 POST bị từ chối; BT-TOAN-101=9, PK-HTTP=ChoXuLy; người,thời gian,lịch sử không đổi.')

@case('UC15','Ghi nhận kết quả phúc khảo','Nhận điểm 0/5.5/10 kể cả môn khóa, đồng bộ lịch sử','thuky_phuckhao',setup=APPEAL_SETUP+" INSERT INTO PhucKhao (MaPhucKhao,MaThiSinh,MaMonThi,TrangThai,DiemTruocPhucKhao) VALUES ('PK-HTTP-2','TS-002','VAN','DangCham',9),('PK-HTTP-3','TS-003','ANH','ChoXuLy',8); UPDATE MonThi SET TrangThaiKhoaDiem='DaKhoa';",data='PK-HTTP=0/BT-TOAN-101; PK-HTTP-2=5.5/BT-VAN-102; PK-HTTP-3=10/BT-ANH-103; CB-05; actor TK-PHUCKHAO',expected='3 kết quả hợp lệ được lưu DaCoKetQua; điểm bài thi đồng bộ; môn vẫn khóa; đủ cán bộ,thời gian,lịch sử điểm cũ/mới và người thực hiện.')
def appeal_valid(a,c):
    for id,exam,score in [('PK-HTTP','BT-TOAN-101','0'),('PK-HTTP-2','BT-VAN-102','5.5'),('PK-HTTP-3','BT-ANH-103','10')]:
        before=a.score(exam);text=c.request('phuckhao','updateAppeal',dict(appeal_id=id,new_score=score,officer_id='CB-05',note='Biên bản '+id))
        row=a.appeal(id);assert row['TrangThai']=='DaCoKetQua' and float(row['DiemSauPhucKhao'])==float(score) and row['MaCanBo']=='CB-05' and row['ThoiGianNhapKetQua'] and float(a.score(exam)['DiemSo'])==float(score)
        history=a.rows('SELECT * FROM LichSuDieuChinhDiem WHERE MaBaiThi=?',[exam]);assert len(history)==1 and float(history[0]['DiemCu'])==float(before['DiemSo']) and float(history[0]['DiemMoi'])==float(score) and history[0]['MaTaiKhoan']=='TK-PHUCKHAO'
        assert 'Đã cập nhật kết quả phúc khảo thành công!' in text
    assert a.scalar("SELECT COUNT(*) FROM MonThi WHERE TrangThaiKhoaDiem='DaKhoa'")==3;a.note('0.00/5.50/10.00 đồng bộ cả 2 bảng; DaCoKetQua, CB-05/thời gian; 3 lịch sử TK-PHUCKHAO; 3 môn vẫn DaKhoa.')

@case('UC15','Ghi nhận kết quả phúc khảo','Chặn hồ sơ sai trạng thái, tham chiếu thiếu và lặp ghi nhận','thuky_phuckhao',setup=APPEAL_SETUP,data='PK-HTTP: TuChoi rồi DaCoKetQua; PK-MISSING; thiếu CB; thiếu bài thi; điểm8.5 hợp lệ',expected='Tất cả request từ chối; không đổi bài thi hoặc hồ sơ; không thêm lịch sử; không ghi lại hồ sơ đã kết thúc.')
def appeal_state(a,c):
    for state in ['TuChoi','DaCoKetQua']:
        a.db(sql='UPDATE PhucKhao SET TrangThai=? WHERE MaPhucKhao=?',params=[state,'PK-HTTP']);before=[a.score(),a.appeal()]
        text=c.request('phuckhao','updateAppeal',dict(appeal_id='PK-HTTP',new_score='8.5',officer_id='CB-05',note='Biên bản'));expect_same(before,[a.score(),a.appeal()]);assert 'không ở trạng thái' in text
    a.db(sql="UPDATE PhucKhao SET TrangThai='ChoXuLy' WHERE MaPhucKhao='PK-HTTP'")
    for id,officer in [('PK-MISSING','CB-05'),('PK-HTTP','CB-MISSING')]:
        before=[a.score(),a.appeal()];c.request('phuckhao','updateAppeal',dict(appeal_id=id,new_score='8.5',officer_id=officer,note='Biên bản'));expect_same(before,[a.score(),a.appeal()])
    a.db(sql="DELETE FROM BaiThi WHERE MaBaiThi='BT-TOAN-101'");before=a.appeal();c.request('phuckhao','updateAppeal',dict(appeal_id='PK-HTTP',new_score='8.5',officer_id='CB-05',note='Biên bản'));expect_same(before,a.appeal());assert a.scalar('SELECT COUNT(*) FROM LichSuDieuChinhDiem')==0
    a.note('Từ chối TuChoi,DaCoKetQua,PK-MISSING,CB-MISSING và bài thi thiếu; không đổi hồ sơ,không tạo lịch sử.')

@case('UC15','Ghi nhận kết quả phúc khảo','THCS không có quyền ghi nhận phúc khảo','thcs_votruongtoan',setup=APPEAL_SETUP,data='PK-HTTP; điểm8.5; CB-05; Session THCS',expected='Từ chối quyền, hồ sơ và điểm bài thi không đổi; không thêm lịch sử.')
def appeal_denied(a,c):
    before=[a.score(),a.appeal()];text=c.request('phuckhao','updateAppeal',dict(appeal_id='PK-HTTP',new_score='8.5',officer_id='CB-05',note='Biên bản'));expect_same(before,[a.score(),a.appeal()]);assert 'Bạn không có quyền truy cập' in text and a.scalar('SELECT COUNT(*) FROM LichSuDieuChinhDiem')==0;a.note('THCS bị chặn; PK-HTTP/BT-TOAN-101 không đổi, không có lịch sử.')

def main():
    parser=argparse.ArgumentParser();parser.add_argument('--root',default=str(ROOT));parser.add_argument('--label',default='after',choices=['before','after','demo']);parser.add_argument('--case',type=int);args=parser.parse_args()
    ARTIFACTS.mkdir(exist_ok=True);a=App(args.root,args.label);results=[]
    try:
        for index,test in enumerate(CASES,1):
            if args.case and index!=args.case: continue
            a.http=[];a.observations=[]
            row={k:v for k,v in test.items() if k not in ['fn','setup']};row['number']=index
            row['preconditions']=f"Database riêng {a.database}; seed KY-2026, DOT-01; "+('chưa đăng nhập' if test['actor']=='-' else 'Session tài khoản '+test['actor'])+'. '+test['setup']
            case_dir=a.out/f'case-{index:02d}';case_dir.mkdir(exist_ok=True)
            try:
                a.db('init',sql=test['setup']);(case_dir/'before.json').write_text(json.dumps(a.db('snapshot'),ensure_ascii=False,indent=2))
                client=a.client(None if test['actor']=='-' else test['actor']);test['fn'](a,client)
                row['status']='Pass';row['actual']=' '.join(a.observations) or 'Các điều kiện HTTP và database đều đúng.'
            except Exception as exc:
                row['status']='Fail';row['actual']=type(exc).__name__+': '+str(exc)
                if a.http:
                    last=a.http[-1]
                    alerts=re.findall(r'<div class="alert[^>]*>([\s\S]*?)</div>',last['body'])
                    clean=lambda t: re.sub(r'\s+',' ',re.sub('<[^>]+>','',t)).strip()
                    row['actual']+=f" HTTP cuối={last['status']}; "+('Thông báo: '+'; '.join(clean(t) for t in alerts) if alerts else 'Không có thông báo nghiệp vụ mong đợi.')
            try:(case_dir/'after.json').write_text(json.dumps(a.db('snapshot'),ensure_ascii=False,indent=2))
            except Exception as exc:row['actual']+='; snapshot error: '+str(exc);row['status']='Fail'
            (case_dir/'http.json').write_text(json.dumps(a.http,ensure_ascii=False,indent=2))
            row['evidence']=str(case_dir.relative_to(ROOT));results.append(row)
            print(f"{index:02d} {row['status']}: {row['uc']} – {row['title']}"+((' | '+row['actual'][:200]) if row['status']=='Fail' else ''),flush=True)
        summary={'label':args.label,'root':str(a.root),'database':a.database,'time':datetime.datetime.now(datetime.timezone(datetime.timedelta(hours=7))).isoformat(),'provenance':'34 supplemental scenarios derived from the brief; original 34-case suite and unspecified UC codes were not supplied.','total':len(results),'passed':sum(r['status']=='Pass' for r in results),'failed':sum(r['status']=='Fail' for r in results),'cases':results}
        path=a.out/'results.json';path.write_text(json.dumps(summary,ensure_ascii=False,indent=2));print(json.dumps({k:v for k,v in summary.items() if k!='cases'},ensure_ascii=False))
        return 0 if not summary['failed'] else 1
    finally:a.close()
if __name__=='__main__':sys.exit(main())
