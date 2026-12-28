<?php declare(strict_types=1);
namespace Amadablam;
/** A display PDF containing only the prepared JPEG viewing pages. */
final class ImagePdf {
 public static function prepare(array $asset,Media $media): string {
  if(!preg_match('/^[a-f0-9]{16,24}$/D',$asset['id']??'')||!($asset['pages']??[]))throw new \RuntimeException('Prepared document pages are unavailable.');
  $directory=storage().'/previews/'.$asset['id'];if(!is_dir($directory))throw new \RuntimeException('Prepared document directory is unavailable.');$target=$directory.'/media-highlight-view.pdf';if(is_file($target))return $media->file('previews/'.$asset['id'].'/media-highlight-view.pdf');
  $temporary=$target.'.'.bin2hex(random_bytes(6)).'.tmp';$out=fopen($temporary,'xb');if(!$out)throw new \RuntimeException('Cannot prepare the document view.');$offsets=[];$number=0;
  $object=function(int $id,string $data)use($out,&$offsets,&$number): void {$offsets[$id]=ftell($out);$number=max($number,$id);fwrite($out,$id." 0 obj\n".$data."\nendobj\n");};
  try{fwrite($out,"%PDF-1.4\n%\xE2\xE3\xCF\xD3\n");$count=count($asset['pages']);$kids=[];for($i=0;$i<$count;$i++)$kids[]=(3+$i*3).' 0 R';$object(1,'<< /Type /Catalog /Pages 2 0 R >>');$object(2,'<< /Type /Pages /Count '.$count.' /Kids [ '.implode(' ',$kids).' ] >>');
   foreach($asset['pages'] as $i=>$page){$file=$media->file($page['file']);$info=getimagesize($file);if(!$info||$info[2]!==IMAGETYPE_JPEG||$info[0]*$info[1]>30000000)throw new \RuntimeException('Invalid prepared viewing image.');$jpeg=file_get_contents($file);$w=$info[0]/2;$h=$info[1]/2;$pageId=3+$i*3;$imageId=$pageId+1;$contentId=$pageId+2;$object($pageId,'<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '.$w.' '.$h.'] /Resources << /XObject << /Im0 '.$imageId.' 0 R >> >> /Contents '.$contentId.' 0 R >>');$object($imageId,'<< /Type /XObject /Subtype /Image /Width '.$info[0].' /Height '.$info[1].' /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length '.strlen($jpeg)." >>\nstream\n".$jpeg."\nendstream");$commands='q '.$w.' 0 0 '.$h.' 0 0 cm /Im0 Do Q';$object($contentId,'<< /Length '.strlen($commands)." >>\nstream\n".$commands."\nendstream");}
   $start=ftell($out);fwrite($out,"xref\n0 ".($number+1)."\n0000000000 65535 f \n");for($i=1;$i<=$number;$i++)fwrite($out,sprintf("%010d 00000 n \n",$offsets[$i]));fwrite($out,'trailer << /Size '.($number+1).' /Root 1 0 R >>'."\nstartxref\n".$start."\n%%EOF\n");fclose($out);$out=null;if(!rename($temporary,$target)){if(!is_file($target))throw new \RuntimeException('Cannot save the document view.');}return $media->file('previews/'.$asset['id'].'/media-highlight-view.pdf');
  }finally{if(is_resource($out))fclose($out);if(is_file($temporary))unlink($temporary);}
 }
}
