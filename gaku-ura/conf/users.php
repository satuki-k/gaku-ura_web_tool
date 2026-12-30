<?php
#ユーザー登録や変更・取得等の機能
class GakuUraUser{
	public string $user_dir;
	public string $user_list_file;
	public string $message_dir;
	public string $mail_dir;
	public array $user_list_keys;
	public array $own_dir;
	public int $admin_revel;
	public bool $is_auth_mail;
	private object $c;
	public const SKEY_ID = 'gaku-ura_login:id';
	public const SKEY_PASSWD = 'galu-ura_login:passwd';
	public const SKEY_NAME = 'gaku-ura_login:name';
	public const SKEY_MAIL = 'gaku-ura_login:mail';
	public const SKEY_FROM = 'gaku-ura_login:from';
	public const TABLE_NAME = 'user_list';
	public const MESSAGE_LABEL = 'gaku-ura_message_';
	#GakuUraオブジェクトが引数
	function __construct(object &$conf){
		if((int)($conf->config['login.enable']??0)===0) return $conf->not_found(false,'disabled');
		$d = explode(' ', $conf->config['login.dir']??'');
		$this->own_dir = [];
		for ($i = 0;$i < 5;++$i){
			$j = $conf->config['login.dir'.$i]??$d[$i]??'';
			if(!str_ends_with($j,'/')) $j.='/';
			if(!str_starts_with($j,'/')) $j='/'.$j;
			$this->own_dir[$i] = $j;
		}
		$this->admin_revel = (int)($conf->config['login.admin_revel']??3);
		$this->user_dir = $conf->data_dir.'/users';
		$this->mail_dir = $this->user_dir.'/mail';
		$this->message_dir = $this->user_dir.'/message';
		$this->is_auth_mail = (int)($conf->config['mail.allow']??0)&&(int)($conf->config['mail.auth']??0);
		$this->user_list_file = $this->user_dir.'/'.self::TABLE_NAME.'.tsv';
		$this->user_list_keys = ['id','name','mail','passwd','admin','profile','enable'];
		if(!file_exists($this->message_dir)) mkdir($this->message_dir);
		if(!file_exists($this->mail_dir)) mkdir($this->mail_dir);
		$rows = get_rows($this->user_list_file, 1);
		if ($rows && count($rows)>1){
			$f = explode("\t", $rows[0]);
			foreach($this->user_list_keys as $k) if(!in_array($k,$f,true))return $conf->not_found(false,'Col "'.$k.'" is not in "user_list.tsv".');
			$this->user_list_keys = $f;
		} else {
			file_put_contents($this->user_list_file, implode("\t",$this->user_list_keys)."\n", LOCK_EX);
		}
		$this->c = $conf;
	}
	#区切り文字エスケープ
	public static function h(string $t):string{return str_replace("\t",'',$t);}
	#ユーザー情報の単純配列を、ユーザー一覧ファイルの1行目をキーにした連想配列に変換
	public function user_data_convert(array $row):array{
		$d = [];
		$l = count($this->user_list_keys);
		for($i=0;$i<$l;++$i) $d[$this->user_list_keys[$i]]=$row[$i]??'';
		foreach(['id','enable']as$i) $d[$i]=(int)$d[$i];
		$a = explode(' ', $d['admin']);
		$a[0] = (int)$a[0];
		$d['admin'] = $a[0];
		$d['group'] = $a;
		return $d;
	}
	public function login_check():array{
		$r = ['result'=>false];
		$m = [self::SKEY_ID, self::SKEY_NAME, self::SKEY_PASSWD];
		$s = [];
		if (list_isset($_SESSION,$m) && (int)$_SESSION[$m[0]]>0){
			foreach($m as $i) $s[]=$_SESSION[$i];
			$s[0] = (int)$s[0];
			$l = get($this->user_list_file, $s[0]+1);
			if ($l){
				$u = $this->user_data_convert(explode("\t", $l));
				foreach(['id','enable']as$i) $u[$i]=(int)$u[$i];
				if ($u['enable'] && $u['id']===$s[0] && $u['name']===$s[1] && $u['passwd']===$s[2]){
					$r['result'] = true;
					foreach ($u['group'] as $g){
						$j = $this->c->config['login.dir.'.$g]??'';
						if ($j !== ''){
							if(!str_ends_with($j,'/')) $j.='/';
							if(!str_starts_with($j,'/')) $j='/'.$j;
							$this->own_dir[$g] = $j;
						}
					}
					$u['own_dir'] = $this->own_dir[$u['group'][0]];
					if(isset($u['group'][1])) $u['own_dir']=$this->own_dir[$u['group'][1]]??$u['own_dir'];
					$u['own_path'] = realpath($this->c->d_root.$u['own_dir']);
					$r['user_data'] = $u;
				}
			}
		}
		if (!$r['result'] && strpos($_SERVER['REQUEST_URI']??'','/login/')===false){
			$_SESSION[self::SKEY_FROM] = $_SERVER['REQUEST_URI'];#ログイン後復帰する用
		}
		return $r;
	}
	public function try_login(string $name, string $passwd, bool $mv=false):int{
		if($name===''||$passwd=='') return 1;
		foreach (get_rows($this->user_list_file,2) as $l){
			$d = $this->user_data_convert(explode("\t", $l));
			if ((int)$d['enable']===1&&($d['mail']===$name||$d['name']===$name)&&password_verify($passwd,$d['passwd'])){
				$p = (int)subrpos('$2y$','$',$d['passwd']);
				if ($p > 0 && $p < 14){
					$d['passwd'] = password_hash($passwd,PASSWORD_BCRYPT,['cost'=>14]);
					$this->change_user_data($d);
				}
				$_SESSION[self::SKEY_ID] = $d['id'];
				$_SESSION[self::SKEY_NAME] = $d['name'];
				$_SESSION[self::SKEY_PASSWD] = $d['passwd'];
				if($mv) exit_mv($_SESSION[self::SKEY_FROM]??'../');
				return 0;
			}
		}
		return 2;
	}
	public function user_exists(string $name, string $mail=''):int{
		$n = row(self::h($name));
		$m = (string)filter_var($mail, FILTER_VALIDATE_EMAIL, FILTER_NULL_ON_FAILURE);
		$i = 0;
		foreach (get_rows($this->user_list_file,2) as $l){
			++$i;
			$d = $this->user_data_convert(explode("\t", $l));
			if ((int)$d['enable'] === 1){
				if($m!==''&&$d['mail']===$m) return $i;
				if($n!==''&&$d['name']===$n) return $i;
			}
		}
		return 0;
	}
	#idが0なら新規登録になる
	public function change_user_data(array $user_data):int{
		$id = (int)($user_data['id']??0);
		$user_data['mail'] = (string)filter_var($user_data['mail']??'',FILTER_VALIDATE_EMAIL, FILTER_NULL_ON_FAILURE);
		if(!not_empty($user_data['name']??'')) return 1;
		if(strlen($user_data['name'])>32) return 2;
		if($id<1&&$this->user_exists($user_data['name'],$user_data['mail'])) return 3;
		if(subrpos('$','$',$user_data['passwd'])==='') return 4;
		$user_data['admin'] = max((int)($user_data['admin']??0), 0);
		$user_data['enable'] = (int)($user_data['enable']??1);
		$sm = $this->c->config['school.mail']??'';
		$sg = $this->c->config['school.group']??'';
		$sa = $this->c->config['school.admin_revel']??'';
		if ($sm && ($sg||$sa) && preg_match($sm, $user_data['mail'])===1){
			if ($sa && $id<1){
				$user_data['admin'] = (int)$sa;
				$user_data['group'] = array_merge([(int)$sa],array_slice($user_data['group']??[],1));
			}
			if ($sg){
				$user_data['admin'] .= ' '.$sg;
				$user_data['group'] = array_merge($user_data['group'], [$sg]);
			}
		}
		$this->c->file_lock(self::TABLE_NAME);
		$rows = get_rows($this->user_list_file, 1);
		if($id>0&&isset($user_data['group'])) $user_data['admin']=implode(' ',array_unique($user_data['group']));
		$row = '';
		foreach ($this->user_list_keys as $k){
			if(isset($user_data[$k])) $row.=trim(self::h($user_data[$k]));
			$row .= "\t";
		}
		$row = rtrim(row($row));
		if ($id < 1){
			$d = explode("\t", $row);
			$l = explode("\t", $rows[count($rows)-1]);
			$i = array_search('id', $this->user_list_keys);
			if($l[$i]==='id') $l[$i]=0;
			$d[$i] = (int)$l[$i] +1;
			file_put_contents($this->user_list_file, implode("\t",$d)."\n", FILE_APPEND|LOCK_EX);
			$_SESSION[self::SKEY_ID] = $d[$i];
			$_SESSION[self::SKEY_NAME] = $user_data['name'];
			$_SESSION[self::SKEY_PASSWD] = $user_data['passwd'];
		} else {
			$l = get($this->user_list_file, $id+1);
			if ($l !== $row){
				$rows[$id] = $row;
				file_put_contents($this->user_list_file, implode("\n",$rows)."\n", LOCK_EX);
			}
		}
		$this->c->file_unlock(self::TABLE_NAME);
		return 0;
	}
	#ファイル権限確認
	public function permitted(string $file, array $user_data, bool $write=false, bool $download=false):bool{
		if(
			!str_starts_with($file,$user_data['own_path'])||
			$this->admin_revel>$user_data['admin']||
			(
				(
					str_starts_with($file,$this->user_dir.'/'.self::TABLE_NAME)||
					str_starts_with($file,$this->message_dir)||
					str_starts_with($file,$this->mail_dir)||
					str_starts_with($file,dirname(__DIR__).'/session')||
					(str_starts_with($file,$this->user_dir)&&str_ends_with($file,'.log'))||
					$file===$this->c->config_file
				)
				&&$user_data['admin']<4
			)
		) return false;
		if (($this->c->config['login.admin_block']??0)>=$user_data['admin']){
			if((($this->c->config['login.block_readonly']??0)&&$write)||($download&&($this->c->config['login.block_dir_download']??0))) return false;
			foreach(explode(' ',$this->c->config['login.deny_ftype']??'')as$i) if(str_ends_with($file,$i)) return false;
			if ($write&&!is_dir($file)){
				$o = 1;
				foreach (explode(' ',strtolower($this->c->config['login.allow_ftype']??'')) as $i){
					if (str_ends_with($file,$i)){
						$o = 0;
						break;
					}
				}
				if($o) return false;
			}
		}
		return true;
	}
	#message
	private function _write_msg(string $lb, string $row):bool{
		$file = $this->message_dir.'/'.$lb.'.tsv';
		$lb = self::MESSAGE_LABEL.$lb;
		$this->c->file_lock($lb);
		try{
			$old = '';
			if (is_file($file)){
				$old = file_get_contents($file);
				$row = (explode("\t",get($file,1))[0]+1)."\t".$row;
			} else {
				$row = "1\t".$row;
			}
			file_put_contents($file, $row.$old, LOCK_EX);
		}catch(Exception $e){
			$this->c->file_unlock($lb);
			return false;
		}
		$this->c->file_unlock($lb);
		return true;
	}
	public function send_message(?string $to, string $msg, int $from):int{
		$row = row(implode("\t",[$from,time(),self::h($msg)]))."\n";
		if(($to??'')==='') return $this->_write_msg('1',$row)?0:1;
		$snd = $this->user_exists($to);
		if(!$snd) $snd=$this->user_exists('', $to);
		if(!$snd) return -1;
		$row2 = row(implode("\t",[$from,time(),'<span class="send_copy">[To:'.$to.']</span>(送信済み)<br>'.self::h($msg)]))."\n";
		return ($this->_write_msg('to_'.$snd,$row)&&($snd==$from||$this->_write_msg('to_'.$from,$row2)))?0:1;
	}
	public function delete_message(string $msg_label, int $eid, int $uid):int{
		$message_file = $this->message_dir.'/'.$msg_label.'.tsv';
		if(!is_file($message_file)) return -1;
		$lb = self::MESSAGE_LABEL.$msg_label;
		$this->c->file_lock($lb);
		$rows = get_rows($message_file, 1);
		$lid = bisect_search($rows, count($rows), $eid, true);
		if (
			$lid === -1 ||
			(str_starts_with($msg_label,'to_') && $msg_label !== 'to_'.$uid) ||
			(!str_starts_with($msg_label,'to_') && (int)explode("\t",$rows[$lid])[1] !== $uid)
		){
			$this->c->file_unlock($lb);
			return 1;
		}
		unset($rows[$lid]);
		$new_rows = implode("\n", $rows);
		if ($new_rows === ''){
			unlink($message_file);
		} else {
			file_put_contents($message_file, $new_rows, LOCK_EX);
		}
		$this->c->file_unlock($lb);
		return 0;
	}
	public function log_report(string $label, array $user_data):void{
		$f = $this->user_dir.'/'.$label.'.log';
		if(is_file($f)&&filesize($f)>(1024*10)) rename($f,$f.date('Y-m-d-H-i.log'));
		$msg = [date('Y-m/d H:i'), get_ip(), $user_data['id']??'0', $user_data['name']??'unknown', $this->c->here];
		foreach($_POST as $k=>$v)if(strpos($k,'pass')===false) $msg[]=$k.'='.$v;
		file_put_contents($f, implode("\t",$msg)."\n", LOCK_EX|FILE_APPEND);
	}
}

