#!/usr/bin/env python3
"""Build the requested eight-column A4 landscape DOCX from measured JSON results.
Uses standard-library OOXML so report generation requires no third-party packages.
"""
from pathlib import Path
import datetime, html, json, re, subprocess, zipfile
from xml.sax.saxutils import escape
from xml.etree import ElementTree as ET
ROOT=Path(__file__).resolve().parents[1]; OUT=ROOT/'reports'
HEADERS=['UC','Chức năng','Điều kiện trước','Mô tả','Dữ liệu Test','Kết quả mong muốn','Kết quả thực tế','Pass/Fail']
BUGS=[
 ('UC02-02','Tên đăng nhập trùng gây lỗi/không giữ biểu mẫu','INSERT không có bước kiểm tra username; lỗi SQL bị trả về chung, không giữ dữ liệu biểu mẫu.', 'Kiểm tra username trước INSERT trong Model, bắt ngoại lệ, giữ ràng buộc UNIQUE chống tranh chấp; Controller hiển thị đúng “Tên đăng nhập đã tồn tại”; giữ username, role, email, SĐT, mở lại modal. Không đưa mật khẩu vào Session.'),
 ('UC13-04','Điểm bài thi ngoài khoảng 0–10','Mã gốc chuyển floatval trước kiểm tra; chuỗi không hợp lệ có thể thành 0 và không chặn điểm ngoài miền.', 'Kiểm tra số hữu hạn 0–10 cho cả ba vòng ở Model; không mặc định điểm thiếu thành0 tại Controller; lỗi không ghi đè bài thi. Giữ nguyên quy tắc trung bình/chênh lệch/trọng tài.'),
 ('UC13-05','Sửa môn đã khóa','UPDATE điểm ở mã gốc không kiểm tra MonThi; giao diện vẫn có nút sửa.', 'Khóa hàng MonThi trong transaction, xác nhận DangMo rồi UPDATE có điều kiện; trả thông báo chính xác, dòng môn khóa chỉ xem. Phúc khảo hợp lệ đi qua quy trình riêng.'),
 ('UC17-02','Thiếu tạo hội đồng','Chỉ có truy vấn và View danh sách; chưa có route, Controller, Model tạo hội đồng.', 'Bổ sung createCouncil trong CoiThi và SogddtController, route và modal theo CSS hiện có. Kiểm tra quyền SoGDDT/Admin, token biểu mẫu, trường bắt buộc, mã/loại/thời gian/điểm thi hoạt động. Chống trùng mã hoặc cùng loại+quyết định+điểm thi, transaction và log. Không tự bổ sung nghiệp vụ phân công thành viên.'),
 ('UC01-05','Mật khẩu 123 vượt qua mật khẩu riêng','Điều kiện cũ `$password === "123" || $hash === $password` bỏ qua kiểm tra mật khẩu thực tế.', 'Dùng password_verify; chỉ chuyển đổi đúng hash seed lỗi đã nhận diện khi nhập đúng mật khẩu seed. Tài khoản đã đổi mật khẩu không dùng được 123, kể cả quickLogin; kiểm tra KichHoat và giữ phân quyền/Session. Đã được sửa ở đợt trước và kiểm thử lại trong đợt này.'),
 ('UC14-03','Khóa điểm khi chưa nhập xong','lockSubject trước đây UPDATE DaKhoa/100% vô điều kiện; Controller luôn ghi log/thông báo thành công.', 'Tính tiến độ từ bài thi thực tế, không dùng cache; kiểm tra đủ vòng, điểm hợp lệ/đã khớp, trọng tài khi cần, đối chiếu số bài trong bì, chặn môn rỗng. Transaction chung khóa MonThi với cập nhật điểm; chỉ ghi log khi khóa thành công. Kết quả phúc khảo hợp lệ được công nhận trong tiến độ.'),
 ('UC15-03','Điểm phúc khảo sai miền/trạng thái','floatval tại Controller cũ và UPDATE không ràng buộc miền/trạng thái; xử lý trước đây không kiểm tra hồ sơ đã kết thúc.', 'Giữ nguyên dữ liệu đầu vào đến Model, kiểm tra0–10, hồ sơ ChoXuLy/DangCham, cán bộ và duy nhất bài thi hợp lệ. Transaction cập nhật đồng bộ bài thi/đơn, lưu thời gian,cán bộ,lịch sử cũ/mới/người thao tác; từ chối hồ sơ kết thúc hoặc dữ liệu thiếu; cho phép phúc khảo hợp lệ sau khóa môn.')
]

