import fs from 'node:fs';
import path from 'node:path';
const pages=JSON.parse(fs.readFileSync('src/pages.json','utf8'));fs.mkdirSync('app/layouts',{recursive:true});
for(const page of pages)fs.copyFileSync(path.join('dist',page.path,'index.html'),`app/layouts/${page.id}.html`);
for(const [source,target]of [['document/index.html','document.html'],['404.html','404.html']])fs.copyFileSync(path.join('dist',source),path.join('app/layouts',target));
fs.copyFileSync('src/site.json','app/original-company.json');
fs.copyFileSync('src/pages.json','app/routes.json');
fs.mkdirSync('.local/cms/assets',{recursive:true});
for(const [source,target]of [['node_modules/trix/dist/trix.umd.min.js','trix.js'],['node_modules/trix/dist/trix.css','trix.css'],['node_modules/trix/LICENSE','trix-LICENSE.txt']])if(fs.existsSync(source))fs.copyFileSync(source,path.join('.local/cms/assets',target));
const generatedMedia=path.resolve('.local/cms/media'),destination=path.resolve('.local/storage/legacy-view-copies');
if(fs.existsSync(generatedMedia)&&!fs.existsSync(destination)){const allowed=path.resolve('.local/cms');if(path.dirname(generatedMedia)!==allowed||fs.lstatSync(generatedMedia).isSymbolicLink())throw new Error('Unexpected generated media path.');fs.renameSync(generatedMedia,destination);}
console.log('Prepared original-design layouts. Generated media copies are outside the public CMS folder.');
