<?php declare(strict_types=1);
namespace Amadablam;
use ProcessWire\ProcessWire;
const ROOT = __DIR__ . '/..';
function boot(): ProcessWire {
    static $instance;
    if($instance) return $instance;
    $cms=defined('AMHL_CMS_ROOT')?AMHL_CMS_ROOT:(getenv('AMHL_CMS_ROOT') ?: ROOT.'/.local/cms');
    require_once $cms.'/wire/core/ProcessWire.php';
    $config=ProcessWire::buildConfig($cms,'/');
    $config->internal=false;
    if(defined('AMHL_DEPLOYMENT'))Production::configuration($config);
    $instance=new ProcessWire($config);
    $instance->modules->get('ProcessPageView')->execute(false);
    return $instance;
}
function storage(): string {return defined('AMHL_STORAGE_ROOT')?AMHL_STORAGE_ROOT:(getenv('AMHL_STORAGE') ?: ROOT.'/.local/storage');}
function e(string|int|null $value): string {return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function owner(ProcessWire $wire): bool {return $wire->user->isLoggedin() && ($wire->user->isSuperuser() || $wire->user->hasPermission('amhl-manage'));}
function abort(int $status,string $message='Page not found'): never {http_response_code($status);header('Content-Type: text/plain; charset=utf-8');echo $message;exit;}
function csrf(ProcessWire $wire): string {return $wire->session->CSRF->renderInput();}
function requirePost(ProcessWire $wire): void {if(($_SERVER['REQUEST_METHOD']??'GET')!=='POST')abort(405);if(!owner($wire))abort(401,'Please sign in.');try{$wire->session->CSRF->validate();}catch(\Throwable){abort(403,'This form expired. Reload the page and try again.');}}
function redirect(string $path): never {header('Location: '.$path,true,303);exit;}