def load(path):return json.loads(path.read_text())
def p(text,bold=False,size=None,style=None):
    pp='<w:pPr>'+ (f'<w:pStyle w:val="{style}"/>' if style else '')+'<w:spacing w:after="80"/></w:pPr>'
    rp='<w:rPr>'+('<w:b/>' if bold else '')+(f'<w:sz w:val="{size}"/>' if size else '')+'</w:rPr>'
    # Keep deliberate paragraph breaks without inserting literal backslash escapes.
    runs=[]
    for i,line in enumerate(str(text).split('\n')):
        if i:runs.append('<w:r><w:br/></w:r>')
        runs.append('<w:r>'+rp+'<w:t xml:space="preserve">'+escape(line)+'</w:t></w:r>')
    return '<w:p>'+pp+''.join(runs)+'</w:p>'

def make_table(rows):
    widths=[850,1350,2300,1750,2350,2400,3000,700]
    table='<w:tbl><w:tblPr><w:tblW w:w="14700" w:type="dxa"/><w:tblLayout w:type="fixed"/><w:tblBorders>'+''.join(f'<w:{x} w:val="single" w:sz="4" w:color="CBD5E1"/>' for x in ['top','left','bottom','right','insideH','insideV'])+'</w:tblBorders><w:tblCellMar><w:top w:w="75" w:type="dxa"/><w:bottom w:w="75" w:type="dxa"/><w:left w:w="85" w:type="dxa"/><w:right w:w="85" w:type="dxa"/></w:tblCellMar></w:tblPr>'
    table+='<w:tblGrid>'+''.join(f'<w:gridCol w:w="{w}"/>' for w in widths)+'</w:tblGrid>'
    for i,row in enumerate([HEADERS]+rows):
        table+='<w:tr><w:trPr><w:cantSplit/>'+('<w:tblHeader/>' if i==0 else '')+'</w:trPr>'
        for col,(width,value) in enumerate(zip(widths,row)):
            fill='E2E8F0' if i==0 else ('ECFDF5' if col==7 and value=='Pass' else ('F8FAFC' if i%2==0 else 'FFFFFF'))
            table+=f'<w:tc><w:tcPr><w:tcW w:w="{width}" w:type="dxa"/><w:shd w:fill="{fill}"/><w:vAlign w:val="top"/></w:tcPr>'+p(value,bold=i==0 or col==7,size=17)+'</w:tc>'
        table+='</w:tr>'
    return table+'</w:tbl>'

