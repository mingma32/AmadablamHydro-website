<?php declare(strict_types=1);
if(PHP_SAPI!=='cli')exit;
require dirname(__DIR__).'/app/bootstrap.php';require dirname(__DIR__).'/app/Repository.php';require dirname(__DIR__).'/app/Slideshow.php';
use Amadablam\{Repository,Slideshow,PublishedMedia};
$repo=new Repository(Amadablam\boot());$before=$repo->export();$seeds=[];
foreach(Slideshow::GROUPS as $slug=>$config){$seeds[$slug]=Slideshow::seed($slug);foreach($seeds[$slug]['slides'] as $s){$asset=$repo->asset($s['photoAssetId']);if(!$asset||$asset['kind']!=='image'||empty($asset['preview']))throw new RuntimeException('An existing slideshow viewing copy is unavailable.');}}
$checkpoint=Amadablam\ROOT.'/.local/checkpoints/slideshow-admin-before/content-before.json';if(!is_file($checkpoint))file_put_contents($checkpoint,json_encode($before,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));$created=[];
foreach(Slideshow::GROUPS as $slug=>$config)if(!$repo->get($config['key'])){$repo->create('slideshow',$config['key'],$config['label'],$seeds[$slug],true);$created[]=$config['key'];}
foreach($before['rows'] as $row){$actual=$repo->get($row['key']);unset($actual['_pageId']);if($actual!==$row)throw new RuntimeException('Existing content changed unexpectedly.');}
PublishedMedia::refresh($repo);echo json_encode(['created'=>$created,'preservedExistingContent'=>true,'existingPhotos'=>array_map(fn($d)=>count($d['slides']),$seeds)],JSON_PRETTY_PRINT).PHP_EOL;
