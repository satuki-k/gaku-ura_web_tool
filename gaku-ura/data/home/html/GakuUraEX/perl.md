<!include GakuUraEX/code.css>
<!include GakuUraEX.js>
<!option template default/lib/template.html>
<!option css_standalone 1>
# perlライブラリ
特に記載ない限り、<a href="?Page=GakuUraEX::php">php版</a>にも同じ機能があります。
<a href="?Page=GakuUraEX">ガイドに戻る</a>

## 読み込み方法
* <a href="#use">useによる読み込み</a>

## ライブラリ
1. <a href="#GakuUra">gaku-ura/conf/GakuUra.pm</a>
2. <a href="#GakuUraUser">gaku-ura/conf/GakuUraUser.pm</a>
3. <a href="#GakuUraSQL">gaku-ura/conf/GakuUraSQL.pm</a>
4. <a href="#GakuUraMath">gaku-ura/conf/GakuUraMath.pm</a>
5. <a href="#src">gaku-ura/main/src_link.pm</a>
6. <a href="#main">gaku-ura/main/main.pm</a>
7. <a href="#main_users">gaku-ura/main/users.pm</a>

## use<!id use>
**http(s)://[domain]/**でアクセスできるようにしたい場合、まず**/index.pl**を用意します。
また、**http(s)://[domain]/test/**で表示するなら、**/test/index.pl**を用意します。
しかし、そうすると**index.pmがアチラコチラに散見される**管理しにくい状態になります。
そこで、とりあえずindex.plは以下のように記述します。

```
<q>#!/usr/bin/env perl</q>
<b>sub</b> GKR_DIR(){<s>'./gaku-ura'</s>}<q># test.plの場合は、'../gaku-uar'のように階層を遡る。</q>
<b>BEGIN</b>{<b>push</b> @INC,GKR_DIR.<s>'/conf'</s>,GKR_DIR.<s>'/main'</s>}
<b>use</b> main;<q># test.plの場合は、use test;に書き換える。</q>
gMain(GKR_DIR);
```

このようにすると、主なプログラムは共通してmain以下に配置でき、散見するindex.plは滅多に変更しなくて済みます。
そして、gaku-ura/main/ 以下のpmファイルは次のように書きます。
```
<b>use</b> GakuUra;
<b>sub</b> main{
	<b>my</b> ($gkr_dir,@args) = @_;
	GakuUra::GakuUra($gkr_dir);
	<b>return</b> <u>0</u> <b>if</b> EXITED;
	GakuUra::content_type(<s>'text/html'</s>);
	<q># do something...</q>
	<b>return</b> <u>0</u>;
}
<u>1</u>;
<s>__END__</s>
```
これで学裏ライブラリは読み込めました。
さらに、main関数が引数を受け取るようにすると、gaku-ura/main/users.pmのように複数のindex.plが一つのmain関数を呼び出すように出来ます。
index.plで呼び出すのは**mainではなくgMainに**なっていますが、gMainから自動的にmainが呼び出されます。**gMainはmainをfastcgiかどうか判定して状況に応じて呼び出します。**

## perl版ご使用上の注意点
ヘッダーなどの管理のため、標準出力はperl標準のprintではなくgaku-ura libの**echo**を使ってください。echoは内部でヘッダーを自動送信するので500番代エラーを抑止できます。


## GakuUra.pm<!id GakuUra>
中心のライブラリです。基本的な関数や定数と、学裏フレームワークのためのパーサーなどがあります。
特に記載ない限り、php版にも同名の関数や定数があります。使い方もほとんど同じです。
### 変数(perl専用)
以下の変数は、<a href="#GakuUra::GakuUra">GakuUra関数</a>を呼び出し初期化しないと使えません。
* **%_GET**: phpの$_GETと互換。
* **%_POST**: phpの$_POSTと互換。
* **%_FILES**: phpの$_FILESと互換。ハッシュリファレンスのハッシュ構造のため、$_FILES{key}->{key2}とアクセスする。
* **%_COOKIE**: phpの$_COOKIEと互換。
* **%_SESSION**: phpの$_SESSIONと互換。

### 定数(定数関数)
* **GAKU_URA_VERSION**: gaku-ura libのバージョン文字列
* **WEEK_LIST**: 整数を添え字にして曜日を取り出すハッシュリファレンス。WEEK_LIST->[言語(jaまたはen)]->[整数]で取り出す。
* **MONTH_LIST**: 整数を添え字にして月を取り出すハッシュリファレンス。MONTH_LIST->[言語(jaまたはen)]->[整数]で取り出す。
* **EXTRACT_TYPE**: file_extract()関数で使える拡張子の正規表現文字列。
* **FILE_APPEND, LOCK_EX, JSON_UNESCAPED_UNICODE, JSON_UNESCAPED_SLASHES, SCANDIR_SORT_NONE, SCANDIR_SORT_DESCENDING, POST_MAX_SIZE, MAX_FILE_UPLOADS**: フラグ定数。(perl専用。)

### 関数

