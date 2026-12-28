import fs from 'node:fs';
import path from 'node:path';
import net from 'node:net';
import {spawn} from 'node:child_process';
const root=process.cwd(),local=path.join(root,'.local');
const php=process.env.AMHL_PHP_BIN||'C:/Users/Mingma/Amadablam-Hydro-Recovery/runtime/php/php.exe';
const maria=process.env.AMHL_MARIADB_BIN||'C:/Users/Mingma/Amadablam-Hydro-Recovery/runtime/mariadb-11.4.14-winx64/bin/mysqld.exe';
if(!fs.existsSync(path.join(local,'cms-initialized'))||!fs.existsSync(php))throw new Error('The isolated local CMS must be configured before starting. See LOCAL-CMS-OPERATIONS.md.');
const listening=port=>new Promise(resolve=>{const client=net.createConnection({host:'127.0.0.1',port});client.setTimeout(1000);client.once('connect',()=>{client.destroy();resolve(true);});client.once('error',()=>resolve(false));client.once('timeout',()=>{client.destroy();resolve(false);});});
function background(binary,args,name){const out=fs.openSync(path.join(local,'logs',name+'-output.log'),'a'),err=fs.openSync(path.join(local,'logs',name+'-server.log'),'a');const child=spawn(binary,args,{cwd:root,detached:true,windowsHide:true,stdio:['ignore',out,err],env:{...process.env,AMHL_ALLOW_OWNER_SETUP:fs.existsSync(path.join(local,'owner-initialized'))?'0':'1'}});child.on('error',()=>console.error('Could not start '+name+'. Check the private local logs.'));child.unref();fs.closeSync(out);fs.closeSync(err);return child.pid;}
if(!await listening(13317)){if(!fs.existsSync(maria))throw new Error('The fresh local MariaDB runtime is missing.');background(maria,['--defaults-file='+path.join(local,'mariadb.ini'),'--console'],'database');for(let i=0;i<20&&!await listening(13317);i++)await new Promise(resolve=>setTimeout(resolve,500));if(!await listening(13317))throw new Error('The separate local database could not start.');}
if(!await listening(17868))background(php,['-c',path.join(local,'php.ini'),'-S','127.0.0.1:17868','-t',path.join(local,'cms'),path.join(root,'app/router.php')],'preview');
console.log('Local CMS website: http://127.0.0.1:17868/');
console.log('Owner dashboard: http://127.0.0.1:17868/admin/');
if(!fs.existsSync(path.join(local,'owner-initialized')))console.log('One-time owner password setup: http://127.0.0.1:17868/owner-setup/');
console.log('Localhost only. No Hostinger or DNS changes. Private logs are in .local/logs.');
