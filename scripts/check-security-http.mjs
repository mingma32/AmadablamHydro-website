import fs from 'node:fs';
const origin='http://127.0.0.1:17868';
const fixture=JSON.parse(fs.readFileSync('.local/security-review/http-fixtures.json','utf8'));
const failures=[],checks=[];
async function request(path,expected,options={}){
 const response=await fetch(origin+path,{redirect:'manual',signal:AbortSignal.timeout(30000),...options});
 const body=await response.text();
 if(!expected.includes(response.status))failures.push({path,status:response.status,expected});
 if(/Fatal error:|Stack trace:|C:\\Users\\|dbPassword|userAuthSalt/.test(body))failures.push({path,reason:'Response contains internal error or sensitive configuration marker'});
 checks.push({path,status:response.status});return {response,body};
}
const forbidden=['/.local/secrets.json','/.local/storage/published-media.json','/.git/config','/.env','/app/bootstrap.php','/scripts/install-local-cms.php','/site/config.php','/wire/core/ProcessWire.php','/storage/originals/test.pdf','/assets/../.local/secrets.json','/assets/%2e%2e/%2e%2e/.local/secrets.json','/assets/%252e%252e/private.txt','/assets/document-index.json'];
for(const path of forbidden)await request(path,[400,403,404]);
for(const path of ['/admin/edit/?id=company-settings','/admin/original/?id=1234567890abcdef','/admin/backups/','/admin/seo/','/admin/security/','/admin/security/enroll/','/admin/delete/?id=company-settings']){const {response}=await request(path,[303]);if(response.headers.get('location')!=='/admin/')failures.push({path,reason:'Guest did not redirect to login'});}
for(const path of ['/admin/save/','/admin/archive/','/admin/unarchive/','/admin/restore/','/admin/backup-create/','/admin/seo/save/','/admin/security/start/','/admin/security/confirm/','/admin/delete/'])await request(path,[303],{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'id=security-probe&type=notice&title=Unauthorized'});
await request('/preview/?id=company-settings',[404]);await request('/owner-setup/',[303,404]);
for(const id of fixture.privateIds)await request(`/api/document?id=${id}`,[404]);
for(const id of fixture.privateIds.slice(0,6)){await request(`/view-media/${id}/image`,[404]);await request(`/view-media/${id}/1`,[404]);await request(`/download-document/?id=${id}`,[404]);}
for(const id of fixture.publicViewIds)await request(`/download-document/?id=${id}`,[404]);
for(const id of fixture.publicDownloadIds){const {response,body}=await request(`/download-document/?id=${id}`,[200]);if(response.headers.get('content-type')!=='application/pdf'||!response.headers.get('content-disposition')?.startsWith('attachment;')||!body.startsWith('%PDF-'))failures.push({path:'/download-document/',reason:'Approved viewing-copy download not served as PDF attachment'});}
for(const path of ['/','/admin/','/document/?id=none']){const {response}=await request(path,path.startsWith('/document/')?[404]:[200]);for(const [header,expected] of Object.entries({'x-content-type-options':'nosniff','x-frame-options':'DENY','referrer-policy':'strict-origin-when-cross-origin'}))if(response.headers.get(header)!==expected)failures.push({path,reason:`Missing ${header}`});if(!response.headers.get('content-security-policy')?.includes("object-src 'none'"))failures.push({path,reason:'Missing CSP object restriction'});}
for(const path of ['/','/api/document?id=1234567890abcdef'])await request(path,[405],{method:'PUT'});
const result={at:new Date().toISOString(),requests:checks.length,privateAssetsTested:fixture.privateIds.length,viewOnlyDownloadsDenied:fixture.publicViewIds.length,approvedDownloads:fixture.publicDownloadIds.length,failures};
fs.writeFileSync('.local/security-review/http-check.json',JSON.stringify(result,null,2)+'\n');console.log(JSON.stringify(result,null,2));if(failures.length)process.exitCode=1;
