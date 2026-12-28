/** Regenerate the shared table after npm ci; installation scripts are unnecessary. */
import fs from 'node:fs';
const root=new URL('../',import.meta.url);
const pkg=JSON.parse(fs.readFileSync(new URL('node_modules/@sbmdkl/nepali-date-converter/package.json',root),'utf8'));
if(pkg.version!=='2.0.5')throw Error('Review calendar changes before changing the pinned data version.');
const config=fs.readFileSync(new URL('node_modules/@sbmdkl/nepali-date-converter/src/config.ts',root),'utf8'),years={};
for(const match of config.matchAll(/^BS\[(\d{4})\] = \[([\d, ]+)\];$/gm)){const row=match[2].split(',').map(s=>Number(s.trim())),y=Number(match[1]);if(row.shift()!==y||row.length!==12||row.some(n=>n<29||n>32))throw Error('Invalid calendar row.');years[y]=row;}
const keys=Object.keys(years).map(Number);if(keys.length!==122||keys.some((y,i)=>y!==1978+i))throw Error('Incomplete calendar table.');
const total=Object.values(years).flat().reduce((a,b)=>a+b,0),anchorAD='1921-04-13',maxAD=new Date(Date.parse(anchorAD+'T00:00:00Z')+(total-1)*86400000).toISOString().slice(0,10);
const data={source:'@sbmdkl/nepali-date-converter',version:pkg.version,license:'MIT',url:'https://github.com/sbmdkl/nepali-date-converter',minYear:1978,maxYear:2099,anchorAD,minAD:anchorAD,maxAD,years};
fs.writeFileSync(new URL('content/bs-calendar.json',root),JSON.stringify(data,null,2)+'\n');
fs.writeFileSync(new URL('public/assets/bs-calendar.js',root),'// Calendar month lengths: @sbmdkl/nepali-date-converter 2.0.5 (MIT). See vendor-licenses.\nexport default '+JSON.stringify(data)+';\n');
console.log('Shared BS calendar data rebuilt.');
