<?php declare(strict_types=1);
namespace Amadablam;
require_once __DIR__.'/DocumentAccess.php';

final class Seo {
 private array $config;
 public function __construct(private Repository $repo,private ?bool $indexingOverride=null){$this->config=json_decode(file_get_contents(__DIR__.'/../content/seo.json'),true,512,JSON_THROW_ON_ERROR);}
 public static function indexingEnabled(): bool {return defined('AMHL_DEPLOYMENT')&&defined('AMHL_PUBLIC_INDEXING')&&AMHL_PUBLIC_INDEXING===true;}
 public function enabled(): bool {return $this->indexingOverride??self::indexingEnabled();}
 public function origin(): string {return $this->config['origin'];}
 public function canonicalPath(string $path): string {return $this->config['aliases'][$path]??$path;}
 public static function key(string $path): string {return 'seo-'.substr(hash('sha256',$path),0,24);}
 public static function text(string $s,int $max=300): string {$s=html_entity_decode(strip_tags($s),ENT_QUOTES|ENT_HTML5,'UTF-8');return mb_substr(trim(preg_replace('/[\s\x{200B}\x{FEFF}]+/u',' ',$s)),0,$max);}
 public function imageURL(string $id): ?string {$asset=(new DocumentAccess($this->repo))->asset($id);return $asset&&$asset['kind']==='image'?$this->origin().'/view-media/'.$id.'/image':null;}
 public function validate(array $post): array {
  $result=['seoTitle'=>self::text((string)($post['seoTitle']??''),120),'seoDescription'=>self::text((string)($post['seoDescription']??''),320),'seoImageId'=>trim((string)($post['seoImageId']??'')),'seoNoindex'=>isset($post['seoNoindex'])];
  if($result['seoImageId']!==''&&!$this->imageURL($result['seoImageId']))throw new \InvalidArgumentException('Choose an approved public photograph for social sharing.');return $result;
 }
 private function changedAt(?array $row): ?string {if(!$row)return null;$at=$row['createdAt']??null;foreach($row['history']??[] as $event)if($event['action']==='publish')$at=$event['at'];return $at&&strtotime($at)!==false?gmdate('Y-m-d\TH:i:s\Z',strtotime($at)):null;}
 public function item(string $path,?array $override=null): ?array {
  $canonical=$this->canonicalPath($path);$row=null;$data=[];$name='';$indexable=true;$reason='';$type='page';
  if(isset($this->config['pages'][$canonical])){
   foreach(json_decode(file_get_contents(__DIR__.'/routes.json'),true) as $route)if($route['path']===$canonical){$row=$this->repo->get('page-'.$route['id']);$name=self::text($route['title']);break;}
   if($row&&($row['state']!=='published'||!is_array($row['live'])))return null;
   if(in_array($canonical,$this->repo->hiddenRoutes(),true))return null;
   [$title,$description]=$this->config['pages'][$canonical];
   if($canonical==='/rti/'){$indexable=false;$reason='Coming soon';}
   if(isset(PublicSite::ROUTES[$canonical])&&!$this->repo->published(PublicSite::ROUTES[$canonical])){$indexable=false;$reason='No published entries';}
  }elseif(preg_match('~^/updates/([a-zA-Z0-9_-]{1,80})/$~D',$canonical,$m)){
   $row=$this->repo->get($m[1]);if(!$row||$row['state']!=='published'||!is_array($row['live'])||!isset(PublicSite::TYPES[$row['type']]))return null;
   $data=$row['live'];$type=$row['type'];$name=self::text($data['title']??$row['title']);$title=$name.' | Amadablam Mini Hydro';
   $description=self::text((string)($data['description']??''),300);if(mb_strlen($description)<40)$description='Read this published '.mb_strtolower(PublicSite::TYPES[$type]).' update from Amadablam Mini Hydro Limited: '.$name.'.';
   if(mb_strlen(self::text(($data['body']??'').' '.($data['description']??''),10000))<80){$indexable=false;$reason='Brief attachment page; listing remains available';}
  }else return null;
  $saved=$this->repo->get(self::key($canonical));$settings=$override??($saved&&$saved['state']==='published'?($saved['live']??[]):[]);
  if(!empty($settings['seoTitle']))$title=$settings['seoTitle'];if(!empty($settings['seoDescription']))$description=$settings['seoDescription'];
  if(!empty($settings['seoNoindex'])){$indexable=false;$reason='Owner excluded from search';}
  $image=!empty($settings['seoImageId'])?$this->imageURL($settings['seoImageId']):null;
  if(!$image){$site=json_decode(file_get_contents(__DIR__.'/../src/site.json'),true);$image=$this->imageURL(substr(hash('sha256',$site['brandImages'][0]['src']),0,16));}
  $lastmod=$this->changedAt($row);$seoAt=$saved&&$saved['state']==='published'?$this->changedAt($saved):null;if($seoAt&&(!$lastmod||$seoAt>$lastmod))$lastmod=$seoAt;
  return ['path'=>$canonical,'url'=>$this->origin().$canonical,'name'=>$name?:$title,'title'=>self::text($title,160),'description'=>self::text($description,320),'indexable'=>$indexable,'reason'=>$reason,'image'=>$image,'lastmod'=>$lastmod,'type'=>$type,'data'=>$data];
 }
 public function catalog(bool $eligibleOnly=true): array {
  $paths=array_keys($this->config['pages']);foreach($this->repo->published(array_keys(PublicSite::TYPES)) as $row)$paths[]='/updates/'.$row['key'].'/';$items=[];
  foreach($paths as $path){$item=$this->item($path);if($item&&(!$eligibleOnly||$item['indexable']))$items[$item['path']]=$item;}return array_values($items);
 }
 public function sitemap(): string {
  $xml=new \DOMDocument('1.0','UTF-8');$xml->formatOutput=true;$root=$xml->createElementNS('http://www.sitemaps.org/schemas/sitemap/0.9','urlset');$xml->appendChild($root);
  if($this->enabled())foreach($this->catalog() as $item){$url=$xml->createElement('url');$url->appendChild($xml->createElement('loc',$item['url']));if($item['lastmod'])$url->appendChild($xml->createElement('lastmod',$item['lastmod']));$root->appendChild($url);}return $xml->saveXML();
 }
 public function robots(): string {
  if(!$this->enabled())return "User-agent: *\nDisallow: /\n";
  return "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /preview/\nDisallow: /owner-setup/\nDisallow: /api/\n\nSitemap: ".$this->origin()."/sitemap.xml\n";
 }
 private static function meta(\DOMDocument $dom,\DOMElement $head,string $key,string $value,bool $property=false): void {$m=$dom->createElement('meta');$m->setAttribute($property?'property':'name',$key);$m->setAttribute('content',$value);$head->appendChild($m);}
 private function graph(array $item): array {
  $site=json_decode(file_get_contents(__DIR__.'/../src/site.json'),true);$company=$this->repo->get('company-settings')['live']??$site;$root=$this->origin();$org=['@type'=>'Organization','@id'=>$root.'/#organization','name'=>$site['name'],'url'=>$root.'/','email'=>$company['email'],'telephone'=>$company['phone'],'address'=>['@type'=>'PostalAddress','streetAddress'=>$company['address'],'addressCountry'=>'NP'],'sameAs'=>array_column($site['socialLinks'],'href')];
  $logo=$site['brandImages'][0]['src']??'';$id=substr(hash('sha256',$logo),0,16);if((new DocumentAccess($this->repo))->asset($id))$org['logo']=$root.$logo;
  $website=['@type'=>'WebSite','@id'=>$root.'/#website','url'=>$root.'/','name'=>$site['name'],'publisher'=>['@id'=>$org['@id']],'inLanguage'=>'en'];
  $webpage=['@type'=>'WebPage','@id'=>$item['url'].'#webpage','url'=>$item['url'],'name'=>$item['title'],'description'=>$item['description'],'isPartOf'=>['@id'=>$website['@id']],'inLanguage'=>'en'];
  $crumbs=[['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>$root.'/']];if($item['path']!=='/')$crumbs[]=['@type'=>'ListItem','position'=>2,'name'=>$item['name'],'item'=>$item['url']];
  $nodes=[$org,$website,$webpage,['@type'=>'BreadcrumbList','@id'=>$item['url'].'#breadcrumbs','itemListElement'=>$crumbs]];
  if($item['type']==='news'&&mb_strlen(self::text($item['data']['body']??'',10000))>=80){$article=['@type'=>'NewsArticle','headline'=>$item['name'],'mainEntityOfPage'=>['@id'=>$webpage['@id']],'publisher'=>['@id'=>$org['@id']]];if(!empty($item['data']['publicationDate']))$article['datePublished']=$item['data']['publicationDate'];if($item['lastmod'])$article['dateModified']=$item['lastmod'];if($item['image'])$article['image']=[$item['image']];$nodes[]=$article;}
  return ['@context'=>'https://schema.org','@graph'=>$nodes];
 }
 public function refine(\DOMDocument $dom,\DOMXPath $xp,string $path,bool $preview=false): void {
  $head=$dom->getElementsByTagName('head')->item(0);if(!$head)return;$item=$preview?null:$this->item($path);
  foreach(iterator_to_array($xp->query('//head/meta[@name="description" or @name="robots" or starts-with(@property,"og:") or starts-with(@name,"twitter:")] | //head/link[@rel="canonical"] | //head/script[@type="application/ld+json"]')) as $node)$node->parentNode->removeChild($node);
  $canIndex=$item&&$item['indexable']&&$this->enabled();self::meta($dom,$head,'robots',$canIndex?'index, follow, max-image-preview:large':'noindex, follow');
  if(PHP_SAPI!=='cli')header('X-Robots-Tag: '.($canIndex?'index, follow':'noindex, follow'));
  if(!$item)return;$title=$dom->getElementsByTagName('title')->item(0);if(!$title){$title=$dom->createElement('title');$head->appendChild($title);}$title->textContent=$item['title'];self::meta($dom,$head,'description',$item['description']);
  $link=$dom->createElement('link');$link->setAttribute('rel','canonical');$link->setAttribute('href',$item['url']);$head->appendChild($link);
  foreach(['og:type'=>$item['type']==='news'?'article':'website','og:site_name'=>$this->config['brand'],'og:title'=>$item['title'],'og:description'=>$item['description'],'og:url'=>$item['url'],'og:locale'=>'en_US'] as $k=>$v)self::meta($dom,$head,$k,$v,true);
  self::meta($dom,$head,'twitter:card',$item['image']?'summary_large_image':'summary');self::meta($dom,$head,'twitter:title',$item['title']);self::meta($dom,$head,'twitter:description',$item['description']);if($item['image']){self::meta($dom,$head,'og:image',$item['image'],true);self::meta($dom,$head,'twitter:image',$item['image']);}
  $schema=$dom->createElement('script');$schema->setAttribute('type','application/ld+json');$schema->appendChild($dom->createTextNode(json_encode($this->graph($item),JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_THROW_ON_ERROR)));$head->appendChild($schema);
 }
}
