<?php declare(strict_types=1);
if(PHP_SAPI!=='cli')exit;
require dirname(__DIR__).'/app/Production.php';require dirname(__DIR__).'/app/RequestGate.php';
use Amadablam\{Production,RequestGate,Security};
function ensure(bool $ok,string $why): void {if(!$ok)throw new RuntimeException($why);}
function rejects(callable $fn): void {try{$fn();}catch(RuntimeException|InvalidArgumentException){return;}throw new RuntimeException('Unsafe deployment setting was accepted.');}
try {
 $checks=[];
 ensure(Production::indexingAllowed([], 'staging.example')===false,'Staging indexing default changed.');ensure(Production::indexingAllowed(['indexingApproved'=>true],'amadablamhydro.com.np'),'Approved canonical domain rejected.');rejects(fn()=>Production::indexingAllowed(['indexingApproved'=>true],'staging.example'));$checks['indexing-requires-approval-and-production-host']=true;
 Production::configuration((object)['debug'=>false,'sessionCookieSecure'=>true]);rejects(fn()=>Production::configuration((object)['debug'=>true,'sessionCookieSecure'=>true]));rejects(fn()=>Production::configuration((object)['debug'=>false,'sessionCookieSecure'=>false]));$checks['unsafe-config-rejected-before-session-creation']=true;
 ensure(Production::host('AMADABLAMHYDRO.COM.NP:443',['amadablamhydro.com.np'])==='amadablamhydro.com.np','Approved host rejected.');
 foreach(['evil.example','amadablamhydro.com.np.evil.example','user@amadablamhydro.com.np','amadablamhydro.com.np:8080',"amadablamhydro.com.np\r\nX-Test: yes"] as $host)rejects(fn()=>Production::host($host,['amadablamhydro.com.np']));$checks['host-allowlist']=true;
 foreach(['/../private','/assets/%2e%2e/private','/assets/%5cprivate',"/assets/a\0b",'//external.example','/assets/%00file',"/\r\nfile"] as $uri)rejects(fn()=>RequestGate::path($uri));
 ensure(RequestGate::path('/monthly-report/?year=2083')==='/monthly-report/','Valid route rejected.');$checks['request-path-validation']=true;
 ensure(Security::within('/srv/private/previews/a.jpg','/srv/private')&&!Security::within('/srv/private-other/a.jpg','/srv/private'),'Directory prefix check failed.');$checks['directory-boundary-checks']=true;
 $report=json_decode(file_get_contents(dirname(__DIR__).'/.local/security-review/production-package.json'),true);$base=$report['directory'];
 rejects(fn()=>Production::roots(['cmsRoot'=>$base.'/amhl-private/cms','storageRoot'=>$base.'/amhl-private/storage'],$base.'/public_html',$base.'/amhl-private/application'));$checks['unprovisioned-cms-fails-closed']=true;
 rejects(fn()=>Production::roots(['cmsRoot'=>$base.'/public_html','storageRoot'=>$base.'/public_html'],$base.'/public_html',$base.'/amhl-private/application'));$checks['public-private-overlap-rejected']=true;
 rejects(fn()=>Production::start(['configured'=>false],$base.'/amhl-private/application'));$checks['unconfigured-deployment-fails-closed']=true;
 $_SERVER['HTTP_HOST']='amadablamhydro.com.np';$_SERVER['REQUEST_URI']='/contact/?from=header';$_SERVER['HTTPS']='off';
 Production::start(['configured'=>true,'allowedHosts'=>['amadablamhydro.com.np']],$base.'/amhl-private/application');ensure(http_response_code()===308,'HTTP request did not require HTTPS.');$checks['https-redirect-before-session-start']=true;
 $_SERVER['HTTP_HOST']='evil.example';rejects(fn()=>Production::start(['configured'=>true,'allowedHosts'=>['amadablamhydro.com.np']],$base.'/amhl-private/application'));$checks['untrusted-host-cannot-redirect']=true;
 $manifest=json_decode(file_get_contents($base.'/PACKAGE-MANIFEST.json'),true);$php=[];$forbidden=[];
 foreach($manifest['files'] as $item){$path=$item['path'];ensure(hash_file('sha256',$base.'/'.$path)===$item['sha256'],'Staging package file differs from manifest.');if(str_starts_with($path,'public_html/')&&preg_match('/\.php$/i',$path))$php[]=$path;if(preg_match('~(?:^|/)(?:secrets\.json|deployment\.php|\.env)(?:/|$)~',$path))$forbidden[]=$path;}
 ensure($php===['public_html/index.php']&&$forbidden===[]&&$manifest['credentialsIncluded']===false&&$manifest['contentMigrated']===false,'Staging package contains unexpected private material.');$checks['staging-package-manifest-and-separation']=true;
 $index=file_get_contents(dirname(__DIR__).'/deployment/public_html/index.php');ensure(!str_contains($index,'secrets.json'),'Public controller handles credentials directly.');$http=file_get_contents(dirname(__DIR__).'/app/http.php');ensure(str_contains($http,"if(defined('AMHL_DEPLOYMENT'))abort(404);"),'Owner setup can run in deployment.');$checks['web-setup-disabled-in-deployment']=true;
 $result=['at'=>gmdate('c'),'groups'=>count($checks),'filesVerified'=>count($manifest['files']),'checks'=>$checks];file_put_contents(dirname(__DIR__).'/.local/security-review/production-check.json',json_encode($result,JSON_PRETTY_PRINT));echo json_encode($result,JSON_PRETTY_PRINT).PHP_EOL;
}catch(Throwable $e){fwrite(STDERR,'Production preparation checks failed: '.$e->getMessage().PHP_EOL);exit(1);}
