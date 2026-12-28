<?php declare(strict_types=1);
namespace Amadablam;
/** Owner-confirmed deletion of saved content; original uploads remain separate. */
final class ContentDeletion {
 public function __construct(private Repository $repo,private Admin $admin) {}
 public static function link(string $key,string $part='record',string $item='',string $label='Delete permanently'): string {$query=http_build_query(['id'=>$key,'part'=>$part,'item'=>$item],'','&',PHP_QUERY_RFC3986);return '<a class="danger-link" href="/admin/delete/?'.e($query).'">'.e($label).'</a>';}
 public static function recordAllowed(array $row): bool {if(isset(PublicSite::TYPES[$row['type']])||$row['type']==='album')return true;if($row['type']!=='page')return false;$route=$row['draft']['route']??'';return $route!==''&&!isset(PublicSite::ROUTES[$route])&&!in_array($route,['/','/home/','/gallery/',...array_column(Leadership::TEAMS,'route')],true);}
 public function subject(string $key,string $part,string $item=''): array {
  if($part==='backup'){$file=(new Backup($this->repo))->path($key);return ['key'=>$key,'part'=>$part,'item'=>'','label'=>basename($file),'kind'=>'recovery archive','version'=>filesize($file).':'.filemtime($file),'return'=>'/admin/backups/'];}
  $row=$this->repo->get($key);if(!$row)throw new \InvalidArgumentException('This item is no longer available.');$result=['key'=>$key,'part'=>$part,'item'=>$item,'row'=>$row,'version'=>$row['updatedAt']];
  if($part==='record'){if(!self::recordAllowed($row))throw new \InvalidArgumentException('Use the dedicated editor to delete individual entries. Core settings and layout containers are kept.');return $result+['label'=>$row['title'],'kind'=>$row['type']==='page'?'website page':($row['type']==='album'?'gallery album':'content item'),'return'=>'/admin/?section='.rawurlencode(Admin::sectionFor($row['type']))];}
  $return='/admin/edit/?id='.rawurlencode($key);$collection=null;$matchKey='id';
  if($part==='member'&&$row['type']==='leadership'&&isset(Leadership::TEAMS[$key])){$collection='members';$return='/admin/'.$key.'/';}
  elseif($part==='village'&&$row['type']==='service-area'&&$key===ServiceArea::KEY){$collection='villages';$return='/admin/service-area/';}
  elseif($part==='slide'&&$row['type']==='slideshow'&&Slideshow::slug($key)!==null){$collection='slides';$return='/admin/slideshows/'.Slideshow::slug($key).'/';$visible=Slideshow::visible($row['live']??[]);if($row['state']==='published'&&count($visible)===1&&$visible[0]['id']===$item)throw new \InvalidArgumentException('Publish another visible photograph before permanently deleting the last published slider photo.');}
  elseif($part==='photo'&&(isset(PublicSite::TYPES[$row['type']])||$row['type']==='album')){$collection='photos';$matchKey='assetId';}
  elseif($part==='attachment'&&isset(PublicSite::TYPES[$row['type']])){foreach([$row['draft'],$row['live']] as $data)if(($data['assetId']??'')===$item){$asset=$this->repo->asset($item);return $result+['label'=>$asset['name']??'Attachment','kind'=>'attachment association','return'=>$return];}}
  if($collection!==null)foreach([$row['draft'],$row['live']] as $data)foreach($data[$collection]??[] as $entry)if(($entry[$matchKey]??'')===$item){$label=$entry['name']??$entry['caption']??'';if($label===''&&$part==='slide')$label=$entry['alt']??'';if($label==='')$label=$this->repo->asset($entry['assetId']??'none')['name']??'Photograph';return $result+['label'=>$label,'kind'=>$part==='photo'?'album/photo entry':($part==='member'?'person profile':($part==='slide'?'slider photo entry':'service village')),'return'=>$return];}
  throw new \InvalidArgumentException('This saved entry is unavailable. Save new entries before deleting them.');
 }
 public function screen(): string {
  $s=$this->subject((string)($_GET['id']??''),(string)($_GET['part']??'record'),(string)($_GET['item']??''));$body='<section class="delete-review"><h2>'.e($s['label']).'</h2><p>You are about to permanently delete this '.e($s['kind']).'.</p><p><strong>This cannot be undone through Archive or Revisions and recovery.</strong></p>';
  if($s['part']==='backup')$body.='<p>This deletes only the selected recovery archive. The working website and other archives are kept.</p>';else{$body.='<p>The saved item will be removed from the public website, dashboard and its revision history. For a profile, village or photo entry, it will also be removed from earlier versions of this section.</p><p>Uploaded files are retained separately to protect shared uses. Existing recovery archives and downloaded copies are not changed.</p>';if(($s['row']['type']??'')==='page')$body.='<p>The page address <strong>'.e($s['row']['draft']['route']??'').'</strong> will become unavailable, and its navigation link will be hidden.</p>';}
  $body.='<p>Unsaved edits in another tab are not included in this deletion.</p><form method="post" action="/admin/delete/">'.csrf($this->repo->wire).'<input type="hidden" name="id" value="'.e($s['key']).'"><input type="hidden" name="part" value="'.e($s['part']).'"><input type="hidden" name="item" value="'.e($s['item']).'"><input type="hidden" name="version" value="'.e($s['version']).'"><label>Type the exact name shown above to confirm<input name="confirmation" type="text" required autocomplete="off" maxlength="500"></label><label class="check"><input name="understand" type="checkbox" value="1" required> I understand this is permanent.</label><div class="actions"><a class="button" href="'.e($s['return']).'">Cancel and keep it</a><button class="danger" type="submit">Delete permanently</button></div></form></section>';
  return $this->admin->shell('Confirm permanent deletion',$body);
 }
 public function apply(string $key,string $part,string $item,string $version,string $confirmation,bool $understand): string {
  $s=$this->subject($key,$part,$item);if($version!==$s['version'])throw new \InvalidArgumentException('This item changed. Reopen the delete confirmation before continuing.');if(!$understand||trim($confirmation)!==trim($s['label']))throw new \InvalidArgumentException('Type the exact item name and confirm that deletion is permanent.');
  if($part==='backup'){$file=(new Backup($this->repo))->path($key);if(!unlink($file))throw new \RuntimeException('The recovery archive could not be deleted.');$this->repo->audit('permanent-delete-backup',$key);}
  elseif($part==='record')$this->repo->deletePermanently($key,$version);
  else $this->repo->purgePart($key,$part,$item,$version);
  return $s['return'];
 }
 public function post(): never {requirePost($this->repo->wire);$return=$this->apply((string)($_POST['id']??''),(string)($_POST['part']??'record'),(string)($_POST['item']??''),(string)($_POST['version']??''),(string)($_POST['confirmation']??''),isset($_POST['understand']));redirect($return.(str_contains($return,'?')?'&':'?').'deleted=1');}
}
