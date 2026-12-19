<!include GakuUraEX/code.css>
<!option template default/lib/template.html>
<!option css_standalone 1>
# 設定項目一覧
gaku-ura/conf/gaku-ura.conf に設定出来る項目です。
<a href="?Page=GakuUraEX">ガイドへ戻る</a>
|      key      |  value  | default |         説明         |       例       |
|----------------|--------|------------|-----------|-------|
| <span class="pg_type">[conf]</span> |
| title | <span class="pg_str">"string"</span> | 無題 | サイトタイトル | "学裏サイト" |
| use_nonce | 0または1 | 1 | ヘッダーにnonceを設定 | 1 |
| header_strict | 0または1 | 1 | その他のセキュリティー関連のヘッダーを出力するか設定 | 1 |
| u_root | <span class="pg_str">"string"</span> | "/" | サブディレクトリ用 http://example.com/ 直下ではなくhttp://example.com/test/ のような公開をする場合は値を「"/test/"」にする | "/gaku-ura/" |
| localhost | 0または1 | 0 | localhostのみアクセス可能にする設定。1で有効化。gaku-ura9.8.9以降から実装。 | |
| <span class="pg_type">[404]</span> |
| error.moved_list | "dict" | <span class="pg_str">""</span> | 移動したページ(URL対応表。クオーテーション付きで空白区切り。[エラーになるURI]=>[誘導先URI]の形式) | "/bbs.php=>/bbs/ /board.php=>/bbs/board/ /bbs/board.php=>/bbs/board/?Board=1" |
| <span class="pg_type">[upgrade]</span> |
| upgrade.ignore | <span class="pg_type">"list"</span> | <span class="pg_str">""</span> | アップグレードで上書きしたくないファイルの一覧(カンマ区切り) 各ファイルの先頭と末尾にスラッシュ禁止 | "gaku-ura/data/users/css/index.css" |
| <span class="pg_type">[login]</span> |
| login.enable | 0または1 | 0 | ログイン機能の有効化。指定しなかったり0にすると無効になる | 1 |
| login.regist | 0または1 | 0 | 新規登録の受付| 1 |
| login.admin_revel|1以上(4以下) | 3 | 管理機能が使える権限の最低レベル。0を設定すると警告を出して停止 | 4 |
| login.dir | <span class="pg_type">"list"</span> | "/ / / / /"|各ユーザーの管理機能でアクセス出来る上限のディレクトリ。login.admin_revelが足りないユーザーはそもそもアクセス出来ない | "/ / / / /../" |
| login.dir1 | <span class="pg_str">"string"</span> | | 権限レベルが1のユーザーの上限ディレクトリ|"/gaku-ura/data/home/"|
| login.dir2 | <span class="pg_str">"string"</span> | | 権限レベルが2のユーザーの上限ディレクトリ| |
| login.dir3 | <span class="pg_str">"string"</span> | | 権限レベルが3のユーザーの上限ディレクトリ| |
| login.dir4 | <span class="pg_str">"string"</span> | | 権限レベルが4のユーザーの上限ディレクトリ| |
| login.dir.[グループ名] | <span class="pg_str">"string"</span> | | gaku-ura9.8.6以降。指定したグループに属するユーザーの上限ディレクトリ。グループの設定方法は、user_list.tsvの「admin」列の権限レベルの数値に、半角スペース区切りでグループ名を書き足します。権限レベルが3の場合は「3 group1」のようになります。 | login.dir.group1 = "/gaku-ura/data/home" |
| login.admin_block | 1以上(4以下) | 0 | 管理機能の制限を行う上限のレベル(管理機能にアクセスできる、権限がこれ以下のユーザーに適用する -> login.admin_revel以上login.admin_block以下に適用) | |
| login.block_readonly|0または1|0|login.admin_block以下の管理者は、ファイル編集・投稿を禁止(デフォルトは無効) | |
| login.allow_ftype | <span class="pg_type">"list"</span> | | login.admin_block以下の管理者は、これらで終わるパス以外の編集・投稿禁止(ホワイトリスト) スペース区切り。 | login.allow_ftype = ".html .css. .txt .pdf .png .jpg .bmp .svg .wepb .jpeg .mp3 .mp4 .wav .doc .docx .ppt .pptx .ods .odp" |
| login.deny_ftype | <span class="pg_type">"list"</span> | | login.admin_block以下の管理者に、これらで終わるパスは閲覧も禁止にする(ブラックリスト) スペース区切り。 | login.block_ftype = ".htaccess .conf" |
| login.block_dir_download | 0または1 | 0 | 管理機能の制限は、ディレクトリダウンロードを行うときに無視されます。ディレクトリダウンロードをブロックするにはこれを有効化。 | |
| <span class="pg_type">[school]</span> |
| school.mail | "/正規表現/" | <span class="pg_str">""</span> | このタイプにマッチするメールアドレスでユーザー登録すると自動的に「関係者」と認証されます。 | school.mail = "/^([0-9]{4}[0-9]{4}@example-school\.ac\.jp)$/" |
| school.admin_revel | 1以上(4以下) | 0 | 認証された場合に自動で割り当てる権限レベル。メール自動送信が出来ない環境で、login.admin_revel以上の値を設定すると、攻撃者が学校のメールアドレスのパターンを知っているなら危険です。 | school.admin_revel = 1 |
| school.group | <span class="pg_str">"string"</span> | <span class="pg_str">""</span> | 認証された場合に自動で割り当てるグループ | school.group = "school_member" |
| <span class="pg_type">[mail]</span> |
| mail.allow | 0または1 | 0 | メール送信が可能であるか (mail関数などを使ってもいいか) | mail.allow = 1 |
| mail.auth | 0または1 | 0 | ユーザー登録でメールアドレスの本人確認を行う (認証コードを送信する) | mail.auth = 1 |
| mail.addr | <span class="pg_str">"string"</span> | [実行中のユーザー名]@[ホスト名] | メール送信のヘッダーに使う送信元アドレス。通常は設定不要です。php.iniに送信元アドレスがすでに設定されているはずです。 | mail.addr = "user@example.com" |
| mail.user | <span class="pg_str">"string"</span> | <span class="pg_str">""</span> | smtpサーバーを使って外部アカウントでメール送信する場合のアドレス。phpでは無効です。 | mail.user = "user@example.com" |
| mail.passwd | <span class="pg_str">"string"</span> | <span class="pg_str">""</span> | 上記のパスワード | mail.passwd = "password" |
| mail.smtp | <span class="pg_str">"string"</span> | <span class="pg_str">""</span> | 上記のsmtpサーバー | mail.smtp = "smtp.example.com" |
| <span class="pg_type">[cgi]</span> |
| cgi.session_dir | <span class="pg_str">"string"</span> | "gaku-ura/session" | セッションデータを保存する場所。phpでは無効です。 | cgi.session_dir = "/home/user/session" |
| <span class="pg_type">[seo]</span> |
| seo.enable | 0または1 | 0 | ld+json自動生成の有効化(未指定と0は無効) | 1 |
| seo.author | <span class="pg_str">"string"</span> | | 「タイプ, 作者」の形式 | "Person, 早月" |

