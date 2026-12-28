import fs from 'node:fs';import path from 'node:path';import {createHash} from 'node:crypto';import {parse} from 'parse5';

// Export only guest-visible, currently published responses from the fresh local CMS.
// This is an owner-protected Vercel PREVIEW, not the working CMS or a content backup.
const root=process.cwd(),origin='http://127.0.0.1:17868';
const privateIndex=JSON.parse(fs.readFileSync(path.join(root,'.local/storage/published-media.json'),'utf8'));
const publicIds=new Set(Object.keys(privateIndex));
const base=path.join(root,'.local/vercel-previews',new Date().toISOString().replace(/[:.]/g,'-'));
const output=path.join(base,'.vercel/output'),staticDir=path.join(output,'static');fs.mkdirSync(staticDir,{recursive:true});
const report=JSON.parse(fs.readFileSync(path.join(root,'.local/security-review/production-package.json'),'utf8'));
const assetSource=path.join(report.directory,'public_html/assets');if(!fs.existsSync(assetSource))throw Error('Reviewed production assets are unavailable.');
fs.cpSync(assetSource,path.join(staticDir,'assets'),{recursive:true});
const knownPages=new Set(JSON.parse(fs.readFileSync(path.join(root,'src/pages.json'),'utf8')).map(p=>p.path));knownPages.add('/project-progress/');
const queue=[],queued=new Set(),records=[],failed=[];
function cleanURL(raw,relative='/'){
 let u;try{u=new URL(raw,origin+relative);}catch{return null;}if(u.origin!==origin||u.username||u.password)return null;u.hash='';
 const p=u.pathname;if(p.includes('..')||p.includes('\\')||/[\u0000-\u0020]/u.test(p)||/^\/(?:admin|preview|owner-setup|app|src|scripts|content|deployment|vendor|wire|site|storage|\.local|\.git)(?:\/|$)/i.test(p))return null;
 if(u.searchParams.size>8||[...u.searchParams].some(([k,v])=>!['id','context','year','month','page'].includes(k)||v.length>180))return null;
 if(p.startsWith('/assets/'))return u;
 if(p.startsWith('/media/'))return u;
 const media=p.match(/^\/view-media\/([a-f0-9]{16,24})\/(?:image|[1-9]\d{0,3})$/);if(media)return publicIds.has(media[1])?u:null;
 if(['/api/document','/document/','/download-document/','/media-highlight-file/'].includes(p))return publicIds.has(u.searchParams.get('id'))?u:null;
 if(knownPages.has(p)||/^\/updates\/[a-zA-Z0-9_-]{1,80}\/$/.test(p))return u;
 return null;
}
function enqueue(raw,relative='/'){
 if(!raw||raw.startsWith('#'))return;const u=cleanURL(raw,relative);if(!u)return;
 if(u.pathname.startsWith('/assets/')&&fs.existsSync(path.join(staticDir,decodeURIComponent(u.pathname))))return;
 u.searchParams.sort();const key=u.pathname+u.search;if(!queued.has(key)){queued.add(key);queue.push(key);}
}
for(const p of knownPages)if(p!=='/document/')enqueue(p);
for(const p of JSON.parse(fs.readFileSync(path.join(root,'.local/security-review/public-paths.json'),'utf8')))enqueue(p);
for(const id of publicIds)enqueue('/api/document?id='+id);
const assetWalk=dir=>fs.readdirSync(dir,{withFileTypes:true}).flatMap(e=>e.isDirectory()?assetWalk(path.join(dir,e.name)):[path.join(dir,e.name)]);
for(const file of assetWalk(path.join(staticDir,'assets')).filter(f=>f.endsWith('.css'))){const css=fs.readFileSync(file,'utf8'),url='/'+path.relative(staticDir,file).replaceAll('\\','/');for(const m of css.matchAll(/url\(\s*["']?([^\s"')]+)["']?\s*\)/g))enqueue(m[1],url);}
function discoverHTML(html,url){
 if(/<input\b[^>]*\btype\s*=\s*["']?password/i.test(html))throw Error('An authentication form appeared in the public snapshot.');
 function walk(n){const a=Object.fromEntries((n.attrs||[]).map(a=>[a.name,a.value]));
  if(n.tagName==='a'&&a.href)enqueue(a.href,url);
  if(['img','script','source'].includes(n.tagName)&&a.src)enqueue(a.src,url);
  if(n.tagName==='link'&&['stylesheet','preload','icon'].includes(a.rel)&&a.href)enqueue(a.href,url);
  if(a.srcset)for(const s of a.srcset.split(','))enqueue(s.trim().split(/\s/)[0],url);
  if(n.tagName==='form'&&(!a.method||a.method.toLowerCase()==='get')){const opts=[];function options(x){const attrs=Object.fromEntries((x.attrs||[]).map(a=>[a.name,a.value]));if(x.tagName==='option'&&/^[12]\d{3}$/.test(attrs.value||''))opts.push(attrs.value);for(const c of x.childNodes||[])options(c);}options(n);for(const year of opts)enqueue((a.action||new URL(url,origin).pathname)+'?year='+year,url);}
  for(const v of Object.values(a))for(const m of v.matchAll(/\/view-media\/[a-f0-9]{16,24}\/(?:image|[1-9]\d{0,3})|\/media\/[A-Za-z0-9_./%+-]+\.(?:png|jpe?g|webp|gif)/gi))enqueue(m[0],url);
  for(const c of n.childNodes||[])walk(c);
 }walk(parse(html));
}
function discoverJSON(value,url){if(typeof value==='string'){if(value.startsWith('/'))enqueue(value,url);}else if(value&&typeof value==='object')for(const v of Object.values(value))discoverJSON(v,url);}
for(let i=0;i<queue.length;i++){
 const key=queue[i];let r;try{r=await fetch(origin+key,{redirect:'manual',signal:AbortSignal.timeout(30000)});}catch{throw Error('Local CMS response unavailable; export stopped.');}
 if([301,302,303,307,308].includes(r.status)){const location=r.headers.get('location'),target=cleanURL(location,key);if(target){enqueue(location,key);records.push({key,redirect:target.pathname+target.search,status:r.status});}else failed.push({key,status:r.status});continue;}
 if(r.status!==200){failed.push({key,status:r.status});continue;}
 const bytes=Buffer.from(await r.arrayBuffer()),type=(r.headers.get('content-type')||'application/octet-stream').split(';')[0];
 if(!['text/html','application/json','image/jpeg','image/png','image/webp','image/gif','application/pdf','text/css','text/javascript','application/javascript','font/woff2','font/woff','application/octet-stream'].includes(type))throw Error('Unexpected response type in public export.');
 const extension=({'text/html':'html','application/json':'json','image/jpeg':'jpg','image/png':'png','image/webp':'webp','image/gif':'gif','application/pdf':'pdf','text/css':'css','text/javascript':'js','application/javascript':'js','font/woff2':'woff2','font/woff':'woff'})[type]||'bin';
 const file='_snapshot/'+createHash('sha256').update(key).digest('hex').slice(0,28)+'.'+extension;fs.mkdirSync(path.join(staticDir,'_snapshot'),{recursive:true});fs.writeFileSync(path.join(staticDir,file),bytes);
 const headers={'Content-Type':type};const disposition=r.headers.get('content-disposition');if(disposition&&key.startsWith('/download-document/'))headers['Content-Disposition']=disposition;
 records.push({key,file,bytes:bytes.length,type,headers});
 if(type==='text/html')discoverHTML(bytes.toString('utf8'),key);
 if(type==='application/json'){const json=JSON.parse(bytes.toString('utf8'));discoverJSON(json,key);if(json.kind==='pdf'||json.type==='pdf'||(Array.isArray(json.pages)&&json.pages.length>0))enqueue('/document/?id='+new URL(key,origin).searchParams.get('id'));}
}
// Any approved internal link returning an error is a review item, never silently published.
if(failed.length){fs.writeFileSync(path.join(base,'EXPORT-FAILURES.json'),JSON.stringify(failed,null,2));throw Error('Public export has '+failed.length+' unresolved responses. Review the private failure report before deploying.');}
const escape=s=>s.replace(/[.*+?^${}()|[\]\\]/g,'\\$&');
const routes=[
 {src:'^/.*$',headers:{'Cache-Control':'private, no-store','CDN-Cache-Control':'no-store','Vercel-CDN-Cache-Control':'no-store','X-Robots-Tag':'noindex, nofollow','X-Content-Type-Options':'nosniff','X-Frame-Options':'DENY','Referrer-Policy':'strict-origin-when-cross-origin','Content-Security-Policy':"default-src 'self'; script-src 'self' 'wasm-unsafe-eval'; worker-src 'self' blob:; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:; font-src 'self' data:; connect-src 'self'; frame-src https://www.google.com https://maps.google.com; frame-ancestors 'none'; object-src 'none'; base-uri 'self'; form-action 'self'"},continue:true},
 {src:'^/admin(?:/.*)?$',dest:'/_preview/dashboard.html',status:503},
 {src:'^/(?:preview|owner-setup|app|src|scripts|content|deployment|vendor|wire|site|storage|\.local|\.git)(?:/|$)',status:404},
];
records.sort((a,b)=>new URL(b.key,origin).searchParams.size-new URL(a.key,origin).searchParams.size);
for(const record of records){const u=new URL(record.key,origin),route={src:'^'+escape(u.pathname)+'$',methods:['GET','HEAD']};if(u.searchParams.size)route.has=[...u.searchParams].map(([key,value])=>({type:'query',key,value:escape(value)}));if(record.redirect){route.status=record.status;route.headers={Location:record.redirect};}else{route.dest='/'+record.file;route.headers=record.headers;}routes.push(route);}
routes.push({handle:'filesystem'},{src:'^/.*$',dest:'/_preview/not-found.html',status:404});
fs.mkdirSync(path.join(staticDir,'_preview'),{recursive:true});
fs.writeFileSync(path.join(staticDir,'_preview/dashboard.html'),'<!doctype html><html lang="en"><meta charset="utf-8"><meta name="robots" content="noindex,nofollow"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Owner dashboard — preview setup pending</title><body><main><h1>Owner dashboard setup is pending</h1><p>This protected preview shows published website content. The editing dashboard will be available after its persistent PHP backend is connected.</p><p>No password entry is required on this page.</p><a href="/">Return to the website preview</a></main></body></html>');
fs.writeFileSync(path.join(staticDir,'_preview/not-found.html'),'<!doctype html><html lang="en"><meta charset="utf-8"><meta name="robots" content="noindex,nofollow"><title>Page unavailable in preview</title><h1>This page is unavailable in the preview</h1><a href="/">Return to the website</a></html>');
fs.writeFileSync(path.join(output,'config.json'),JSON.stringify({version:3,routes},null,2)+'\n');
fs.writeFileSync(path.join(base,'package.json'),JSON.stringify({name:'amadablamhydro-protected-preview',version:'1.0.0',private:true},null,2));
const result={at:new Date().toISOString(),directory:base,htmlPages:records.filter(r=>r.type==='text/html').length,responses:records.length,viewingFiles:records.filter(r=>r.type?.startsWith('image/')||r.type==='application/pdf').length,responseBytes:records.reduce((n,r)=>n+(r.bytes||0),0),privateOriginalsIncluded:false,adminBackendIncluded:false,indexingEnabled:false,requiresVercelPreviewProtection:true};
fs.writeFileSync(path.join(base,'PREVIEW-REPORT.json'),JSON.stringify({...result,records},null,2));fs.mkdirSync(path.join(root,'.local/vercel'),{recursive:true});fs.writeFileSync(path.join(root,'.local/vercel/preview.json'),JSON.stringify(result,null,2));console.log(JSON.stringify(result,null,2));
