<?php
require __DIR__ .'/../conf/db.php';
require __DIR__ .'/../conf/conf.php';
require __DIR__ .'/../conf/users.php';
function up_to(string $path):string{return lreplace(dirname($path),'.');}
function is_editable(string $fname):bool{
	$f = fopen($fname, 'r');
	while (($l=fgets($f)) !== false){
		if (strpos($l,"\0") !== false){
			fclose($f);
			return false;
		}
	}
	fclose($f);
	return true;
}
function file_sort(array &$files, string $dir):void{
	$d = [];
	$f = [];
	foreach($files as $i) is_dir($dir.'/'.$i)?$d[]=$i:$f[]=$i;
	natsort($d);
	natsort($f);
	$files = array_merge($d, $f);
}
function file_perm(string $f):string{return substr(sprintf('%o',fileperms($f)),-3);}
function fsz(string $f):string{
	$s = filesize($f);
	foreach (['','K','M','G','T'] as $k=>$v){
		$b = round(100*$s/1024**$k)/100;
		if($b<1000) return $b.$v.'B';
	}
	return $s;
}
function mkurl(string $file, object &$conf):string{
	$u = '';
	if (str_starts_with($file,$conf->doc_root)){
		$u = lreplace($file,$conf->doc_root);
		$h = $conf->data_dir.'/home/html/';
		if (str_starts_with($file,$h)&&(str_ends_with($file,'.html')||str_ends_with($file,'.md'))){
			$u = $conf->u_root.'?Page='.str_replace('/','::',rreplace(rreplace(lreplace($file,$h),'.html'),'.md'));
		}
	}
	return $u;
}
function choose_group(array $g):string{
	$o = '';
	foreach($g as $i)if((int)$i===0&&$i!=='0') $o.='<option>'.$i.'</option>';
	return $o;
}
function upload(array $fk, string $to, object &$user, array &$user_data):void{
	$t = $fk['tmp_name']??$fk[0];
	$n = $fk['name']??$fk[1];
	if ($t && (int)($fk['error']??$fk[2])===0 && is_file($t) && not_empty($n) && $user->permitted($to,$user_data,true,false)){
		if(!file_exists(dirname($to))) mkdir(dirname($to),0777,true);
		move_uploaded_file($t,$to);
		$l = get($to, 1);
		if ($l && str_starts_with($l,'#!/')){
			chmod($to, 0745);
		} else {
			chmod($to, 0644);
		}
	}
}
function get_msg(string $file, object &$user, string $csrf_token, ?int $uid):string{
	$r = '';
	if(!is_file($file)) return $r;
	foreach (get_rows($file, 1) as $row){
		$d = explode("\t", $row);
		if(count($d)<3) continue;
		$from = get($user->user_list_file, $d[1]+1);
		$nm = 'Unknown';
		if ($from){
			$nm = $user->user_data_convert(explode("\t",$from))['name'];
		}
		$r .= '<dl><dt><a href="?'.$nm.'">'.$nm.'</a> <span class="date">';
		$r .= date('Y/m/d H:i',$d[2]).'('.WEEK_LIST['ja'][date('w',$d[2])].'曜日';
		if (date('d',$d[2]) === date('d')){
			$r .= ', 今日';
		} elseif (date('m',$d[2]) === date('m')){
			$r .= ', 今月';
		} elseif (date('Y',$d[2]) === date('Y')){
			$r .= ', 今年';
		}
		$r .= ')</span>';
		if ($uid===null || $uid===(int)$d[1]){
			$eid = rreplace(basename($file),'.tsv').'-'.$d[0];
			$r .= '<form method="POST" class="edit" id="edit_'.$eid.'">';
			foreach(['csrf_token'=>$csrf_token,'submit'=>'edit','area'=>$eid]as$k=>$v)
				$r .= '<input type="hidden" name="'.$k.'" value="'.$v.'">';
			$r .= '<button type="submit">🗑Delete</button></form>';
		}
		$r .= '</dt><dd>'.$d[3].'</dd></dl>';
	}
	return $r;
}
function set_otp(string $mail, string $mail_dir, object &$conf):bool{
	$f = one_time_pass(12, 24);
	$o = one_time_pass(10, 12);
	$_SESSION[GakuUraUser::SKEY_MAIL] = $f;
	file_put_contents($mail_dir.'/'.$f, $mail."\t".$o, LOCK_EX);
	return $conf->html_mail($mail, '認証コードのお知らせ', '<p>認証コード(OTP): '.$o.'</p><p>このメールに心当たりが無い場合はメッセージを無視してください。</p>');
}
function main(string $from):int{
	$conf = new GakuUra();
	$user = new GakuUraUser($conf);
	if(EXITED()) return 0;
	$submit = $_POST['submit']??$_POST['submit_type']??'';
	$csrf_token = $_POST['csrf_token']??'';
	$is_async = isset($_GET['async'])||isset($_POST['async']);
	$l = $user->login_check();
	$is_login = $l['result'];
	$user_data = $l['user_data']??[];
	$replace = ['GAKU_URA_VERSION'=>GAKU_URA_VERSION,'CONFIG'=>'','WARNING'=>'','FOR_ADMIN'=>'','WEB_OPEN'=>''];
	if ($from === 'home'){
		/* ユーザーホーム */
		if(!$is_login) return exit_mv('./login/');
		if ($submit && $conf->check_csrf_token('user_home', $csrf_token, true)){
			if ($submit === 'logout'){
				unset($_SESSION[GakuUraUser::SKEY_ID]);
				unset($_SESSION[GakuUraUser::SKEY_NAME]);
				unset($_SESSION[GakuUraUser::SKEY_PASSWD]);
				return exit_mv('./');
			} elseif ($submit === 'user_info' && list_isset($_POST,['user_name','mail','new_passwd','profile'])){
				if(!$user->user_exists($_POST['user_name'])) $user_data['name']=$_POST['user_name'];
				if(!$user->is_auth_mail&&!$user->user_exists('',$_POST['mail'])) $user_data['mail']=$_POST['mail'];
				if(not_empty($_POST['new_passwd'])) $user_data['passwd']=password_hash($_POST['new_passwd'],PASSWORD_DEFAULT);
				$user_data['profile'] = str_replace("\n", '&#10;', $_POST['profile']);
				$g = array_slice($user_data['group'],1);
				$a = $_POST['group']??'';
				if(in_array($a,$g,true)) $user_data['group']=array_merge([$user_data['admin'],$a],$g);
				if ($user->change_user_data($user_data) === 0){
					$_SESSION[GakuUraUser::SKEY_NAME] = $user_data['name'];
					$_SESSION[GakuUraUser::SKEY_PASSWD] = $user_data['passwd'];
					$f = filter_var($_POST['mail'],FILTER_VALIDATE_EMAIL);
					if ($f&&!$user->user_exists('',$f)&&$user_data['mail']!==$f&&$user->is_auth_mail){
						if(set_otp($f,$user->mail_dir,$conf)) return exit_mv('./mail/');
					}
				}
				return exit_mv('./');
			} elseif (str_ends_with($submit,'_message') && isset($_POST['message'])){
				$stype = rreplace($submit, '_message');
				$to = null;
				$msg = to_html(h($_POST['message']));
				if (not_empty($_POST['message']) && ($stype!=='session'||not_empty($_POST['to']??''))){
					if($stype==='session') $to=h($_POST['to']);
					$r = $user->send_message($to, $msg, $user_data['id']);
					if ($r === -1){
						$replace['WARNING'] = 'そのようなユーザーは存在しません。';
					} elseif ($r === 1){
						$replace['WARNING'] = '送信失敗';
					}
				} else {
					$replace['WARNING'] = 'メッセージまたは宛先が空です。';
				}
			} elseif ($submit==='edit' && sscanf($_POST['area']??'', '%[^-]-%d', $f, $eid) === 2 && $eid > 0){
				$r = $user->delete_message($f, $eid, $user_data['id']);
				if ($r){
					if ($r === -1){
						$replace['WARNING'] = 'このメッセージは存在しません。';
					} elseif ($r === 1){
						$replace['WARNING'] = '許可が無いなどの理由で失敗しました。';
					}
				}
			}
		}
		if ($conf->url_param === ''){
			$replace['CSRF_TOKEN'] = $conf->set_csrf_token('user_home');
			foreach(['name','mail','profile','admin']as$k) $replace[strtoupper($k)]=$user_data[$k];
			$replace['GROUP0'] = $user_data['group'][1]??'';
			$replace['GROUP'] = choose_group($user_data['group']);
			$replace['EDIT_CUSTOM_MSG'] = '';
			$cf = realpath($user->user_dir.'/html/custom');
			if ($user->permitted($cf.'/custom.html',$user_data,true)){
				$replace['EDIT_CUSTOM_MSG'] = '<a href="admin/?Dir='.lreplace(lreplace($cf,$user_data['own_path']),'/').'&File=custom.html">編集する</a>';
			}
			$a = $user->user_dir.'/html/home_admin.html';
			$replace['PERMIT'] = 'guest user';
			if ($user_data['admin']>=$user->admin_revel && is_file($a)){
				$replace['FOR_ADMIN'] = str_replace('{NAME}',$replace['NAME'],is_file($a)?file_get_contents($a):'');
				$replace['PERMIT'] = 'ファイル管理機能が利用可能(以下のディレクトリがアクセス可能:'.$user_data['own_dir'].')<br>';
				if (($conf->config['login.admin_block']??0)>=$user_data['admin']){
					$replace['PERMIT'] .= 'アクセス制限されています。<br>';
					foreach(['block_readonly','block_dir_download','deny_ftype','allow_ftype']as$t) $replace['PERMIT'].= $t.'='.($conf->config['login.'.$t]??'empty').'<br>';
				}
				$replace['PERMIT'] .= '*別のグループを有効化することで、権限が変わる場合があります。';
			}
			$replace['SESSION_MSG'] = get_msg($user->message_dir.'/to_'.$user_data['id'].'.tsv', $user, $replace['CSRF_TOKEN'], null);
			$replace['THREAD_MSG'] = get_msg($user->message_dir.'/1.tsv', $user, $replace['CSRF_TOKEN'], $user_data['id']);
		} else {
			$from = 'user_page';
			$i = $user->user_exists(h(GakuUraUser::h($conf->url_param)));
			if($i===0) return $conf->not_found();
			$u = $user->user_data_convert(explode("\t", get($user->user_list_file, $i+1)));
			$replace['NAME'] = $u['name'];
			$replace['ADMIN'] = $u['admin'];
			$replace['PROFILE'] = to_html(str_replace('&#10;',"\n",$u['profile']??''));
		}
		if ($is_async){
			$conf->content_type('application/json;charset=UTF-8');
			echo json_encode($replace, JSON_UNESCAPED_UNICODE);
			return 0;
		}
	} elseif ($from === 'admin'){
		/* 管理機能 */
		if (!$is_login){
			http_response_code(302);
			if ($is_async){
				$_SESSION[GakuUraUser::SKEY_FROM]=str_replace(['&download','&async'],'',$_SERVER['REQUEST_URI']??'');
				return -1;
			}
			return exit_mv('../login/');
		}
		if($user_data['admin']<$user->admin_revel) return $conf->not_found();
		$is_edit_mode = 0;
		$menu = $_GET['Menu']??'';
		$c_root = $user_data['own_path'];
		$current_dir = $c_root;
		$uri_dir = h(str_replace('..','',$_GET['Dir']??''));
		$perm_list = ['no'=>0,'DIR'=>0755,'CGI'=>0745,'CGI2'=>0755,'STATIC'=>0644,'STATIC2'=>0666,'MPRIVATE'=>0604,'PRIVATE'=>0600];
		$replace['TITLE'] = '管理機能';
		$replace['MAX_FILE_UPLOADS'] = ini_get('max_file_uploads');
		#要点ファイルショートカット
		$scut = [];
		$api_args['u_root'] = $conf->u_root;
		if ($user->permitted($conf->d_root,$user_data)){
			$api_args['d_root'] = lreplace(lreplace($conf->d_root,$c_root), '/');
			$scut[] = '<a href="?Dir='.$api_args['d_root'].'">TOP</a>';
		}
		#shortcut dir
		foreach ([$conf->data_dir=>'data dir',__DIR__=>'main files',$conf->data_dir.'/default'=>'templates',$conf->data_dir.'/home'=>'homeages',$user->user_dir.'/html/custom'=>'custom'] as $k=>$v){
			if($user->permitted(realpath($k),$user_data)) $scut[$v]='<a href="?Dir='.lreplace($c_root===$k?'':lreplace($k,$c_root),'/').'">'.$v.'</a>';
		}
		#shortcut file admin
		if ($user_data['admin'] >= 4){
			foreach ([$conf->config_file=>'config',$user->user_list_file=>'users'] as $k=>$v){
				$b = basename($k);
				if ($user->permitted($k,$user_data)){
					$scut[$v] = '<a href="?Dir='.lreplace(lreplace(rreplace($k,'/'.$b),$c_root),'/').'&File='.$b.'">'.$v.'</a>';
					$replace[strtoupper($v)] = $scut[$v];
				}
			}
		}
		$replace['SHORTCUT'] = implode('|', $scut);
		#現在位置を特定
		$d = realpath($c_root.'/'.$uri_dir);
		if (is_dir($d)){
			$current_dir = $d;
		} elseif ($is_async){
			http_response_code(404);
			return 1;
		} else {
			$uri_dir = '';
		}
		#投稿
		if ($submit && $conf->check_csrf_token('admin__'.$submit,$csrf_token,true)){
			if ($user_data['admin']<($conf->config['login.admin_block']??0)){
				$user->log_report('fm_post',$user_data);
				return $conf->not_found(false,'権限がありません。');
			}
			if ($submit==='edit_file' && list_isset($_POST,['name','new_name','new_path','perm']) && strpos($_POST['name'],'..')===false && strpos($_POST['name'], '/')===false && is_file($current_dir.'/'.h($_POST['name'])) && isset($perm_list[$_POST['perm']])){
				$path = $current_dir.'/'.h($_POST['name']);
				if (!$user->permitted($path,$user_data,true)){
					if ($is_async){
						http_response_code(403);
						return 4;
					}
					return $conf->not_found(false,'権限がありません。');
				}
				if (($_POST['extract']??'')==='yes'){
					file_extract($path, $current_dir);
				}
				if (($_POST['remove']??'')==='yes'){
					unlink($path);
					return exit_mv('./?Dir='.$uri_dir);
				} else {
					if($_POST['perm']!=='no') chmod($path,$perm_list[$_POST['perm']]);
					if (not_empty($_POST['new_name'])){
						$n = h($_POST['new_name']);
						$p = $current_dir.'/'.$n;
						$d = str_replace('..','',h($_POST['new_path']));
						if (not_empty($d)){
							if(!str_starts_with($d,'/')) $d='/'.$d;
							if(!str_ends_with($d,'/')) $d.='/';
							if(!file_exists($c_root.$d)) mkdir($c_root.$d,0777,true);
							$p = $c_root.$d.$n;
						}
						if (!file_exists($p) && $user->permitted($p,$user_data,true) && rename($path,$p)){
							$path = $p;
							$uri_dir = lreplace(lreplace(rreplace($path,$n),$c_root),'/');
							$_GET['File'] = $n;
						}
					}
					if(isset($_POST['content'])) file_put_contents($path,$_POST['content'],LOCK_EX);
				}
				return exit_mv('?Dir='.$uri_dir.'&File='.$_GET['File'].'&Menu=edit');
			} elseif ($submit==='edit_dir' && list_isset($_POST,['new_name','new_path','perm']) && isset($perm_list[$_POST['perm']])){
				if(!$user->permitted($current_dir,$user_data,true)) return $conf->not_found(false,'権限がありません。');
				if (($_POST['remove']??'')==='yes'){
					rmdir_all($current_dir);
				} else {
					if($_POST['perm']!=='no') chmod($current_dir,$perm_list[$_POST['perm']]);
					$n = h($_POST['new_name']);
					$d = h($_POST['new_path']);
					$p = up_to($current_dir).'/'.$n;
					if (not_empty($d)){
						if(!str_starts_with($d,'/')) $d='/'.$d;
						if(!str_ends_with($d,'/')) $d.='/';
						if(!file_exists($c_root.$d)) mkdir($c_root.$d,0777,true);
						$p = $c_root.$d.$n;
					}
					if (not_empty($n) && !file_exists($p) && $user->permitted($p,$user_data,true) && rename($current_dir,$p)){
						$uri_dir = lreplace(lreplace($p,$c_root),'/');
					}
				}
				return exit_mv('?Dir='.up_to($uri_dir));
			} elseif ($submit==='new' && list_isset($_POST,['new','name'])){
				$a = $_POST['group']??'';
				if (isset($user_data['group'][1]) && $user_data['group'][1] !== $a){
					$g = array_slice($user_data['group'],1);
					if(in_array($a,$g,true)) $user_data['group']=array_unique(array_merge([$user_data['admin'],$a],$g));
					$user->change_user_data($user_data);
					return exit_mv('./?Dir='.$uri_dir);
				}
				$template_dir = $conf->data_dir.'/default/file';
				$name = h(str_replace(['/','..','\\'],'',$_POST['name']));
				$nw = $_POST['new'];
				if (str_starts_with($nw, '/')){
					if(!$user->permitted($conf->d_root.$nw,$user_data,true,false)) return $conf->not_found(false,'権限がありません。');
					if(!file_exists($template_dir.$nw)) touch($template_dir.$nw);
				}
				if ($nw === '/.htaccess'){
					if(!file_exists($current_dir.'/'.$nw)) touch($current_dir.'/'.$nw);
				} elseif ($nw==='/sitemap.xml'){
					$f = $template_dir.$nw;
					$url_list = [''];
					foreach (path_list($conf->data_dir.'/home/html') as $i){
						if(is_file($i)&&(int)basename($i)===0&&!str_starts_with(basename($i),'index.')) $url_list[]=mkurl($i,$conf);
					}
					if((int)($conf->config['login.enable']??0)===1) $url_list[]=$conf->u_root.'users/';
					$t = '';
					foreach(array_unique($url_list)as$i) $t.='<url><loc>'.rreplace($conf->domain,'/').$i.'</loc></url>'."\n";
					$s = str_replace('{URL_LIST}', $t, file_get_contents($f));
					file_put_contents($conf->d_root.$nw, $s, LOCK_EX);
					return exit_mv('?Dir='.lreplace(lreplace($conf->d_root,$c_root),'/').'&File='.basename($f).'&Menu=edit');
				} elseif ($nw==='/robots.txt'){
					$s = file_get_contents($template_dir.$nw);
					$s = str_replace('{DOMAIN}', $conf->domain, $s);
					file_put_contents($conf->d_root.$nw, $s, LOCK_EX);
					return exit_mv('?Dir='.lreplace(lreplace($conf->d_root,$c_root),'/').'&File=robots.txt&Menu=edit');
				} elseif (not_empty($name) && !file_exists($current_dir.'/'.$name)){
					$new_path = $current_dir.'/'.$name;
					if(!$user->permitted($new_path,$user_data,true)) return $conf->not_found(false,'このファイルの作成権限はありません。');
					if ($nw === 'folder'){
						mkdir($new_path,0777,true);
					} elseif ($nw === 'file'){
						touch($new_path);
					} else {
						$r = ['DIRNAME'=>'','GKR_DIR'=>'','DOMAIN'=>$conf->domain,'GAKU_URA_VERSION'=>GAKU_URA_VERSION,'SITE_TITLE'=>($conf->config['title']??'?')];
						if (!str_ends_with($new_path,'.'.$nw) && in_array($nw,['php','html','css','js','pl','py','db'],true)){
							$new_path .= '.'.$nw;
						}
						$t = $template_dir.'/index.'.$nw;
						if ($current_dir === __DIR__){
							if($nw==='php') $t=$template_dir.'/main.php';
							if ($nw==='pl'){
								$t = $template_dir.'/main.pm';
								$nw = 'pm';
								$new_path = rreplace($new_path,'pl',$nw);
							}
						} elseif (str_starts_with($current_dir,$conf->d_root)){
							$r['DIRNAME'] = basename($current_dir);
							$r['GKR_DIR'] = str_repeat('../',substr_count(lreplace($current_dir,$conf->d_root),'/'));
							if($nw==='pl'&&$r['GKR_DIR']==='') $r['GKR_DIR']='./'.$r['GKR_DIR'];
						}
						$s = "\n";
						if(is_file($t)) $s=file_get_contents($t);
						foreach($r as $k=>$v) $s=str_replace('{'.$k.'}',$v,$s);
						file_put_contents($new_path, $s, LOCK_EX);
						if(in_array($nw,['pl','py'],true)) chmod($new_path,0745);
						if ($nw === 'db'){
							return exit_mv('./?Dir='.$uri_dir.'&File='.$name.'&Menu=edit_db');
						}
					}
				}
				#アップロード
				foreach ($_FILES??[] as $k=>$v){
					$t = $_FILES[$k]['tmp_name']??'';
					$n = $_FILES[$k]['name']??'';
					if (gettype($t)===gettype([])){
						$c = count($t);
						for ($i = 0;$i < $c;++$i){
							$t = $_FILES[$k]['tmp_name'][$i];
							$n = $_FILES[$k]['name'][$i]??'';
							$f = $current_dir.'/'.($_FILES[$k]['full_path'][$i]??$n);
							upload([$t,$n,$_FILES[$k]['error'][$i]], $f, $user, $user_data);
						}
					} else {
						upload($_FILES[$k], $current_dir.'/'.$n, $user, $user_data);
					}
				}
				return exit_mv('./?Dir='.$uri_dir);
			} elseif ($submit==='edit_db'&&list_isset($_POST,['dbtype','dbname','query','table','import_name'])){
				#SQLite
				$current_table = h($_POST['table']??'');
				$change_table = h($_POST['table_name']??'');
				$dbname = h(str_replace(['..','/'],'',$_POST['dbname']));
				$table = h($_POST['ctable']);
				if ($_POST['dbtype']==='sqlite' && is_file($current_dir.'/'.$dbname) && $user->permitted($current_dir.'/'.$dbname,$user_data,true)){
					$g = new GakuUraSQL($_POST['dbtype'], $current_dir.'/'.$dbname);
					#インポート
					if (($tn=$_FILES['file']['tmp_name']??'')!=='' && is_file($tn)){
						$fp = fopen($tn,'r');
						$n = h($_FILES['file']['name']);
						if($p=strpos($n,'.')) $n=substr($n,0,$p);
						$n = str_replace(['.','-'], '', $n);
						$a = [];
						$sep = str_ends_with($n,'.tsv')?"\t":',';
						while(($l=fgetcsv($fp,9999999,$sep,'"',''))!==false) $a[]=$l;
						if(not_empty($_POST['import_name'])) $n=$_POST['import_name'];
						$g->import($n, $a, $_POST['first_is_col']??''==='true', true);
						fclose($fp);
					}
					#削除とtable切替を同時に行うと切替の優先で意図しない削除を防止
					if ($g->table_exists($table)){
						$g->finish();
						return exit_mv('./?Dir='.$uri_dir.'&File='.$dbname.'&Menu='.$submit.'&table='.$table);
					}
					if ($current_table === ''){
						$tl = $g->get_tables();
						$current_table = $tl[0]??'';
					}
					#table削除
					if (($_POST['remove_table']??'')==='true' && not_empty($current_table)){
						$g->remove_table($current_table);
						$g->finish();
						return exit_mv('./?Dir='.$uri_dir.'&File='.$dbname.'&Menu='.$menu);
					}
					#SQL文実行
					$sql = $_POST['query'];
					if (!not_empty($sql) && ($_POST['export']??'')==='true'){
						$conf->content_type('text/plain');
						header('Content-Description:File Transfer');
						header('Content-Disposition:attachment;filename="'.$current_table.'.csv"');
						echo $g->export($current_table);
						$g->finish();
						return 0;
					}
					if (not_empty($sql)){
						$conf->content_type('text/plain');
						$r = $g->exec($sql);
						if ($r && (str_starts_with(strtoupper($sql),'SELECT ')||str_starts_with(strtoupper($sql),'SHOW '))){
							foreach ($r as $l){
								foreach($l as $k=>$v) echo "$k:$v\n";
								echo "\n";
							}
							$g->finish();
							return 0;
						}
						if ($r === false){
							echo $g->error_msg;
							$g->finish();
							return 0;
						}
					}
					#table名変更
					if ($change_table && $change_table!==$current_table){
						if($g->change_table($current_table, $change_table)) $current_table=$change_table;
					}
					#列変更
					$c = $g->get_cols($current_table);
					foreach ($c as $i=>$j){
						if ($j!==$g->id_col && ($_POST['col,'.$j]??'')!=='' && $_POST['col,'.$j]!==$j){
							if($g->change_col($current_table, $j, $_POST['col,'.$j])) $c[$i]=$_POST['col,'.$j];
						}
					}
					#id列が無いデータベースは未対応
					if (in_array($g->id_col,$c,true)){
						foreach ($g->get_rows($current_table) as $r){
							if (isset($r[$g->id_col]) && ($_POST['remove_row,'.$r[$g->id_col]]??'') === 'true'){
								#行削除
								$g->remove_row($current_table, $g->id_col.'=?', [$r[$g->id_col]]);
							} else {
								#行編集
								$is_change = false;
								$change_row = [];
								foreach ($c as $k){
									if (isset($_POST[$r[$g->id_col].','.$k]) && $_POST[$r[$g->id_col].','.$k]!=strval($r[$k]??'')){
										$change_row[$k] = $_POST[$r[$g->id_col].','.$k];
										$is_change = true;
									}
								}
								if($is_change) $g->change_row($current_table, $change_row, $g->id_col.'=?', [$r[$g->id_col]]);
							}
						}
					}
					#行追加
					$is_add = false;
					$add = [];
					$nl = 'new,';
					foreach ($c as $i){
						if ($i!==$g->id_col && isset($_POST[$nl.$i]) && not_empty($_POST[$nl.$i])){
							$is_add = true;
							$add[$i] = $_POST[$nl.$i];
						}
					}
					if($is_add) $g->append_row($current_table,$add);
					$g->finish();
					return exit_mv('./?Dir='.$uri_dir.'&File='.basename($dbname).'&Menu='.$submit.'&table='.$current_table);
				}
			} elseif ($submit==='upgrade' && $user_data['admin']>=4 && str_starts_with($conf->d_root,$c_root) && isset($_POST['reupgrade'])){
				#upgrade
				$replace['FORM'] = '<a href="../">戻る</a>';
				$replace['GAKU_URA_FILES'] = implode('&#10;', GakuUra::GAKU_URA_FILES);
				$replace['UPGRADE_IGNORE'] = implode('&#10;',GakuUra::UPGRADE_IGNORE).'&#10;'.($conf->config['upgrade.ignore']??'');
				if (isset($_POST['file']) && $_POST['reupgrade']==='true' && is_file($conf->data_dir.'/'.$_POST['file'])){
					$r = $conf->upgrade($conf->data_dir.'/'.$_POST['file']);
					unlink($conf->data_dir.'/'.$_POST['file']);
					$m = '完了(success)';
					if($r!==0) $m='失敗(failed)';
					$m .= ' status:'.$r;
					$replace['ERROR_MSG'] = $m;
				} else {
					$f = $_FILES['file']['tmp_name']??'';
					$a = $conf->data_dir.'/'.($_FILES['file']['name']??'');
					$d = [];
					$r = $conf->upgrade($f, $d);
					move_uploaded_file($f, $a);
					$m = '成功(success)';
					if ($r === 1){
						$m = '失敗(invalid file)';
					} elseif ($r === 2){
						$m = '失敗(cannot extract)';
					} elseif ($r === 3){
						$m = '警告(ファイル:'.implode(',',$d).' は廃止されました)';
					} elseif ($r === 4){
						$m = '失敗(permission denied)';
					}
					$m .= ' status:'.$r;
					if ($r===0 || $r===3){
						$m .= '<b>操作はまだ完了していません。</b>アップグレード対象のファイル一覧が更新されたので、以下のボタンを押して完了してください。';
						if($m===3) $m.=implode(',',$d).' は廃止されました。';
						$m .= '<form method="POST"><label><button type="submit" name="submit" value="'.$submit.'">完了</button></label><input type="hidden" name="csrf_token" value="'.$conf->set_csrf_token('admin__upgrade').'"><input type="hidden" name="file" value="'.basename($a).'"><input type="hidden" name="reupgrade" value="true"></form>';
					} else {
						$m .= '失敗しました。';
					}
					$replace['ERROR_MSG'] = $m;
				}
				return $conf->htmlf('users', 'upgrade', $replace);
			} else {
				return $conf->form_die();
			}
			return exit_mv($conf->here);
		}
		#upgrade menu
		if ($menu === 'upgrade'){
			$from = 'upgrade';
			$replace['ERROR_MSG'] = $user_data['admin']>=4?'<a href="../#reginfo">グループを変更してください</a>':'権限がありません';
			$replace['FORM'] = '';
			$replace['GAKU_URA_FILES'] = implode('&#10;', GakuUra::GAKU_URA_FILES);
			$replace['UPGRADE_IGNORE'] = implode('&#10;',GakuUra::UPGRADE_IGNORE).'&#10;'.($conf->config['upgrade.ignore']??'');
			if ($user_data['admin']>=4 && str_starts_with($conf->d_root,$c_root)){
				$replace['ERROR_MSG'] = '';
				$f = $user->user_dir.'/html/upgrade_form.html';
				$replace['FORM'] = is_file($f)?file_get_contents($f):'';
				remove_comment_rows($replace['FORM'], '<!--','-->');
				$replace['FORM'] = str_replace('{CSRF_TOKEN}',$conf->set_csrf_token('admin__upgrade'),$replace['FORM']);
			}
		} elseif (($_GET['File']??'')!=='' && strpos($_GET['File'],'..')===false && strpos($_GET['File'], '/')===false){
			#ファイルがある
			$bname = h($_GET['File']);
			$current_file = $current_dir.'/'.$bname;
			if (!is_file($current_file)){
				if ($is_async){
					http_response_code(404);
					return 2;
				}
				return exit_mv('?Dir='.$uri_dir);
			}
			if(!$user->permitted($current_file,$user_data)) return $conf->not_found(false,'権限がありません。');
			$editable = is_editable($current_file);
			if (isset($_GET['download']) || (!$editable&&!str_starts_with($menu,'edit'))){
				if (!$user->permitted($current_file,$user_data,false,true)){
					$user->log_report('fm_get',$user_data);
					return $conf->not_found(false,'権限がありません');
				}
				header('Content-Description:File Transfer');
				$conf->content_type(mime_content_type($current_file));
				header('Content-Disposition:inline;filename="'.$bname.'"');
				header('Expires:0');
				header('Cache-Control:must-revalidate');
				header('Pragma:public');
				header('Content-Length:'.filesize($current_file));
				readfile($current_file);
				return 0;
			}
			$replace['TITLE'] = lreplace($current_file, $c_root);
			$replace['EXIT'] = '?Dir='.$uri_dir;
			if ($menu === 'edit_db'){
				#データベース編集
				$from = 'admin_edit_table';
				$replace['SUBMIT_TYPE'] = 'edit_db';
				$replace['DBTYPE'] = 'sqlite';
				$replace['DBNAME'] = $bname;
				$replace['COLS'] = '';
				$replace['ROWS'] = '';
				$replace['TABLE_LIST'] = '';
				$g = new GakuUraSQL('sqlite', $current_file);
				$tl = $g->get_tables();
				$t = $_GET['table']??'';
				if($t==='') $t=$tl[0]??'';
				if ($tl!==[] && $g->table_exists($t)){
					$c = $g->get_cols($t);
					$ci = $g->get_cols_type($t);
					$replace['COLS'] = '<th style="width:3em;"></th>';
					foreach ($c as $i){
						if ($i === $g->id_col){
							$replace['COLS'] .= '<th style="width:3em;">'.h($i).'</th>';
						} else {
							$replace['COLS'] .= '<th><input type="text" name="col,'.h($i).'" value="'.h($i).'" style="width:100%;border:0;outline:0;"><i style="font:.8em/1 sans-serif;display:block;text-align:left;">'.$ci[$i].'</i></th>';
						}
					}
					foreach ($g->get_rows($t) as $r){
						$i = array_values($r)[0];
						$replace['ROWS'] .= '<tr><td><label><input type="checkbox" name="remove_row,'.h($i).'" value="true">削除</label></td>';
						foreach ($r as $k=>$v){
							if ($k === $g->id_col){
								$replace['ROWS'] .= '<td>'.h($v).'</td>';
							} elseif (in_array($k,$c,true)){
								$replace['ROWS'] .= '<td><input type="text" name="'.h($i).','.h($k).'" value="'.h($v??'').'"></td>';
							}
						}
						$replace['ROWS'] .= '</tr>';
						++$i;
					}
					$replace['ROWS'] .= '<tr><td>追加</td>';
					foreach ($c as $r){
						if ($r === $g->id_col){
							$replace['ROWS'] .= '<td></td>';
						} else {
							$replace['ROWS'] .= '<td><input type="text" name="new,'.h($r).'"></td>';
						}
					}
					$replace['ROWS'] .= '</tr>';
				} else {
					$t = '';
				}
				$replace['TABLE'] = h($t);
				foreach($tl as $i) if($i!==$t)$replace['TABLE_LIST'].='<option>'.h($i).'</option>';
				$g->finish();
			} else {
				#編集
				$is_edit_mode = 1;
				$d = '?Dir='.$uri_dir.'&File='.$bname.'&download';
				$replace['PATH'] = lreplace($current_dir, $c_root);
				$replace['NAME'] = $bname;
				$replace['PERM'] = file_perm($current_file);
				$replace['SUBMIT_TYPE'] = 'edit_file';
				$m = mime_content_type($current_file);
				$f = '';
				$cfl = strtolower($current_file);
				if (str_ends_with($cfl,'.db')){
					$f = '<p><a href="?Dir='.$uri_dir.'&File='.$bname.'&Menu=edit_db">tableを編集</a></p>';
				} elseif (preg_match(EXTRACT_TYPE,$cfl)===1){
					$f = '<p><label><input type="checkbox" name="extract" value="yes">展開する</label></p>';
				}
				if ($editable){
					$c = str_replace("\t",'&#9;',str_replace("\n",'&#10;',u8lf(h(file_get_contents($current_file)))));
					$f .= '<p><label><textarea name="content" id="text">'.$c.'</textarea></label></p>';
				} elseif (str_starts_with($m,'image/')){
					$f .= '<p><img style="max-width:100%;height:auto;" src="'.$d.'"></p>';
				} elseif (str_starts_with($m,'audio/')){
					$f .= '<p><audio controls src="'.$d.'"></audio></p>';
				} elseif (str_starts_with($m,'video/')){
					$f .= '<p><video controls src="'.$d.'"></video></p>';
				}
				$replace['FORM_AFTER'] = $is_async?'':$f;
				$replace['DOWNLOAD'] = $d;
				$u = mkurl($current_file,$conf);
				if($u!=='') $replace['WEB_OPEN']='<a href="'.$u.'" target="_blank">WEBで開く</a>';
			}
			$replace['CSRF_TOKEN'] = $conf->set_csrf_token('admin__'.$replace['SUBMIT_TYPE']);
		} elseif (not_empty($uri_dir) && $menu==='edit'){
			#ディレクトリの編集
			if(!$user->permitted($current_dir,$user_data,true,false)) return $conf->not_found(false,'権限がありません。');
			$replace['FORM_AFTER'] = '';
			$is_edit_mode = 1;
			$bname = basename($current_dir);
			$replace['TITLE'] = lreplace($current_dir, $c_root);
			$replace['EXIT'] = '?Dir='.up_to($uri_dir);
			$replace['PATH'] = lreplace(up_to($current_dir), $c_root);
			$replace['NAME'] = $bname;
			$replace['PERM'] = file_perm($current_dir);
			$replace['SUBMIT_TYPE'] = 'edit_dir';
			$replace['CSRF_TOKEN'] = $conf->set_csrf_token('admin__edit_dir');
			if(str_starts_with($current_dir,$conf->doc_root)) $replace['WEB_OPEN']='<a href="'.lreplace($current_dir,$conf->doc_root).'" target="_blank">WEBで開く</a>';
			$replace['DOWNLOAD'] = '?Dir='.$uri_dir.'&download';
		} elseif (isset($_GET['download'])){
			if(!$user->permitted($current_dir,$user_data,false,true)) return $conf->not_found(false,'権限がありません。');
			$fl = [];
			foreach(path_list($current_dir)as$i)if(!$user->permitted($i,$user_data))$fl[]=$i;
			if (!file_compress($current_dir, $_GET['type']??'tar.gz',null,$fl)){
				return $conf->not_found(false,'圧縮失敗');
			}
			return 0;
		} else {
			if(!$user->permitted($current_dir,$user_data)) return $conf->not_found(false,'権限がありません。');
			$replace['CSRF_TOKEN'] = $conf->set_csrf_token('admin__new');
			$l = '';
			for($i=dirname($uri_dir);$i!==($j=dirname($i));$i=$j) $l='/<a href="?Dir='.$i.'">'.basename($i).'</a>'.$l;
			$replace['PATH'] = '<a href="./">[root]</a>'.$l.'/'.basename($uri_dir);
			$p = '';
			#先頭の/禁止
			$u = $uri_dir;
			if($u!=='') $u.='/';
			$files = scandir($current_dir,SCANDIR_SORT_NONE);
			file_sort($files, $current_dir);
			foreach ($files as $f){
				if($f==='.'||$f==='..') continue;
				$file = $current_dir.'/'.$f;
				$fmt = '<tr><td><a href="?Dir=%s" class="file_name%s" url="'.mkurl($file,$conf).'">'.$f.'</a></td><td><a href="?Dir=%s&Menu=edit" class="edit_link">編集</a></td><td>%s</td><td>%s</td><td>'.date('Y年m月d日 H:i',filemtime($file)).'</td></tr>';
				if (is_dir($file)){
					$p .= sprintf($fmt, $u.$f,' dir',$u.$f,'フォルダ',count(scandir($file))-2 .'item');
				} else {
					$e = str_ends_with($f,'.db')?'&Menu=edit_db':'';
					$p .= sprintf($fmt, $uri_dir.'&File='.$f.$e,'',$uri_dir.'&File='.$f,mime_content_type($file),fsz($file));
				}
			}
			$replace['FILE_LIST'] = $p;
			$replace['GROUP'] = choose_group($user_data['group']);
		}
		if ($is_edit_mode){
			if ($is_async){
				$conf->content_type('application/json;charset=UTF-8');
				echo json_encode($replace, JSON_UNESCAPED_UNICODE);
				return 0;
			}
			$from = 'admin_edit';
		}
	} elseif ($from === 'login'){
		/* ログイン */
		if($is_login) return exit_mv('../');
		if (list_isset($_POST,['user_name','passwd']) && $conf->check_csrf_token('login',$csrf_token,true)){
			$user->try_login(h($_POST['user_name']),$_POST['passwd'],true);
			$replace['WARNING'] = 'ユーザー名またはパスワードが正しくありません。';
			$user->log_report('login_failed',$user_data);
		}
		$replace['CSRF_TOKEN'] = $conf->set_csrf_token('login');
	} elseif ($from === 'regist'){
		/* 新規登録 */
		if(!(int)($conf->config['login.regist']??0)) return $conf->not_found(false,'新規登録は無効に設定されています。');
		if (list_isset($_POST,['user_name','mail','passwd']) && $conf->check_csrf_token('regist',$csrf_token,true)){
			$p = ['name'=>$_POST['user_name'], 'passwd'=>$_POST['passwd']];
			if(!$user->is_auth_mail) $p['mail']=$_POST['mail'];
			if (not_empty($p['passwd'])){
				$p['passwd'] = password_hash($p['passwd'], PASSWORD_DEFAULT);
				$r = $user->change_user_data($p);
				if ($r){
					$replace['WARNING'] = ['名前が入力されていません。','名前が長過ぎます。','このユーザーはすでに存在します。'][$r-1]??'error';
				} else {
					$f = filter_var($_POST['mail'],FILTER_VALIDATE_EMAIL);
					if ($f && $user->is_auth_mail){
						if(set_otp($f, $user->mail_dir, $conf)) return exit_mv('../../mail/');
					}
					return exit_mv('../../');
				}
			} else {
				$replace['WARNING'] = 'パスワードが入力されていません。';
			}
		}
		$replace['CSRF_TOKEN'] = $conf->set_csrf_token('regist');
	} elseif ($from === 'mail'){
		/* mail本人確認 */
		unlink_by_date($user->mail_dir, 1800);
		if(!$is_login||!isset($_SESSION[GakuUraUser::SKEY_MAIL])||!is_file($user->mail_dir.'/'.$_SESSION[GakuUraUser::SKEY_MAIL])) return exit_mv('../');
		$f = $user->mail_dir.'/'.$_SESSION[GakuUraUser::SKEY_MAIL];
		list($m, $p) = explode("\t", get($f,1));
		if (isset($_POST['otp']) && $conf->check_csrf_token('mail',$csrf_token,true)){
			if ($p === $_POST['otp']){
				$user_data['mail'] = $m;
				$user->change_user_data($user_data);
				unlink($f);
				unset($_SESSION[GakuUraUser::SKEY_MAIL]);
				return exit_mv('../');
			}
			$replace['WARNING'] = 'OTPが違います。';
		}
		$replace['CSRF_TOKEN'] = $conf->set_csrf_token('mail');
	}
	$conf->content_type('text/html');
	return $conf->htmlf('users', $from, $replace);
}
