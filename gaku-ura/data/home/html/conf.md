<!include document.css>
<!option robots 0>
# 設定項目一覧
gaku-ura/conf/gaku-ura.conf に設定出来る項目です。
<table>
	<tr><th width="17%">key</th><th width="13%">value</th><th width="10%">default</th><th width="30%">説明</th><th width="30%">例</th></tr>
	<tr><td colspan="5">[conf]</td></tr>
	<tr><td>title</td><td>"string"</td><td>無題</td><td>サイトタイトル</td><td>"学裏サイト"</td></tr>
	<tr><td>use_nonce</td><td>0または1</td><td>1</td><td>ヘッダーにnonceを設定</td><td>1</td></tr>
	<tr><td>header_strict</td><td>0または1</td><td>1</td><td>その他のセキュリティー関連のヘッダーを出力するか設定</td><td>1</td></tr>
	<tr><td>u_root</td><td>"string"</td><td>"/"</td><td>サブディレクトリ用 http://example.com/ 直下ではなくhttp://example.com/test/ のような公開をする場合は値を「"/test/"」にする</td><td>"/gaku-ura/"</td></tr>
	<tr><td>localhost</td><td>0または1</td><td>0</td><td>localhostのみアクセス可能にする設定。1で有効化。gaku-ura9.8.9以降から実装。</td><td></td></tr>
	<tr><td colspan="5">[404]</td></tr>
	<tr><td>error.moved_list</td><td>"dict"</td><td>""</td><td>移動したページ(URL対応表。クオーテーション付きで空白区切り。[エラーになるURI]=>[誘導先URI]の形式)</td><td>"/bbs.php=>/bbs/ /board.php=>/bbs/board/ /bbs/board.php=>/bbs/board/?Board=1"</td></tr>
	<tr><td colspan="5">[upgrade]</td></tr>
	<tr><td>upgrade.ignore</td><td>"list"</td><td>""</td><td>アップグレードで上書きしたくないファイルの一覧(カンマ区切り) 各ファイルの先頭と末尾にスラッシュ禁止</td><td>"gaku-ura/data/users/css/index.css"</td></tr>
	<tr><td colspan="5">[login]</td></tr>
	<tr><td>login.enable</td><td>0または1</td><td>0</td><td>ログイン機能の有効化。指定しなかったり0にすると無効になる</td><td>1</td></tr>
	<tr><td>login.regist</td><td>0または1</td><td>0</td><td>新規登録の受付</td><td>1</td></tr>
	<tr><td>login.admin_revel</td><td>1以上(4以下)</td><td>3</td><td>管理機能が使える権限の最低レベル。0を設定すると警告を出して停止</td><td>4</td></tr>
	<tr><td>login.dir</td><td>"list"</td><td>"/ / / / /"</td><td>各ユーザーの管理機能でアクセス出来る上限のディレクトリ。login.admin_revelが足りないユーザーはそもそもアクセス出来ない</td><td>"/ / / / /../"</td></tr>
	<tr><td>login.dir1</td><td>"string"</td><td></td><td>権限レベルが1のユーザーの上限ディレクトリ</td><td>"/gaku-ura/data/home/"</td></tr>
	<tr><td>login.dir2</td><td>"string"</td><td></td><td>権限レベルが2のユーザーの上限ディレクトリ</td><td></td></tr>
	<tr><td>login.dir3</td><td>"string"</td><td></td><td>権限レベルが3のユーザーの上限ディレクトリ</td><td></td></tr>
	<tr><td>login.dir4</td><td>"string"</td><td></td><td>権限レベルが4のユーザーの上限ディレクトリ</td><td></td></tr>
	<tr><td>login.dir.[グループ名]</td><td>"string"</td><td></td><td>gaku-ura9.8.6以降。指定したグループに属するユーザーの上限ディレクトリ。グループの設定方法は、user_list.tsvの「admin」列の権限レベルの数値に、半角スペース区切りでグループ名を書き足します。権限レベルが3の場合は「3 group1」のようになります。</td><td>login.dir.group1 = "/gaku-ura/data/home"</td></tr>
	<tr><td>login.admin_block</td><td>1以上(4以下)</td><td>0</td><td>管理機能の制限を行う上限のレベル(管理機能にアクセスできる、権限がこれ以下のユーザーに適用する -> login.admin_revel以上login.admin_block以下に適用)</td><td></td></tr>
	<tr><td>login.block_readonly</td><td>0または1</td><td>0</td><td>login.admin_block以下の管理者は、ファイル編集・投稿を禁止(デフォルトは無効)</td><td></td></tr>
	<tr><td>login.allow_ftype</td><td>"list"</td><td></td><td>login.admin_block以下の管理者は、これらで終わるパス以外の編集・投稿禁止(ホワイトリスト) スペース区切り。</td><td>login.allow_ftype = ".html .css. .txt .pdf .png .jpg .bmp .svg .wepb .jpeg .mp3 .mp4 .wav .doc .docx .ppt .pptx .ods .odp"</td></tr>
	<tr><td>login.deny_ftype</td><td>"list"</td><td></td><td>login.admin_block以下の管理者に、これらで終わるパスは閲覧も禁止にする(ブラックリスト) スペース区切り。</td><td>login.block_ftype = ".htaccess .conf"</td></tr>
	<tr><td>login.block_dir_download</td><td>0または1</td><td>0</td><td>管理機能の制限は、ディレクトリダウンロードを行うときに無視されます。ディレクトリダウンロードをブロックするにはこれを有効化。</td><td></td></tr>
	<tr><td colspan="5">[school]</td></tr>
	<tr><td>school.mail</td><td>"/正規表現/"</td><td>""</td><td>このタイプにマッチするメールアドレスでユーザー登録すると自動的に「関係者」と認証されます。</td><td>school.mail = "/^([0-9]{4}[0-9]{4}@example-school\.ac\.jp)$/"</td></tr>
	<tr><td>school.admin_revel</td><td>1以上(4以下)</td><td>0</td><td>認証された場合に自動で割り当てる権限レベル。メール自動送信が出来ない環境で、login.admin_revel以上の値を設定すると、攻撃者が学校のメールアドレスのパターンを知っているなら危険です。</td><td>school.admin_revel = 1</td></tr>
	<tr><td>school.group</td><td>"string"</td><td>""</td><td>認証された場合に自動で割り当てるグループ</td><td>school.group = "school_member"</td></tr>
	<tr><td colspan="5">[mail]</td></tr>
	<tr><td>mail.allow</td><td>0または1</td><td>0</td><td>メール送信が可能であるか (mail関数などを使ってもいいか)</td><td>mail.allow = 1</td></tr>
	<tr><td>mail.auth</td><td>0または1</td><td>0</td><td>ユーザー登録でメールアドレスの本人確認を行う (認証コードを送信する)</td><td>mail.auth = 1</td></tr>
	<tr><td>mail.addr</td><td>"string"</td><td>[実行中のユーザー名]@[ホスト名]</td><td>メール送信のヘッダーに使う送信元アドレス。通常は設定不要です。php.iniに送信元アドレスがすでに設定されているはずです。</td><td>mail.addr = "user@example.com"</td></tr>
	<tr><td>mail.user</td><td>"string"</td><td>""</td><td>smtpサーバーを使って外部アカウントでメール送信する場合のアドレス。phpでは無効です。</td><td>mail.user = "user@example.com"</td></tr>
	<tr><td>mail.passwd</td><td>"string"</td><td>""</td><td>上記のパスワード</td><td>mail.passwd = "password"</td></tr>
	<tr><td>mail.smtp</td><td>"string"</td><td>""</td><td>上記のsmtpサーバー</td><td>mail.smtp = "smtp.example.com"</td></tr>
	<tr><td colspan="5">[cgi]</td></tr>
	<tr><td>cgi.session_dir</td><td>"string"</td><td>"gaku-ura/session"</td><td>セッションデータを保存する場所。phpでは無効です。</td><td>cgi.session_dir = "/home/user/session"</td></tr>
	<tr><td colspan="5">[seo]</td></tr>
	<tr><td>seo.enable</td><td>0または1</td><td>0</td><td>ld+json自動生成の有効化(未指定と0は無効)</td><td>1</td></tr>
	<tr><td>seo.author</td><td>"string"</td><td></td><td>「タイプ, 作者」の形式</td><td>"Person, 早月"</td></tr>
</table>