#### perl専用関数
* <span class="pg_function">module_exists($name):<b>bool</b></span> @INCに$namdモジュールが存在するか確認。
* <span class="pg_function">move_uploaded_file($from,$to):<b>bool</b></span> アップロードしたファイルを移動する。
* <span class="pg_function">min(@array):<b>int</b></span> 最小値を取得。
* <span class="pg_function">max(@array):<b>int</b></span> 最大値を取得。
* <span class="pg_function">index_p($string,$search,$offset):<b>int</b></span> $searchの直前に「\\」がある場合をスキップした文字列検索。$searchが見つからない場合は-1を返す。
* <span class="pg_function">split_p($sep,$string):<b>array</b></span> $sepの直前に「\\」がある場合をスキップして分割する。
* <span class="pg_function">trim($string):<b>string</b></span> phpのtrim関数と互換。
* <span class="pg_function">to_int($string):<b>int</b></span> phpのintキャストと互換。
* <span class="pg_function">substr_count($string,$search):<b>int</b></span> phpのsubstr_countと互換。
* <span class="pg_function">str_starts_with($haystack,$needle):<b>bool</b></span> phpのstr_starts_withと互換。
* <span class="pg_function">str_ends_with($haystack,$needle):<b>bool</b></span> phpのstr_ends_withと互換。
* <span class="pg_function">urldecode($string):<b>string</b></span> phpのurldecodeと互換。
* <span class="pg_function">urlencode($string):<b>string</b></span> phpのurlencodeと互換。
* <span class="pg_function">date($format,$time=time()):<b>string</b></span> phpのdateと互換。
* <span class="pg_function">json_encode(<b>ref</b> $hash, <b>int</b> $flag=<u>0</u>, <b>int</b> $dpath=<u>512</u>):<b>string</b></span> ハッシュリファレンスをjsonデータに変換する。
* <span class="pg_function">json_decode($json, <b>int</b> $flag=<u>0</u>, <b>int</b> $dpath=<u>512</u>):<b>ref</b>\|<b>0</b></span> jsonデータをハッシュリファレンスに変換する。失敗は0を返す。
* <span class="pg_function">base64_encode($string,文字セット=B64,長さが4の倍数に足らないぶん「=」で埋める=1):<b>string</b></span> base64変換します。第二引数で任意の64文字セットを指定できます。
* <span class="pg_function">base64_decode($string,文字セット):<b>string</b></span> base64エンコードを元に戻します。
* <span class="pg_function">basename($path):<b>string</b></span> 最後に出現した「/」または「\\」までの文字列を取り除きファイル名を返します。例: basename('/var/www/html/index.html') => 'index.html'
* <span class="pg_function">dirname($path,$n=<i>1</i>):<b>string</b></span> $pathを、$n回上の階層に遡ったパスを返します。
* <span class="pg_function">readfile($file)</span> $fileの内容を標準出力します。
* <span class="pg_function">file_get_contents($file):<b>string</b></span> ファイルの内容を全部取得します。ファイルが存在しない場合は空文字を返します。
* <span class="pg_function">file_put_contents($file,$content,$flag=<i>0</i>):<b>int</b></span> ファイルを書き込みます。$flagにはLOCK_EX, FILE_APPENDをビットマスクで指定できます。
* <span class="pg_function">scandir($dir):<b>array</b></span> phpのscandirの互換です。ただし、SCANDIR_SORT_DESCENDINGフラグ指定時の結果は、フォルダ,ファイルの順番でソートされます。
* <span class="pg_function">mime_content_type($file):<b>string</b></span> ファイルのmimeタイプを返します。不明テキストファイルはtext/plain、不明バイナリファイルはapplication/octet-streamになります。
* <span class="pg_function">shell_exec(@command_list):<b>string</b></span> コマンド引数のリストが引数です。返り値は実行結果の標準出力内容です。例: shell_exec(<span class="pg_str">'perl'</span>, <span class="pg_str">'-e'</span>, <span class="pg_str">'print(join("\n",@INC))'</span>)、shell_exec(<span class="pg_str">'シェルスクリプトのソースコード'</span>)
* <span class="pg_function">setcookie($key,$value,$expires,$path)</span> ヘッダーにクッキー情報を送信します。phpのsetcookieの互換です。
* <span class="pg_function">header($string)</span> httpレスポンスヘッダーを送信します。(実際はバッファーに保存し、プログラム終了または初回echo関数呼び出し、あるいはclean_requestで送信します。)「Location:...」は自動的に302ステータスを設定します。
* <span class="pg_function">http_response_code($code=<b>undef</b>,$message=<b>undef</b>):<b>int</b></span> phpのhttp_response_codeの互換です。引数を指定しなかった場合は現在のステータスコードを返します。
* <span class="pg_function">echo($string)</span> $stringを標準出力します。２つ目以上の引数は未定義動作します。
* <span class="pg_function">array_unique(@array):<b>array</b></span> 配列の重複要素を削除します。
* <span class="pg_function">array_search($search,@array):<b>int</b></span> $searchを@arrayから探し、その添字を返します。無ければ-1を返します。
* <span class="pg_function">clean_request()</span> パッケージ内の変数を初期化します。fastcgi動作の場合は必ずループ中の最後にこの関数を呼び出してください。
* <span class="pg_function">gMain(@args)</span> fastcgiとcgiを判別して適宜main関数を呼び出します。この関数への引数はそのままmain関数に引き渡されます。呼び出し元の名前空間にmain関数が無い場合は停止、main::mainが無い場合は警告を出します。