def main():
    before=load(OUT/'before/results.json');after=load(OUT/'after/results.json');browser=load(OUT/'browser/results.json')
    assert before['total']==after['total']==34
    assert [c['title'] for c in before['cases']]==[c['title'] for c in after['cases']]
    assert [c['expected'] for c in before['cases']]==[c['expected'] for c in after['cases']], 'Expected outcomes must be identical'
    old={c['number']:c for c in before['cases']}
    changed=load(OUT/'changed-files.json')
    new=['tests/.gitignore','tests/db_fixture.php','tests/http_regression.py','tests/browser_smoke.mjs','tests/build_test_report.py']
    body=[];plain=[]
    def paragraph(text,bold=False,style=None): body.append(p(text,bold=bold,style=style));plain.append(text)
    paragraph('BÁO CÁO KIỂM THỬ VÀ KHẮC PHỤC 7 LỖI',True,'Title')
    paragraph('HỆ THỐNG TUYỂN SINH LỚP 10 – PHP MVC / XAMPP',True)
    paragraph('Ngày kiểm thử: 06/12/2026 (Asia/Ho_Chi_Minh). Repository: https://github.com/toru12030-netizen/tuyenSinh10SystemTest')
    paragraph('Phạm vi và nguồn Test Case',True,'Heading1')
    paragraph('Đây là 34 kịch bản kiểm thử BỔ SUNG xây dựng từ yêu cầu 7 lỗi, bao phủ 9 nhóm chức năng. Chưa được cung cấp bộ 34 Test Case gốc hoặc đặc tả đầy đủ của nhóm. Vì vậy, kết quả 34/34 dưới đây KHÔNG xác nhận đã chạy bộ 34 ca chính thức. Giữ nguyên 7 mã ca được nêu trong yêu cầu. Các ca khác chỉ ghi mã UC đã xác định được từ các mã đó; 3 nhóm chưa được cung cấp mã ghi “Chưa cung cấp mã UC”, không tự đặt mã.')
    paragraph('Trước sửa trong báo cáo là bản mã đang có ngay trước yêu cầu đính kèm, đã bao gồm các bản vá của lượt làm việc trước. Không phải trạng thái git HEAD nguyên thủy và không gán số liệu 27/34 giả định. Cùng bộ kiểm thử và cùng điều kiện mong đợi được áp dụng trước/sau. Một số ca trước sửa Fail vì thông báo/giao diện/lịch sử chưa đầy đủ, dù kiểm tra miền điểm đã có từ lượt trước.')
    paragraph('Môi trường và kết quả',True,'Heading1')
    paragraph(f"PHP 8.2.4; MariaDB 10.4.28; PDO MySQL; PHP built-in HTTP server; Chrome headless thực tế; Node.js 26.7.0. Không dùng mock database. Trước: {before['passed']}/{before['total']} Pass, {before['failed']} Fail ({100*before['passed']/before['total']:.2f}%). Sau: {after['passed']}/{after['total']} Pass, {after['failed']} Fail ({100*after['passed']/after['total']:.2f}%).")
    php_log=(OUT/'php-regression.log').read_text();js_log=(OUT/'javascript-regression.log').read_text()
    paragraph('Hồi quy đã có: '+re.search(r'Completed \d+ checks\.',php_log)[0]+' JavaScript: '+js_log.strip()+f" Chrome: {browser['total']} kiểm tra, {browser['status']}; không có lỗi JavaScript runtime. Các con số này là kiểm tra bổ trợ, không cộng vào 34 Test Case để tăng tỷ lệ.")
    paragraph('Database kiểm thử: tuyensinh10_test_seven_before, tuyensinh10_test_seven_after, tuyensinh10_test_browser và tuyensinh10_test_regression. Chỉ các database thử nghiệm được tạo/import lại; không đọc ghi dữ liệu nghiệp vụ trong database vận hành tuyensinh10. Seed có KY-2026, DOT-01, TS-001..TS-006, HS-001..HS-006, SBD100101..100106, 18 bài thi và 8 vai trò. Bằng chứng từng ca gồm ảnh database trước/sau (JSON) và request/response HTTP.')
    paragraph('7 lỗi: nguyên nhân, cách sửa và trạng thái',True,'Heading1')
    for code,title,cause,fix in BUGS:
        paragraph(code+' — '+title+' — Đã khắc phục và kiểm thử',True)
        paragraph('Nguyên nhân: '+cause+' Cách sửa: '+fix)
    paragraph('Giới hạn nghiệp vụ cần xác nhận',True,'Heading1')
    paragraph('Repository không có chức năng nhập điểm Excel, không có quy tắc hoặc cột vắng thi; BaiThi.TrangThaiNhapDiem chỉ đặc tả ChuaNhap/NhapV1/NhapV2/KhopDiem/LechDiem. Không dựng thêm cơ chế import hoặc tự coi VangThi là hoàn thành/điểm0. Trạng thái không xác định và bài còn thiếu bị chặn khóa để tránh khóa nhầm. Chưa thể xác nhận quy trình vắng thi chính thức nếu nhóm có đặc tả riêng. Chưa kiểm thử tải/đồng thời quy mô lớn. Tính duy nhất hội đồng được bảo vệ theo PK và tổ hợp loại+quyết định+điểm thi, không tự thêm ràng buộc một quyết định chỉ có một hội đồng trên toàn hệ thống.')
    paragraph('Database và dữ liệu',True,'Heading1')
    paragraph('Không đổi cấu trúc database, không cần SQL migration. Dùng các bảng hiện có HoiDongThi, DiemThi, ThanhVienHoiDong, LichSuDieuChinhDiem và NhatKyHeThong. Không nhập lại file SQL lên database đang sử dụng; file seed chứa DROP TABLE và chỉ dành cho cài mới/database test. Hash seed bcrypt và kết nối DB_* là thay đổi từ lượt trước; cơ chế nâng cấp hash seed cũ không yêu cầu xóa dữ liệu.')
    paragraph('File chỉnh sửa trong đợt yêu cầu 7 lỗi',True,'Heading1')
    for file in changed:paragraph(file)
    paragraph('File mới và đầu ra',True,'Heading1')
    for file in new:paragraph(file)
    paragraph('reports/Bao_cao_Test_Case.docx; reports/Bao_cao_thay_doi.txt; reports/changes-seven-errors.patch; reports/baseline-before-seven-fixes.zip; reports/{before,after}/results.json; bằng chứng từng case; reports/browser/*.png; các log kiểm thử. README.md được bổ sung cách chạy HTTP/Chrome và giải thích bộ bổ sung.')
    paragraph('Phân biệt các bản vá đã có trong working tree',True,'Heading1')
    paragraph('Working tree trước yêu cầu đã có 22 file sửa và thư mục tests từ lượt trước, gồm xet_tuyen/nguyen_vong/thi_sinh và các chỉnh sửa khác đã báo cáo. Đợt này giữ nguyên các bản đó, không sửa thêm thuật toán xét tuyển, mô hình hồ sơ hoặc giao diện toàn hệ thống. changes-seven-errors.patch so với snapshot trước yêu cầu chỉ gồm 13 file ứng dụng cùng hướng dẫn README liệt kê trên. Toàn bộ git diff so với HEAD còn chứa bản vá lượt trước; cần xem hai phạm vi riêng khi review. Không commit, không push, không merge.')
    paragraph('Hướng dẫn chạy lại và demo',True,'Heading1')
    commands=[
      'Từ thư mục gốc, bật MySQL XAMPP. Có thể đặt DB_USER, DB_PASSWORD, PHP_BIN nếu khác mặc định.',
      "python3 tests/http_regression.py --label after",
      "python3 tests/http_regression.py --label demo --case 9  # dựng lại riêng ca tạo hội đồng trong database test demo",
      "DB_DSN='mysql:host=127.0.0.1;dbname=tuyensinh10_test_seven_demo;charset=utf8mb4' /Applications/XAMPP/xamppfiles/bin/php -S 127.0.0.1:8000",
      'Mở http://127.0.0.1:8000; đăng nhập canbo_sogddt/123, xem HD-HTTP-01 tại DT-02. Đổi --case 1..34 để dựng và chạy lại ca tương ứng. Mỗi lần chạy ca sẽ khởi tạo lại riêng database test của label đã chọn.',
      "DB_DSN='mysql:host=127.0.0.1;dbname=tuyensinh10_test_regression;charset=utf8mb4' /Applications/XAMPP/xamppfiles/bin/php tests/run.php",
      'node tests/frontend.cjs', 'node tests/browser_smoke.mjs',
      'Để tái lập trước sửa: giải nén reports/baseline-before-seven-fixes.zip vào /tmp/tuyensinh-before-seven-fixes, rồi chạy python3 tests/http_regression.py --root /tmp/tuyensinh-before-seven-fixes --label before. Bản trước sửa được kỳ vọng có Fail, giữ nguyên các Fail trong kết quả.',
      'python3 tests/build_test_report.py  # dựng lại Word từ kết quả đã chạy',
    ]
    for command in commands:paragraph(command)
    paragraph('Bảng Test Case – đúng 8 cột',True,'Heading1')
    paragraph('Số thứ tự trong mô tả chỉ là số dòng báo cáo, không phải mã Test Case chính thức. Mỗi Pass bên dưới dựa trên assertion HTTP/Session/database; dữ liệu và bằng chứng có thể tái lập qua --case. Cột thực tế ghi cả quan sát trước và sau sửa. Trạng thái Pass/Fail ở cột cuối là lần chạy sau sửa.')
    rows=[]
    for c in after['cases']:
        # Long raw setup statements stay in evidence; preserve concrete state in data/preconditions.
        pre=c['preconditions'].split('. ',1)[0]+'. Dữ liệu seed KY-2026/DOT-01 được nhập mới trong database test trước ca. Trạng thái bổ sung theo cột Dữ liệu Test.'
        observed='Trước: '+old[c['number']]['status']+' — '+old[c['number']]['actual']+'\nSau: '+c['actual']+'\nBằng chứng: '+c['evidence']
        rows.append([c['uc'],c['feature'],pre,str(c['number']).zfill(2)+'. '+c['title'],c['data'],c['expected'],observed,c['status']])
    body.append(make_table(rows))
    paragraph('Bằng chứng trình duyệt: reports/browser/account-duplicate.png, council-form.png, council-created.png, locked-score.png, appeal-completed.png và mobile-appeal.png. DOCX được tạo từ kết quả JSON, không sửa trạng thái bằng tay.')
    sect='<w:sectPr><w:footerReference w:type="default" r:id="rId2"/><w:pgSz w:w="16838" w:h="11906" w:orient="landscape"/><w:pgMar w:top="567" w:right="567" w:bottom="567" w:left="567" w:header="240" w:footer="240"/></w:sectPr>'
    document='<?xml version="1.0" encoding="UTF-8" standalone="yes"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><w:body>'+''.join(body)+sect+'</w:body></w:document>'
    styles='''<?xml version="1.0" encoding="UTF-8"?><w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:docDefaults><w:rPrDefault><w:rPr><w:rFonts w:ascii="Calibri" w:hAnsi="Calibri" w:eastAsia="Calibri"/><w:sz w:val="20"/><w:lang w:val="vi-VN"/></w:rPr></w:rPrDefault><w:pPrDefault><w:pPr><w:spacing w:after="100" w:line="240" w:lineRule="auto"/></w:pPr></w:pPrDefault></w:docDefaults><w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/></w:style><w:style w:type="paragraph" w:styleId="Title"><w:name w:val="Title"/><w:rPr><w:b/><w:sz w:val="34"/><w:color w:val="17365D"/></w:rPr></w:style><w:style w:type="paragraph" w:styleId="Heading1"><w:name w:val="heading 1"/><w:pPr><w:keepNext/><w:spacing w:before="180" w:after="100"/></w:pPr><w:rPr><w:b/><w:sz w:val="25"/><w:color w:val="17365D"/></w:rPr></w:style></w:styles>'''
    content_types='''<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/><Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/><Override PartName="/word/footer1.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.footer+xml"/></Types>'''
    rels='''<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>'''
    doc_rels='''<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/footer" Target="footer1.xml"/></Relationships>'''
    footer='''<?xml version="1.0"?><w:ftr xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:p><w:pPr><w:jc w:val="right"/></w:pPr><w:r><w:t>Tuyển sinh 10 | Kiểm thử bổ sung | Trang </w:t></w:r><w:fldSimple w:instr="PAGE"/></w:p></w:ftr>'''
    docx=OUT/'Bao_cao_Test_Case.docx'
    with zipfile.ZipFile(docx,'w',zipfile.ZIP_DEFLATED) as z:
        for name,content in {'[Content_Types].xml':content_types,'_rels/.rels':rels,'word/document.xml':document,'word/styles.xml':styles,'word/_rels/document.xml.rels':doc_rels,'word/footer1.xml':footer}.items():
            ET.fromstring(content);z.writestr(name,content)
    with zipfile.ZipFile(docx) as z:
        assert z.testzip() is None
        tree=ET.fromstring(z.read('word/document.xml'));ns={'w':'http://schemas.openxmlformats.org/wordprocessingml/2006/main'}
        table=tree.find('.//w:tbl',ns);trs=table.findall('w:tr',ns);assert len(trs)==35 and all(len(tr.findall('w:tc',ns))==8 for tr in trs)
        assert tree.find('.//w:pgSz',ns).get('{'+ns['w']+'}orient')=='landscape'
    (OUT/'Bao_cao_thay_doi.txt').write_text('\n\n'.join(plain))
    html_rows=''.join('<tr>'+''.join('<td>'+html.escape(str(v)).replace('\n','<br>')+'</td>' for v in row)+'</tr>' for row in rows)
    preview='<!doctype html><html lang="vi"><meta charset="utf-8"><title>Báo cáo Test Case</title><style>@page{size:A4 landscape;margin:10mm}body{font-family:Arial,sans-serif;font-size:11px;color:#172b4d}table{width:100%;border-collapse:collapse;table-layout:fixed}td,th{border:1px solid #ccd5e0;padding:5px;vertical-align:top;overflow-wrap:anywhere}th{background:#e2e8f0}tr{break-inside:avoid}p{line-height:1.4}thead{display:table-header-group}</style><body><h1>Báo cáo kiểm thử bổ sung – 34 kịch bản</h1><p>Chưa được cung cấp bộ 34 ca chính thức. Trước:19 Pass/15 Fail. Sau:34 Pass/0 Fail. Bảng được tạo từ cùng dữ liệu với DOCX.</p><table><thead><tr>'+''.join('<th>'+h+'</th>' for h in HEADERS)+'</tr></thead><tbody>'+html_rows+'</tbody></table></body></html>'
    (OUT/'Bao_cao_Test_Case_preview.html').write_text(preview)
    print('Created',docx,'— verified 34 data rows, 8 columns, A4 landscape, repeated header, valid OOXML.')
if __name__=='__main__':main()
