<!include code.css>
<!option robots 0>
# phpライブラリ
特に記載ない限り、<a href="?Page=example_perl">perl版</a>にも同じ機能があります。
<a href="./">トップページに戻る</a>

## 読み込み方法
* <a href="#require">require</a>

## ライブラリ
1. <a href="#conf">gaku-ura/conf/conf.php</a>
2. <a href="#users">gaku-ura/conf/users.php</a>
3. <a href="#db">gaku-ura/conf/db.php</a>
4. <a href="#math">gaku-ura/conf/math.php</a>
5. <a href="#alt">gaku-ura/conf/alt-mbstring.php</a>
6. <a href="#src">gaku-ura/main/src_link.php</a>
7. <a href="#index">gaku-ura/main/index.php</a>
8. <a href="#main_users">gaku-ura/main/users.php</a>

## require<!id require>
**http(s)://[domain]/**でアクセスできるようにしたい場合、まず**/index.php**を用意します。
また、**http(s)://[domain]/test/**で表示するなら、**/test/index.php**を用意します。
しかし、そうすると**index.phpがアチラコチラに散見される**管理しにくい状態になります。
そこで、とりあえずindex.phpは以下のように記述します。

<code class="code"><pre><i>&lt;?php</i>
<q>#test/index.phpの場合は、require __DIR__ .'/../gaku-ura/main/test.php';とする</q>
<b>require</b> <b>__DIR__</b> .<s>'/gaku-ura/main/index.php'</s>;
main();
</pre></code>

このようにすると、主なプログラムは共通してmain以下に配置でき、散見するindex.phpは滅多に変更しなくて済みます。
そして、gaku-ura/main/ 以下のファイルは次のように書きます。
<code class="code"><pre><i>&lt;?php</i>
<b>require</b> <b>__DIR__</b> .<s>'/../conf/conf.php'</s>;<q>#標準</q>
<q>#require __DIR__ .'/../conf/users.php';#ユーザー情報</q>
<b>function</b> main():<b>int</b>{
&#9;<i>$conf</i> = <b>new</b> GakuUra();
&#9;<b>if</b>(EXITED()) <b>return</b> <u>0</u>;
&#9;<i>$conf</i>->content_type(<s>'text/html'</s>);
&#9;<q>#do something...</q>
&#9;<b>return</b> <u>0</u>;
}
</pre></code>
これで学裏ライブラリは読み込めました。
さらに、main関数が引数を受け取るようにすると、gaku-ura/main/users.phpのように複数のindex.phpが一つのmain関数を呼び出すように出来ます。

## conf.php<!id conf>
中心のライブラリです。基本的な関数や定数と、学裏フレームワークのためのパーサーなどがあります。
特に記載ない限り、perl版にも同名の関数や定数があります。
### 定数
* **GAKU_URA_VERSION**: gaku-ura libのバージョン文字列
* **WEEK_LIST**: 整数を添え字にして曜日を取り出す配列。WEEK_LIST[言語(jaまたはen)][整数]で取り出す。
* **MONTH_LIST**: 整数を添え字にして月を取り出す配列。MONTH_LIST[言語(jaまたはen)][整数]で取り出す。
* **EXTRACT_TYPE**: file_extract()関数で使える拡張子の正規表現。