#### 共通関数
引数でパスを与える場合は、特に記載ない限り**絶対パス**を期待します。
\* **返り値がboolの関数は、実際にはintを返し**、1が成功扱い、0が失敗扱いです。
\* **返り値がintの関数は、0が唯一の成功扱いです。**
* <span class="pg_function">EXITED():<b>bool</b></span> quit関数が実行されたか確認。
* <span class="pg_function">quit($ステータス=<u>0</u>):<b>int</b></span> 終了扱いにする。
* <span class="pg_function">h($string):<b>string</b></span> &lt;&gt;&quot;&#39;を&amp;lt;&amp;gt;&amp;quot;&amp;#39;に変換する。
* <span class="pg_function">lf($string):<b>string</b></span> 改行コードをLFに変換する。
* <span class="pg_function">expelliarmus($string):<b>string</b></span> script,iframe,frame,embed,objectタグの効果を無くす。
* <span class="pg_function">lreplace($文字列, $左端, $これに置換=<s>''</s>):<b>string</b></span> 左端で始まる場合のみ置換します。
* <span class="pg_function">rreplace($文字列, $右端, $これに置換=<s>''</s>):<b>string</b></span> 右端で始まる場合のみ置換します。
* <span class="pg_function">row($string):<b>string</b></span> 改行を除去します。csvファイルへの保存などで絶対に改行が入ってはいけない場合に使えます。
* <span class="pg_function">encode_a($string):<b>string</b></span> urlセーフなbase64エンコードを行います。
* <span class="pg_function">decode_a($string):<b>string</b></span> urlセーフなbase64デコードを行います。
* <span class="pg_function">one_time_pass($最小値,$最大値):<b>string</b></span> 指定範囲内のランダムなランダム長のトークンを生成します。/dev/urandomが無い環境では暗号学的に脆弱な乱数になります。
* <span class="pg_function">subrpos($開始文字列, $終了文字列, $文字列):<b>string</b></span> 開始と終了の間の文字列を取り出します。例えば、subrpos(<span class="pg_str">'/\*'</span>,<span class="pg_str">'\*/'</span>,<span class="pg_str">'aa/\*bb\*/cc'</span>)の結果は<span class="pg_str">'bb'</span>です。
* <span class="pg_function">innerHTML($タグ,$文字列):<b>string</b></span> タグの中身を取り出します。例えばinnerHTML(<span class="pg_str">'h1'</span>,<span class="pg_str">'&lt;h1&gt;hello&lt;/h1&gt;'</span>)の結果は<span class="pg_str">'hello'</span>です。
* <span class="pg_function">bisect_search(<b>ref</b> $配列リファレンス, $配列要素数, $探す値, $配列は逆順にソートされていますか？=<b>0</b>):<b>int</b></span> 二分探索で探す値が何番目かを探します。無ければ-1、あれば添え字を返します。
* <span class="pg_function">get($file, $行番号):<b>string</b>\|<b>0</b></span> ファイルの指定した行番号を取り出します。改行は含まれません。範囲外アクセスなどは<span class="pg_type">0</span>となります。
* <span class="pg_function">get_rows($file, $行番号):<b>array</b>\|<b>0</b></span> ファイルの指定した行番号以降すべてを配列として取り出します。それぞれ改行は含みません。ファイルが存在しなければ<span class="pg_type">0</span>となります。
* <span class="pg_function">unlink_by_date($ディレクトリ, $しきい値)</span> 最終更新から、しきい値以上経過したファイルを削除します。ディレクトリは含みません。
* <span class="pg_function">path_list($dir, @skip=()):<b>array</b></span> ディレクトリを再帰的に読み込み、パスの一次元配列を得ます。@skipで除外するパス一覧を指定できます。
* <span class="pg_function">copy_path($dir, $to, @skip=()):<b>bool</b></span> ディレクトリごとコピーします。(ファイルも可。)@skipには、上書きされたくないパス一覧を指定します。
* <span class="pg_function">file_extract($圧縮ファイル, $展開先):<b>bool</b></span> ファイルを展開します。展開出来なかった場合は<span class="pg_type">0</span>となります。
* <span class="pg_function">file_compress($file, $type, $to=<b>undef</b>, @skip=()):<b>bool</b></span> ファイルを指定したタイプに圧縮します。失敗すると<span class="pg_type">0</span>を返します。$toが指定されないか<span class="pg_type">undef</span>の場合は一時ファイルに作成してダウンロードさせます。@skipで除外するパス一覧を指定できます。
* <span class="pg_function">rmdir_all($dir)</span> rm -r と同じように、ディレクトリが空でなくてもディレクトリを削除します。
* <span class="pg_function">read_conf($file):<b>hash</b></span> ini形式のファイルを読み込んで連想配列にします。
* <span class="pg_function">write_conf($file,$key,$value,$section=<s>''</s>):<b>bool</b></span> ini形式のファイルの値を書き換え、または追加します。追加の場合は$sectionの直下に追記されます。$sectionが見つからない、未設定の場合は、ファイルの末尾に追記されます。
* <span class="pg_function">pass($pw):<b>string</b></span> sha256ハッシュ化します。$pwが空のときはハッシュ化しません。
* <span class="pg_function">remove_comment_rows($code, $開始=<s>'/\*'</s>, 終了=<s>'\*/'</s>):<b>string</b></span> すべてのコメントアウトを除去します。(**破壊的関数です。**) **文字列リテラルなどは無視されます。**
* <span class="pg_function">css_out($file):<b>string</b></span> cssを軽量化します。
* <span class="pg_function">js_out($file, $minify=<b>1</b>):<b>string</b></span> jsを軽量化します。デバッグや、行末にセミコロンが無い場合は$minifyを<span class="pg_type">0</span>にしてください。
* <span class="pg_function">not_empty($string):<b>bool</b></span> 文字列の見た目が空かどうかを判定します。タブや改行、スペース、全角スペースは全部<span class="pg_type">0</span>になります。
* <span class="pg_function">list_isset(<b>ref</b> $dict, @keys):<b>bool</b></span> ハッシュリファレンス$dict中に、配列@keysの全ての要素が存在するか判定します。
* <span class="pg_function" id="to_html"><a href="?Page=GakuUraEX::text#md">to_html</a>($text):<b>string</b></span> テキストをマークダウン風に認識してhtmlに変換します。mdの他に、\|漢字\《かんじ\》を|漢字《かんじ》にする機能もあります。
* <span class="pg_function">get_ip():<b>string</b></span> なるべく正確なipアドレスを取得しようとします。ログ保存などに使い用途であり、セキュリティー対策に使わないでください。
* <span class="pg_function">exit_mv($to):<b>int</b></span> リダイレクトと終了を同時に行います。厳密には<span class="pg_type">exit</span>する保証が無いので<span class="pg_type">return</span>文と合わせてください。返り値は0です。例: <span class="pg_type">return</span> exit_mv(<span class="pg_str">'./'</span>);


