<!include GakuUraEX/code.css>
<!option template default/lib/template.html>
<!option css_standalone 1>
# 設定項目一覧
gaku-ura/conf/gaku-ura.conf に設定出来る項目です。
<a href="?Page=GakuUraEX">ガイドへ戻る</a>

* <a href="#upgrade.ignore">upgrade.ignoreの活用方法</a>
* <a href="#cgi.session_dir">cgi.session_dirの補足</a>
* <a href="#login.admin_block">login.admin_blockの重要性</a>

|      key      |  value  | default |         説明         |       例       |
|----------------|--------|------------|-----------|-------|
| <span class="pg_type">[conf]</span> |
| title | <span class="pg_str">"string"</span> | <span class="pg_str">"?"</span> | サイトタイトル | <span class="pg_str">"学裏サイト"</span> |
| use_nonce | 0または1 | <span class="pg_type">1</span> | ヘッダーにnonceを設定 | <span class="pg_type">0</span> |
| header_strict | 0または1 | <span class="pg_type">1</span> | その他のセキュリティー関連のヘッダーを出力するか設定 | <span class="pg_type">0</span> |
| u_root | <span class="pg_str">"string"</span> | <span class="pg_str">"/"</span> | サブディレクトリ用 **http://example.com/** 直下ではなく**http://example.com/test/** のような公開をする場合は値を「<span class="pg_str">"/test/"</span>」にする | <span class="pg_str">"/may/"</span> |
| localhost | 0または1 | <span class="pg_type">0</span> | localhostのみアクセス可能にする設定。1で有効化。**gaku-ura9.8.9**以降から実装。 | |
| dist_dir | <span class="pg_str">"string"</span> | <span class="pg_str">"dist"</span> | 静的サイト版でのみ有効な設定です。出力先のディレクトリ名を指定します。 | |
| public_dir | <span class="pg_str">"string"</span> | <span class="pg_str">"public"</span> | 静的サイト版でのみ有効な設定です。このディレクトリの内容はそのまま出力先にコピーされます。 | |
| src_dir | <span class="pg_str">"string"</span> | <span class="pg_str">"src"</span> | 静的サイト版でのみ有効な設定です。cssやjsファイルを保管する場所の指定。 | |
| <span class="pg_type">[404]</span> |
| error.moved_list | <span class="pg_type">"dict"</span> | <span class="pg_str">""</span> | 移動したページ(URL対応表。クオーテーション付きで空白区切り。[エラーになるURI]=>[誘導先URI]の形式) | <span class="pg_str">"/bbs.php=>/bbs/ /board.php=>/bbs/board/ /bbs/board.php=>/bbs/board/?Board=1"</span> |
| <span class="pg_type">[upgrade]</span> |
| upgrade.ignore | <span class="pg_type">"list"</span> | <span class="pg_str">""</span> | アップグレードで上書きしたくないファイルの一覧(カンマ区切り) 各ファイルの先頭と末尾にスラッシュ禁止 | <span class="pg_str">"gaku-ura/data/users/css/index.css"</span> |
| <span class="pg_type">[login]</span> |
| login.enable | 0または1 | <span class="pg_type">0</span> | ログイン機能の有効化。指定しなかったり0にすると無効になる | <span class="pg_type">1</span> |
| login.regist | 0または1 | <span class="pg_type">0</span> | 新規登録の受付| <span class="pg_type">1</span> |
| login.admin_revel| 1以上(4以下) | <span class="pg_int">3</span> | 管理機能が使える権限の最低レベル。0を設定すると警告を出して停止 | <span class="pg_int">4</span> |
| login.dir | <span class="pg_type">"list"</span> | <span class="pg_str">"/ / / / /"</span> | 各ユーザーの管理機能でアクセス出来る上限のディレクトリ。<span class="pg_type">login.admin_revel</span>に足りないユーザーはそもそもアクセス出来ない | <span class="pg_str">"/ / / / /../"</span> |
| login.dir1 | <span class="pg_str">"string"</span> | | 権限レベルが1のユーザーの上限ディレクトリ| <span class="pg_str">"/gaku-ura/data/home/"</span> |
| login.dir2 | <span class="pg_str">"string"</span> | | 権限レベルが2のユーザーの上限ディレクトリ| |
| login.dir3 | <span class="pg_str">"string"</span> | | 権限レベルが3のユーザーの上限ディレクトリ| |
| login.dir4 | <span class="pg_str">"string"</span> | | 権限レベルが4のユーザーの上限ディレクトリ| |
| login.dir.[グループ名] | <span class="pg_str">"string"</span> | | **gaku-ura9.8.6**以降。指定したグループに属するユーザーの上限ディレクトリ。グループの設定方法は、user_list.tsvの「admin」列の権限レベルの数値に、半角スペース区切りでグループ名を書き足します。権限レベルが3の場合は「3 group1」のようになります。 | <span class="pg_type">login.dir.group1</span> = <span class="pg_str">"/gaku-ura/data/home"</span> |
| login.admin_block | 1以上(4以下) | <span class="pg_int">0</span> | 管理機能の制限を行う上限のレベル(管理機能にアクセスできる、権限がこれ以下のユーザーに適用する -> <span class="pg_type">login.admin_revel</span>以上<span class="pg_type">login.admin_block</span>以下に適用) | |
| login.block_readonly | 0または1 | <span class="pg_type">0</span> | <span class="pg_type">login.admin_block</span>以下の管理者は、ファイル編集・投稿を禁止(デフォルトは無効) | |
| login.allow_ftype | <span class="pg_type">"list"</span> | | <span class="pg_type">login.admin_block</span>以下の管理者は、これらで終わるパス以外の編集・投稿禁止(ホワイトリスト) スペース区切り。 | <span class="pg_type">login.allow_ftype</span> = <span class="pg_str">".html .css. .txt .pdf .png .jpg .bmp .svg .wepb .jpeg .mp3 .mp4 .wav .doc .docx .ppt .pptx .ods .odp"</span> |
| login.deny_ftype | <span class="pg_type">"list"</span> | | <span class="pg_type">login.admin_block</span>以下の管理者に、これらで終わるパスは閲覧も禁止にする(ブラックリスト) スペース区切り。 | <span class="pg_type">login.block_ftype</span> = <span class="pg_str">".htaccess .conf"</span> |
| login.block_dir_download | 0または1 | <span class="pg_type">0</span> | 管理機能の制限は、ディレクトリダウンロードを行うときに無視されます。ディレクトリダウンロードをブロックするにはこれを有効化。 | |
| <span class="pg_type">[school]</span> |
| school.mail | <span class="pg_val">"/正規表現/"</span> | <span class="pg_str">""</span> | このタイプにマッチするメールアドレスでユーザー登録すると自動的に「関係者」と認証されます。 | <span class="pg_type">school.mail = <span class="pg_str">"/^([0-9]{4}[0-9]{4}@example-school\.ac\.jp)$/"</span> |
| school.admin_revel | 1以上(4以下) | <span class="pg_int">0</span> | 認証された場合に自動で割り当てる権限レベル。メール自動送信が出来ない環境で、<span class="pg_type">login.admin_revel</span>以上の値を設定すると、攻撃者が学校のメールアドレスのパターンを知っているなら危険です。(サーバーが原因でメール送信に失敗した場合はそもそもメールアドレスを登録できません。) | <span class="pg_type">school.admin_revel</span> = <span class="pg_int">1</span> |
| school.group | <span class="pg_str">"string"</span> | <span class="pg_str">""</span> | 認証された場合に自動で割り当てるグループ | <span class="pg_type">school.group</span> = <span class="pg_str">"school_member"</span> |
| <span class="pg_type">[mail]</span> |
| mail.allow | 0または1 | <span class="pg_type">0</span> | メール送信が可能であるか (mail関数などを使ってもいいか) | <span class="pg_type">mail.allow</span> = <span class="pg_type">1</span> |
| mail.auth | 0または1 | <span class="pg_type">0</span> | ユーザー登録でメールアドレスの本人確認を行う (認証コードを送信する) | <span class="pg_type">mail.auth</span> = <span class="pg_type">1</span> |
| mail.addr | <span class="pg_str">"string"</span> | [実行中のユーザー名]@[ホスト名] | メール送信のヘッダーに使う送信元アドレス。通常は設定不要です。php.iniに送信元アドレスがすでに設定されているはずです。 | <span class="pg_type">mail.addr</span> = <span class="pg_str">"user@example.com"</span> |
| mail.user | <span class="pg_str">"string"</span> | <span class="pg_str">""</span> | smtpサーバーを使って外部アカウントでメール送信する場合のアドレス。phpでは無効です。 | <span class="pg_type">mail.user</span> = <span class="pg_str">"user@example.com"</span> |
| mail.passwd | <span class="pg_str">"string"</span> | <span class="pg_str">""</span> | 上記のパスワード | <span class="pg_type">mail.passwd</span> = <span class="pg_str">"password"</span> |
| mail.smtp | <span class="pg_str">"string"</span> | <span class="pg_str">""</span> | 上記のsmtpサーバー | <span class="pg_type">mail.smtp</span> = <span class="pg_str">"smtp.example.com"</span> |
| <span class="pg_type">[cgi]</span> |
| cgi.session_dir | <span class="pg_str">"string"</span> | <span class="pg_str">"gaku-ura/session"</span> | セッションデータを保存する場所。phpでは無効です。phpのsession_save_path()と同じ値を設定。 | <span class="pg_type">cgi.session_dir</span> = <span class="pg_str">"/home/user/session"</span> |
| <span class="pg_type">[seo]</span> |
| seo.enable | 0または1 | <span class="pg_type">0</span> | ld+json自動生成の有効化(未指定と0は無効) | <span class="pg_type">1</span> |
| seo.author | <span class="pg_type">"list"</span> | | 「タイプ, 作者」の形式 | <span class="pg_str">"Person, 早月"</span> |
| seo.domain | <span class="pg_type">"string"</span> | | 公開するサイトのドメイン(末尾にスラッシュを付ける) | <span class="pg_str">"http://example.com/"</span> |