### 関数
引数でパスを与える場合は、特に記載ない限り**絶対パス**を期待します。
* <span class="pg_function">EXITED():<b>bool</b></span> quit関数が実行されたか確認。
* <span class="pg_function">quit(<b>int</b> <i>ステータス</i>=<u>0</u>):<b>int</b></span> 終了扱いにする。
* <span class="pg_function">h(<b>string</b>):<b>string</b></span> htmlspecialcharsのラップ関数。シングルクォーテーションもエスケープする。
* <span class="pg_function">lf(<b>string</b>):<b>string</b></span> 改行コードをLFに変換する。
* <span class="pg_function">u8(<b>string</b>):<b>string</b></span> UTF-8に変換する。(php専用)
* <span class="pg_function">u8lf(<b>string</b>):<b>string</b></span> UTF-8に変換し、改行コードをLFにする。(php専用)
* <span class="pg_function">expelliarmus(<b>string</b>):<b>string</b></span> script,iframe,frame,embed,objectタグの効果を無くす。
* <span class="pg_function">nreplace(<b>string</b> <i>文字列</i>, <b>string</b> <i>検索</i>, <b>string</b> <i>これに変換</i>, <b>int</b> <i>回数</i>):<b>string</b></span> n回だけ置換します。
* <span class="pg_function">lreplace(<b>string</b> <i>文字列</i>, <b>string</b> <i>左端</i>, <b>string</b> <i>これに置換</i>=<s>''</s>):<b>string</b></span> 左端で始まる場合のみ置換します。
* <span class="pg_function">rreplace(<b>string</b> <i>文字列</i>, <b>string</b> <i>右端</i>, <b>string</b> <i>これに置換</i>=<s>''</s>):<b>string</b></span> 右端で始まる場合のみ置換します。
* <span class="pg_function">row(<b>string</b> <i>$s</i>):<b>string</b></span> 改行を除去します。csvファイルへの保存などで絶対に改行が入ってはいけない場合に使えます。
* <span class="pg_function">encode_a(<b>string</b> <i>$s</i>):<b>string</b></span> urlセーフなbase64エンコードを行います。
* <span class="pg_function">decode_a(<b>string</b> <i>$s</i>):<b>string</b></span> urlセーフなbase64デコードを行います。
* <span class="pg_function">one_time_pass(<b>int</b> <i>最小値</i>,<b>int</b> <i>最大値</i>):<b>string</b></span> 指定範囲内のランダムなランダム長のトークンを生成します。
* <span class="pg_function">subrpos(<b>string</b> <i>開始文字列</i>, <b>string</b> <i>終了文字列</i>, <b>string</b> <i>文字列</i>):<b>string</b></span> 開始と終了の間の文字列を取り出します。例えば、subrpos(<span class="pg_str">'/\*'</span>,<span class="pg_str">'\*/'</span>,<span class="pg_str">'aa/\*bb\*/cc'</span>)の結果は<span class="pg_str">'bb'</span>です。
* <span class="pg_function">innerHTML(<b>string</b> <i>タグ</i>,<b>string</b> <i>文字列</i>):<b>string</b></span> タグの中身を取り出します。例えばinnerHTML(<span class="pg_str">'h1'</span>,<span class="pg_str">'&lt;h1&gt;hello&lt;/h1&gt;'</span>)の結果は<span class="pg_str">'hello'</span>です。
* <span class="pg_function">bisect_search(<b>array</b> <i>配列または行列</i>, <b>int</b> <i>配列要素数</i>, <b>int</b> <i>探す値</i>, <b>bool</b> <i>配列は逆順にソートされていますか？</i>=<b>false</b>):<b>int</b></span> 二分探索で探す値が何番目かを探します。無ければ-1、あれば添え字を返します。
* <span class="pg_function">get(<b>string</b> <i>$file</i>, <b>int</b> <i>行番号</i>):<b>string</b>\|<b>false</b></span> ファイルの指定した行番号を取り出します。改行は含まれません。範囲外アクセスなどは<span class="pg_type">false</span>となります。
* <span class="pg_function">get_rows(<b>string</b> <i>ファイル</i>, <b>int</b> <i>行番号</i>):<b>array</b>\|<b>false</b></span> ファイルの指定した行番号以降すべてを配列として取り出します。それぞれ改行は含みません。ファイルが存在しなければ<span class="pg_type">false</span>となります。
* <span class="pg_function">unlink_by_date(<b>string</b> <i>ディレクトリ</i>, <b>int</b> <i>しきい値</i>):<b>void</b></span> 最終更新から、しきい値以上経過したファイルを削除します。ディレクトリは含みません。
* <span class="pg_function">path_list(<b>string</b> <i>$dir</i>):<b>array</b></span> ディレクトリを再帰的に読み込み、パスの一次元配列を得ます。
* <span class="pg_function">copy_path(<b>string</b> <i>$dir</i>, <b>string</b> <i>$to</i>, <b>array</b> <i>$skip</i>=[]):<b>bool</b></span> ディレクトリごとコピーします。(ファイルも可。)<span class="pg_val">$skip</span>には、上書きされたくないパス一覧を指定します。
* <span class="pg_function">file_extract(<b>string</b> <i>圧縮ファイル</i>, <b>string</b> <i>展開先</i>):<b>bool</b></span> ファイルを展開します。展開出来なかった場合は<span class="pg_type">false</span>となります。
* <span class="pg_function">file_compress(<b>string</b> <i>$file</i>, <b>string</b> <i>$type</i>, ?<b>string</b> <i>$to</i>):<b>bool</b></span> ファイルを指定したタイプに圧縮します。失敗すると<span class="pg_type">false</span>を返します。<span class="pg_val">$to</span>が指定されないか<span class="pg_type">null</span>の場合は一時ファイルに作成してダウンロードさせます。
* <span class="pg_function">rmdir_all(<b>string</b> <i>$dir</i>):<b>void</b></span> rm -r と同じように、ディレクトリが空でなくてもディレクトリを削除します。
* <span class="pg_function">read_conf(<b>string</b> <i>$file</i>):<b>array</b></span> ini形式のファイルを読み込んで連想配列にします。
* <span class="pg_function">pass(<b>string</b> <i>$pw</i>):<b>string</b></span> sha256ハッシュ化します。<span class="pg_val">$pw</span>が空のときはハッシュ化しません。
* <span class="pg_function">remove_comment_rows(<b>string</b> <i>$code</i>, <b>string</b> <i>開始</i>=<s>'/\*'</s>, <b>string</b> <i>終了</i>=<s>'\*/'</s>):<b>string</b></span> すべてのコメントアウトを除去します。(**破壊的関数です。**) **文字列リテラルなどは無視されます。**
* <span class="pg_function">css_out(<b>string</b> <i>$file</i>):<b>string</b></span> cssを軽量化します。
* <span class="pg_function">js_out(<b>string</b> <i>$file</i>, <b>bool</b> <i>$minify</i>=<b>true</b>):<b>string</b></span> jsを軽量化します。デバッグや、行末にセミコロンが無い場合は<span class="pg_val">minify</span>を<span class="pg_type">false</span>にしてください。
* <span class="pg_function">not_empty(<b>string</b> <i>$s</i>):<b>bool</b></span> 文字列の見た目が空かどうかを判定します。タブや改行、スペース、全角スペースは全部<span class="pg_type">false</span>になります。
* <span class="pg_function">list_isset(<b>string</b> <i>$dict</i>, <b>array</b> <i>$keys</i>):<b>bool</b></span> 連想配列<span class="pg_val">$dict</span>中に、配列<span class="pg_val">$keys</span>の全ての要素が存在するか判定します。
* <span class="pg_function" id="to_html"><a href="?Page=example_text#md">to_html</a>(<b>string</b> <i>$text</i>):<b>string</b></span> テキストをマークダウン風に認識してhtmlに変換します。mdの他に、\|漢字\《かんじ\》を|漢字《かんじ》にする機能もあります。
* <span class="pg_function">get_ip():<b>string</b></span> なるべく正確なipアドレスを取得しようとします。ログ保存などに使い用途であり、セキュリティー対策に使わないでください。
* <span class="pg_function">exit_mv(<b>string</b> <i>$to</i>):<b>int</b></span> リダイレクトと終了を同時に行います。厳密には<span class="pg_type">exit</span>する保証が無いので<span class="pg_type">return</span>文と合わせてください。返り値は0です。例: <span class="pg_type">return</span> exit_mv(<span class="pg_str">'./'</span>);