### GakuUra関数とパッケージ変数<!id GakuUra::GakuUra>
GakuUra関数を実行すると、%_POST、%_GETなどの変数や、パッケージ変数が使えるようになります。<a href="?Page=GakuUraEX::conf">gaku-ura.conf</a>の読み込みも行われます。
* <span class="pg_function">GakuUra::GakuUra($GKR_DIR, $nonceを無効化する=<b>0</b>)</span> $GKR_DIRはgaku-uraのパスを指定します。第二引数を1にすると、nonceをヘッダーに指定しなくします。(この設定はgaku-ura.confより優先されます。)
#### パッケージ変数・関数
「GakuUra::」を付けてアクセスします。
* **$GakuUra::d_root** gaku-uraにとってのドキュメントルート。gaku-uraディレクトリがあるパス。例:/var/www/html
* **$GakuUra::u_root** URLにおける、gaku-uraディレクトリがある階層の絶対パス。通常は「/」、サブディレクトリに配置した場合は「/subdir/」
* **$GakuUra::doc_root** $u_rootのぶんだけ、$d_rootを上に遡ったパス。実際のドキュメントルート。通常は$d_rootと同値。
* **$GakuUra::data_dir** gaku-ura/data までのパス。
* **$GakuUra::nonce** CSPヘッダーに設定するnonce値。これが空の場合はnonceが無効になっています。
* **$GakuUra::config_file** gaku-ura/conf/gaku-ura.conf のパス。
* **%GakuUra::config** <a href="?Page=GakuUraEX::conf">gaku-ura.conf</a>を読み込んで連想配列にしたもの。
* **$GakuUra::here** 今のURL
* **$GakuUra::url_param** URLパラメーター
* **$GakuUra::domain** トップリンク。「href="/"」でアクセスして表示されるURLと同じ。
* **$GakuUra::referer** リファラー。これは偽装可能なので過信しないでください。
* **$GakuUra::canonical** 正規URL。URLからセッションIDを取り除いた文字列。
* **$GakuUra::ld_json** 構造化データ辞書。ハッシュリファレンス。
* **$GakuUra::system_dir** perl専用。gaku-uraディレクトリのパスを表す。
* **$GakuUra::session_id** perl専用。設定またはクッキーで受け取ったセッションid。
* **$GakuUra::session_dir** perl専用。セッションデータを保存するパス。

* <span class="pg_function">GakuUra::GakuUra($GKR_DIR, $nonceを無効化する=<b>0</b>)</span> 前述の通り、パッケージの初期化をします。
* <span class="pg_function">GakuUra::content_type($type,$charset=<s>'UTF-8'</s>)</span> GakuUra::content_type(<span class="pg_str">'text/html'</span>)のように使う。
* <span class="pg_function">GakuUraH($string):<b>string</b></span> GakuUra::HではなｋGakuUraHで呼び出す。これは、php版のGakuUra::hと等価で、「{」と「}」をhtmlエンティティにサニタイズした結果を返します。
* <span class="pg_function">GakuUra::file_lock($label)</span> gaku-ura/flock/ 以下に空ファイルを作成します。何かの処理待ちにしたいときに使います。
* <span class="pg_function">GakuUra::file_unlock($label)</span> file_lockで作成したファイルを削除します。

