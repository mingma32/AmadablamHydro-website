<?php declare(strict_types=1);
use ProcessWire\WireDatabaseBackup;
$root=dirname(__DIR__);$local=$root.'/.local';
if(PHP_SAPI!=='cli')exit;
try {
 $secret=json_decode(file_get_contents($local.'/secrets.json'),true,512,JSON_THROW_ON_ERROR);
 $configured=is_file($local.'/database-configured');
 try{$rootDb=new PDO('mysql:host=127.0.0.1;port=13317;charset=utf8mb4','root',$configured?$secret['dbRootPassword']:'',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);}
 catch(PDOException $error){if(!$configured||is_file($local.'/cms-initialized'))throw $error;$rootDb=new PDO('mysql:host=127.0.0.1;port=13317;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);foreach($rootDb->query("SELECT Host FROM mysql.user WHERE User='root' AND Host IN ('localhost','127.0.0.1','::1')")->fetchAll(PDO::FETCH_COLUMN) as $host){$rootDb->exec("ALTER USER 'root'@".$rootDb->quote($host).' IDENTIFIED BY '.$rootDb->quote($secret['dbRootPassword']));}}
 if(!$configured){
  $rootDb->exec('CREATE DATABASE IF NOT EXISTS amadablam_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
  foreach(['127.0.0.1','localhost'] as $host){$account=$rootDb->quote($secret['dbUser']).'@'.$rootDb->quote($host);$rootDb->exec('CREATE USER IF NOT EXISTS '.$account.' IDENTIFIED BY '.$rootDb->quote($secret['dbPassword']));$rootDb->exec('GRANT ALL PRIVILEGES ON amadablam_cms.* TO '.$account);}
  $rootDb->exec("ALTER USER 'root'@'localhost' IDENTIFIED BY ".$rootDb->quote($secret['dbRootPassword']));
  file_put_contents($local.'/database-configured','configured');
 }
 $pdo=new PDO('mysql:host=127.0.0.1;port=13317;dbname=amadablam_cms;charset=utf8mb4',$secret['dbUser'],$secret['dbPassword'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 if(!$pdo->query("SHOW TABLES LIKE 'pages'")->fetchColumn()){
  require_once $local.'/processwire/wire/core/WireDatabaseBackup.php';
  $backup=new WireDatabaseBackup();$backup->setDatabase($pdo);
  $replace=['ENGINE=MyISAM'=>'ENGINE=InnoDB','CHARSET=utf8;'=>'CHARSET=utf8mb4;','CHARSET=utf8 COLLATE='=>'CHARSET=utf8mb4 COLLATE=','(255)'=>'(191)','(250)'=>'(191)'];
  if(!$backup->restoreMerge($local.'/processwire/wire/core/install.sql',$local.'/processwire/site-blank/install/install.sql',['findReplaceCreateTable'=>$replace]))throw new RuntimeException('Core schema import failed');
 }
 require_once $root.'/app/bootstrap.php';
 $wire=\Amadablam\boot();
 $admin=$wire->users->get($wire->config->superUserPageID);$admin->of(false);$admin->name='system-admin';$admin->pass=$secret['systemPassword'];$admin->email='info@amadablamhydro.com.np';$admin->roles->add($wire->roles->get('superuser'));$wire->users->save($admin);
 $adminRoot=$wire->pages->get($wire->config->adminRootPageID);$adminRoot->of(false);$adminRoot->name='admin';$wire->pages->save($adminRoot);
 $permission=$wire->permissions->get('amhl-manage');if(!$permission->id){$permission=$wire->permissions->add('amhl-manage');$permission->title='Manage Amadablam website content';$permission->save();}
 $role=$wire->roles->get('amhl-owner');if(!$role->id)$role=$wire->roles->add('amhl-owner');$role->permissions->add($permission);$role->permissions->add($wire->permissions->get('page-view'));$role->save();
 $user=$wire->users->get('name=owner');if(!$user->id){$user=$wire->users->add('owner');$user->pass=$secret['ownerPassword'];$user->email='info@amadablamhydro.com.np';$user->roles->add($role);$user->save();}
 $field=$wire->fields->get('amhl_data');if(!$field->id){$field=new \ProcessWire\Field();$field->type=$wire->modules->get('FieldtypeTextarea');$field->name='amhl_data';$field->label='Application content';$wire->fields->save($field);}
 foreach(['amhl_key','amhl_type'] as $name){$f=$wire->fields->get($name);if(!$f->id){$f=new \ProcessWire\Field();$f->type=$wire->modules->get('FieldtypeText');$f->name=$name;$f->label=$name;$wire->fields->save($f);}}
 $template=$wire->templates->get('amhl-data');if(!$template){$group=new \ProcessWire\Fieldgroup();$group->name='amhl-data';$group->add($wire->fields->get('title'));$group->add($wire->fields->get('amhl_key'));$group->add($wire->fields->get('amhl_type'));$group->add($field);$group->save();$template=new \ProcessWire\Template();$template->name='amhl-data';$template->fieldgroup=$group;$template->noParents=0;$wire->templates->save($template);}
 $parent=$wire->pages->get('template=amhl-data,name=amhl-store,include=all');if(!$parent->id){$parent=new \ProcessWire\Page();$parent->template=$template;$parent->parent=$wire->pages->get(1);$parent->name='amhl-store';$parent->title='Private application records';$parent->addStatus(\ProcessWire\Page::statusUnpublished);$parent->save();}
 file_put_contents($local.'/cms-initialized','initialized');
 echo 'Initialized a fresh CMS, private content schema and owner role. No credentials displayed.'.PHP_EOL;
} catch(Throwable $error){error_log((string)$error);fwrite(STDERR,'Local CMS setup failed; see the private local error log. Error class: '.get_class($error).PHP_EOL);exit(1);}
