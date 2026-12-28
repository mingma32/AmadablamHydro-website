<?php declare(strict_types=1);
namespace Amadablam;
final class NoticeCategories {
 public const OPTIONS=['General Company Notice'=>'General Company Notice','AGM'=>'AGM / General Meeting','Tender / Bidding'=>'Tender / Bidding','Quotation / Procurement'=>'Quotation / Procurement','Share Call Notice'=>'Share Call Notice'];
 public static function isNotice(string $type): bool {return in_array($type,['notice','procurement'],true);}
 public static function normalize(string $value,string $previous=''): string {$value=trim($value);if($value===''||isset(self::OPTIONS[$value])||in_array($value,['Shareholder Notice','Other'],true)||($previous!==''&&$value===$previous))return $value;throw new \InvalidArgumentException('Choose a notice category from the dropdown.');}
 public static function isTender(string $category): bool {return in_array($category,['Tender / Bidding','Quotation / Procurement'],true);}
 public static function field(string $current): string {$out='<input type="hidden" name="category_schema" value="1"><label>Category<select name="category" aria-label="Category" aria-describedby="notice-category-help"><option value=""'.($current===''?' selected':'').'>Select a category</option>';if($current!==''&&!isset(self::OPTIONS[$current]))$out.='<option value="'.e($current).'" selected>'.e($current).' (existing category)</option>';foreach(self::OPTIONS as $value=>$label)$out.='<option value="'.e($value).'"'.($current===$value?' selected':'').'>'.e($label).'</option>';return $out.'</select><span class="hint" id="notice-category-help">All these notice categories are managed under Company Notices.</span></label>';}
}
