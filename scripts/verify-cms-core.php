<?php declare(strict_types=1);
if(PHP_SAPI!=='cli')exit;
$root=dirname(__DIR__);$lock=json_decode(file_get_contents($root.'/app/cms-lock.json'),true);
$archive=$argv[1]??$root.'/.local/security-review/processwire-current-stable.zip';$zip=new ZipArchive();
try {
 if($zip->open($archive)!==true)throw new RuntimeException('Official source archive unavailable.');
 $prefix='processwire-'.$lock['commit'].'/wire/';$expected=[];$changed=[];$missing=[];$exact=0;$lineOnly=0;
 for($i=0;$i<$zip->numFiles;$i++){$entry=$zip->statIndex($i);$name=$entry['name'];if(!str_starts_with($name,$prefix)||str_ends_with($name,'/'))continue;$relative=substr($name,strlen($prefix));$expected[$relative]=true;$local=$root.'/.local/cms/wire/'.$relative;if(!is_file($local)){$missing[]=$relative;continue;}$official=$zip->getFromIndex($i);$actual=file_get_contents($local);if(hash_equals(hash('sha256',$official),hash('sha256',$actual)))$exact++;elseif(!str_contains($official,"\0")&&str_replace("\r\n","\n",$official)===str_replace("\r\n","\n",$actual))$lineOnly++;else $changed[]=$relative;}
 $extra=[];$base=$root.'/.local/cms/wire';foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base,FilesystemIterator::SKIP_DOTS)) as $file)if($file->isFile()){$relative=str_replace('\\','/',substr($file->getPathname(),strlen($base)+1));if(!isset($expected[$relative]))$extra[]=$relative;}
 if(count($expected)<2000)throw new RuntimeException('Archive does not match the pinned official commit.');
 $result=['at'=>gmdate('c'),'commit'=>$lock['commit'],'expectedFiles'=>count($expected),'exactMatches'=>$exact,'lineEndingOnly'=>$lineOnly,'changed'=>$changed,'missing'=>$missing,'extra'=>$extra];file_put_contents($root.'/.local/security-review/core-final.json',json_encode($result,JSON_PRETTY_PRINT));echo json_encode($result,JSON_PRETTY_PRINT).PHP_EOL;if($changed||$missing||$extra)exit(1);
}catch(Throwable $e){fwrite(STDERR,'Core verification failed: '.$e->getMessage().PHP_EOL);exit(1);}finally{$zip->close();}
