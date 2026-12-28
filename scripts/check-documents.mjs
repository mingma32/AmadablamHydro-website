import fs from 'node:fs';
import path from 'node:path';
import {getDocument} from 'pdfjs-dist/legacy/build/pdf.mjs';
const index=JSON.parse(fs.readFileSync('dist/assets/document-index.json','utf8'));
const results=[];
for(const item of index.filter(x=>x.type==='pdf')){
 let document,task;
 try{task=getDocument({data:new Uint8Array(fs.readFileSync(path.join('dist',decodeURIComponent(item.url)))),standardFontDataUrl:path.resolve('node_modules/pdfjs-dist/standard_fonts').replaceAll(path.sep,'/')+'/',cMapUrl:path.resolve('node_modules/pdfjs-dist/cmaps').replaceAll(path.sep,'/')+'/',cMapPacked:true,isEvalSupported:false,enableXfa:false,useWasm:false});document=await task.promise;const first=await document.getPage(1),last=await document.getPage(document.numPages);await first.getTextContent();if(document.numPages>1)await last.getTextContent();results.push({id:item.id,title:item.title,pages:document.numPages,result:'parsed-first-and-last-page'});}catch(error){results.push({id:item.id,title:item.title,result:'failed',reason:error.name});}finally{await task?.destroy?.();}
}
const summary={date:new Date().toISOString(),documents:results.length,passed:results.filter(x=>x.result!=='failed').length,failed:results.filter(x=>x.result==='failed').length,presentationPreviewsPending:index.filter(x=>x.type==='pptx').length,results};fs.mkdirSync('artifacts',{recursive:true});fs.writeFileSync('artifacts/document-checks.json',JSON.stringify(summary,null,2));console.log(JSON.stringify({documents:summary.documents,passed:summary.passed,failed:summary.failed,presentationPreviewsPending:summary.presentationPreviewsPending},null,2));if(summary.failed)process.exitCode=1;
