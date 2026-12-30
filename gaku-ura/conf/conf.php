<?php
/*
 * exitの代わりにquitを使ってください。
 * SET_FASTCGI()でquitでもプロセス終了しないようになります。
 * 既存コードの修正は不要です。
 * phpはfastcgi動作確認を行っていません。
*/
#gaku-ura標準lib
const GAKU_URA_VERSION = '9.9.11_php';
const WEEK_LIST = [
	'ja'=>['日','月','火','水','木','金','土'],
	'en'=>['Sun','Mon','Tue','Wed','Thu','Fri','Sat']
];
const MONTH_LIST = [
	'ja'=>['睦月','如月','弥生','卯月','早月','水無月','文月','葉月','長月','神無月','霜月','師走'],
	'en'=>['January','February','March','April','May','June','July','August','September','October','November','December']
];
$FASTCGID = 0;
$EXITED = 0;
#quitでプロセス終了しなくする設定 リクエストループの毎回呼び出す
function SET_FASTCGI():void{
	global $FASTCGID, $EXITED;
	$FASTCGID = 1;
	$EXITED = 0;
}
function FASTCGID():bool{
	global $FASTCGID;
	return $FASTCGID?true:false;
}
function EXITED():bool{
	global $EXITED;
	return $EXITED?true:false;
}
function quit(int $s=0):int{
	global $EXITED;
	$EXITED = 1;
	if(!FASTCGID()) exit($s);
	return $s;
}
function h(string $s):string{return htmlspecialchars($s,ENT_QUOTES,'UTF-8');}
#UTF-8/LFにする
function lf(string $s):string{return str_replace(["\r\n","\r"],"\n",$s);}
function u8(string $s):string{return mb_convert_encoding($s,'UTF-8');}
function u8lf(string $s):string{return lf(u8($s));}
#埋め込みとjs禁止エスケープ
function expelliarmus(string $s):string{
	foreach (['script','iframe','frame','embed','object'] as $t){
		$s = str_ireplace('</'.$t.'>', '', $s);
		while(($a=stripos($s,'<'.$t))!==false&&($b=stripos($s,'>',$a))!==false) $s=str_replace(substr($s,$a,$b-$a+1),'',$s);
		while(($a=stripos($s,'</'.$t))!==false&&($b=stripos($s,'>',$a))!==false) $s=str_replace(substr($s,$a,$b-$a+1),'',$s);
	}
	return $s;
}
#replace回数指定(第一引数が全体の文字列)
function nreplace(string $s, string $find, string $to, int $n):string{
	$l = strlen($find);
	for ($p=0,$i=0;$i<$n&&($p=strpos($s,$find,$p))!==false;++$i){
		$b = substr($s, 0, $p);
		$a = substr($s, $p+$l);
		$s = $b.$to.$a;
	}
	return $s;
}
#先頭で見つかったときのみ置換
function lreplace(string $s, string $left, string $to=''):string{
	if($left!==''&&str_starts_with($s,$left)) return $to.substr($s,strlen($left));
	return $s;
}
#末尾で
function rreplace(string $s, string $right, string $to=''):string{
	if($right!==''&&str_ends_with($s,$right)) return substr($s,0,strrpos($s,$right)).$to;
	return $s;
}
#改行除去
function row(string $s):string{return str_replace(["\r","\n"],'',$s);}
#base64_URLencode
function encode_a(string $s):string{
	$b = base64_encode($s);
	return rtrim(strtr($b,'+/','-_'), '=');
}
#base64_URLdecode
function decode_a(string $s):string{
	$b = strtr($s, '-_', '+/');
	$p = strlen($b)%4;
	if($p) $b.=str_repeat('=',4-$p);
	$d = base64_decode($b, true);
	return is_string($d)?$d:'';
}
#乱数文字列
function one_time_pass(int $l,int $r):string{return encode_a(random_bytes(random_int($l,$r)));}
#開始と終了の文字列で囲まれた中身の文字列
function subrpos(string $l, string $r, string $t):string{
	$n = strlen($l);
	if(($s=strpos($t,$l))!==false&&($e=strpos($t,$r,$s+$n))!==false) return substr($t,$s+$n,$e-$s-$n);
	return '';
}
function innerHTML(string $t,string $h):string{return subrpos('<'.$t.'>','</'.$t.'>',$h);}
#配列探索(一元・二元配列, 行数, 探す主キー, 逆順か)
function bisect_search(array &$rows, int $rows_n, int $search, bool $reversed=false):int{
	$left = 0;
	$right = $rows_n;
	while ($left < $right){
		$mid = $left + intdiv($right - $left, 2);
		$m = (int)((is_array($rows[$mid]))?$rows[$mid][0]:$rows[$mid]);
		if ($m === $search){
			return $mid;
		} elseif (($reversed&&$m>$search) || (!$reversed&&$m<$search)){
			$left = $mid + 1;
		} else {
			$right = $mid;
		}
	}
	return -1;
}
#任意の一つの行
function get(string $file, int $l):string|false{
	if (is_file($file)){
		$f = fopen($file, 'r');
		for($i=0;$i<$l;++$i) $o=fgets($f);
		fclose($f);
		if(isset($o)) return trim($o);
	}
	return false;
}
#任意の行以降全部
function get_rows(string $f, int $l):array|false{
	if(!is_file($f)) return false;
	$r = file($f, FILE_IGNORE_NEW_LINES);
	return $r?array_slice($r,$l-1):$r;
}
#任意時間以上更新ないファイル削除
function unlink_by_date(string $dir, int $ds):void{
	if(!is_dir($dir)) return;
	foreach (scandir($dir)as$i){
		$f = $dir.'/'.$i;
		if(is_file($f)&&time()-filemtime($f)>$ds) unlink($f);
	}
}
#パス一覧再帰取得
function path_list(string $dir, array $skip=[]):array{
	$dir = rreplace($dir,'/');
	if(!is_dir($dir)) return [];
	$l = [];
	foreach (scandir($dir) as $d){
		$f = $dir.'/'.$d;
		if($d==='.'||$d==='..'||in_array($f,$skip,true)) continue;
		$l[] = $f;
		if(is_dir($f)) $l=array_merge($l,path_list($f,$skip));
	}
	return $l;
}
#ディレクトリ再帰コピー (from,to,[上書きしないパス]) 引数は絶対パスで正規化すること
#ファイルでコピー先が無い場合: to全体をディレクトリとして作成
function copy_path(string $dir, string $to, array $skip=[]):bool{
	$d = $dir;
	$t = rreplace($to, '/');
	if(!file_exists($d)||(is_dir($d)&&is_file($t))) return true;
	if (is_file($d)){
		if(in_array($t,$skip,true)) return true;
		if (!file_exists($t)){
			if(basename($d)===basename($t)) $t=dirname($t);
			if(!file_exists($t)) mkdir($t,0777,true);
		}
		if(is_dir($t)) $t.='/'.basename($d);
		return copy($d,$t);
	}
	if(!is_dir($t)) mkdir($t,0777,true);
	foreach (scandir($d) as $i){
		if ($i!=='.' && $i!=='..'){
			$f = $d.'/'.$i;
			$o = $t.'/'.$i;
			if(in_array($o,$skip,true)) continue;
			if(is_dir($f)){
				if(!copy_path($f,$o,$skip)) return false;
			} elseif (!copy($f,$o)){
				return false;
			}
		}
	}
	return true;
}
#ファイル展開
define('EXTRACT_TYPE', '/(\.tar\.gz|\.tar|\.gz|\.tgz|\.zip)$/i');
function file_extract(string $file, string $to):bool{
	$f = strtolower(basename($file));
	$x = '';
	if(strpos($f,'.')!==false) $x=substr($f,strrpos($f,'.')+1);
	if(!file_exists($to)) mkdir($to,0777,true);
	try{
		if (str_ends_with($f,'.tar.gz') || $x==='tgz'){
			$p = new PharData($file);
			$p->decompress();
			$p = new PharData(rreplace(rreplace($file,'.tgz','.tar'),'.gz'));
			if(!$p->extractTo($to)) return false;
			unlink(rreplace(rreplace($file,'.tgz','.tar'),'.gz'));
			return true;
		} elseif ($x === 'tar'){
			$p = new PharData($file);
			return $p->extractTo($to);
		} elseif ($x === 'gz'){
			if(is_dir($to)) $to=rreplace($to,'/').'/'.rreplace($f,'.gz');
			if(is_file($to)) unlink($to);
			$p = fopen($to, 'a');
			$r = gzopen($file, 'r');
			while(($i=fgets($r))!==false) fwrite($p,$i);
			gzclose($r);
			return fclose($p);
		} elseif ($x === 'zip'){
			$z = new ZipArchive;
			if ($z->open($file)){
				$z->extractTo($to);
				return $z->close();
			}
		}
	}catch(Exception$e){}
	return false;
}
#ファイル圧縮
function file_compress(string $file, string $type, ?string $to=null, array $skip=[]):bool{
	$file = rreplace($file, '/');
	$tp = lreplace($type, '.');
	$t = ($to??'').'/'.basename($file);
	if (!$to){
		$t = tempnam(sys_get_temp_dir(),'_');
		if(!$t||!unlink($t)) return false;
		$t .= '.'.$tp;
	} elseif (str_ends_with(strtolower($to), strtolower($tp))){
		$d = dirname($to);
		if(!file_exists($to)&&!file_exists($d)) mkdir($d,0777,true);
	} elseif (!file_exists($to)){
		mkdir($to, 0777, true);
		$t .= '.'.$tp;
	}
	try{
		if ($tp === 'tar.gz'){
			$p = new PharData(rreplace($t,'.gz'));
			if (is_dir($file)){
				foreach (path_list($file,$skip) as $i){
					$d = lreplace(substr($i,strlen($file)),'/');
					is_dir($i)?$p->addEmptyDir($d):$p->addFile($i,$d);
				}
			} else {
				$p->addFile($file,basename($file));
			}
			$p->compress(Phar::GZ);
		} elseif ($tp === 'zip' && class_exists('ZipArchive')){
			$z = new ZipArchive;
			$z->open($t, ZipArchive::CREATE|ZipArchive::OVERWRITE);
			if (is_dir($file)){
				foreach (path_list($file,$skip) as $i){
					$d = lreplace(substr($i,strlen($file)),'/');
					is_dir($i)?$z->addEmptyDir($d):$z->addFile($i,$d);
				}
			} else {
				$z->addFile($file,basename($file));
			}
			if(!$z->close()) return false;
		} else {
			return false;
		}
	}catch(Exception$e){return false;}
	if (!$to){
		header('content-type:'.mime_content_type($t));
		header('Content-Disposition:attachment;filename="'.basename($file).'.'.$tp.'"');
		header('Content-Length:'.filesize($t));
		readfile($t);
		unlink($t);
	}
	return true;
}
#ディレクトリ再帰削除
function rmdir_all(string $dir):void{
	if(!is_dir($dir)) return;
	foreach (scandir($dir) as $d){
		if ($d!=='.' && $d!=='..'){
			$f = $dir.'/'.$d;
			is_dir($f)?rmdir_all($f):unlink($f);
		}
	}
	rmdir($dir);
}
#設定ファイル
function read_conf(string $file):array{
	$c = [];
	if(!is_file($file)) return $c;
	$fp = fopen($file, 'r');
	while (($i=fgets($fp)) !== false){
		$e = strpos($i, '=');
		if(!$e||in_array(trim($i)[0],[';','#','['],true)) continue;
		$k = trim(substr($i, 0, $e));
		$v = trim(substr($i, $e +1));
		if ($v === (string)(int)$v){
			$v = (int)$v;
		} else {
			$a = subrpos("'", "'", $v);
			$b = subrpos('"', '"', $v);
			$v = (strlen($a)>strlen($b))?$a:$b;
		}
		if($k!=='') $c[$k]=$v;
	}
	fclose($fp);
	return $c;
}
function write_conf(string $file, string $key, string|int $v, string $sect=''):bool{
	$d = 0;
	$l = 0;
	$s = 0;
	if($sect) $sect='['.$sect.']'."\n";
	$t = [];
	if(is_string($v)) $v='"'.lreplace(lreplace(rreplace(rreplace($v,'"'),"'"),'"'),"'").'"';
	$v = $key.' = '.$v."\n";
	if (!file_exists($file)){
		file_put_contents($file, $sect.$v."\n", LOCK_EX);
		return true;
	}
	if(!is_file($file)) return false;
	$fp = fopen($file, 'r');
	while (($i=fgets($fp)) !== false){
		++$l;
		$e = strpos($i, '=');
		if (!$e||in_array(trim($i)[0],[';','#','['],true)){
			$t[] = $i;
			if($sect&&$i===$sect) $s=$l;
			continue;
		}
		if (trim(substr($i,0,$e)) === $key){
			$t[] = $v;
			++$d;
		} else {
			$t[] = $i;
		}
	}
	fclose($fp);
	if (!$d){
		if ($sect && $s){
			$t[$s-1] .= $v;
		} else {
			$t[] = $sect."\n".$v;
		}
	}
	file_put_contents($file, implode('',$t), LOCK_EX);
	return true;
}
#ハッシュ化
function pass(string $pw):string{return $pw===''?'':hash('sha256',$pw);}
#複数行コメントアウト除去
function remove_comment_rows(string &$t, string $s='/*', string $g='*/'):string{
	while(($p=subrpos($s,$g,$t))!=='') $t=str_replace($s.$p.$g,'',$t);
	return $t;
}
#css軽量化
function css_out(string $file):string{
	$r = '';
	if($file==='') return $r;
	if (is_dir($file)){
		foreach(scandir($file)as$f)if(str_ends_with(strtolower($f),'.css')) $r.=file_get_contents($file.'/'.$f);
	} elseif (is_file($file)){
		$r = file_get_contents($file);
	}
	remove_comment_rows($r);
	return preg_replace('/(\s*)([,:;{}])(\s*)/', '$2', row($r));
}
#js軽量化
function js_out(string $file, bool $minify=true):string{
	$r = '';
	if($file==='') return $r;
	$o = '#!option ';
	$l = [];
	if (is_dir($file)){
		foreach(scandir($file)as$f)if(str_ends_with(strtolower($f),'.js')) $l[]=$file.'/'.$f;
	} elseif (is_file($file)){
		$l = [$file];
	}
	$ls = '';
	foreach ($l as $f){
		$j = file_get_contents($f);
		if(subrpos($o,';',$j)==='notminify') $minify=false;
		remove_comment_rows($j, $o, ';');
		if ($minify){
			$p = subrpos('/*!','*/',$j);
			if($p!=='') $ls.="/*!\n(This comment was moved to file header)".$p."*/\n";
			remove_comment_rows($j);
			$t = '';
			foreach (explode("\n",$j) as $i){
				for ($k=0,$q='',$p='',$n=strlen($i)-1;$k<$n;++$k,$p=$i[$k]){
					if ($q){
						if($q===$i[$k]&&$p!=='\\') $q='';
					} elseif (in_array($i[$k],['"',"'"],true)){
						$q = $i[$k];
					} elseif (substr($i,$k,2)==='//'){
						$i = substr($i, 0, $k);
						break;
					}
				}
				$t .= trim($i);
			}
			$r .= preg_replace('/(\s*)([,={}()\[\]\?!&<>:;*\/+-])(\s*)/', '$2', $t);
		} else {
			$r .= $j;
		}
	}
	return $ls.$r;
}
#全ての不可視文字はfalse
function not_empty(string $s):bool{return str_replace(["\t","\v",' ','　'],'',row($s))!=='';}
#連想配列の一括キー存在確認
function list_isset(array $dict, array $keys):bool{
	foreach($keys as $k) if(!isset($dict[$k]))return false;
	return true;
}
#html互換md 内部処理用。ユーザー入力で使用する場合は事前にエスケープしてください
function to_html(string $text):string{
	if($text==='') return '';
	remove_comment_rows($text,'<!--','-->');
	foreach(['|'=>124,'《'=>12298,'》'=>12299,'*'=>42,'#'=>35,'"'=>34,"'"=>39,'`'=>96,'~'=>126,'\\'=>92]as$k=>$v) $text=str_replace("\\$k","&#$v;",$text);
	while (($p=subrpos('```','```',$text)) !== ''){
		$text = str_replace('```'.$p.'```','<pre><code>'.str_replace("\t",'&#9;',$p).'</code></pre>',$text);
	}
	$rows = explode("\n", str_replace("\\\n",'',lf($text)));
	if($rows[count($rows)-1]) $rows[]='';
	$r = '';
	for ($ol=0,$ul=0,$tbl=0,$col=0,$tba=[],$len=count($rows),$j=0;$j < $len;++$j){
		$chk = 0;
		$pr = '';
		$l = trim($rows[$j]);
		if (str_starts_with($l,'|') && str_ends_with($l,'|')){
			$l = substr($l,1,-1);
			if (str_replace(['|',':','-',' ',"\t"],'',$l)===''){
				$tba = [];
				foreach(explode('|',$l)as$i) $tba[]=str_ends_with(trim($i),':')?str_starts_with(trim($i),':')?'center':'right':'left';
				continue;
			}
			if (!$tbl){
				$col = 0;
				$th = explode('|', $l);
				$wd = strlen(implode('',$th));
				$pr .= '<table><thead><tr>';
				foreach ($th as $i){
					++$col;
					$pr .= '<th width="'.sprintf('%.2f',100*strlen($i)/$wd).'%">'.trim($i).'</th>';
				}
				$pr .= '</tr></thead><tbody>';
			} else {
				$pr .= '<tr>';
				$td = explode('|', $l);
				$cs = $col-count($td);
				if($cs) $ls=array_pop($td);
				for ($i = 0;$i < count($td);++$i){
					$a = $tba[$i]??'left';
					$pr .= '<td align="'.$a.'" style="text-align:'.$a.';">'.trim($td[$i]).'</td>';
				}
				if($cs++) $pr.='<td colspan="'.$cs.'">'.trim($ls).'</td>';
				$pr .= '</tr>';
			}
			++$tbl;
			$chk = 1;
		}
		if (str_starts_with($l,'*') && substr_count($l,'*')%2){
			if(!$ul) $pr.='<ul>';
			$pr .= '<li>'.trim(substr($l,strpos($l,'*')+1)).'</li>';
			++$ul;
			$chk = 2;
		}
		if (sscanf($l,'%d',$i)===1 && strpos($l,$i.'. ')===0 && $i>0){
			if ($i < $ol){
				$pr .= '</ol>';
				$ol = 0;
			}
			if(!$ol) $pr.='<ol>';
			$pr .= '<li>'.trim(substr($l,strpos($l,$i.'.')+strlen($i.'.'))).'</li>';
			++$ol;
			$chk = 3;
		}
		if ($chk!==1 && $tbl && !str_starts_with($l,'<t')){
			$r .= '</tbody></table>';
			$tbl = 0;
		}
		if ($chk!==2 && $ul){
			$r .= '</ul>';
			$ul = 0;
		}
		if ($chk!==3 && $ol){
			$r .= '</ol>';
			$ol = 0;
		}
		if ($chk){
			$r .= $pr;
			continue;
		}
		if (str_starts_with($l,'#')){
			$i = 0;
			for(;substr($l,$i,1)==='#';++$i);
			$h = trim(substr($l,$i));
			$d = subrpos('<!id ','>', $h);
			if($d!=='') $d=' id="'.$d.'"';
			$r .= '<h'.$i.$d.'>'.remove_comment_rows($h,'<!','>').'</h'.$i.'>';
			continue;
		}
		if (str_starts_with($l,'<')){
			$i = 0;
			foreach (['a','b','del','i','q','s','u'] as $t){
				if (substr($l,1,strlen($t)) === $t){
					$i = 1;
					break;
				}
			}
			$r .= $i?"<p>$l</p>":$l;
		} elseif (str_starts_with($l,'`')){
			$r .= $l;
		} else {
			$r .= $l===''?'<p><br></p>':"<p>$l</p>";
		}
	}
	foreach (['~~'=>'del','**'=>'b','`'=>'code','*'=>'i'] as $w=>$t){
		$l = strlen($w);
		$i = 0;
		while (($b=strpos($r,$w,$i))!==false && ($a=strpos($r,$w,$b+$l))!==false){
			$s = substr($r, 0, $b);
			$c = substr($r, $b+$l, $a-$b-$l);
			$g = substr($r, $a+$l);
			$m = '<'.$t.'>'.$c.'</'.$t.'>';
			$r = $s.$m.$g;
			$i = $b+strlen($m);
		}
	}
	for ($i=0;$i!==false&&($c=subrpos('|','》',substr($r,$i)))!=='';$i=strpos($r,'|',$i)){
		if (count($l=explode('《',$c)) === 2){
			$t = '<ruby><rb>'.$l[0].'</rb><rt>'.$l[1].'</rt></ruby>';
			$r = str_replace('|'.$c.'》', $t, $r);
			$i += strlen($t);
		} else {
			$i += strlen($c)+strlen('》');
		}
	}
	while (($p=subrpos('<over>','</over>',$r)) !== ''){
		if (($i=strrpos($p,'<over>')) !== false){
			$p = substr($p, $i+6);
		}
		$d = explode('<>', $p, 2);
		$r = str_replace('<over>'.$p.'</over>', '<span style="display:inline-flex;flex-direction:column;vertical-align:middle;text-align:center;"><span style="padding:0 .5em;">'.$d[0].'</span><span style="padding:1px .5em;border-top:solid 1px #111;" class="over">'.$d[1].'</span></span>', $r);
	}
	while (($p=subrpos('<math>','</math>',$r)) !== ''){
		$q = $p;
		$q = preg_replace('/(_)(\w+)/', '<sub>$2</sub>', $q);
		$q = preg_replace('/(_)(\()([^)]+)(\))/', '<sub>$3</sub>', $q);
		$q = preg_replace('/(\^)(\w+)/', '<sup>$2</sup>', $q);
		$q = preg_replace('/(\^)(\()([^)]+)(\))/', '<sup>$3</sup>', $q);
		$r = str_replace('<math>'.$p.'</math>', $q, $r);
	}
	return $r;
}
#まあまあ正確なIP
function get_ip():string{
	if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])){
		$i = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
		return trim($i[0]);
	}
	foreach(['HTTP_CLIENT_IP','HTTP_X_REAL_IP']as$k) if(isset($_SERVER[$k]))return $_SERVER[$k];
	return $_SERVER['REMOTE_ADDR'];
}
#転送
function exit_mv(string $to):int{
	header('Location:'.$to);
	return quit();
}
class GakuUra{
	public string $d_root;
	public string $u_root;
	public string $doc_root;
	public string $data_dir;
	public string $nonce;
	public string $config_file;
	public array $config;
	public string $here;#今のURL
	public string $url_param;#URLパラメーター
	public string $domain;#トップリンク
	public string $referer;
	public string $canonical;#正規URL
	public array $ld_json;#構造化データ辞書
	private string $system_dir;
	public const GAKU_URA_FILES = [
		'index.php','404.php','css','js','users','gaku-ura/conf','gaku-ura/main',
		'gaku-ura/.htaccess','gaku-ura/data/404','gaku-ura/data/default',
		'gaku-ura/data/users','gaku-ura/data/home/html/GakuUraEX',
		'gaku-ura/data/home/css/GakuUraEX','gaku-ura/data/home/js/GakuUraEX.js',
		'gaku-ura/data/home/html/GakuUraEX.html'];
	public const UPGRADE_IGNORE = [
		'gaku-ura/conf/gaku-ura.conf','gaku-ura/data/default/default.html',
		'gaku-ura/data/default/default.css','gaku-ura/data/users/html/custom',
		'gaku-ura/data/users/message','gaku-ura/data/users/user_list.tsv'];
	function __construct(?bool $third=null){
		header('Referrer-Policy:same-origin');
		if (!isset($_SESSION)){
			session_set_cookie_params(['lifetime'=>2400*3600,'secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Strict']);
			session_start();
		}
		$this->d_root = realpath(__DIR__ .'/../..');
		$this->system_dir = $this->d_root.'/gaku-ura';
		$this->data_dir = $this->system_dir.'/data';
		$this->config_file = __DIR__ .'/gaku-ura.conf';
		$this->config = read_conf($this->config_file);
		$this->domain = (empty($_SERVER['HTTPS'])?'http://':'https://').($_SERVER['HTTP_HOST']??'');
		$this->here = $this->domain.($_SERVER['REQUEST_URI']??'');
		$this->domain .= '/';
		$this->url_param = urldecode($_SERVER['QUERY_STRING']??'');
		if(($this->config['localhost']??0)&&!str_starts_with($this->domain,'http://localhost')) return quit((int)http_response_code(403));
		$c = $this->here;
		$n = ini_get('session.name');
		if (isset($_GET[$n])){
			$s = $n.'='.$_GET[$n];
			foreach(['?','&']as$i) $c=str_replace($i.$s,'',$c);
		}
		$this->canonical = $c;
		$this->referer = $_SERVER['HTTP_REFERER']??'';
		$u = $this->config['u_root']??'';
		if(!str_ends_with($u,'/')) $u.='/';
		if(!str_starts_with($u,'/')) $u='/'.$u;
		$this->u_root = $u;
		$this->doc_root = rreplace(rreplace($this->d_root.'/',$u),'/');
		$this->ld_json = ['@context'=>'https://schema.org','@type'=>'WebPage','url'=>$this->canonical,'author'=>['@type'=>'Person','name'=>'unknown'],'image'=>'/favicon.ico'];
		if (isset($this->config['seo.author']) && count($d=explode(',',$this->config['seo.author']))>1){
			$this->ld_json['author']['@type'] = trim($d[0]);
			$this->ld_json['author']['name'] = trim($d[1]);
		}
		if($this->here===$this->domain||$this->here.'/'===$this->domain) $this->ld_json['@type']='WebSite';
		if(!empty($_SERVER['HTTPS'])) header('Strict-Transport-Security:max-age=63072000;includeSubDomains;preload');
		if ((int)($this->config['header_scrict']??0)===1){
			header('X-Frame-Options:SAMEORIGIN');
		}
		$third = $third??((int)($this->config['use_nonce']??1)===0);
		$this->nonce = '';
		if (!$third){
			$this->nonce = one_time_pass(20, 30);
			header("Content-Security-Policy:connect-src 'self';object-src 'none';base-uri 'self';script-src 'nonce-{$this->nonce}' 'strict-dynamic' https:;");
		}
		if(isset($_POST))foreach($_POST as $k=>$v) $_POST[$k]=u8lf($v);
	}
	#ヘッダー content-type
	public function content_type(string $type, string $c='UTF-8'):void{
		$a = strpos($type,'text/')===0?'charset='.$c:'';
		header('Content-Type:'.$type.';'.$a);
	}
	#htmlやmdの変数展開をエスケープする用 通常のhtmlエスケープはこれではなくh関数を使用
	public static function h(string $s):string{
		return str_replace('{','&#123;', str_replace('}','&#125;',$s));
	}
	#ファイル同時アクセス防止
	public function file_lock(string $label):void{
		$s = $this->system_dir.'/flock';
		if(!is_dir($s)) mkdir($s);
		for($f=$s.'/.'.$label;is_file($f);unlink_by_date($s,60)) sleep(1);
		touch($f);
	}
	public function file_unlock(string $label):void{
		$f = $this->system_dir.'/flock/.'.$label;
		if(is_file($f)) unlink($f);
	}
	#ライブラリのinclude
	public function include_lib(string $code, string $mode):string{
		$b = '#!include ';
		$e = ';';
		$a = [];
		while (($p=subrpos($b,$e,$code)) !== ''){
			$i = lreplace(trim($p),'\\');
			$m = '';
			$f = $this->data_dir.'/'.$i;
			foreach (['js','css'] as $j){
				if (str_ends_with($i, '.'.$j)){
					$m = $j;
					break;
				}
			}
			if ($m && !str_starts_with($i,'/')){
				$f = $this->data_dir.'/default/lib/'.$m.'/'.$i;
			} elseif (str_starts_with($i,'/')){
				$f = $this->d_root.$i;
			}
			$r = '';
			if ($m && !in_array($f,$a,true)){
				if ($m === 'js'){
					$r = js_out($f);
				} elseif ($m === 'css'){
					$r = css_out($f);
				}
				$a[] = $f;
			} elseif (!$m){
				if (str_ends_with($i, '.json')){
					$r = js_out($f);
				} else {
					$r = file_get_contents($f);
				}
			}
			$code = str_replace($b.$p.$e, $r, $code);
		}
		foreach(['GAKU_URA_VERSION','EXTRACT_TYPE']as$k) $code=str_replace('{'.$k.'}',constant($k),$code);
		if($mode!=='css') return $code;
		$b = '@import';
		$l = '';
		while (($p=subrpos($b,$e,$code)) !== ''){
			$l .= $b.$p.$e;
			$code = str_replace($b.$p.$e, '', $code);
		}
		return $l.$code;
	}
	#タイトル,説明,bodyタグの中身,[cssファイル,jsファイル,クロール可否,共通css使うか,jsの軽量化,雛形のhtml]
	public function html(string $title,string $summary,string $content,string $css='',string $js='',bool $robots=false,bool $css_default=true,bool $minify=true,?string $htm=null):int{
		$h = '';
		if (str_starts_with($content,'<!DOCTYPE html')){
			$h = str_replace('{CONTENT}', '', $content);
		} else {
			$f = $this->data_dir.'/'.($htm??'default/default.html');
			if(!is_file($f)) return 1;
			$h = file_get_contents($f);
		}
		remove_comment_rows($h, '<!--','-->');
		remove_comment_rows($title, '<','>');
		remove_comment_rows($summary, '<','>');
		if(!$js) remove_comment_rows($h, '<script ','</script>');
		$r = [
		'CSS_URL'=>$this->u_root.'css/?','JS_URL'=>$this->u_root.'js/?',
		'NONCE'=>$this->nonce,'DESCRIPTION'=>self::h(($robots&&not_empty($summary))?$summary:'?'),'TITLE'=>self::h($title),
		'CONTENT'=>self::h($content),'SITE_TITLE'=>self::h($this->config['title']??'?'),'U_ROOT'=>$this->u_root,'GAKU_URA_VERSION'=>GAKU_URA_VERSION];
		if ($this->here !== $this->canonical){
			$h = nreplace($h, '</head>', '<link rel="canonical" href="'.$this->canonical.'"></head>', 1);
			$robots = false;
		}
		if(!$robots) $h=str_replace('<ti','<meta name="robots" content="noindex"><ti',$h);
		if (strpos($h,'{CSS}') !== false){
			$r['CSS'] = $this->include_lib(($css_default?css_out($this->data_dir.'/default/default.css'):'').css_out($css),'css');
		} elseif (file_exists($css)){
			$r['CSS_URL'] .= lreplace(realpath($css),$this->data_dir).($css_default?'':'&STANDALONE');
		}
		if (strpos($h,'{JS}') !== false){
			$r['JS'] = $this->include_lib(js_out($js,$minify),'js');
		} elseif (file_exists($js)){
			$r['JS_URL'] .= lreplace(realpath($js),$this->data_dir).($minify?'':'&NOTMINIFY');
		}
		foreach($r as $k=>$v) $h=str_replace('{'.$k.'}',$v,$h);
		if ($robots && (int)($this->config['seo.enable_ld_json']??0)===1){
			if ($this->ld_json['@type'] !== 'Person'){
				$this->ld_json['name'] = $r['SITE_TITLE'];
				$this->ld_json['headline'] = $r['TITLE'].$r['SITE_TITLE'];
			}
			$this->ld_json['description'] = $summary;
			$j = json_encode($this->ld_json, JSON_UNESCAPED_UNICODE);
			$h = nreplace($h, '</body>', '<script type="application/ld+json">'.$j.'</script></body>', 1);
		}
		echo row(str_replace("\t",'',$h))."\n";
		return 0;
	}
	#data_dir以下フォルダ名,html・mdファイル名,ファイル中の「{変数}」対応表,クロール可否
	public function htmlf(string $project_name,?string $file_name,array $replace,bool $robots=false):int{
		$pr = $this->data_dir.'/'.$project_name;
		$fn = basename($file_name??'index');
		if(strpos($fn,'::')!==false&&strpos($fn,'.')!==false) return -1;
		$h = $pr.'/html/'.(str_replace([':','//'],'',str_replace('::','/',$fn)));
		if(strpos($fn,'.')===false) $h.=is_file($h.'.md')?'.md':'.html';
		if(!is_file($h)) return -1;
		$c = file_get_contents($h);
		if(str_ends_with($h,'.md')) $c=to_html($c);
		remove_comment_rows($c, '<!--','-->');
		$b = '<!include ';
		$e = '>';
		$src = ['js'=>'', 'css'=>$pr.'/css/index.css'];
		while (($p=subrpos($b,$e,$c)) !== ''){
			$t = $b.$p.$e;
			$p = trim($p);
			foreach (['js','css'] as $i){
				if (str_ends_with($p, '.'.$i)){
					if (str_starts_with($p,'/')){
						$src[$i] = $d_root.$p;
					} elseif (is_dir($pr.'/'.$i)){
						$src[$i] = $pr.'/'.$i.'/'.$p;
					} elseif (file_exists($pr.'/'.lreplace($p,'../'))){
						$src[$i] = $pr.'/'.lreplace($p,'../');
					}
					$c = str_replace($t, '', $c);
					continue 2;
				}
			}
			if (str_starts_with($p,'/')){
				$c = file_get_contents($d_root.$p);
				if(str_ends_with($p,'.md')) $c=to_html($c);
			} elseif (str_ends_with($p,'.html')){
				if(is_file($pr.'/html/'.$p)) $c=str_replace($t,file_get_contents($pr.'/html/'.$p),$c);
			} elseif (str_ends_with($p,'.md')){
				if(is_file($pr.'/html/'.$p)) $c=str_replace($t,to_html(file_get_contents($pr.'/html/'.$p)),$c);
			} elseif (is_file($pr.'/'.$p)){
				$c = str_replace($t, file_get_contents($pr.'/'.$p), $c);
			}
			$c = str_replace($t, '', $c);
		}
		foreach($replace as $k=>$v) $c=str_replace('{'.$k.'}',self::h($v),$c);
		$b = '<!option ';
		$s = ['top_page'=>false,'title'=>self::h(innerHTML('h1',$c)),'description'=>self::h(innerHTML('p',$c)),'robots'=>$robots,'css_default_only'=>false,'css_standalone'=>false,'js_minify'=>true,'template'=>null];
		while (($p=subrpos($b,$e,$c))!=='' && $r=explode(' ',$p)){
			$v = ltrim(lreplace($p, $r[0]));
			if(in_array($r[0],['robots','css_default_only','css_standalone','js_minify'])) $v=(bool)$v;
			$s[$r[0]] = $v;
			$c = str_replace($b.$p.$e, '', $c);
		}
		$s['title'] .= '-';
		if($s['css_default_only']) $src['css']='';
		if($s['top_page']) $s['title']='';
		return $this->html($s['title'],$s['description'],$c,$src['css'],$src['js'], $s['robots'],!$s['css_standalone'],$s['js_minify'],$s['template']);
	}
	#エラーページ
	public function not_found(bool $is404=false, string $reason=''):int{
		if($reason==='') $reason='アクセス拒否または無効なURLです。';
		$h = $this->u_root;
		$u = urldecode($_SERVER['REQUEST_URI']??'');
		$f = $this->d_root.$u;
		if($is404&&is_file($f)&&str_starts_with(get($f,1),'#!')) chmod($f,0745);
		if($is404) http_response_code(404);
		foreach (explode(' ',$this->config['error.moved_list']??'') as $m){
			if (($e=strpos($m,'=>')) && ($k=trim(substr($m,0,$e))) && $u===$k){
				$h = trim(substr($m, $e +2));
				break;
			}
		}
		return quit($this->htmlf('404',null,['HERE'=>$this->here,'GAKU_URA_VERSION'=>GAKU_URA_VERSION,'PERHAPS'=>$h,'REASON'=>$reason]));
	}
	#csrfトークン発行
	public function set_csrf_token(string $name, int $l=32, int $r=64):string{
		$t = one_time_pass($l, $r);
		$_SESSION['csrf_token__'.$name] = implode("'",[$t,$this->here]);
		return $t;
	}
	#nameはsetとcheckで同じ文字列にする
	public function check_csrf_token(string $name, string $t, bool $ref):bool{
		$d = explode("'", $_SESSION['csrf_token__'.$name]??'');
		$a = strpos($d[1]??'', '://');
		$b = strpos($this->referer, '://');
		if($_SESSION['csrf_token__'.$name]??'') $_SESSION['csrf_token__'.$name]='';
		return $t&&$d[0]===$t&&(!$ref||($a&&$b&&substr($d[1],$a+3)===substr($this->referer,$b+3)));
	}
	public function form_die():int{return quit($this->htmlf('404','form_die',[]));}
	public function html_mail(string $to, string $title, string $msg, array $headers=[]):bool{
		$f = $this->data_dir.'/default/mail.html';
		if(!is_file($f)) return false;
		$h = file_get_contents($f);
		$from = ini_get('sendmail_from');
		if(!$from) $from=$this->config['mail.addr']??(gethostname().'@'.get_current_user());
		$head[] = 'Content-Type: text/html; charset=UTF-8';
		$head[] = 'Content-Transfer-Encoding: 8bit';
		$head[] = 'From: '.$from;
		$head[] = 'Reply-To: '.$from;
		$head[] = 'MIME-Version: 1.0';
		$head[] = 'Content-type: text/html; charset=utf-8';
		$head[] = 'X-Mailer: gaku-ura'. GAKU_URA_VERSION;
		foreach($headers as $i) $head[]=$i;
		$sub = '=?UTF-8?B?'.base64_encode($title).'?=';
		$r = ['TITLE'=>$title,'MESSAGE'=>$msg,'SITE_TITLE'=>$this->config['title']??'?','DOMAIN'=>$this->domain];
		foreach($r as $k=>$v) $h=str_replace('{'.$k.'}', self::h($v), $h);
		$h = str_replace("\n","\r\n",lf($h));
		return mail($to, $sub, $h, implode("\r\n",$head));
	}
	#学裏ライブラリの上書き展開
	public function upgrade(string $tar_gz, ?array &$reduced=null):int{
		if(!is_file($tar_gz)) return 1;
		$l = 'gaku-ura_upgrade';
		$this->file_lock($l);
		$m = $this->system_dir.'/tmp';
		$t = $m.'/g/';
		$b = $m.'/b/';
		$u = [];
		$ub = [];
		foreach (array_merge(self::UPGRADE_IGNORE,explode(',',$this->config['upgrade.ignore']??'')) as $i){
			$u[] = $this->d_root.'/'.$i;
			$ub[] = $b.$i;
		}
		if(is_dir($m)) rmdir_all($m);
		mkdir($b, 0777, true);
		foreach (self::GAKU_URA_FILES as $f){
			$i = $this->d_root.'/'.$f;
			if(is_file($i)) $f=rreplace($f,basename($f));
			copy_path($i, $b.$f, $ub);
		}
		$a = $m.'/upgrade.tar.gz';
		copy($tar_gz, $a);
		if (!file_extract($a,$t) || !is_dir($t.'gaku-ura')){
			$this->file_unlock($l);
			return 2;
		}
		$r = 0;
		foreach (self::GAKU_URA_FILES as $f){
			$s = $t.$f;
			$o = $this->d_root.'/'.$f;
			if (!file_exists($s)){
				$r = 3;
				if($reduced!==null) $reduced[]=$f;
				continue;
			}
			if (!copy_path($s,$o,$u)){
				copy_path($b, $this->d_root, $u);
				$this->file_unlock($l);
				return 4;
			}
		}
		rmdir_all($m);
		$this->file_unlock($l);
		foreach (path_list($this->d_root) as $p){
			if(!str_starts_with($p,$this->system_dir))foreach(['pl','py','cgi','fcgi']as$i)if(str_ends_with($p,'.'.$i)) chmod($p,0745);
		}
		return $r;
	}
}
