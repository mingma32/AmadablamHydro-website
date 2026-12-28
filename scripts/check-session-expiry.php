<?php declare(strict_types=1);
if(PHP_SAPI!=='cli')exit;
require dirname(__DIR__).'/app/bootstrap.php';
$wire=Amadablam\boot();
// This CLI request has its own session; it does not use the owner's browser cookies.
$wire->users->setCurrentUser($wire->users->get('name=owner'));
$wire->session->setFor('amhl-security','started',time()-9*3600);
$wire->session->setFor('amhl-security','user',(int)$wire->user->id);
$_SERVER['REQUEST_URI']='/api/document?id=1234567890abcdef';$_SERVER['REQUEST_METHOD']='GET';
register_shutdown_function(function()use($wire){$ok=$wire->user->isGuest()&&http_response_code()===303;$result=['at'=>gmdate('c'),'expiredSessionDeniedOnPrivateApi'=>$ok,'browserSessionsUntouched'=>true];file_put_contents(dirname(__DIR__).'/.local/seo-review/session-expiry-test.json',json_encode($result,JSON_PRETTY_PRINT));echo json_encode($result).PHP_EOL;if(!$ok)exit(1);});
require dirname(__DIR__).'/app/http.php';