```
<q># file_lockとfile_unlockの使用例</q>
GakuUra::file_lock(<s>'log_file'</s>);
<q>#この間は、file_unlockが実行されるまで次の人が入れません。</q>
<q>#ファイルを開け閉め読み書きするような処理...</q>
GakuUra::file_unlock(<s>'log_file'</s>);
```

* <span class="pg_function"><a href="?Page=GakuUraEX::php#include_lib" id="GakuUra::include_lib">GakuUra::include_lib</a>($ソースコード, $mode):<b>string</b></span> $modeはjsかcssを指定します。
* <span class="pg_function">GakuUra::html($タイトル,$説明,$bodyタグの中に入れつhtmlコンテンツ,$cssファイルパス=<s>''</s>,$jsファイルパス=<s>''</s>,$検索エンジンのクロール可否=<b>0</b>,$default.cssを適用するか=<b>1</b>,$jsを軽量化するか=<b>1</b>,$テンプレートhtmlファイル=<b>undef</b>):<b>int</b></span> htmlを表示します。
* <span class="pg_function"><a href="?Page=GakuUraEX::text#text" id="GakuUra::htmlf">GakuUra::htmlf</a>($project_name,$file_name,<b>ref</b>$replace, $robots=<b>0</b>)</span> htmlを表示します。
* <span class="pg_function">GakuUra::not_found($is404=<b>0</b>,$reason=<s>''</s>)</span> エラーページを表示します。自動的にquit()が呼び出されます。例: return GakuUra::not_found(0,'あなたにはアクセス権がありません。');
* <span class="pg_function">GakuUra::set_csrf_token($name,$最小値=<u>32</u>,$最大値=<u>64</u>):<b>string</b></span> #csrfトークンを設定し、設定したトークンを返します。
* <span class="pg_function">GakuUra::check_csrf_token($name, $送信されたcsrfトークン, $リファラチェックするか):<b>bool</b></span> csrfトークンの照合をした結果を返します。

GakuUra::set_csrf_token, GakuUra::check_csrf_token はセットで使います。第一引数の$nameは、揃えてください。例: $name=<span class="pg_str">'bbs_submit_message'</span>
* <span class="pg_function">GakuUra::form_die():<b>int</b></span> 送信データが不正な場合にエラー処理として使います。not_foundと同様、quitを呼び出しますが、returnと合わせて使ってください。
* <span class="pg_function">GakuUra::html_mail($to, $title, $msg, @headers=[]):<b>bool</b></span> htmlメールを送信します。$msgはbodyタグの中身だけを書いてください。成功は1、失敗は0が返ってきます。
* <span class="pg_function">GakuUra::upgrade($tar_gz, <b>ref</b> $reduced=<b>undef</b>):<b>int</b></span> $tar_gzを、$d_root以下に上書き展開します。返り値はステータスコードです。


## GakuUraUser.pm<!id GakuUraUser>
ユーザー登録やログインチェックなどを行うパッケージです。
perl版は、password_hash、password_verifyをphp互換関数として追加してあります。

### 定数(定数関数。perl専用。)
* **PASSWORD_DEFAULT** password_hashのフラグ。デフォルトのアルゴリズムを使います。必要なパッケージがインストールされていない場合、コマンドでphpを呼び出します。
* **PASSWORD_BCRYPT** password_hashのフラグ。bcryptを使います。Crypt::Bcryptが必要です。
* **PASSWORD_ARGON2I** password_hashのフラグ。argon2iを使います。Crypt::Argon2が必要です。
* **PASSWORD_ARGON2ID** password_hashのフラグ。argon2idを使います。Crypt::Argon2が必要です。
* **PASSWORD_ALGOS** password_hash、password_veryfyが受け付けるアルゴリズムの配列。実際に使えるかは不明です。

### 関数(perl専用)
* <span class="pg_function">password_hash($passwd,$algo):<b>string</b></span> パスワードをハッシュ化します。
* <span class="pg_function">password_verify($passwd,$hashed_passwd):<b>bool</b></span> パスワードが正しいか検証します。
* <span class="pg_function">filter_mail($string):<b>string</b></span> $stringがメールアドレス形式ならそのメールアドレスを、違うなら空文字を返します。

