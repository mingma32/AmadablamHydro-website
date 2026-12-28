<?php declare(strict_types=1);
namespace Amadablam;
final class ImageHints {
 public static function refine(\DOMDocument $dom,\DOMXPath $xp,Repository $repo): void {
  $head=$dom->getElementsByTagName('head')->item(0);if($head&&!$xp->query('//link[@rel="preload" and @href="/assets/fonts/inter-latin.woff2"]')->length){$font=$dom->createElement('link');foreach(['rel'=>'preload','as'=>'font','type'=>'font/woff2','href'=>'/assets/fonts/inter-latin.woff2','crossorigin'=>'anonymous'] as $k=>$v)$font->setAttribute($k,$v);$head->appendChild($font);}
  foreach($xp->query('//img[@src]') as $image){$src=$image->getAttribute('src');$asset=null;if(str_starts_with($src,'/media/'))$asset=$repo->asset(substr(hash('sha256',$src),0,16));elseif(preg_match('~^/view-media/([a-f0-9]{16,24})/image$~D',$src,$m))$asset=$repo->asset($m[1]);$w=(int)($asset['width']??0);$h=(int)($asset['height']??0);
   if((!$w||!$h)&&str_starts_with($src,'/assets/')&&preg_match('/\.(?:png|jpe?g|webp|gif)$/i',$src)){$base=realpath(__DIR__.'/../public/assets');$file=$base?realpath($base.'/'.substr($src,8)):false;if($file&&Security::within($file,$base)){$size=@getimagesize($file);if($size){$w=$size[0];$h=$size[1];}}}
   if(!$image->hasAttribute('width')&&!$image->hasAttribute('height')&&$w>0&&$h>0){$image->setAttribute('width',(string)$w);$image->setAttribute('height',(string)$h);}
   if(!$image->hasAttribute('alt'))$image->setAttribute('alt',Seo::text((string)($asset['title']??''),180));
   $image->setAttribute('decoding','async');
  }
 }
}
