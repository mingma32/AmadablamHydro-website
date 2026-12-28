<?php declare(strict_types=1);
namespace Amadablam;

/** Date-only arithmetic; no timezone-dependent instants or approximate year offsets. */
final class Calendar {
 public static function data(): array {
  static $data;
  return $data ??= json_decode(file_get_contents(__DIR__.'/../content/bs-calendar.json'),true,512,JSON_THROW_ON_ERROR);
 }
 public static function digits(string $value): string {
  return strtr(trim($value),array_combine(preg_split('//u','०१२३४५६७८९',-1,PREG_SPLIT_NO_EMPTY),range(0,9)));
 }
 public static function parts(string $value): array {
  $value=self::digits($value);
  if(!preg_match('~^(\d{4})[-/](\d{1,2})[-/](\d{1,2})$~D',$value,$m))throw new \InvalidArgumentException('Enter a date as YYYY-MM-DD (year-month-day).');
  return [(int)$m[1],(int)$m[2],(int)$m[3]];
 }
 private static function iso(int $y,int $m,int $d): string {return sprintf('%04d-%02d-%02d',$y,$m,$d);}
 public static function ad(string $value): string {
  [$y,$m,$d]=self::parts($value);
  if(!checkdate($m,$d,$y))throw new \InvalidArgumentException('Choose a valid AD date.');
  return self::iso($y,$m,$d);
 }
 public static function bs(string $value): string {
  [$y,$m,$d]=self::parts($value);$data=self::data();
  if(!isset($data['years'][$y]))throw new \InvalidArgumentException('BS conversion supports '.$data['minYear'].'–'.$data['maxYear'].' only.');
  if($m<1||$m>12||$d<1||$d>$data['years'][$y][$m-1])throw new \InvalidArgumentException('That day does not exist in the selected BS month.');
  return self::iso($y,$m,$d);
 }
 private static function day(string $iso): \DateTimeImmutable {return new \DateTimeImmutable($iso,new \DateTimeZone('UTC'));}
 public static function bsToAd(string $value): string {
  [$y,$m,$d]=self::parts(self::bs($value));$data=self::data();$offset=$d-1;
  foreach($data['years'] as $year=>$months){if((int)$year===$y){$offset+=array_sum(array_slice($months,0,$m-1));break;}$offset+=array_sum($months);}
  return self::day($data['anchorAD'])->modify('+'.$offset.' days')->format('Y-m-d');
 }
 public static function adToBs(string $value): string {
  $ad=self::ad($value);$data=self::data();
  if($ad<$data['minAD']||$ad>$data['maxAD'])throw new \InvalidArgumentException('AD conversion supports '.$data['minAD'].' through '.$data['maxAD'].' only.');
  $offset=(int)self::day($data['anchorAD'])->diff(self::day($ad))->format('%a');
  foreach($data['years'] as $y=>$months)foreach($months as $m=>$days){if($offset<$days)return self::iso((int)$y,$m+1,$offset+1);$offset-=$days;}
  throw new \LogicException('Calendar data is incomplete.');
 }
 public static function isReport(string $type): bool {return in_array($type,['monthly-report','quarterly-report','annual-report'],true);}
 /** Preserve old date labels unless the publication date actually changes. */
 public static function publication(array $post,array $previous=[]): array {
  $oldAD=(string)($previous['publicationDate']??'');
  $ad=trim((string)($post['publicationDate']??''));
  if(!isset($post['date_schema'])){
   if($ad!=='')$ad=self::ad($ad);
   return ['publicationDate'=>$ad,'displayDate'=>mb_substr(trim((string)($post['displayDate']??'')),0,250)];
  }
  if((string)$post['date_schema']!=='1')throw new \InvalidArgumentException('Reload the date editor.');
  $bs=trim((string)($post['publicationDateBS']??''));$oldBS='';
  try{if($oldAD!=='')$oldBS=self::adToBs($oldAD);}catch(\InvalidArgumentException){}
  // Older recovered dates outside the table remain editable without changing them.
  if($oldAD!==''&&$oldBS===''&&$ad===$oldAD&&$bs==='')return array_intersect_key($previous,array_flip(['publicationDate','publicationDateBS','displayDate']));
  if($ad!=='')$ad=self::ad($ad);
  if($bs!=='')$bs=self::bs($bs);
  if($ad!==''&&$bs!==''&&self::bsToAd($bs)!==$ad){
   if($ad===$oldAD&&$bs!==$oldBS)$ad=self::bsToAd($bs);
   elseif($bs===$oldBS&&$ad!==$oldAD)$bs=self::adToBs($ad);
   else throw new \InvalidArgumentException('The AD and BS dates do not match. Change one date to convert the other.');
  }
  if($bs!==''&&$ad==='')$ad=self::bsToAd($bs);
  if($ad!==''&&$bs==='')$bs=self::adToBs($ad);
  $display=$ad===$oldAD?(string)($previous['displayDate']??''):($ad===''?'':$bs.' BS · '.$ad.' AD');
  if($ad!==''&&$display==='')$display=$bs.' BS · '.$ad.' AD';
  return ['publicationDate'=>$ad,'publicationDateBS'=>$bs,'displayDate'=>$display];
 }
 public static function period(array $post,array $previous,string $type): array {
  if(!self::isReport($type))return array_intersect_key($previous,array_flip(['calendar','reportYear','reportMonth']));
  $out=['calendar'=>mb_substr(trim((string)($post['calendar']??'')),0,250)];
  foreach(['reportYear'=>[1900,2200],'reportMonth'=>[1,12]] as $field=>$range){$value=(string)($post[$field]??'');$out[$field]=$value===''?null:filter_var($value,FILTER_VALIDATE_INT);if($value!==''&&($out[$field]===false||$out[$field]<$range[0]||$out[$field]>$range[1]))throw new \InvalidArgumentException('Check the reporting year and month.');}
  return $out;
 }
 public static function fields(array $d): string {
  $ad=(string)($d['publicationDate']??'');$bs='';$supported=true;
  try{if($ad!=='')$bs=self::adToBs($ad);}catch(\InvalidArgumentException){$supported=false;}
  $data=self::data();
  $limits=$supported?' min="'.e($data['minAD']).'" max="'.e($data['maxAD']).'"':'';
  $saved=($d['displayDate']??'')!==''?'<p class="hint">Saved date label: '.e($d['displayDate']).'. This is preserved unless you change the date.</p>':'';
  return '<fieldset class="publication-dates" data-publication-dates><legend>Publication date</legend><input type="hidden" name="date_schema" value="1"><div class="form-grid"><label>English date (AD)<input type="date" name="publicationDate" value="'.e($ad).'"'.$limits.' aria-describedby="date-help date-status"></label><label>Nepali date (BS)<input type="text" name="publicationDateBS" value="'.e($bs).'" inputmode="numeric" placeholder="2083-09-12" maxlength="10" autocomplete="off" aria-describedby="date-help date-status"></label></div><p id="date-help" class="hint">Change either date to convert automatically. BS format: YYYY-MM-DD; English and Nepali digits are accepted. Conversion range: BS '.e($data['minYear']).'–'.e($data['maxYear']).'. The publication date controls listing order.</p><p id="date-status" class="hint" role="status" aria-live="polite"></p><details class="bs-picker" hidden><summary>Choose a BS date</summary><div class="bs-picker-controls"><button type="button" data-bs-prev aria-label="Previous BS month">←</button><label>BS year<select data-bs-year></select></label><label>BS month<select data-bs-month></select></label><button type="button" data-bs-next aria-label="Next BS month">→</button></div><div class="bs-calendar" role="group" aria-label="BS calendar days"></div></details>'.$saved.'<noscript><p class="hint">Enter one date and leave the other empty to convert it when saving.</p></noscript></fieldset>';
 }
}