### GakuUraクラス
<a href="?Page=conf">gaku-ura/conf/gaku-ura.conf</a> の設定を使ってhtml出力などを行うクラスです。
<code class="code"><pre><b>class</b> GakuUra{
&#9;<b>string</b> <i>$d_root</i>;<q>gaku-uraにとってのドキュメントルート。gaku-uraディレクトリがあるパス。例:/var/www/html</q>
&#9;<b>string</b> <i>$u_root</i>;<q>URLにおける、gaku-uraディレクトリがある階層の絶対パス。通常は「/」、サブディレクトリに配置した場合は「/subdir/」</q>
&#9;<b>string</b> <i>$doc_root</i>;<q>$u_rootのぶんだけ、$d_rootを上に遡ったパス。実際のドキュメントルート。通常は$d_rootと同値。</q>
&#9;<b>string</b> <i>$data_dir</i>;<q>gaku-ura/data までのパス。</q>
&#9;<b>string</b> <i>$nonce</i>;<q>CSPヘッダーに設定するnonce値。これが空の場合はnonceが無効になっています。</q>
&#9;<b>string</b> <i>$config_file</i>;<q>gaku-ura/conf/gaku-ura.conf のパス。</q>
&#9;<b>array</b> <i>$config</i>;<q><a href="?Page=conf">gaku-ura.conf</a>を読み込んで連想配列にしたもの。</q>
&#9;<b>string</b> <i>$here</i>;<q>#今のURL</q>
&#9;<b>string</b> <i>$url_param</i>;<q>#URLパラメーター</q>
&#9;<b>string</b> <i>$domain</i>;<q>#トップリンク。「href="/"」でアクセスして表示されるURLと同じ。</q>
&#9;<b>string</b> <i>$referer</i>;<q>リファラー。これは偽装可能なので過信しないでください。</q>
&#9;<b>string</b> <i>$canonical</i>;<q>#正規URL。URLからセッションIDを取り除いた文字列。</q>
&#9;<b>array</b> <i>$ld_json</i>;<q>#構造化データ辞書</q>
&#9;<b>function</b> <b>__construct</b>(?<b>bool</b> <i>$third</i>=<b>null</b>) <q>#gaku-ura.conf のuse_nonceとは異なる設定をしたい場合に引数を指定。tureのときはnonceが無効になる。</q>
&#9;<b>function</b> content_type(<b>string</b> <i>$type</i>, <b>string</b> <i>$charset</i>=<s>'UTF-8'</s>):<b>void</b> <q>#$conf->content_type('text/html')のように使う。</q>
&#9;<b>static</b> <b>function</b> h(<b>string</b> <i>$s</i>):<b>string</b> <q>#「{」と「}」をhtmlエンティティにサニタイズした文字列を返します。</q>
&#9;<b>function</b> file_lock(<b>string</b> <i>$label</i>):<b>void</b> <q>#gaku-ura/flock/ 以下に空ファイルを作成します。何かの処理待ちにしたいときに使います。</q>
&#9;<b>function</b> file_unlock(<b>string</b> <i>$label</i>):<b>void</b> <q>#file_lockで作成したファイルを削除します。</q>
<q>\
&#9;# file_lockとfile_unlockの使用例&#10;\
&#9;$conf->file_lock('log_file');&#10;\
&#9;#この間は、file_unlockが実行されるまで次の人が入れません。&#10;\
&#9;#ファイルを開け閉め読み書きするような処理...&#10;\
&#9;$conf->file_unlock('log_file');&#10;</q>
&#9;<b>function</b> <a href="#include_lib" id="GakuUra::include_lib">include_lib</a>(<b>string</b> <i>ソースコード</i>, <b>string</b> <i>$mode</i>):<b>string</b> <q>#$modeはjsかcssを指定します。</q>
&#9;<b>function</b> html(
&#9;&#9;<b>string</b> <i>$title</i>, <q>#記事タイトル。$htm中の{TITLE}がこれに置換されます。</q>
&#9;&#9;<b>string</b> <i>$summary</i>, <q>#$htm中の{DESCRIPTION}がこれに置換されます。</q>
&#9;&#9;<b>string</b> <i>$content</i>, <q>#bodyタグの中身。$htm中の{CONTENT}がこれに置換されます。</q>
&#9;&#9;<b>string</b> <i>$css</i>=<s>''</s>, <q>#cssファイルのパス。</q>
&#9;&#9;<b>string</b> <i>$js</i>=<s>''</s>, <q>#jsファイルのパス。</q>
&#9;&#9;<b>bool</b> <i>$robots</i>=<b>false</b>, <q>#WEB検索サイトに表示させるかどうか。</q>
&#9;&#9;<b>bool</b> <i>$css_default</i>=<b>true</b>, <q>#gaku-ura/data/default/default.cssを使うかどうか。</q>
&#9;&#9;<b>bool</b> <i>$minify</i>=<b>true</b>, <q>#jsファイルの軽量化処理を行うかどうか。</q>
&#9;&#9;?<b>string</b> <i>$htm</i>=<b>null</b> <q>#テンプレートhtmlファイルのパス。デフォルトは default/default.html。data_dirからの相対パスを指定。</q>
&#9;):<b>int</b> <q>html出力が成功したかどうかを返します。「0」以外は何らかの理由で失敗しています。</q>
&#9;<b>function</b> <a href="?Page=example_text#text" id="GakuUra::htmlf">htmlf</a>(
&#9;&#9;<b>string</b> <i>$project_name</i>, <q>#html,css,jsなどがあるディレクトリ名。gaku-ura/data/myproject を指定する場合は「myproject」とします。</q>
&#9;&#9;?<b>string</b> <i>$file_name</i>, &#10;\
<q>#htmlまたはmdファイル名を指定します。パスの指定は出来ません。&#10;\
$project_name='myproject'であればgaku-ura/data/myproject/html/以下のこのファイル名が存在しなければなりません。</q>
&#9;&#9;<b>array</b> <i>$replace</i>, <q>#$file_nameの中身から、{$key}を$valueに置換する連想配列です。例: $replace=['KEY'=>'value','KEY2'=>'value2',...]</q>
&#9;&#9;<b>bool</b> <i>$robots</i>=<b>false</b> <q>#検索サイトに表示させるかどうか。</q>
&#9;):<b>int</b> <q>#html出力が成功したかどうかを返します。「0」以外は失敗を表します。</q>
&#9;<b>function</b> not_found(<b>bool</b> <i>$is404</i>=<b>false</b>, <b>string</b> <i>$reason</i>=<s>''</s>):<b>int</b> <q>エラーページを表示します。自動的にquit()が呼び出されます。</q>
&#9;<q>#not_found()の使用例&#10;\
&#9;return $conf->not_found(false, 'あなたにはアクセス権がありません。');</q>
&#9;<b>function</b> set_csrf_token(<b>string</b> <i>$name</i>, <b>int</b> <i>最小値</i>=<u>32</u>, <b>int</b> <i>最大値</i>=<u>64</u>):<b>string</b> <q>#csrfトークンを設定し、設定したトークンを返します。</q>
&#9;<b>function</b> check_csrf_token(<b>string</b> <i>$name</i>, <b>string</b> <i>送信されたcsrfトークン</i>, <b>bool</b> <i>リファラチェックするか</i>):<b>bool</b> <q>#csrfトークンの照合をした結果を返します。</q>
&#9;<q># set_csrf_token, check_csrf_token はセットで使います。第一引数の$nameは、揃えてください。例: $name='bbs_submit_message'</q>
&#9;<b>function</b> form_die():<b>int</b> <q>送信データが不正な場合にエラー処理として使います。not_foundと同様、quitを呼び出しますが、returnと合わせて使ってください。</q>
&#9;<b>function</b> html_mail(<b>string</b> <i>$to</i>, <b>string</b> <i>$title</i>, <b>string</b> <i>$msg</i>, <b>array</b> <i>$headers</i>=[]):<b>bool</b> <q>htmlメールを送信します。$msgはbodyタグの中身だけを書いてください。成功はtrue、失敗はfalseが返ってきます。</q>
&#9;<b>function</b> upgrade(<b>string</b> <i>$tar_gz</i>, ?<b>array</b> <i>\&$reduced</i>=<b>null</b>):<b>int</b> <q>$tar_gzを、$d_root以下に上書き展開します。返り値はステータスコードです。</q>
}</pre></code>

