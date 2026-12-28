<?php declare(strict_types=1);
namespace Amadablam;
final class StyleBundles {
 public static function refine(\DOMXPath $xp): void {
  $file=__DIR__.'/../content/style-bundles.json';if(!is_file($file))return;$config=json_decode(file_get_contents($file),true);
  foreach($config['groups']??[] as $group){$nodes=iterator_to_array($xp->query('//head/link[@rel="stylesheet"]'));$length=count($group['sources']);for($i=0;$i<=count($nodes)-$length;$i++){$match=true;for($j=0;$j<$length;$j++)if($nodes[$i+$j]->getAttribute('href')!==$group['sources'][$j]||!in_array($nodes[$i+$j]->getAttribute('media'),['','all'],true)){$match=false;break;}if(!$match)continue;$nodes[$i]->setAttribute('href',$group['href']);for($j=1;$j<$length;$j++)$nodes[$i+$j]->parentNode->removeChild($nodes[$i+$j]);break;}}
 }
}
