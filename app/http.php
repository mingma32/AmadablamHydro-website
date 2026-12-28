<?php declare(strict_types=1);
namespace Amadablam;
require_once __DIR__.'/bootstrap.php';require_once __DIR__.'/Repository.php';require_once __DIR__.'/Media.php';require_once __DIR__.'/PublicSite.php';require_once __DIR__.'/Admin.php';require_once __DIR__.'/Backup.php';require_once __DIR__.'/DocumentAccessAdmin.php';require_once __DIR__.'/SlideshowAdmin.php';require_once __DIR__.'/ServiceAreaAdmin.php';require_once __DIR__.'/LeadershipAdmin.php';
require_once __DIR__.'/Security.php';require_once __DIR__.'/SeoAdmin.php';require_once __DIR__.'/AccountSecurity.php';Security::headers();
try {
 $path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH);$path=rawurldecode($path);$wire=boot();AccountSecurity::sessionLimit($wire);$repo=new Repository($wire);$media=new Media($repo);$site=new PublicSite($repo);$admin=new Admin($repo,$media,$site);$leadershipAdmin=new LeadershipAdmin($repo,$media,$site,$admin);$slideshowAdmin=new SlideshowAdmin($repo,$media,$admin);$serviceAdmin=new ServiceAreaAdmin($repo,$media,$site,$admin);$backup=new Backup($repo);$method=$_SERVER['REQUEST_METHOD']??'GET';
 if($path==='/owner-setup/'){
  if(defined('AMHL_DEPLOYMENT'))abort(404);
  if(is_file(ROOT.'/.local/owner-initialized')&&in_array($_SERVER['REMOTE_ADDR']??'',['127.0.0.1','::1'],true))redirect('/admin/');
  if(getenv('AMHL_ALLOW_OWNER_SETUP')!=='1'||!in_array($_SERVER['REMOTE_ADDR']??'',['127.0.0.1','::1'],true))abort(404);
  $message='';if($method==='POST'){try{$wire->session->CSRF->validate();$password=(string)($_POST['password']??'');if(strlen($password)<14||$password!==(string)($_POST['confirm']??''))throw new \InvalidArgumentException('Use matching passwords of at least 14 characters.');$user=$wire->users->get('name=owner');$user->of(false);$user->pass=$password;$wire->users->save($user);file_put_contents(ROOT.'/.local/owner-initialized',gmdate('c'));unset($password);redirect('/admin/');}catch(\Throwable){$message='<p role="alert">Use matching passwords of at least 14 characters, and reload if the form expired.</p>';}}
  echo $admin->shell('Set your local owner password',$message.'<p>This one-time form works only on this computer. Your login name is <strong>owner</strong>. Choose a unique password and save it in your password manager.</p><form method="post">'.csrf($wire).'<label>New password<input name="password" type="password" autocomplete="new-password" minlength="14" required></label><label>Repeat password<input name="confirm" type="password" autocomplete="new-password" minlength="14" required></label><button class="primary">Save password</button></form>');exit;
 }
 if(str_starts_with($path,'/admin')){
  if(!owner($wire)){if($path!=='/admin/'&&$path!=='/admin')redirect('/admin/');$login=$wire->modules->get('ProcessLogin');$login->setLoginURL('/admin/');$login->tfaRememberDays=0;echo $admin->shell('Owner login',preg_replace('~<script\b[^>]*>.*?</script>~is','',$login->execute()));exit;}
  if($path==='/admin/security/start/')(new AccountSecurity($repo,$admin))->start();
  if($path==='/admin/security/confirm/')(new AccountSecurity($repo,$admin))->confirm();
  if(in_array($path,['/admin/security/','/admin/security/enroll/'],true)){if(!in_array($method,['GET','HEAD'],true))abort(405);$security=new AccountSecurity($repo,$admin);echo $path==='/admin/security/'?$security->screen():$security->enroll();exit;}
  if($path==='/admin/seo/save/') (new SeoAdmin($repo,$admin))->save();
  if($path==='/admin/seo/'){if(!in_array($method,['GET','HEAD'],true))abort(405);echo (new SeoAdmin($repo,$admin))->screen();exit;}
  if($path==='/admin/delete/'){$deletion=new ContentDeletion($repo,$admin);if($method==='POST')$deletion->post();if(!in_array($method,['GET','HEAD'],true))abort(405);echo $deletion->screen();exit;}
  if($path==='/admin/logout/'){requirePost($wire);$wire->session->logout();redirect('/admin/');}
  if(preg_match('~^/admin/(board-members|management-team)/(save/|restore/)?$~D',$path,$leadershipRoute)){if(($leadershipRoute[2]??'')==='save/')$leadershipAdmin->save($leadershipRoute[1]);if(($leadershipRoute[2]??'')==='restore/')$leadershipAdmin->restore($leadershipRoute[1]);echo $leadershipAdmin->screen($leadershipRoute[1]);exit;}
  if($path==='/admin/slideshows/'){echo $slideshowAdmin->index();exit;}
  if(preg_match('~^/admin/slideshows/(home|at-a-glance)/(save/|restore/)?$~D',$path,$sliderRoute)){if(($sliderRoute[2]??'')==='save/')$slideshowAdmin->save($sliderRoute[1]);if(($sliderRoute[2]??'')==='restore/')$slideshowAdmin->restore($sliderRoute[1]);echo $slideshowAdmin->screen($sliderRoute[1]);exit;}
  if($path==='/admin/service-area/save/')$serviceAdmin->save();
  if($path==='/admin/service-area/restore/')$serviceAdmin->restore();
  if($path==='/admin/save/')$admin->save();
  if($path==='/admin/archive/')$admin->changeArchive();
  if($path==='/admin/unarchive/')$admin->changeArchive(true);
  if($path==='/admin/restore/'){requirePost($wire);$repo->restoreDraft((string)($_POST['id']??''),(int)($_POST['revision']??-1));redirect('/admin/edit/?id='.rawurlencode((string)$_POST['id']));}
  if($path==='/admin/original/')$media->serve((string)($_GET['id']??''),'image',true);
  if($path==='/admin/backup-create/'){requirePost($wire);$backup->create();redirect('/admin/backups/');}
  if($path==='/admin/backup-download/'){$file=$backup->path((string)($_GET['id']??''));header('Content-Type: application/zip');header('Content-Disposition: attachment; filename="'.basename($file).'"');header('Content-Length: '.filesize($file));readfile($file);exit;}
  if($path==='/admin/backup-test/'){requirePost($wire);$stage=$backup->stage($backup->path((string)($_POST['id']??'')));$result=$backup->restoreIsolated($stage);echo $admin->shell('Recovery verified','<p>Restored '.e($result['rows']).' content records into a separate private CMS store and verified '.e($result['files']).' files. The working website is unchanged.</p><p><a href="/admin/backups/">Back to backups</a></p>');exit;}
  echo match($path){'/admin/','/admin'=>$admin->dashboard(),'/admin/edit/'=>$admin->edit(),'/admin/documents/'=>(new DocumentAccessAdmin($repo,$admin))->screen(),'/admin/service-area/'=>$serviceAdmin->screen(),'/admin/backups/'=>$admin->shell('Backups and recovery',$backup->screen()),default=>abort(404)};exit;
 }
 if($method!=='GET'&&$method!=='HEAD')abort(405);
 if($path==='/download-document/')$media->serveDownload((string)($_GET['id']??''));
 if($path==='/media-highlight-file/')$media->serveHighlight((string)($_GET['id']??''));
 if($path==='/api/document'){header('Content-Type: application/json; charset=utf-8');echo json_encode($media->manifest((string)($_GET['id']??'')),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);exit;}
 if(preg_match('~^/view-media/([a-f0-9]{16,24})/(image|[1-9]\d{0,3})$~D',$path,$match))$media->serve($match[1],$match[2]);
 if(str_starts_with($path,'/media/')){$id=substr(hash('sha256',$path),0,16);$asset=$repo->asset($id);if(!$asset||$asset['kind']!=='image')abort(404);$media->serve($id);}
 $preview=null;if($path==='/preview/'){if(!owner($wire))abort(404);$preview=$repo->get((string)($_GET['id']??''));if(!$preview||$preview['type']==='asset')abort(404);header('X-Robots-Tag: noindex, nofollow');}
 header('Content-Type: text/html; charset=utf-8');echo $site->render($path,$preview);
} catch(\InvalidArgumentException $error){http_response_code(422);if(isset($admin))echo $admin->shell('Please check the form','<p role="alert" class="error">'.e($error->getMessage()).'</p><p>Use your browser’s Back button to review your entries. The public version was not changed.</p>');else abort(422,'Invalid request.');}
catch(\Throwable $error){error_log((string)$error);abort(500,'The page could not be loaded. Please contact the website owner.');}
