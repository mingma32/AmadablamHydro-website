import fs from 'node:fs';import path from 'node:path';

const root=process.cwd(),latest=JSON.parse(fs.readFileSync('.local/vercel/preview.json','utf8'));
const full=latest.directory,report=JSON.parse(fs.readFileSync(path.join(full,'PREVIEW-REPORT.json'),'utf8'));
const origin='http://127.0.0.1:17868',escape=s=>s.replace(/[.*+?^${}()|[\]\\]/g,'\\$&');
const baseConfig=JSON.parse(fs.readFileSync(path.join(full,'.vercel/output/config.json'),'utf8'));
const fullStatic=path.resolve(full,'.vercel/output/static');
const inside=(file,base)=>file.startsWith(base+path.sep);
const fullRecords=report.records.map(r=>({...r}));
// Keep public response files on their own URL paths; do not spend a routing rule per JPEG.
for(const record of fullRecords){if(!record.file||record.type==='text/html')continue;const u=new URL(record.key,origin);if(u.search)continue;const file=u.pathname.slice(1);const from=path.resolve(fullStatic,record.file),to=path.resolve(fullStatic,file);if(!inside(from,fullStatic)||!inside(to,fullStatic))throw Error('Generated preview path escaped its directory.');if(from!==to){fs.mkdirSync(path.dirname(to),{recursive:true});fs.renameSync(from,to);}record.file=file;}

function configuration(records,{light=false}={}){
 const routes=baseConfig.routes.slice(0,3).map(r=>structuredClone(r));const overrides={};
 if(light){routes.splice(1,0,{src:'^/(?:document|download-document)/?$',dest:'/_preview/documents.html',status:503});}
 for(const record of records){const u=new URL(record.key,origin);
  if(!record.redirect&&!u.search&&record.type!=='text/html'){overrides[record.file]={contentType:record.type};continue;}
  const route={src:'^'+escape(u.pathname)+'$',methods:['GET','HEAD']};if(u.searchParams.size)route.has=[...u.searchParams].map(([key,value])=>({type:'query',key,value:'^'+escape(value)+'$'}));
  if(record.redirect){route.status=record.status;route.headers={Location:record.redirect};}else{route.dest='/'+record.file;route.headers=record.headers;}routes.push(route);
 }
 if(light)for(const id of pdfIds)routes.push({src:'^/api/document$',has:[{type:'query',key:'id',value:'^'+escape(id)+'$'}],dest:'/_preview/documents.json',status:503,headers:{'Content-Type':'application/json'}});
 routes.push({handle:'filesystem'},{src:'^/.*$',dest:'/_preview/not-found.html',status:404});
 return {version:3,routes,overrides};
}

const pdfIds=new Set();for(const r of fullRecords)if(r.type==='application/json'&&r.key.startsWith('/api/document?')){const data=JSON.parse(fs.readFileSync(path.join(fullStatic,r.file),'utf8'));if(data.kind==='pdf'||data.type==='pdf'||data.pages?.length>0)pdfIds.add(new URL(r.key,origin).searchParams.get('id'));}
const fullConfig=configuration(fullRecords);fs.writeFileSync(path.join(full,'.vercel/output/config.json'),JSON.stringify(fullConfig,null,2));report.records=fullRecords;report.routingRules=fullConfig.routes.length;fs.writeFileSync(path.join(full,'PREVIEW-REPORT.json'),JSON.stringify(report,null,2));

const lightDir=full+'-pages-and-photos',lightStatic=path.join(lightDir,'.vercel/output/static');if(fs.existsSync(lightDir))throw Error('This prepared preview already exists.');fs.mkdirSync(lightStatic,{recursive:true});
fs.cpSync(path.join(fullStatic,'assets'),path.join(lightStatic,'assets'),{recursive:true});fs.cpSync(path.join(fullStatic,'_preview'),path.join(lightStatic,'_preview'),{recursive:true});
const lightRecords=fullRecords.filter(r=>{const u=new URL(r.key,origin),id=u.searchParams.get('id'),view=u.pathname.match(/^\/view-media\/([a-f0-9]+)\/([0-9]+)$/);if(['/document/','/download-document/'].includes(u.pathname)||r.type==='application/pdf')return false;if(u.pathname==='/api/document'&&pdfIds.has(id))return false;if(view&&pdfIds.has(view[1]))return false;return true;});
for(const record of lightRecords)if(record.file){const from=path.resolve(fullStatic,record.file),to=path.resolve(lightStatic,record.file);if(!inside(from,fullStatic)||!inside(to,path.resolve(lightStatic)))throw Error('Unexpected public copy path.');fs.mkdirSync(path.dirname(to),{recursive:true});fs.copyFileSync(from,to);}
fs.writeFileSync(path.join(lightStatic,'_preview/documents.html'),'<!doctype html><html lang="en"><meta charset="utf-8"><meta name="robots" content="noindex,nofollow"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Document connection pending — website preview</title><main><h1>Documents are not connected in this preview</h1><p>This protected preview shows the website pages and photo galleries. Report and document viewing will be available after the private backend is connected.</p><a href="/">Return to the website preview</a></main></html>');
fs.writeFileSync(path.join(lightStatic,'_preview/documents.json'),JSON.stringify({error:'preview_documents_pending',message:'Document viewing is pending the private backend connection.'}));
const lightConfig=configuration(lightRecords,{light:true});fs.writeFileSync(path.join(lightDir,'.vercel/output/config.json'),JSON.stringify(lightConfig,null,2));fs.copyFileSync(path.join(full,'package.json'),path.join(lightDir,'package.json'));
const walk=dir=>fs.readdirSync(dir,{withFileTypes:true}).flatMap(e=>e.isDirectory()?walk(path.join(dir,e.name)):[path.join(dir,e.name)]);
function summary(directory,records,config,mode){const files=walk(path.join(directory,'.vercel/output'));return {directory,mode,htmlPages:records.filter(r=>r.type==='text/html').length,files:files.length,bytes:files.reduce((n,p)=>n+fs.statSync(p).size,0),routingRules:config.routes.length,privateOriginalsIncluded:false,adminBackendIncluded:false,documentsIncluded:mode==='complete-published-preview',requiresPreviewProtection:true};}
const result={full:summary(full,fullRecords,fullConfig,'complete-published-preview'),light:summary(lightDir,lightRecords,lightConfig,'pages-and-photos-preview')};fs.writeFileSync(path.join(lightDir,'PREVIEW-REPORT.json'),JSON.stringify({...result.light,records:lightRecords},null,2));fs.writeFileSync('.local/vercel/prepared-previews.json',JSON.stringify(result,null,2));console.log(JSON.stringify(result,null,2));
