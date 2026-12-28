<?php declare(strict_types=1);
namespace Amadablam;
final class DocumentAccessAdmin {
 public function __construct(private Repository $repo,private Admin $admin){}
 public function screen(): string {
  if(!owner($this->repo->wire))abort(404);$policy=new DocumentAccess($this->repo);$out='<p>Review publication and download permissions here. Open an entry to change its classification, save a draft, preview, and publish the approved version. Original uploads remain private. Shared files follow the most restrictive published classification.</p><table><thead><tr><th>Published attachment</th><th>Section / purpose</th><th>Effective access</th><th>Action</th></tr></thead><tbody>';$used=[];
  foreach($this->repo->all() as $row){if($row['type']==='asset'||$row['state']!=='published'||empty($row['live']['assetId']))continue;$id=$row['live']['assetId'];$asset=$policy->asset($id,true);if(!$asset)continue;$used[$id]=true;$out.='<tr><td>'.e($row['live']['title']??$row['title']).'</td><td>'.e(PublicSite::TYPES[$row['type']]??$row['type']).'<br>'.e(DocumentAccess::ROLES[DocumentAccess::role($row,$asset)]??'Document').'</td><td>'.e(DocumentAccess::CLASSES[$asset['_access']]).'</td><td><a href="/admin/edit/?id='.e($row['key']).'">Review entry</a></td></tr>';}
  $out.='</tbody></table><h2>Retained documents without an active entry</h2><p>The two existing public policy references retain public viewing. Other retained documents remain private. This list reads metadata only. Quarantined or suspicious originals must remain untouched; publish a separately reviewed replacement through the normal editor.</p><table><thead><tr><th>Document ID</th><th>Type</th><th>Access</th></tr></thead><tbody>';
  foreach($this->repo->all() as $row){if($row['type']!=='asset')continue;$a=$row['draft'];if(isset($used[$a['id']])||$a['kind']==='image')continue;$effective=$policy->asset($a['id'],true);$out.='<tr><td>'.e($a['id']).'</td><td>'.e($a['kind']).'</td><td>'.e(DocumentAccess::CLASSES[$effective['_access']??DocumentAccess::PRIVATE_RESTRICTED]).'</td></tr>';}
  return $this->admin->shell('Document access review',$out.'</tbody></table>');
 }
}
