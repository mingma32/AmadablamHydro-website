import fs from 'node:fs';
import path from 'node:path';
import crypto from 'node:crypto';
import {parseFragment,serializeOuter} from 'parse5';
const site=JSON.parse(fs.readFileSync('src/site.json','utf8'));
const manifest=JSON.parse(fs.readFileSync('src/pages.json','utf8'));
const attr=(n,k)=>n.attrs?.find(a=>a.name===k)?.value;
const walk=n=>[n,...(n.childNodes||[]).flatMap(walk)];
const text=n=>n.nodeName==='#text'?n.value:(n.childNodes||[]).map(text).join(' ');
const tidy=n=>text(n).replace(/\s+/g,' ').trim();
const has=(n,c)=>(attr(n,'class')||'').split(/\s+/).includes(c);
const id=value=>crypto.createHash('sha256').update(value).digest('hex').slice(0,16);
const months=['January','February','March','April','May','June','July','August','September','October','November','December'];
const records=[],albums=[],pages=[];const seen=new Set();
for(const page of manifest){const root=parseFragment(fs.readFileSync(path.join('src/pages',page.source),'utf8'));const nodes=walk(root);
 pages.push({legacyId:page.id,route:page.path,title:page.title,templateSource:page.source,status:'published',provenance:'Reviewed recovered published page',editableTextBlocks:nodes.filter(n=>has(n,'elementor-widget-text-editor')).map((node,i)=>({key:`text-${i+1}`,label:`Content section ${i+1}`,originalHTML:serializeOuter(node),plainText:tidy(node)}))});
 if([1903,1906,1909,1861,1503,1912].includes(page.id)){for(const node of nodes.filter(n=>n.tagName==='a')){const url=attr(node,'href')||'';if(!/^\/media\/.+\.(pdf|pptx|jpe?g|png|webp)$/i.test(url)||seen.has(url))continue;seen.add(url);const title=tidy(node)||path.posix.basename(url);const type=page.id===1903?'monthly-report':page.id===1906?'quarterly-report':page.id===1909?'annual-report':page.id===1503?'vacancy':page.id===1912?'media-highlight':'notice';const year=title.match(/\b20\d{2}\b/)?.[0]||null;const month=months.findIndex(m=>title.toLowerCase().includes(m.toLowerCase()));records.push({id:id(type+url),type,title,description:'',status:'published',pinned:false,publicationDate:null,displayDate:null,calendar:null,reportYear:year,reportMonth:month>=0?month+1:null,originalRelativePath:decodeURIComponent(url).replace(/^\//,''),format:path.posix.extname(url).slice(1).toLowerCase(),legacyPage:page.path,provenance:'Previously published link in reviewed reference; publication date not inferred from upload folder.'});}}
 if(page.id===3161){for(const album of nodes.filter(n=>has(n,'amhl-album'))){const heading=walk(album).find(n=>n.tagName==='h2');const button=walk(album).find(n=>attr(n,'data-gallery'));const title=heading?tidy(heading):'Project photographs';const photos=JSON.parse(attr(button,'data-gallery')||'[]').map((photo,i)=>({order:i+1,originalRelativePath:decodeURIComponent(photo.src).replace(/^\//,''),caption:'',alt:photo.alt||title}));albums.push({id:id(title),title,status:'published',description:'',photos,provenance:'Original reviewed gallery album'});}}
}
const output={schemaVersion:1,site,records,albums,pages,requirements:{backendSelected:false,administratorImplemented:false,privateOriginalsImplemented:false,newPublicationDateRequired:true,publicStatus:'published',datePolicy:'Preserve supplied calendar labels; no automatic calendar conversion or dates inferred from folders.',viewingPolicy:'No download/print buttons; store private originals separately and generate public derivatives where supported.'}};
fs.mkdirSync('content',{recursive:true});fs.writeFileSync('content/import-seed.json',JSON.stringify(output,null,2));console.log(JSON.stringify({pages:pages.length,records:records.length,albums:albums.length,photos:albums.reduce((sum,a)=>sum+a.photos.length,0),missingPublicationDates:records.filter(r=>!r.publicationDate).length},null,2));