### GakuUra::include_lib<!id include_lib>
gaku-uraフレームワークの一つとして、cssやjsのレンダリングを行います。
* <a href="?Page=example_javascript">javascriptライブラリ</a>
* <a href="?Page=example_css">cssライブラリ</a>

**#!include filename;**の形式でファイルを埋め込むことができます。filenameの拡張子に応じて親ディレクトリが変わります。
<table>
	<thead>
		<tr><th colspan="3">相対パス変換表</th></tr>
	</thead>
	<tbody>
		<tr><th>includeファイル</th><th>相対パス</th><th>先頭に「/」または「\/」</th></tr>
		<tr><td>.css</td><td>/gaku-ura/data/default/lib/css</td><td>/ (GakuUra::d_root)</td></tr>
		<tr><td>.js</td><td>/gaku-ura/data/default/lib/js</td><td>/ (GakuUra::d_root)</td></tr>
		<tr><td>それ以外</td><td>/gaku-ura/data</td><td>/ (GakuUra::d_root)</td></tr>
	</tbody>
</table>

## users.php<!id users>
ユーザー登録やログインチェックなどを行うクラスです。
<code class="code"><pre>
<b>class</b> GakuUraUser{
&#9;<b>string</b> <i>$user_dir</i>; <q># users.phpで使うデータのディレクトリパス</q>
&#9;<b>string</b> <i>$user_list_file</i>; <q>#user_list.tsv のパス</q>
&#9;<b>string</b> <i>$message_dir</i>; <q># メッセージデータのパス</q>
&#9;<b>string</b> <i>$mail_dir</i>; <q># 認証メールの一時保存場所</q>
&#9;<b>array</b> <i>$user_list_keys</i>; <q># ユーザー一覧ファイルの列一覧(カラム)</q>
&#9;<b>array</b> <i>$own_dir</i>; <q># 管理ページにアクセスできるディレクトリパス。($GakuUra::d_rootを基準にした相対パス。)</q>
&#9;<b>int</b> <i>$admin_revel</i>; <q># 管理ページにアクセスできる最低権限レベル(1以上4以下。)</q>
&#9;<b>bool</b> <i>$is_auth_mail</i>; <q># メールアドレスをユーザー情報に登録するときに入力したアドレスに認証コードを送信するか。</q>
&#9;<b>const</b> SKEY_ID; <q># セッションデータのユーザーidにアクセスするためのキー。</q>
&#9;<b>const</b> SKEY_PASSWD; <q># セッションデータのパスワードハッシュ値にアクセスするためのキー。</q>
&#9;<b>const</b> SKEY_NAME; <q># セッションデータのユーザー名にアクセスするためのキー。</q>
&#9;<b>const</b> SKEY_MAIL; <q># セッションデータのメールアドレスにアクセスするためのキー。</q>
&#9;<b>const</b> SKEY_FROM; <q># セッションデータのログアウト直前のURLにアクセスするためのキー。</q>
&#9;<b>const</b> TABLE_NAME; <q># ユーザー一覧ファイルの名前(拡張子無し)。将来データベースに対応するための定数。</q>
&#9;<b>const</b> MESSAGE_LABEL; <q># メッセージファイルを変更するときにGakuUra::file_lockに使う$name</q>
&#9;<b>function</b> <b>__construct</b>(<b>object</b> <i>&$conf</i>) <q>#GakuUraクラスのインスタンスを引数にします。</q>
&#9;<b>static</b> <b>function</b> h(<b>string</b> <i>$t</i>):<b>string</b> <q># \tをhtmlエンティティに変換した文字列を返します。</q>
&#9;<b>function</b> user_data_convert(<b>array</b> <i>$row</i>):<b>array</b> <q># $user_list_keysの順番に並んだ配列を、列名でアクセス可能な連想配列(user_data形式)に変換します。</q>
&#9;&#9;<q># user_dataの形式:&#10;\
&#9;&#9;#user_list.tsvのadmin列は、権限レベルに次いで、半角スペース区切りでグループラベルを複数指定できます。&#10;\
&#9;&#9;#しかし、user_data形式では、admin値はintキャストされます。&#10;\
&#9;&#9;#代わりに、group値が、実際のadmin列に指定されているデータを配列に変換してセットされます。&#10;\
&#9;&#9;#['id'=>int,'name'=>string,'mail'=>string,'passwd'=>string,'admin'=>int,'profile'=>string,'enable'=>int,&#10;\
&#9;&#9;#&#9;'group'=>[int, string...]&#10;\
&#9;&#9;#]</q>
&#9;<b>function</b> login_check():<b>array</b> <q># 返り値は、['result'=>ログイン中ならtrue・違うとfalse, 'user_data'=>user_data形式の連想配列]という形式の連想配列です。</q>
&#9;<b>function</b> try_login(<b>string</b> <i>$name</i>, <b>string</b> <i>$passwd</i>, <b>bool</b> <i>ログインが成功したらリダイレクトするか</i>=<b>false</b>):<b>int</b> <q># ユーザー名またはメールアドレスと、パスワードを使ってログインできるか試します。成功すると、セッションに保存します。</q>
&#9;&#9;<q># try_loginの返り値:&#10;\
&#9;&#9;#0: 成功, 1: 未入力の項目があります, 2: ユーザー名またはパスワードが間違っています</q>
&#9;<b>function</b> user_exists(<b>string</b> <i>$name</i>, <b>string</b> <i>$mail</i>=<s>''</s>):<b>int</b> <q># $nameまたは$mailのユーザーが存在するかどうかを調べます。存在しなければ0を、存在すればユーザーidを返します。</q>
&#9;<b>function</b> change_user_data(<b>array</b> <i>$user_data</i>):<b>int</b> <q># ユーザー登録情報を変更します。引数は完全なuser_data形式の連想配列を入力します。$user_data['id']が0または存在しなければ新規登録として処理します。</q>
&#9;&#9;<q># change_user_dataの返り値:&#10;\
&#9;&#9;0: 成功, 1: 名前が無い, 2: 名前が長すぎる, 3: 名前またはメールアドレスは他のユーザーが使っている, 4: パスワードがハッシュ化されていないなど形式に誤りがある</q>
&#9;<b>function</b> permitted(<b>string</b> <i>$file</i>, <b>array</b> <i>$user_data</i>, <b>bool</b> <i>書き込みしたいか</i>=<b>false</b>, <b>bool</b> <i>ダウンロードしたいか</i>=<b>false</b>):<b>bool</b> <q># そのユーザーが、$fileに対して権限があるかどうかを判定します。権限があればtrue、無ければfalseを返します。</q>
&#9;&#9;<q># permittedの例:&#10;\
&#9;&#9;# 閲覧権限を確認: $user->permitted(絶対パス,login_checkなどで取得したuser_data)&#10;\
&#9;&#9;# 編集権限を確認: $user->permitted(絶対パス,login_checkなどで取得したuser_data,true)&#10;\
&#9;&#9;# ダウンロード権限を確認: $user->permitted(絶対パス,login_checkなどで取得したuser_data,true,true)&#10;\
&#9;&#9;# この関数の結果は、ファイルパーミッションや所有者などを考慮しません。</q>
&#9;<b>function</b> send_message(?<b>string</b> <i>ユーザー名またはメールアドレス</i>, <b>string</b> <i>メッセージ</i>, <b>int</b> <i>送信元ユーザーid</i>):<b>int</b> <q># メッセージ送信をします。第一引数の宛先がnullの場合は、全体向けのメッセージ(掲示板)として送信します。宛先が存在しないユーザーでは-1、メッセージファイルの書き込みに失敗すると1、成功すると0が返されます。</q>
&#9;<b>function</b> delete_message(<b>string</b> <i>$msg_label</i>, <b>int</b> <i>メッセージid</i>, <b>int</b> <i>この操作を行うユーザーのid</i>):<b>int</b> <q># $msg_labelは、「.tsv」を除いたファイル名を指定します。メッセージidの行を削除しようと試み、成功すれば0、ファイルが無ければ-1、権限が無ければ1を返します。</q>
</pre></code>

### user_data.tsvの形式<!id user_list_file>
列は、下記以外に増やしても良いです。
<table>
	<tr><th>**列名**</th><th>id</th><th>name</th><th>mail</th><th>passwd</th><th>admin</th><th>profile</th><th>enable</th></tr>
	<tr><td>説明</td><td>「id+1」が行番号と等しくなるようにする</td><td>ユーザー名</td><td>メールアドレス</td><td>bcryptなどでハッシュ化したパスワード</td><td>権限レベル。デフォルト値は0。最高権限は4</td><td>プロフィール</td><td>0にすると、ログイン出来なくなる。</td></tr>
	<tr><td>例1</td><td>1</td><td>アリス</td><td></td><td>$2y$12$.....</td><td>4</td><td>こんにちは。</td><td>1</td></tr>
	<tr><td>例2</td><td>2</td><td>ボブ</td><td>bob@bob.com</td><td>$2y$12$.....</td><td>2</td><td></td><td>1</td></tr>
	<tr><td>例3</td><td>3</td><td>キャロル</td><td></td><td>$2y$12$.....</td><td>3 groupA groupB</td><td></td><td>1</td></tr>
</table>

### サンプル
gaku-ura/main/[プロジェクト名].php
<code class="code"><pre>
&lt;?php
<b>require</b> <b>__DIR__</b> .<s>'/../conf/conf.php'</s>;
<b>require</b> <b>__DIR__</b> .<s>'/../conf/users.php'</s>;
<b>function</b> main():<b>int</b>{
&#9;<i>$conf</i> = <b>new</b> GakuUra();
&#;<b>if</b>(EXITED()) <b>return</b> <u>0</u>;
&#9;<i>$user</i> = <b>new</b> GakuUraUser($conf);<q># GakuUraオブジェクトを必ず入れること</q>
&#;<b>if</b>(EXITED()) <b>return</b> <u>0</u>;
&#9;<i>$login_data</i> = <i>$user</i>->login_check();
&#9;&#9;<i>$user_data</i> = <i>$login_data</i>[<s>'user_data'</s>]??[];
&#9;<b>if</b> (<i>$login_data</i>[<s>'result'</s>]){
&#9;&#9;<q># ログイン中です。</q>
&#9;}
&#9;
&#9;<b>return</b> 0;
}
</pre></code>

## db.php<!id db>
データベースを簡単に操作するライブラリです。単純ば操作はSQL文を知らなくても実現でき、プリペアドステートメントやテーブル・カラムのホワイトリスト式により安全な操作ができます。
<code class="code"><pre>
<b>class</b> GakuUraSQL{
&#9;<b>string</b> <i>$is_connect</i>;<q>#接続失敗記録を保持</q>
&#9;<b>string</b> <i>$error_msg</i>;<q>#最後に発生したエラー文</q>
&#9;<b>string</b> <i>$id_col</i>;<q>#一意idに使う列名(デフォルト:"id")</q>
&#9;<b>function</b> <b>__construct</b>(<b>string</b> <i>$dbtype</i>, <b>string</b> <i>$dbname</i>, <b>string</b> <i>$host</i>=<s>''</s>, <b>string</b> <i>$user</i>=<s>''</s>, <b>string</b> <i>$passwd</i>=<s>''</s>, <b>string</b> <i>$opt</i>=<s>''</s>)<q># $dbtypeは<s>'sqlite'</s>または<s>'mysql'</s>、$dbnameはdbファイルパスまたはデータベース名、$optはポート番号など追加情報です。</q>
&#9;<b>function</b> get_tables():<b>array</b><q># テーブル一覧配列を取得</q>
&#9;<b>function</b> table_exists(<b>string</b> <i>$table</i>):<b>bool</b><q># $tableがデータベースに存在するか確認します。存在すればtrue、しなければfalseが返ります。</q>
&#9;<b>function</b> make_table(<b>string</b> <i>$table</i>, <b>array</b> <i>$cols</i>):<b>bool</b><q># $tableは作成するテーブル名、$colsは['カラム名'=>'型などの情報']の連想配列を指定します。例: make_table('table',['A'=>'INTEGER','B'=>'TEXT','C'=>'BOOL'])。成功・失敗をtrue・falseで返します。</q>
&#9;<b>function</b> change_table(<b>string</b> <i>$table</i>, <b>string</b> <i>$new_name</i>):<b>bool</b><q># テーブルの名前$tableを$new_nameに変更します。成功・失敗をtrue・falseで返します。</q>
&#9;<b>function</b> remove_table(<b>string</b> <i>$table</i>):<b>bool</b><q># テーブル$tableを削除し、成功か失敗をtrue falseで返します。</q>
&#9;<b>function</b> count_rows(<b>string</b> <i>$table</i>):<b>int</b><q># テーブル$tableの行数をカウントします。</q>
&#9;<b>function</b> append_row(<b>string</b> <i>$table</i>, <b>array</b> <i>$row</i>):<b>bool</b><q># テーブル$tableに$rowを追加します。$rowは[カラム名=>値]形式の連想配列で指定します。例: append_row('table',['A'=>'value1','B','value2','C'=>'value3']) 成功・失敗をtrue falseで返します。</q>
&#9;<b>function</b> get_cols_info(<b>string</b> <i>$table</i>):<b>array</b><q># $table中の列を、['カラム名'=>'型などの情報']形式の連想配列で取得します。失敗すると空の配列が返ります。</q>
&#9;<b>function</b> get_cols(<b>string</b> <i>$table</i>):<b>array</b><q># $table中のカラム名一覧を配列で取得します。</q>
&#9;<b>function</b> get_cols_type(<b>string</b> <i>$table</i>):<b>array</b><q># $tableの列一覧を['カラム名'=>'型']の連想配列形式で取得します。</q>
&#9;<b>function</b> get_rows(<b>string</b> <i>$table</i>, <b>array</b> <i>$cols</i>=[], <b>string</b> <i>$where</i>=<s>''</s>, <b>array</b> <i>$where_fmt</i>=[], <b>string</b> <i>$sort</i>=<s>''</s>, <b>bool</b> <i>$reverse</i>=<b>false</b>):<b>array</b>
&#9;&#9;<q># get_rows: 行を取得します</q>
&#9;&#9;<q># $table: 対象のテーブル名</q>
&#9;&#9;<q># $cols: 取り出すカラム一覧。['A','B',...]のような配列で指定。</q>
&#9;&#9;<q># $where: 検索条件。'name=?'のようにプレースホルダーで指定するか、直接'name="alice"のように指定する。'</q>
&#9;&#9;<q># $where_fmt: $whereの'?'の個数だけ要素数のある配列を指定する。例: ['alice']</q>
&#9;&#9;<q># $sort: 指定したカラムをキーにしてソートします。</q>
&#9;&#9;<q># $reverse: 昇順・降順を切り替えます。trueにすると降順になります。</q>
&#9;&#9;<q># 返り値: [row1, row2, ....]形式の連想配列の配列が返ります。各要素は連想配列です。エラーなどがある場合は空配列を返します。</q>
&#9;<b>function</b> change_row(<b>string</b> <i>$table</i>, <b>array</b> <i>$replace</i>, <b>string</b> <i>$where</i>=<s>''</s>, <b>array</b> <i>$where_fmt</i>=[]):<b>bool</b>
&#9;&#9;<q># change_row: 行の値を変更します。</q>
&#9;&#9;<q># $table: 対象のテーブル名</q>
&#9;&#9;<q># $replace: ['変更する列名'=>'変更後の値']形式の連想配列で指定します。</q>
&#9;&#9;<q># $where: 検索条件。'id=?'のような条件を指定します。</q>
&#9;&#9;<q># $where_fmt: $whereの'?'の個数だけ要素数のある配列を指定する。</q>
&#9;&#9;<q># 返り値: 成功か失敗をtrue falseで返します。</q>
&#9;<b>function</b> change_col(<b>string</b> <i>$table</i>, <b>string</b> <i>$col</i>, <b>string</b> <i>$new_name</i>, <b>string</b> <i>$type</i>=<s>''</s>):<b>bool</b><q># カラム名$colを$new_nameに変更します。sqlite以外は$type指定で型も変更できます。成功・失敗をtrue falseで返します。</q>
&#9;<b>function</b> remove_row(<b>string</b> <i>$table</i>, <b>string</b> <i>$where</i>=<s>''</s>, <b>array</b> <i>$where_fmt</i>=[]):<b>bool</b><q># $where及び$where_fmtで指定した条件に合う行を削除します。$whereを指定しなかった場合は、全部の行が削除されます。</q>
&#9;<b>function</b> append_col(<b>string</b> <i>$table</i>, <b>string</b> <i>$name</i>, <b>string</b> <i>$type</i>):<b>bool</b><q># $tableにカラム名$nameで型が$typeの列を追加します。成功・失敗をtrue falseで返します。</q>
&#9;<b>function</b> remove_col(<b>string</b> <i>$table</i>, <b>string</b> <i>$name</i>):<b>bool</b><q># $tableからカラム名$nameの列を削除します。成功・失敗をtrue falseで返します。</q>
&#9;<b>function</b> import(<b>string</b> <i>$table</i>, <b>array</b> <i>$rows</i>, <b>bool</b> <i>一行目をタイトルにする</i>=<b>false</b>, <b>bool</b> <i>追記モード</i>=<b>true</b>):<b>bool</b><q># 行列$rowsをインポートします。</q>
&#9;<b>function</b> export(<b>string</b> <i>$table</i>, <b>string</b> <i>区切り文字</i>=<s>','</s>, <b>string</b> <i>$esc</i>=<s>'html'</s>):<b>string</b><q>csvファイルにエクスポートします。$escは'html'または'csv'を指定できます。'html'のときは特殊文字をhtmlエンティティに変換、'csv'のときは逆シュラッシュを前置します。csv形式の文字列を返します。</q>
&#9;<b>function</b> exec_secure(<b>string</b> <i>$sql_query</i>, <b>array</b> <i>$fmt</i>):<b>object</b>|<b>false</b><q># プリペアドステートメントで任意クエリを実行します。エラーが発生するとfalseを返し、それ以外はステートメントを返します。</q>
&#9;<b>function</b> exec(<b>string</b> <i>$sql_query</i>):<b>object</b><b>false</b><q># 任意のクエリを実行します。</q>
&#9;<b>function</b> finish():<b>bool</b><q># データベース接続を終了します。</q>
</pre></code>

### サンプル
<code class="code"><pre>
<i>&lt;php</i>
<b>require</b> <b>__DIR__</b> .<s>'/../conf/db.php';</s>
<i>$g</i> = <b>new</b> GakuUraSQL(<s>'sqlite'</s>,<s>'test.db'</s>);
<i>$g</i>->make_table(<s>'test'</s>,[<s>'A'</s>=><s>'TEXT'</s>,<s>'B'</s>=><s>'TEXT'</s>]);
<i>$g</i>->append_row(<s>'test'</s>, [<s>'A'</s>=><s>'イ'</s>,<s>'B'</s>=><s>'ロ'</s>]);
<i>$g</i>->append_row(<s>'test'</s>, [<s>'A'</s>=><s>'ハ'</s>,<s>'B'</s>=><s>'二'</s>]);
<b>foreach</b> (<i>$g</i>->get_rows(<s>'test'</s>,[<s>'A'</s>]) <b>as</b> <i>$i</i>){
&#9;<b>echo</b> <i>$i</i>[<s>'A'</s>].<s>"\n"</s>;<q># イ ハ</q>
}
<i>$g</i>->finish();
</pre></code>

## math.php<!id math>
文字列処理を含まない計算系のライブラリです。

* <span class="pg_function"><b>function</b> pages(<b>int</b> <i>$n</i>, <b>int</b> <i>$step</i>, <b>int</b> <i>$pgid</i>, <b>bool</b> <i>$uniq</i>=<b>false</b>):<b>array</b></span> 全部で$nある要素を、1ページあたり最大$stepまで表示するときに、$pgid番目に表示する範囲を取得します。$uniqがtrueのときは、全てのページで重複しないように計算します。falseのときは全てのページで同じ要素数になるように計算します。返り値は[開始添字,終了添字,全ページ数]を返しますが、計算不可能な場合は空の配列を返します。


## alt-mbstring<!id alt>
mbstringが無効な場合、mb_convert_encoding関数を定義します。
この関数は第二引数まで指定可能ですが、それ以上のオプションは指定できません。


## main/src_link.php<!id src>
/js/index.phpと/css/index.phpが、このファイルを使います。
scriptタグやlinkタグのsrc属性にそれぞれ、/js/?[ファイルパス]、/css/?[ファイルパス] の形式で指定するとjsやcssを読み込めます。
ファイルパスは、**$GakuUra::data_dirからの相対パス**で指定してください。
cssは、URIに「STANDALONE」を加えるとテンプレートcssのdata/default/default.cssを適用しなくできます。
jsは、URIに「NOTMINIFY」を指定すると、軽量化を無効にできます。

## main/index.php<!id index>
ブログのような機能があります。
gaku-ura/data/home/html/[ファイル].html(.md) を設置すると、URI「?Page=[ファイル]」でアクセスできます。
優先順位は、[ファイル].html、[ファイル].mdですが、どちらも存在しなければエラーページを表示します。
htmlやmdファイルは、<a href="#GakuUra::htmlf">GakuUra::htmlf</a>でパースされます。htmlやmdの詳細な書き方は<a href="?Page=example_text">html/md</a>でご確認ください。


## main/users.php<!id main_users>
/users、/users/login、/users/login/regist、/users/admin、/users/mail にあるそれぞれのindex.phpがこのファイルを読み込みます。
ユーザー登録や、サイトコンテンツ管理機能(ファイルマネージャー)などの機能を実現しています。