### パッケージ変数・関数
パッケージ変数や関数を使うには、GakuUraUser::GakuUraUserで初期化する必要があります。
* **$GakuUraUser::SKEY_ID** セッションデータのユーザーidにアクセスするためのキー。
* **$GakuUraUser::SKEY_PASSWD** セッションデータのパスワードハッシュ値にアクセスするためのキー。
* **$GakuUraUser::SKEY_NAME** セッションデータのユーザー名にアクセスするためのキー。
* **$GakuUraUser::SKEY_MAIL** セッションデータのメールアドレスにアクセスするためのキー。
* **$GakuUraUser::SKEY_FROM** セッションデータのログアウト直前のURLにアクセスするためのキー。
* **$GakuUraUser::TABLE_NAME** ユーザー一覧ファイルの名前(拡張子無し)。将来データベースに対応するための定数。
* **$GakuUraUser::MESSAGE_LABEL** ユーザー一覧ファイルの名前(拡張子無し)。将来データベースに対応するための定数。
* **$GakuUraUser::user_dir** users.phpで使うデータのディレクトリパス
* **$GakuUraUser::user_list_file** user_list.tsv のパス
* **$GakuUraUser::message_dir** メッセージデータのパス
* **$GakuUraUser::mail_dir** 認証メールの一時保存場所
* **@GakuUraUser::user_list_keys** ユーザー一覧ファイルの列一覧(カラム)
* **%GakuUraUser::own_dir** 管理ページにアクセスできるディレクトリパス。($GakuUra::d_rootを基準にした相対パス。)
* **$GakuUraUser::admin_revel** 管理ページにアクセスできる最低権限レベル(1以上4以下。)
* **$GakuUraUser::is_auth_mail** メールアドレスをユーザー情報に登録するときに入力したアドレスに認証コードを送信するか。
* <span class="pg_function">GakuUraUser::GakuUraUser()</span> パッケージの初期化を行います。
* <span class="pg_function">GakuUraUserH($string):<b>string</b></span> "\t"をhtmlエンティティにサニタイズします。
* <span class="pg_function">GakuUraUser::user_data_convert(@row):<b>hash</b></span> @GakuUraUser::user_list_keysの順番に並んだ配列を、列名でアクセス可能な連想配列(user_data形式)に変換します。

**user_dataの形式**
user_list.tsvのadmin列は、権限レベルに次いで、半角スペース区切りでグループラベルを複数指定できます。
しかし、user_data形式では、admin値はintキャストされます。
代わりに、group値が、実際のadmin列に指定されているデータを配列に変換してセットされます。
```
{<s>'id'</s>=><b>int</b>,<s>'name'</s>=><b>string</b>,<s>'mail'</s>=><b>string</b>,<s>'passwd'</s>=><b>string</b>,<s>'admin'</s>=><b>int</b>,<s>'profile'</s>=><b>string</b>,<s>'enable'</s>=><b>int</b>,<s>'group'</s>=>[<b>int</b>, <b>string</b>...]}```
* <span class="pg_function">GakuUraUser::login_check():<b>hash</b></span> 返り値は、['result'=>ログイン中ならtrue・違うとfalse, 'user_data'=>user_data形式の連想配列リファレンス]という形式の連想配列です。
* <span class="pg_function">GakuUraUser::try_login($name, $passwd, ログインが成功したらリダイレクトするか=<b>0</b>):<b>int</b></span> ユーザー名またはメールアドレスと、パスワードを使ってログインできるか試します。成功すると、セッションに保存します。

**try_loginの返り値**:
0: 成功, 1: 未入力の項目があります, 2: ユーザー名またはパスワードが間違っています
* <span class="pg_function">GakuUraUser::user_exists($name, $mail=<s>''</s>):<b>int</b></span> $nameまたは$mailのユーザーが存在するかどうかを調べます。存在しなければ0を、存在すればユーザーidを返します。
* <span class="pg_function">GakuUraUser::change_user_data(<b>ref</b> $user_data):<b>int</b></span> ユーザー登録情報を変更します。引数は完全なuser_data形式の連想配列リファレンスを入力します。$user_data->['id']が0または存在しなければ新規登録として処理します。

**change_user_dataの返り値**:
0: 成功, 1: 名前が無い, 2: 名前が長すぎる, 3: 名前またはメールアドレスは他のユーザーが使っている, 4: パスワードがハッシュ化されていないなど形式に誤りがある
* <span class="pg_function">GakuUraUser::permitted($file, <b>ref</b> $user_data, 書き込みしたいか=<b>0</b>, ダウンロードしたいか=<b>0</b>):<b>bool</b></span> そのユーザーが、$fileに対して権限があるかどうかを判定します。権限があればtrue、無ければfalseを返します。

**permittedの例**:
閲覧権限を確認: GakuUraUser::permitted(絶対パス,login_checkなどで取得したuser_data)
編集権限を確認: GakuUraUser::permitted(絶対パス,login_checkなどで取得したuser_data,1)
ダウンロード権限を確認: GakuUraUser::permitted(絶対パス,login_checkなどで取得したuser_data,1,1)
この関数の結果は、ファイルパーミッションや所有者などを考慮しません。

* <span class="pg_function">GakuUraUser::send_message(ユーザー名またはメールアドレス=<b>undef</b>, メッセージ, 送信元ユーザーid):<b>int</b></span> メッセージ送信をします。第一引数の宛先がundefの場合は、全体向けのメッセージ(掲示板)として送信します。宛先が存在しないユーザーでは-1、メッセージファイルの書き込みに失敗すると1、成功すると0が返されます。
* <span class="pg_function">GakuUraUser::delete_message($msg_label, メッセージid, この操作を行うユーザーのid):<b>int</b></span> $msg_labelは、「.tsv」を除いたファイル名を指定します。メッセージidの行を削除しようと試み、成功すれば0、ファイルが無ければ-1、権限が無ければ1を返します。

### user_data.tsvの形式<!id user_list_file>
<a href="?Page=GakuUraEX::php#user_list_file">php版と同じです。</a>

