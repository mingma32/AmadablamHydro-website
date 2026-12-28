<?php declare(strict_types=1);
if(PHP_SAPI!=='cli')exit;
require dirname(__DIR__).'/app/bootstrap.php';
require dirname(__DIR__).'/app/Calendar.php';
require dirname(__DIR__).'/app/Repository.php';
require dirname(__DIR__).'/app/Media.php';
require dirname(__DIR__).'/app/PublicSite.php';
require dirname(__DIR__).'/app/Admin.php';
use Amadablam\{Calendar,Repository,PublicSite,Media,Admin};
function ensure(bool $ok,string $why): void {if(!$ok)throw new RuntimeException($why);}
function rejects(callable $call): void {try{$call();}catch(InvalidArgumentException){return;}throw new RuntimeException('An invalid date was accepted.');}
try {
 $checks=[];$data=Calendar::data();$hash=hash_init('sha256');$days=0;
 $fixtures=['1998-02-28'=>'2054-11-16','1998-03-01'=>'2054-11-17','2025-04-14'=>'2082-01-01','2026-04-14'=>'2083-01-01','2026-12-27'=>'2083-09-12'];
 foreach($fixtures as $ad=>$bs)ensure(Calendar::adToBs($ad)===$bs&&Calendar::bsToAd($bs)===$ad,'Date fixture failed.');$checks['known-dates-both-directions']=true;
 foreach($data['years'] as $y=>$months)foreach($months as $i=>$length)for($day=1;$day<=$length;$day++){$bs=sprintf('%04d-%02d-%02d',$y,$i+1,$day);$ad=Calendar::bsToAd($bs);ensure(Calendar::adToBs($ad)===$bs,'Round trip failed.');hash_update($hash,$bs.'='.$ad."\n");$days++;}
 $checks['all-calendar-days-round-trip']=true;$digest=hash_final($hash);
 ensure(Calendar::bsToAd('२०८२/०९/०१')==='2025-12-16','Nepali digits failed.');$checks['nepali-digits-and-slashes']=true;
 foreach(['2082-02-32','2082-00-01','2082-13-01','2082-09-00','1977-12-30','2100-01-01','2082-01-01junk','<script>','2082-2'] as $value)rejects(fn()=>Calendar::bsToAd($value));
 foreach(['2025-02-29','2024-02-30','2026-00-01','2026-13-01','2026-12-32','2026-12-27T00:00:00','1921-04-12','2043-04-15'] as $value)rejects(fn()=>Calendar::adToBs($value));$checks['invalid-dates-and-range-rejected']=true;
 ensure(Calendar::bsToAd(Calendar::adToBs('2024-02-29'))==='2024-02-29','Leap day failed.');$checks['gregorian-leap-day']=true;
 $old=['publicationDate'=>'2025-12-16','displayDate'=>'Original Nepali date: २०८२/०९/०१','calendar'=>'BS','reportYear'=>2082,'reportMonth'=>9];
 $saved=Calendar::publication(['date_schema'=>'1','publicationDate'=>'2025-12-16','publicationDateBS'=>'2082-09-01'],$old);ensure($saved['displayDate']===$old['displayDate'],'Existing label changed.');$checks['saved-display-label-preserved']=true;
 $changed=Calendar::publication(['date_schema'=>'1','publicationDate'=>'2026-12-27','publicationDateBS'=>'2083-09-12'],$old);ensure($changed['publicationDate']==='2026-12-27'&&$changed['displayDate']==='2083-09-12 BS · 2026-12-27 AD','Changed display label incorrect.');$checks['changed-date-label-updated']=true;
 ensure(Calendar::publication(['date_schema'=>'1','publicationDate'=>'','publicationDateBS'=>'२०८३/०९/१२'])===$changed,'BS-only form failed.');
 ensure(Calendar::publication(['date_schema'=>'1','publicationDate'=>'2026-12-27','publicationDateBS'=>''])===$changed,'AD-only form failed.');$checks['server-conversion-without-javascript']=true;
 ensure(Calendar::publication(['date_schema'=>'1','publicationDate'=>'2025-12-16','publicationDateBS'=>'2083-09-12'],$old)['publicationDate']==='2026-12-27','BS change with old AD not resolved.');
 ensure(Calendar::publication(['date_schema'=>'1','publicationDate'=>'2026-12-27','publicationDateBS'=>'2082-09-01'],$old)['publicationDateBS']==='2083-09-12','AD change with old BS not resolved.');
 rejects(fn()=>Calendar::publication(['date_schema'=>'1','publicationDate'=>'2026-12-27','publicationDateBS'=>'2083-09-11']));$checks['server-mismatch-validation']=true;
 ensure(Calendar::publication(['publicationDate'=>'2025-12-16','displayDate'=>'Original supplied date'],$old)['displayDate']==='Original supplied date','Old open editor failed.');$checks['older-open-form-compatible']=true;
 $legacy=['publicationDate'=>'1900-01-01','displayDate'=>'Preserved older record'];ensure(Calendar::publication(['date_schema'=>'1','publicationDate'=>'1900-01-01','publicationDateBS'=>''],$legacy)===$legacy,'Historical date changed.');$checks['historical-outside-range-preserved']=true;
 $cleared=Calendar::publication(['date_schema'=>'1','publicationDate'=>'','publicationDateBS'=>''],$old);ensure($cleared===['publicationDate'=>'','publicationDateBS'=>'','displayDate'=>''],'Clearing dates failed.');$checks['blank-draft-date-supported']=true;
 foreach(['notice','procurement','vacancy','news','progress','ipo','media-highlight'] as $type){ensure(!Calendar::isReport($type),'Non-report classified as report.');ensure(Calendar::period(['reportYear'=>'2099','reportMonth'=>'12','calendar'=>'AD'],$old,$type)===['calendar'=>'BS','reportYear'=>2082,'reportMonth'=>9],'Hidden metadata changed.');}
 foreach(['monthly-report','quarterly-report','annual-report'] as $type){ensure(Calendar::isReport($type),'Report misclassified.');ensure(Calendar::period(['calendar'=>'BS','reportYear'=>'2083','reportMonth'=>'9'],[],$type)===['calendar'=>'BS','reportYear'=>2083,'reportMonth'=>9],'Report period failed.');}
 rejects(fn()=>Calendar::period(['reportYear'=>'2083','reportMonth'=>'13'],[],'monthly-report'));$checks['report-periods-retained-only-in-reports']=true;
 $wire=Amadablam\boot();$guest=$wire->user;$main=new Repository($wire);$before=hash('sha256',json_encode($main->export()['rows']));
 $name='amhl-calendar-qa-'.bin2hex(random_bytes(5));$p=new ProcessWire\Page();$p->template=$wire->templates->get('amhl-data');$p->parent=$wire->pages->get(1);$p->name=$name;$p->title='Private calendar verification';$p->amhl_key=$name;$p->amhl_type='test';$p->amhl_data='{}';$p->addStatus(ProcessWire\Page::statusUnpublished);$p->save();$repo=new Repository($wire,$name);$wire->users->setCurrentUser($wire->users->get('name=owner'));$site=new PublicSite($repo);$admin=new Admin($repo,new Media($repo),$site);
 $repo->create('settings','company-settings','Settings',json_decode(file_get_contents(Amadablam\ROOT.'/app/original-company.json'),true),true);$repo->create('procurement','legacy-procurement','Legacy procurement',['title'=>'Legacy tender','publicationDate'=>'2026-12-27','photos'=>[]],true);
 foreach(array_keys(PublicSite::TYPES) as $type){$_GET=$type==='procurement'?['id'=>'legacy-procurement']:['new'=>$type];$html=$admin->edit();ensure(str_contains($html,'name="publicationDateBS"')&&!str_contains($html,'no calendar conversion'),'New date editor missing.');ensure(str_contains($html,'name="reportYear"')===Calendar::isReport($type)&&str_contains($html,'name="reportMonth"')===Calendar::isReport($type)&&str_contains($html,'name="calendar"')===Calendar::isReport($type),'Report-only fields in wrong section.');}
 $_GET=['new'=>'album'];ensure(!str_contains($admin->edit(),'name="publicationDateBS"'),'Gallery editor unexpectedly changed.');$checks['all-editor-field-visibility']=true;
 $entry=['title'=>'Calendar test fixture','description'=>'','body'=>'','photos'=>[]]+$old;$repo->create('notice','calendar-notice',$entry['title'],$entry,true);$repo->save('calendar-notice',array_replace($entry,$changed),'draft');ensure($repo->get('calendar-notice')['live']['displayDate']===$old['displayDate'],'Date draft changed public version.');$repo->save('calendar-notice',array_replace($entry,$changed),'publish');$stored=$repo->get('calendar-notice');ensure($stored['live']['publicationDateBS']==='2083-09-12'&&$stored['live']['reportYear']===2082,'Stored date/legacy metadata lost.');$repo->restoreDraft('calendar-notice',0);ensure($repo->get('calendar-notice')['draft']['displayDate']===$old['displayDate'],'Revision did not retain original date label.');$checks['isolated-draft-publish-revision-persistence']=true;
 $_GET=[];$html=$site->render('/notices/');ensure(str_contains($html,'Publication year (BS)')&&str_contains($html,'2083'),'Publication-year filter missing.');$_GET=['year'=>'2082'];ensure(!str_contains($site->render('/notices/'),'Calendar test fixture'),'Publication filter uses obsolete report metadata.');$checks['notice-publication-year-filter']=true;
 ensure(hash('sha256',json_encode($main->export()['rows']))===$before,'Working content changed by tests.');$checks['working-content-unchanged']=true;
 $result=['groups'=>count($checks),'days'=>$days,'digest'=>$digest,'checks'=>$checks];echo json_encode($result,JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR).PHP_EOL;
}catch(Throwable $e){fwrite(STDERR,'Calendar checks failed: '.$e->getMessage().PHP_EOL);exit(1);}finally{if(isset($wire,$guest))$wire->users->setCurrentUser($guest);}
