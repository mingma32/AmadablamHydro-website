<?php namespace ProcessWire;
if(!defined('PROCESSWIRE'))die();
// Private production CMS configuration; requires independently provisioned credentials.
$private=dirname(__DIR__,2);
$secret=json_decode(file_get_contents($private.'/secrets.json'),true,512,JSON_THROW_ON_ERROR);
$config->dbHost=$secret['dbHost'];$config->dbPort=(int)($secret['dbPort']??3306);$config->dbName=$secret['dbName'];$config->dbUser=$secret['dbUser'];$config->dbPass=$secret['dbPassword'];
$config->dbCharset='utf8mb4';$config->dbEngine='InnoDB';$config->userAuthSalt=$secret['authSalt'];$config->tableSalt=$secret['tableSalt'];
unset($secret);
$deployment=require $private.'/deployment.php';
$config->httpHosts=$deployment['allowedHosts'];$config->timezone='Asia/Kathmandu';$config->debug=false;
$config->sessionName='amhlcms';$config->sessionCookieSecure=true;$config->sessionCookieSameSite='Strict';$config->sessionExpireSeconds=1800;
$config->useMarkupRegions=false;$config->prependTemplateFile='';$config->appendTemplateFile='';$config->templateCompile=false;$config->defaultAdminTheme='AdminThemeUikit';$config->usePageClasses=false;$config->installed=1780000000;
