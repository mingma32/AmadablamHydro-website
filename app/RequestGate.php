<?php declare(strict_types=1);
namespace Amadablam;
require_once __DIR__.'/bootstrap.php';require_once __DIR__.'/Security.php';

/** Shared allowlist for the development router and production front controller. */
final class RequestGate {
 public static function path(string $uri): string {
  if(preg_match('/[\x00-\x20\x7f]/',$uri))throw new \InvalidArgumentException('Invalid request path.');
  $raw=parse_url($uri,PHP_URL_PATH);if(!is_string($raw))throw new \InvalidArgumentException('Invalid request path.');
  $path=rawurldecode($raw);
  if(!str_starts_with($path,'/')||str_starts_with($path,'//')||str_contains($path,'..')||str_contains($path,'\\')||preg_match('/[\x00-\x1f\x7f]/',$path))throw new \InvalidArgumentException('Invalid request path.');
  return $path;
 }
 public static function dispatch(): void {
  Security::headers();
  try{$path=self::path($_SERVER['REQUEST_URI']??'/');}catch(\InvalidArgumentException){abort(404);}
  $method=$_SERVER['REQUEST_METHOD']??'GET';if(!in_array($method,['GET','HEAD','POST'],true))abort(405);
  if($path==='/favicon.ico'){http_response_code(204);return;}
  if(in_array($path,['/robots.txt','/sitemap.xml'],true)){if(!in_array($method,['GET','HEAD'],true))abort(405);require_once __DIR__.'/Repository.php';require_once __DIR__.'/PublicSite.php';$seo=new Seo(new Repository(boot()));header('Content-Type: '.($path==='/robots.txt'?'text/plain':'application/xml').'; charset=utf-8');header('X-Robots-Tag: noindex, follow');if($method!=='HEAD')echo $path==='/robots.txt'?$seo->robots():$seo->sitemap();return;}
  if(in_array($method,['GET','HEAD'],true)&&(str_starts_with($path,'/media/')||str_starts_with($path,'/view-media/')||$path==='/api/document')){
   require_once __DIR__.'/PublishedMedia.php';try{if(PublishedMedia::serve($path))return;}catch(\Throwable){error_log('Published media index unavailable; checking CMS permissions.');}
  }
  if(str_starts_with($path,'/assets/')){
   if(!in_array($method,['GET','HEAD'],true))abort(405);
   $root=defined('AMHL_ASSETS_ROOT')?realpath(AMHL_ASSETS_ROOT):realpath(__DIR__.'/../.local/cms/assets');
   $file=$root?realpath($root.'/'.substr($path,8)):false;$ext=strtolower(pathinfo($path,PATHINFO_EXTENSION));
   $types=['css'=>'text/css','js'=>'text/javascript','mjs'=>'text/javascript','woff'=>'font/woff','woff2'=>'font/woff2','ttf'=>'font/ttf','png'=>'image/png','jpg'=>'image/jpeg','gif'=>'image/gif','svg'=>'image/svg+xml','wasm'=>'application/wasm','bcmap'=>'application/octet-stream','pfb'=>'application/octet-stream'];
   if(!$root||!$file||!Security::within($file,$root)||!is_file($file)||!isset($types[$ext]))abort(404);
   header('Content-Type: '.$types[$ext]);header('Cache-Control: no-cache');$etag='"'.sha1($file.':'.filemtime($file).':'.filesize($file)).'"';header('ETag: '.$etag);if(($_SERVER['HTTP_IF_NONE_MATCH']??'')===$etag){http_response_code(304);return;}header('Content-Length: '.filesize($file));if($method!=='HEAD')readfile($file);return;
  }
  require __DIR__.'/http.php';
 }
}
