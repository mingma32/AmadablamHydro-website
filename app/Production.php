<?php declare(strict_types=1);
namespace Amadablam;
require_once __DIR__.'/Security.php';

/** Explicit private roots and strict host/HTTPS handling; never a web installer. */
final class Production {
 public static function host(string $input,array $allowed): string {
  $input=strtolower($input);
  if(!preg_match('/^([a-z0-9.-]+)(?::(?:80|443))?$/D',$input,$m)||!in_array($m[1],$allowed,true))throw new \RuntimeException('Unexpected host.');
  return $m[1];
 }
 public static function roots(array $settings,string $documentRoot,string $application): array {
  $public=realpath($documentRoot);$app=realpath($application);$cms=realpath((string)($settings['cmsRoot']??''));$storage=realpath((string)($settings['storageRoot']??''));$assets=$public?realpath($public.'/assets'):false;
  if(!$public||!$app||!$cms||!$storage||!$assets)throw new \RuntimeException('Deployment directories unavailable.');
  foreach([$app,$cms,$storage] as $private)if($private===$public||Security::within($private,$public)||Security::within($public,$private))throw new \RuntimeException('Private directories must be outside the public document root.');
  if(!Security::within($assets,$public))throw new \RuntimeException('Assets must remain inside the public document root.');
  if(!is_file($cms.'/site/config.php')||!is_file($cms.'/wire/core/ProcessWire.php')||!is_writable($storage))throw new \RuntimeException('Private runtime is not provisioned.');
  return ['public'=>$public,'application'=>$app,'cms'=>$cms,'storage'=>$storage,'assets'=>$assets];
 }
 public static function configuration(object $config): void {
  if($config->debug||!$config->sessionCookieSecure)throw new \RuntimeException('Production session or debug settings are unsafe.');
 }
 public static function indexingAllowed(array $settings,string $host): bool {
  if(($settings['indexingApproved']??false)!==true)return false;
  if(!in_array($host,['amadablamhydro.com.np','www.amadablamhydro.com.np'],true))throw new \RuntimeException('Public indexing is not approved for a staging hostname.');
  return true;
 }
 public static function start(array $settings,string $application): void {
  if(($settings['configured']??false)!==true)throw new \RuntimeException('Deployment has not been configured.');
  $allowed=$settings['allowedHosts']??[];if(!is_array($allowed)||!$allowed)throw new \RuntimeException('Allowed hosts must be configured.');
  $host=self::host((string)($_SERVER['HTTP_HOST']??''),$allowed);$uri=(string)($_SERVER['REQUEST_URI']??'/');
  if(preg_match('/[\x00-\x20\x7f]/',$uri)||!str_starts_with($uri,'/')||str_starts_with($uri,'//'))throw new \RuntimeException('Invalid request.');
  // Forwarded headers are intentionally not trusted without a separately verified proxy configuration.
  if(empty($_SERVER['HTTPS'])||$_SERVER['HTTPS']==='off'){header('Location: https://'.$host.$uri,true,308);return;}
  if(PHP_VERSION_ID<80400)throw new \RuntimeException('PHP 8.4 or later is required.');
  foreach(['pdo_mysql','gd','fileinfo','mbstring','dom','intl','zip','sodium'] as $ext)if(!extension_loaded($ext))throw new \RuntimeException('A required extension is unavailable.');
  $roots=self::roots($settings,(string)($_SERVER['DOCUMENT_ROOT']??''),$application);
  define('AMHL_DEPLOYMENT',true);define('AMHL_PUBLIC_INDEXING',self::indexingAllowed($settings,$host));define('AMHL_CMS_ROOT',$roots['cms']);define('AMHL_STORAGE_ROOT',$roots['storage']);define('AMHL_ASSETS_ROOT',$roots['assets']);
  ini_set('display_errors','0');ini_set('zend.exception_ignore_args','1');ini_set('log_errors','1');ini_set('session.use_strict_mode','1');ini_set('session.use_only_cookies','1');ini_set('session.cookie_httponly','1');ini_set('session.cookie_secure','1');ini_set('session.cookie_samesite','Strict');
  require_once __DIR__.'/bootstrap.php';
  $wire=boot();self::configuration($wire->config);
  require_once __DIR__.'/RequestGate.php';RequestGate::dispatch();
 }
}