### サンプル
gaku-ura/main/[プロジェクト名].pm
```
<b>use</b> GakuUra;
<b>use</b> GakuUraUser;
<b>sub</b> main{
	GakuUra::GakuUra($_[<u>0</u>]);
	<b>return</b> <u>0</u> <b>if</b> EXITED;
	GakuUraUser::GakuUraUser();
	<b>return</b> <u>0</u> <b>if</b> EXITED;
	<b>my</b> %login_data = GakuUraUser::login_check();
	<b>my</b> $is_login = $login_data{<s>'result'</s>};
	<b>my</b> $user_data = $login_data{<s>'user_data'</s>}//{};
	<b>if</b> ($is_login){
		echo <s>'ログイン中です。'</s>;
		echo <s>'ユーザー: '</s>.$user_data->{<s>'name'</s>};
	} <b>else</b> {
		<b>return</b> exit_mv($GakuUra::u_root.<s>'/users/login'</s>);<q># ログインページに転送</q>
	}
	<b>return</b> <u>0</u>;
}
<u>1</u>;
<s>__END__</s>
```

## GakuUraSQL.pm<!id GakuUraSQL>
データベースを簡単に操作するライブラリです。単純ば操作はSQL文を知らなくても実現でき、プリペアドステートメントやテーブル・カラムのホワイトリスト式により安全な操作ができます。
DBIモジュールがインストールしてある必要があります。<a href="?Page=GakuUraEX::php#GakuUraSQL">php版</a>と同様にオブジェクト指向で使えます。
```
<b>package</b> GakuUraSQL{
	<b>sub</b> <b>new</b>($dbtype,$dbname,$host=<s>''</s>,$user=<s>''</s>,$passwd=<s>''</s>,$opt=<s>''</s>):<b>ref</b> <q># コンストラクタです。{'error_msg'=>最後に発生したエラー文,'is_connect'=>接続が継続しているか(0または1),'id_col'=>主キーの名前}形式のハッシュリファレンスを返します。(オブジェクト)</q>
	<b>sub</b> error_msg():<b>string</b> <q># 最後に発生したエラー文</q>
	<b>sub</b> is_connect():<b>bool</b> <q># 接続に失敗した、またはfinishを呼んだときに0、接続している間は1です。</q>
	<b>sub</b> id_col():<b>string</b> <q># 一意idに使う列名(デフォルト:"id")</q>
	<b>sub</b> get_tables():<b>array</b><q># テーブル一覧配列を取得</q>
	<b>sub</b> table_exists($table):<b>bool</b><q># $tableがデータベースに存在するか確認します。存在すれば1、しなければ0が返ります。</q>
	<b>sub</b> make_table($table, $cols):<b>bool</b><q># $tableは作成するテーブル名、$colsは['カラム名'=>'型などの情報']の配列またはハッシュのリファレンス、または配列を指定します。配列で指定する場合は、keyとvalueが交互に来る偶数要素数である必要があります。例: make_table('table',['A','INTEGER','B','TEXT','C','BOOL'])。成功・失敗を1・0で返します。</q>
	<b>sub</b> change_table($table, $new_name):<b>bool</b><q># テーブルの名前$tableを$new_nameに変更します。成功・失敗を1・0で返します。</q>
	<b>sub</b> remove_table($table):<b>bool</b><q># テーブル$tableを削除し、成功か失敗を1 0で返します。</q>
	<b>sub</b> count_rows($table):<b>int</b><q># テーブル$tableの行数をカウントします。</q>
	<b>sub</b> append_row($table, $row):<b>bool</b><q># テーブル$tableに$rowを追加します。$rowは[カラム名=>値]形式の配列またはハッシュのリファレンス、または配列で指定します。例: append_row('table','A','value1','B','value2','C','value3') 成功・失敗を1 0で返します。</q>
	<b>sub</b> get_cols_info($table):<b>hash</b><q># $table中の列を、('カラム名'=>{'型などの情報'})形式のハッシュリファレンスのハッシュで取得します。失敗すると空の配列が返ります。</q>
	<b>sub</b> get_cols($table):<b>array</b><q># $table中のカラム名一覧を配列で取得します。</q>
	<b>sub</b> get_cols_type(<b>string</b> <i>$table</i>):<b>array</b><q># $tableの列一覧を('カラム名'=>'型')の連想配列形式で取得します。</q>
	<b>sub</b> get_rows($table, <b>ref</b> $cols=[], $where=<s>''</s>, <b>ref</b> $where_fmt=[], $sort=<s>''</s>, $reverse=<b>0</b>):<b>array</b>
		<q># get_rows: 行を取得します</q>
		<q># $table: 対象のテーブル名</q>
		<q># $cols: 取り出すカラム一覧。['A','B',...]のような配列リファレンスで指定。</q>
		<q># $where: 検索条件。'name=?'のようにプレースホルダーで指定するか、直接'name="alice"のように指定する。'</q>
		<q># $where_fmt: $whereの'?'の個数だけ要素数のある配列リファレンスを指定する。例: ['alice']</q>
		<q># $sort: 指定したカラムをキーにしてソートします。</q>
		<q># $reverse: 昇順・降順を切り替えます。1にすると降順になります。</q>
		<q># 返り値: (row1, row2, ....)形式のハッシュリファレンスの配列が返ります。各要素はハッシュリファレンスです。エラーなどがある場合は空配列を返します。</q>
	<b>sub</b> change_row($table, <b>ref</b> $replace, $where=<s>''</s>, <b>ref</b>\|<b>array</b> <i>$where_fmt</i>=[]):<b>bool</b>
		<q># change_row: 行の値を変更します。</q>
		<q># $table: 対象のテーブル名</q>
		<q># $replace: {'変更する列名'=>'変更後の値'}形式のハッシュリファレンスで指定します。</q>
		<q># $where: 検索条件。'id=?'のような条件を指定します。</q>
		<q># $where_fmt: $whereの'?'の個数だけ要素数のある配列を指定する。ハッシュリファレンス、配列リファレンス、配列のいずれかで指定。</q>
		<q># 返り値: 成功か失敗を1 0で返します。</q>
	<b>sub</b> change_col($table, $col, $new_name, $type=<s>''</s>):<b>bool</b><q># カラム名$colを$new_nameに変更します。sqlite以外は$type指定で型も変更できます。成功・失敗を1 0で返します。</q>
	<b>sub</b> remove_row($table, $where=<s>''</s>, <b>ref</b>\|<b>array</b> <i>$where_fmt</i>=[]):<b>bool</b><q># $where及び$where_fmtで指定した条件に合う行を削除します。$whereを指定しなかった場合は、全部の行が削除されます。$where_fmtは配列リファレンス、配列リファレンス、配列のいずれかで指定。</q>
	<b>sub</b> append_col($table, $name, $type):<b>bool</b><q># $tableにカラム名$nameで型が$typeの列を追加します。成功・失敗を1 0で返します。</q>
	<b>sub</b> remove_col($table, $name):<b>bool</b><q># $tableからカラム名$nameの列を削除します。成功・失敗を1 0で返します。</q>
	<b>sub</b> import($table, <b>ref</b> <i>$rows</i>, 一行目をタイトルにする=<b>0</b>, 追記モード=<b>1</b>):<b>bool</b><q># 行列$rowsをインポートします。$rowsは配列リファレンスで指定します。</q>
	<b>sub</b> export($table, 区切り文字=<s>','</s>, $esc=<s>'html'</s>):<b>string</b><q>csvファイルにエクスポートします。$escは'html'または'csv'を指定できます。'html'のときは特殊文字をhtmlエンティティに変換、'csv'のときは逆シュラッシュを前置します。csv形式の文字列を返します。</q>
	<b>sub</b> exec_secure($sql_query, <b>array</b>\|<b>ref</b> <i>$fmt</i>):<b>array</b>|<b>0</b><q># プリペアドステートメントで任意クエリを実行します。エラーが発生すると0を返し、それ以外はハッシュリファレンスの配列を返します。</q>
	<b>sub</b> exec($sql_query):<b>array</b><b>0</b><q># 任意のクエリを実行します。</q>
	<b>sub</b> finish():<b>bool</b><q># データベース接続を終了します。</q>
```

