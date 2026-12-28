<?php declare(strict_types=1);
namespace Amadablam;

final class Security {
 public static function within(string $path,string $root): bool {
  $root=rtrim(str_replace('\\','/',$root),'/').'/';$path=str_replace('\\','/',$path);
  return PHP_OS_FAMILY==='Windows'?str_starts_with(strtolower($path),strtolower($root)):str_starts_with($path,$root);
 }
 public static function headers(): void {
  header('X-Content-Type-Options: nosniff');header('Referrer-Policy: strict-origin-when-cross-origin');header('X-Frame-Options: DENY');
  header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
  header("Content-Security-Policy: default-src 'self'; script-src 'self' 'wasm-unsafe-eval'; worker-src 'self' blob:; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:; font-src 'self' data:; connect-src 'self'; frame-src https://www.google.com https://maps.google.com; frame-ancestors 'none'; object-src 'none'; base-uri 'self'; form-action 'self'");
  header('Cache-Control: no-store');
  if(!defined('AMHL_PUBLIC_INDEXING')||AMHL_PUBLIC_INDEXING!==true||preg_match('~^/(?:admin(?:/|$)|preview/|owner-setup/|api/|document/|download-document/|media-highlight-file/)~',parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)??'/'))header('X-Robots-Tag: noindex, nofollow');
  if(defined('AMHL_DEPLOYMENT')){if(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')header('Strict-Transport-Security: max-age=86400');}
 }
}
