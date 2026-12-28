import data from './bs-calendar.js';
const DAY=86400000;
export const digits=value=>String(value).trim().replace(/[०-९]/g,c=>String(c.charCodeAt(0)-0x966));
const iso=(y,m,d)=>`${y}-${String(m).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
function parts(value){const match=digits(value).match(/^(\d{4})[-/](\d{1,2})[-/](\d{1,2})$/);if(!match)throw Error('Enter a date as YYYY-MM-DD (year-month-day).');return match.slice(1).map(Number);}
export function ad(value){const [y,m,d]=parts(value),date=new Date(Date.UTC(y,m-1,d));if(y<100||date.getUTCFullYear()!==y||date.getUTCMonth()!==m-1||date.getUTCDate()!==d)throw Error('Choose a valid AD date.');return iso(y,m,d);}
export function bs(value){const [y,m,d]=parts(value);if(!data.years[y])throw Error(`BS conversion supports ${data.minYear}–${data.maxYear} only.`);if(m<1||m>12||d<1||d>data.years[y][m-1])throw Error('That day does not exist in the selected BS month.');return iso(y,m,d);}
export function bsToAd(value){const [y,m,d]=parts(bs(value));let offset=d-1;for(let year=data.minYear;year<y;year++)offset+=data.years[year].reduce((a,b)=>a+b,0);offset+=data.years[y].slice(0,m-1).reduce((a,b)=>a+b,0);return new Date(Date.parse(data.anchorAD+'T00:00:00Z')+offset*DAY).toISOString().slice(0,10);}
export function adToBs(value){const date=ad(value);if(date<data.minAD||date>data.maxAD)throw Error(`AD conversion supports ${data.minAD} through ${data.maxAD} only.`);let offset=(Date.parse(date+'T00:00:00Z')-Date.parse(data.anchorAD+'T00:00:00Z'))/DAY;for(let year=data.minYear;year<=data.maxYear;year++)for(let month=1;month<=12;month++){const days=data.years[year][month-1];if(offset<days)return iso(year,month,offset+1);offset-=days;}throw Error('Calendar data is incomplete.');}
export {data};