## upgrade.ignoreの活用方法<!id upgrade.ignore>
**upgrade.ignore**を設定する、そのファイルや階層以下の全てのファイルは勝手に変更されなくなります。
* エラーページをカスタムしたい
```
<b>upgrade.ignore</b> = <s>"gaku-ura/data/404"</s>
```

* このドキュメント(使い方ガイド)をアップグレードの度に取得したくない
```
<b>upgrade.ignore</b> = <s>"\
gaku-ura/data/home/GakuUraEX.html,\
gaku-ura/data/home/GakuUraEX,\
gaku-ura/data/js/GakuUraEX.js,\
gaku-ura/data/css/GakuUraEX"</s>
```
**カンマの前後に空白があると、その空白もファイル名の一部とみなされます。**

* ログインページをカスタムしたい
```
<b>upgrade.ignore</b> = <s>"gaku-ura/data/users/html/login.html"</s>
```

## cgi.session_dirの補足<!id cgi.session_dir>
perl版でセッションを使うためのディレクトリで、このディレクトリが存在し実行と書き込みの権限がある場合に有効な設定です。
phpが生成したセッションファイルをperl版ライブラリが読み込むことができます。
**ただし、ログイン出来ないなどの異常事態が発生する場合は、この設定を削除してください。(php版をご利用の場合も!)**

## login.admin_blockの重要性<!id login.admin_block>
サイト管理人以外のユーザーでファイル管理機能の利用を可能にする場合、これを設定することを推奨します。
管理レベルが4未満のユーザーは、gaku-ura.confやuser_list.tsvを変更出来ないようにしていますが、完全ではありません。
例えば、中に「gaku-ura/data/users/user_list.tsv」というエントリのあるzipファイルをGakuUra::d_root上で展開するような攻撃が可能です。
よって、「login.dir」で設定するディレクトリをドキュメントルートを含まない場所に設定するか、「login.allow_ftype」から圧縮ファイル除外を推奨します。

さらに、gaku-ura9.9.10以下では、login.block_dir_downloadを設定しなければ、user_list.tsvなどの機密情報を、権限レベルが4未満のユーザーでも取得できてしまいます。(ディレクトリをダウンロードする操作は、ファイル閲覧権限チェックをすり抜けてしまうため。)

