import fs from 'node:fs';
import assert from 'node:assert/strict';
import {createHash} from 'node:crypto';
import {spawnSync} from 'node:child_process';
import {createRequire} from 'node:module';
import {adToBs,bsToAd,data} from '../public/assets/calendar.js';
const require=createRequire(import.meta.url),upstream=require('@sbmdkl/nepali-date-converter');
const hash=createHash('sha256');let days=0,upstreamDays=0;
assert.deepEqual(data,JSON.parse(fs.readFileSync(new URL('../content/bs-calendar.json',import.meta.url),'utf8')));
for(let y=data.minYear;y<=data.maxYear;y++)for(let m=1;m<=12;m++)for(let d=1;d<=data.years[y][m-1];d++){
 const bs=`${y}-${String(m).padStart(2,'0')}-${String(d).padStart(2,'0')}`,ad=bsToAd(bs);assert.equal(adToBs(ad),bs);hash.update(`${bs}=${ad}\n`);days++;
 // Upstream AD input validation is documented through 2040 only.
 if(ad<='2040-12-31'){assert.equal(upstream.adToBs(ad),bs);assert.equal(upstream.bsToAd(bs),ad);upstreamDays++;}
}
for(const value of ['2082-02-32','2082-13-01','1977-12-30','2100-01-01'])assert.throws(()=>bsToAd(value));
for(const value of ['2025-02-29','2026-13-01','1921-04-12','2043-04-15'])assert.throws(()=>adToBs(value));
assert.equal(bsToAd('२०८२/०९/०१'),'2025-12-16');assert.equal(bsToAd(adToBs('2024-02-29')),'2024-02-29');
const php=process.env.AMHL_PHP_BIN||'C:/Users/Mingma/Amadablam-Hydro-Recovery/runtime/php/php.exe';
const run=spawnSync(php,['-c','.local/php.ini','scripts/check-calendar.php'],{cwd:new URL('..',import.meta.url),encoding:'utf8',windowsHide:true,maxBuffer:4*1024*1024});
if(run.status!==0)throw Error(run.stderr||'PHP calendar check failed');
const server=JSON.parse(run.stdout);assert.equal(server.days,days);assert.equal(server.digest,hash.digest('hex'));
const result={at:new Date().toISOString(),days,upstreamDays,timezone:process.env.TZ||'system',serverGroups:server.groups,checks:server.checks,browserAndServerAgree:true};
fs.writeFileSync(new URL('../.local/calendar-check.json',import.meta.url),JSON.stringify(result,null,2)+'\n');console.log(JSON.stringify(result,null,2));
