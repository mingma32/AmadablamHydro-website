import fs from 'node:fs';import path from 'node:path';import http from 'node:http';import {pathToFileURL} from 'node:url';
const mime={html:'text/html; charset=utf-8',json:'application/json',css:'text/css',js:'text/javascript',mjs:'text/javascript',png:'image/png',jpg:'image/jpeg',jpeg:'image/jpeg',svg:'image/svg+xml',webp:'image/webp',gif:'image/gif',woff:'font/woff',woff2:'font/woff2',ttf:'font/ttf',wasm:'application/wasm',pdf:'application/pdf'};
export function previewRouter(directory){
 const base=path.resolve(directory,'.vercel/output/static'),config=JSON.parse(fs.readFileSync(path.join(directory,'.vercel/output/config.json'),'utf8'));
 function file(name){let p;try{p=path.resolve(base,decodeURIComponent(name).replace(/^\/+/,''));}catch{return null;}if(!p.startsWith(base+path.sep)||!fs.existsSync(p)||!fs.statSync(p).isFile())return null;return p;}
 return (target,method='GET')=>{const u=new URL(target,'http://snapshot.local'),headers={};let status=200;
  for(const route of config.routes){
   if(route.handle==='filesystem'){const p=file(u.pathname);if(p)return result(p);continue;}
   if(route.handle)throw Error('Unsupported preview test handler.');
   const match=u.pathname.match(new RegExp(route.src,route.caseSensitive===false?'i':''));if(!match||(route.methods&&!route.methods.includes(method)))continue;
   if(route.has?.some(h=>h.type!=='query'||!u.searchParams.has(h.key)||!new RegExp(h.value).test(u.searchParams.get(h.key))))continue;
   if(route.missing?.some(h=>u.searchParams.has(h.key)))continue;
   Object.assign(headers,route.headers||{});status=route.status||status;
   if(route.continue)continue;
   if(route.dest){const destination=route.dest.replace(/\$(\d+)/g,(_,n)=>match[Number(n)]||'');const p=file(destination);if(!p)return {status:404,headers,file:null};return result(p);}
   return {status,headers,file:null};
  }
  return {status:404,headers,file:null};
  function result(p){const rel=path.relative(base,p).replaceAll('\\','/');if(!headers['Content-Type'])headers['Content-Type']=config.overrides?.[rel]?.contentType||mime[path.extname(p).slice(1)]||'application/octet-stream';return {status,headers,file:p};}
 };
}
export function startPreview(directory){const route=previewRouter(directory);return new Promise(resolve=>{const server=http.createServer((req,res)=>{let r;try{r=route(req.url,req.method);}catch{res.writeHead(400).end();return;}res.writeHead(r.status,r.headers);if(req.method==='HEAD'||!r.file){res.end();return;}fs.createReadStream(r.file).pipe(res);});server.listen(0,'127.0.0.1',()=>resolve({server,origin:'http://127.0.0.1:'+server.address().port}));});}
if(process.argv[1]&&import.meta.url===pathToFileURL(path.resolve(process.argv[1])).href){const previews=JSON.parse(fs.readFileSync('.local/vercel/prepared-previews.json','utf8'));const chosen=process.argv[2]==='full'?previews.full:previews.light;const running=await startPreview(chosen.directory);fs.writeFileSync('.local/vercel/local-preview.json',JSON.stringify({directory:chosen.directory,origin:running.origin}));console.log(JSON.stringify({preview:running.origin,mode:chosen.mode,externalNetworkExposed:false}));}
