import {spawn, spawnSync} from 'node:child_process';
import fs from 'node:fs';
import path from 'node:path';
import os from 'node:os';
import net from 'node:net';
import assert from 'node:assert/strict';
const root=path.resolve(import.meta.dirname,'..');
const out=path.join(root,'reports/browser');fs.mkdirSync(out,{recursive:true});
const php=process.env.PHP_BIN||'/Applications/XAMPP/xamppfiles/bin/php';
const chrome=process.env.CHROME_BIN||'/Applications/Google Chrome.app/Contents/MacOS/Google Chrome';
const env={...process.env,DB_DSN:'mysql:host=127.0.0.1;dbname=tuyensinh10_test_browser;charset=utf8mb4'};
function db(op, extra={}) {
 const r=spawnSync(php,[path.join(root,'tests/db_fixture.php')],{input:JSON.stringify({op,...extra}),encoding:'utf8',env});
 if(r.status!==0)throw new Error(r.stderr||r.stdout);return JSON.parse(r.stdout);
}
const port=()=>new Promise(resolve=>{const s=net.createServer();s.listen(0,'127.0.0.1',()=>{const p=s.address().port;s.close(()=>resolve(p));});});
const pause=ms=>new Promise(r=>setTimeout(r,ms));
const appPort=await port(), chromePort=await port(), base=`http://127.0.0.1:${appPort}`;
const profile=fs.mkdtempSync(path.join(os.tmpdir(),'ts10-chrome-'));
let app,browser,ws;const checks=[],errors=[];
try {
 db('init',{sql:"INSERT INTO PhucKhao (MaPhucKhao,MaThiSinh,MaMonThi,TrangThai,DiemTruocPhucKhao) VALUES ('PK-BROWSER','TS-001','TOAN','ChoXuLy',9);"});
 app=spawn(php,['-S',`127.0.0.1:${appPort}`,'-t',root],{env,cwd:root,stdio:'ignore'});
 browser=spawn(chrome,['--headless','--disable-gpu',`--remote-debugging-port=${chromePort}`,`--user-data-dir=${profile}`,'--no-first-run','--no-default-browser-check','about:blank'],{stdio:'ignore'});
 let target;
 for(let i=0;i<100;i++){try{target=(await(await fetch(`http://127.0.0.1:${chromePort}/json`)).json()).find(t=>t.type==='page');if(target)break;}catch{}await pause(100);}
 if(!target)throw new Error('Chrome CDP not ready');
 ws=new WebSocket(target.webSocketDebuggerUrl);await new Promise((r,j)=>{ws.addEventListener('open',r,{once:true});ws.addEventListener('error',j,{once:true});});
 let seq=0;const pending=new Map();
 ws.addEventListener('message',event=>{const m=JSON.parse(event.data);if(m.id){const p=pending.get(m.id);if(p){pending.delete(m.id);m.error?p.reject(new Error(JSON.stringify(m.error))):p.resolve(m.result);}}
  if(m.method==='Runtime.exceptionThrown')errors.push(m.params.exceptionDetails.text+': '+(m.params.exceptionDetails.exception?.description||''));
  if(m.method==='Page.javascriptDialogOpening')call('Page.handleJavaScriptDialog',{accept:true}).catch(()=>{});
 });
 function call(method,params={}){return new Promise((resolve,reject)=>{const id=++seq;pending.set(id,{resolve,reject});ws.send(JSON.stringify({id,method,params}));});}
 async function evaluate(expression){const r=await call('Runtime.evaluate',{expression,returnByValue:true,awaitPromise:true,userGesture:true});if(r.exceptionDetails)throw new Error(r.exceptionDetails.text);return r.result.value;}
 async function waitFor(expression){for(let i=0;i<100;i++){try{if(await evaluate(expression))return;}catch{}await pause(75);}throw new Error('Timeout: '+expression);}
 async function navigate(query){await call('Page.navigate',{url:base+'/index.php?'+query});await waitFor("document.readyState==='complete' && location.href.includes("+JSON.stringify(query.split('&')[0])+")");await pause(100);}
 async function submit(selector,values){await evaluate(`(()=>{const f=document.querySelector(${JSON.stringify(selector)});if(!f)throw new Error('Form missing');for(const [name,value] of Object.entries(${JSON.stringify(values)})){const el=f.elements.namedItem(name);el.value=value;el.dispatchEvent(new Event('input',{bubbles:true}));}f.querySelector('[type=submit]').click();return true;})()`);}
 async function screenshot(name){const r=await call('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});fs.writeFileSync(path.join(out,name+'.png'),Buffer.from(r.data,'base64'));}
 async function check(expression,label){assert(await evaluate(expression),label);checks.push(label);console.log('PASS: '+label);}
 async function login(username){await navigate('controller=auth&action=logout');await waitFor("!!document.querySelector('form[action*=processLogin]')");await submit('form[action*=processLogin]',{username,password:'123'});await waitFor("!!document.querySelector('.sidebar')");}
 await call('Page.enable');await call('Runtime.enable');await call('Emulation.setDeviceMetricsOverride',{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
 await login('admin_system');await navigate('controller=admin&action=users');
 await evaluate("openModal('modalAddUser')");
 await submit('#modalAddUser form',{username:'admin_system',password:'Test@2026',role:'THCS',email:'browser@example.com',phone:'0901234567'});
 await waitFor("document.body.innerText.includes('Tên đăng nhập đã tồn tại')");
 await check("document.querySelector('#modalAddUser').classList.contains('active') && document.querySelector('#modalAddUser [name=email]').value==='browser@example.com'",'Duplicate account keeps form open and email');
 await check("document.querySelector('#modalAddUser [name=password]').value===''",'Duplicate form does not retain password');
 await check("document.querySelector('#modalAddUser .alert').innerText==='Tên đăng nhập đã tồn tại'",'Duplicate error is visible inside modal');await screenshot('account-duplicate');
 await login('canbo_sogddt');await navigate('controller=sogddt&action=councils');await evaluate("openModal('modalAddCouncil')");
 await check("document.querySelector('#modalAddCouncil').classList.contains('active')",'Council modal opens with existing UI');
 await screenshot('council-form');
 await submit('#modalAddCouncil form',{council_id:'HD-BROWSER',council_name:'Hội đồng kiểm thử trình duyệt',council_type:'CoiThi',decision:'QD-BROWSER-2026',site_id:'DT-02',start_time:'2026-06-06T07:00',end_time:'2026-06-07T17:00'});
 await waitFor("document.body.innerText.includes('Thành lập hội đồng thi thành công.')");
 await check("Array.from(document.querySelectorAll('td code')).some(e=>e.textContent==='HD-BROWSER')",'Created council appears in list');await screenshot('council-created');
 assert.equal(db('sql',{sql:"SELECT COUNT(*) AS n FROM HoiDongThi WHERE MaHoiDong='HD-BROWSER'"}).rows[0].n,1);checks.push('Browser council persisted in MySQL');
 await login('thuky_chamthi');await navigate('controller=chamthi&action=index');
 await evaluate("openScoreModal('BT-TOAN-101','PH-T-8801','9','9','')");
 await submit('#modalEnterScore form',{score1:'8.5',score2:'8.5',score3:''});
 await waitFor("document.body.innerText.includes('Đã lưu điểm bài thi mã BT-TOAN-101 thành công!')");
 assert.equal(Number(db('sql',{sql:"SELECT DiemSo FROM BaiThi WHERE MaBaiThi='BT-TOAN-101'"}).rows[0].DiemSo),8.5);checks.push('Optional empty round 3 submits through real browser');
 await navigate('controller=chamthi&action=lockSubject&subject=TOAN');await waitFor("document.body.innerText.includes('Đã khóa điểm môn thi: TOAN')");
 await check("Array.from(document.querySelectorAll('tr')).filter(r=>r.innerText.includes('PH-T-8801')).every(r=>r.innerText.includes('Chỉ xem')&&!r.querySelector('button'))",'Locked exam is read-only in browser');await screenshot('locked-score');
 await login('thuky_phuckhao');await navigate('controller=phuckhao&action=index');
 await evaluate("openAppealModal('PK-BROWSER','Nguyễn Hoàng Minh','Toán','9')");
 await submit('#modalUpdateAppeal form',{new_score:'9.5',officer_id:'CB-05',note:'Biên bản trình duyệt PK-BROWSER'});
 await waitFor("document.body.innerText.includes('Đã cập nhật kết quả phúc khảo thành công!')");
 await check("Array.from(document.querySelectorAll('tr')).some(r=>r.innerText.includes('PK-BROWSER')&&r.innerText.includes('DaCoKetQua')&&r.innerText.includes('Chỉ xem'))",'Completed appeal shows result and becomes read-only');
 assert.equal(Number(db('sql',{sql:"SELECT DiemSo FROM BaiThi WHERE MaBaiThi='BT-TOAN-101'"}).rows[0].DiemSo),9.5);checks.push('Valid appeal updates locked exam in MySQL');await screenshot('appeal-completed');
 await call('Emulation.setDeviceMetricsOverride',{width:390,height:844,deviceScaleFactor:1,mobile:true});await navigate('controller=phuckhao&action=index');
 await check("!!document.querySelector('.table-responsive') && !!document.querySelector('.card')",'Existing mobile layout still renders');await screenshot('mobile-appeal');
 assert.deepEqual(errors,[],'No JavaScript runtime errors');checks.push('No JavaScript runtime errors');
 fs.writeFileSync(path.join(out,'results.json'),JSON.stringify({status:'Pass',total:checks.length,checks,errors,database:'tuyensinh10_test_browser'},null,2));
 console.log(`Completed ${checks.length} browser checks.`);
} catch(error){fs.writeFileSync(path.join(out,'results.json'),JSON.stringify({status:'Fail',total:checks.length,checks,errors,error:String(error)},null,2));throw error;}
finally{ws?.close();browser?.kill();app?.kill();await pause(300);fs.rmSync(profile,{recursive:true,force:true});}
