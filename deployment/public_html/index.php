<?php declare(strict_types=1);
ini_set('display_errors','0');
// Only this front controller and reviewed static assets belong in public_html.
$private=dirname(__DIR__).'/amhl-private';
try {
 if(!is_file($private.'/deployment.php'))throw new RuntimeException('Private deployment settings are missing.');
 $settings=require $private.'/deployment.php';
 if(!is_array($settings))throw new RuntimeException('Deployment settings are invalid.');
 require $private.'/application/app/Production.php';
 \Amadablam\Production::start($settings,$private.'/application');
}catch(Throwable $error){error_log('Amadablam production startup blocked: '.get_class($error));http_response_code(503);header('Content-Type: text/plain; charset=utf-8');header('Cache-Control: no-store');header('X-Robots-Tag: noindex, nofollow');header('X-Content-Type-Options: nosniff');echo 'The website is undergoing maintenance. Please try again later.';}