### サンプル
```
<b>use</b> GakuUraSQL;
<b>my</b> $g = GakuUraSQL->new(<s>'sqlite'</s>, <s>'test.db'</s>);
$g->make_table(<s>'test'</s>,<s>'A'</s>,<s>'TEXT'</s>,<s>'B'</s>,<s>'TEXT'</s>);
$g->append_row(<s>'test'</s>, <s>'A'</s>,<s>'イ'</s>,<s>'B'</s>,<s>'ロ'</s>);
$g->append_row(<s>'test'</s>, <s>'A'</s>,<s>'ハ'</s>,<s>'B'</s>,<s>'二'</s>);
<b>foreach</b> <b>my</b> $i($g->get_rows(<s>'test'</s>,[<s>'A'</s>])){
	<b>echo</b> $i->{<s>'A'</s>}.<s>"\n"</s>;<q># イ ハ</q>
}
$g->finish();
```

## GakuUraMath.pm<!id GakuUraMath>
文字列処理を含まない計算系のライブラリです。

* <span class="pg_function"><b>sub</b> pages($n, $step, $pgid, $uniq=<b>0</b>):<b>array</b></span> 全部で$nある要素を、1ページあたり最大$stepまで表示するときに、$pgid番目に表示する範囲を取得します。$uniqが1のときは、全てのページで重複しないように計算します。0のときは全てのページで同じ要素数になるように計算します。返り値は配列(開始添字,終了添字,全ページ数)を返しますが、計算不可能な場合は空の配列を返します。


## main/src_link.pm<!id src>
/js/index.pmと/css/index.pmが、このファイルを使います。
<a href="?Page=GakuUraEX::php#src">仕様はphp版と同じです。</a>

## main/index.pm<!id index>
ブログのような機能があります。
<a href="?Page=GakuUraEX::php#index">仕様はphp版と同じです。</a>


## main/users.php<!id main_users>
/users、/users/login、/users/login/regist、/users/admin、/users/mail にあるそれぞれのindex.pmがこのファイルを読み込みます。
<a href="?Page=GakuUraEX::php#main_users">仕様はphp版と同じです。</a>

