<!include code.css>
<!option robots 0>
# html/mdのレンダリング
<a href="?Page=example_php#GakuUra::htmlf">GakuUra::html</a>や<a href="?Page=example_php#GakuUra::htmlf">GakuUra::htmlf</a>を使ったフレームワークについて解説します。
php版、perl版共通の内容です。
<a href="./">トップページに戻る</a>

* <a href="#template">テンプレート</a>
* <a href="#text">html/mdファイルのマクロ</a>
* <a href="#md">mdファイルの規格</a>


## テンプレートhtml<!id template>
gaku-ura/data/default/default.html や、GakuUra::htmlの引数または「#!option template」で指定したテンプレートhtmlの形式について説明します。
テンプレートhtmlは、以下のような記述をします。
<code class="code"><pre>
&lt;!DOCTYPE <b>html</b>&gt;
<b>&lt;html</b> <b>lang=</b><i>"ja"</i><b>&gt;</b>
<b>&lt;head&gt;</b>
<b>&lt;meta</b> <b>http-equiv</b>=<i>"Content-Type"</i> <b>content</b>=<i>"text/html;charset=UTF-8"</i><b>&gt;</b>
<b>&lt;meta</b> <b>name</b>=<i>"viewport"</i> <b>content=</b><i>"width=device-width,initial-scale=1"</i><b>&gt;</b>
<b>&lt;meta</b> <b>name</b>=<i>"description"</i> <b>content=</b><i>"&#123;DESCRIPTION&#125;"</i><b>&gt;</b>
<b>&lt;title&gt;</b>&#123;TITLE&#125;&#123;SITE_TITLE&#125;<b>&lt;/title&gt;</b>
<b>&lt;link</b> <b>rel=</b><i>"stylesheet"</i> <b>href=</b><i>"&#123;CSS_URL&#125;"</i><b>&gt;</b>
<b>&lt;link</b> <b>rel=</b><i>"icon"</i> <b>href=</b><i>"/favicon.ico"</i><b>&lt;</b>
<b>&lt;/head&gt;</b>
<b>&lt;body&gt;</b>
&#123;CONTENT&#125;
<b>&lt;footer&gt;</b>
<b>&lt;a</b> <b>href=</b><i>"&#123;U_ROOT&#125;"</i><b>&gt;</b>ホーム<b>&lt;/a&gt;</b>
<b>&lt;p</b> <b>class=</b><i>"c"</i><b>&gt;</b>&copy; <b>&lt;a</b> <b>href=</b><i>"&#123;U_ROOT&#125;?Page=about"</i><b>&gt;</b>name<b>&lt;/a&gt;</b><b>&lt;/p&gt;</b>
<b>&lt;/footer&gt;</b>
<b>&lt;script</b> <b>src=</b><i>"&#123;JS_URL&#125;"</i> <b>nonce=</b><i>"&#123;NONCE&#125;"</i><b>&gt;</b><b>&lt;/script&gt;</b>
<b>&lt;/body&gt;</b>
<b>&lt;/html&gt;</b>
</pre></code>

通常のhtmlと何ら変わりません。しかし、**かならずhead、title、bodyタグが含まれる**必要があります。これらを目印に追加のhtmlを挿入する処理が行われることがあるためです。
また、「{」と「}」で囲まれた文字列は、以下のように置換されます。
<table>
	<tr><th>マクロ</th><th>置換内容</th></tr>
	<tr><td>&#123;TITLE&#125;</td><td>記事タイトル</td></tr>
	<tr><td>&#123;SITE_TITLE&#125;</td><td><a href="?Page=conf">gaku-ura.conf</a>で指定したtitleの値。</td></tr>
	<tr><td>&#123;DESCRIPTION&#125;</td><td>GakuUra::html関数の第二引数や、html/md中に「#!option description」で設定した値。metaタグに設置する。</td></tr>
	<tr><td>&#123;CONTENT&#125;</td><td>GakuUra::html関数の第三引数や、GakuUra::htmlf関数でレンダリングされたhtml/mdファイルの内容。bodyタグの中に配置する。</td></tr>
	<tr><td>&#123;U_ROOT&#125;</td><td><a href="?Page=conf">gaku-ura.conf</a>で設定したu_rootを、前後に「/」が付くように正規化した値。</td></tr>
	<tr><td>&#123;CSS&#125;</td><td>cssを埋め込む。styleタグの中に設置する。&#123;CSS_URL&#125;がある場合は不要。</td></tr>
	<tr><td>&#123;CSS_URL&#125;</td><td>cssへのリンク。linkタグに設置する。&#123;CSS&#125;がある場合は不要。</td></tr>
	<tr><td>&#123;JS&#125;</td><td>javascriptコードを埋め込む。scriptタグに設置する。&#123;JS_URL&#125;がある場合は不要。</td></tr>
	<tr><td>&#123;JS_URL&#125;</td><td>javascriptへのリンク。scriptタグに設置する。&#123;JS&#125;がある場合は不要。</td></tr>
	<tr><td>&#123;NONCE&#125;</td><td>scriptタグのnonce属性に設置する。</td></tr>
	<tr><td>&#123;GAKU_URA_VERSION&#125;</td><td>gaku-ura libのバージョン</td></tr>
</table>

## html/mdファイルのマクロ<!id text>
<a href="?Page=example_php#GakuUra::htmlf">php版のGakuUra::htmlf</a>や<a href="?Page=example_perl#GakuUra::htmlf">perl版のGakuUra::htmlf</a>で有効になります。
<span class="pg_function">&lt;!<b>command</b> <b>args...</b>&gt;</span>の形式で指定します。
<table>
	<tr><th width="8%">命令</th><th width="15%">第一引数</th><th width="9%">第二引数</th><th width="8%">default</th><th width="35%">説明</th><th width="25%">例</th></tr>
	<tr><td class="pg_type">include</td><td>css file</td><td></td><td></td><td>cssファイルを追加で適用する。親ディレクトリは「gaku-ura/data/[project_dir]/css」</td><td><span class="pg_function">&lt;!<b>include</b> <s>example.css</s>&gt;</span><br>**複数回適用できません。二回目以降はexample.cssにinclude命令を記述します。**</td></tr>
	<tr><td class="pg_type">include</td><td>js file</td><td></td><td></td><td>jsファイルを適用する。親ディレクトリは「gaku-ura/data/[project_dir]/js」</td><td><span class="pg_function">&lt;!<b>include</b> <s>example.js</s>&gt;</span><br>**複数回適用できません。二回目以降はexample.jsにinclude命令を記述します。**</td></tr>
	<tr><td class="pg_type">include</td><td>file</td><td></td><td></td><td>ファイルを埋め込む。親ディレクトリは「gaku-ura/data/[project_dir]/html」</td><td><span class="pg_function">&lt;!<b>include</b> <s>part.html</s>&gt;</span></td></tr>
	<tr><td class="pg_type">option</td><td>top_page</td><td>0または1</td><td>0</td><td>トップページ用のタイトル整形を行う</td><td><span class="pg_function">&lt;!<b>option</b> <i>top_page</i> <b>1</b>&gt;</span></td></tr>
	<tr><td class="pg_type">option</td><td>title</td><td>text</td><td>h1タグから検出</td><td>ページタイトルを設定</td><td><span class="pg_function">&lt;!<b>option</b> <i>title</i> <s>早月のサイト</s>&gt;</span></td></tr>
	<tr><td class="pg_type">option</td><td>description</td><td>text</td><td>pタグから検出</td><td>meta descriptionを設定</td><td><span class="pg_function">&lt;!<b>option</b> <i>description</i> <s>わたしは早月です</s>&gt;</span></td></tr>
	<tr><td class="pg_type">option</td><td>robots</td><td>0または1</td><td>内部処理に任せる</td><td>meta robotsの設定</td><td><span class="pg_function">&lt;!<b>option</b> <i>robots</i> <b>0</b>&gt;</span></td></tr>
	<tr><td class="pg_type">option</td><td>css_default_only</td><td>0または1</td><td>0</td><td>includeを指定しなくてもindex.cssを適応するが、これを1に設定すると共通のcssだけが適応される</td><td><span class="pg_function">&lt;!<b>option</b> <i>css_default_only</i> <b>1</b>&gt;</span></td></tr>
	<tr><td class="pg_type">option</td><td>css_standalone</td><td>0または1</td><td>0</td><td>共通のcssを使わない</td><td><span class="pg_function">&lt;!<b>option</b> <i>css_standalone</i> <b>1</b>&gt;</span></td></tr>
	<tr><td class="pg_type">option</td><td>js_minify</td><td>0または1</td><td>1</td><td>jsファイルの軽量化を行う</td><td><span class="pg_function">&lt;!<b>option</b> <i>js_minify</i> <b>0</b>&gt;</span></td></tr>
	<tr><td class="pg_type">option</td><td>template</td><td>html file</td><td>default/default.html</td><td>default.htmlではなく別のを雛形にする。この値の親ディレクトリは「gaku-ura/data」</td><td><span class="pg_function">&lt;!<b>option</b> <i>template</i> <s>default2.html</s>&gt;</span></td></tr>
</table>

gaku-ura/data/[プロジェクト名]/html 以下に書く場合。

html
<code class="code"><pre>
&lt;!<b>option</b> <i>robots</i> <b>0</b>&gt;<q>&lt;!-- 検索サイトに表示させない --&gt;</q>
&lt;!<b>option</b> <i>template</i> <s>default/default2.html</s>&gt;<q>&lt;!-- gaku-ura/data/default/default2.htmlをテンプレートに変更 --&gt;</q>
&lt;!<b>include</b> <s>mystyle.css</s>&gt;<q>&lt;!-- gaku-ura/data/[プロジェクト名]/css/mystyle.cssを使う。 --&gt;</q>
&lt;!<b>include</b> <s>myscript.js</s>&gt;<q>&lt;!-- gaku-ura/data/[プロジェクト名]/js/myscript.jsを使う。 --&gt;</q>
<b>&lt;h1&gt;</b>サンプルテキスト<b>&lt;/h1&gt;</b>
<b>&lt;p&gt;</b>校則をぶっ壊す。<b>&lt;/p&gt;</b>

<b>&lt;h2&gt;</b>SSIもどき<b>&lt;/h2&gt;</b>
&lt;!<b>include</b> <s>text/ssi.html</s>&gt;<q>&lt;!-- gaku-ura/data/[プロジェクト名]/html/text/ssi.html を埋め込む --&gt;</q>
</pre></code>

md (htmlも有効だが、見出しや行、太字・斜体・削除線など単純なタグを省略できる。)
<code class="code"><pre>
&lt;!<b>option</b> <i>robots</i> <b>0</b>&gt;<q>&lt;!-- 検索サイトに表示させない --&gt;</q>
&lt;!<b>option</b> <i>template</i> <s>default/default2.html</s>&gt;<q>&lt;!-- gaku-ura/data/default/default2.htmlをテンプレートに変更 --&gt;</q>
&lt;!<b>include</b> <s>mystyle.css</s>&gt;<q>&lt;!-- gaku-ura/data/[プロジェクト名]/css/mystyle.cssを使う。 --&gt;</q>
&lt;!<b>include</b> <s>myscript.js</s>&gt;<q>&lt;!-- gaku-ura/data/[プロジェクト名]/js/myscript.jsを使う。 --&gt;</q>
\# サンプルテキスト
校則をぶっ壊す。

\## SSIもどき
&lt;!<b>include</b> <s>text/ssi.html</s>&gt;<q>&lt;!-- gaku-ura/data/[プロジェクト名]/html/text/ssi.html を埋め込む --&gt;</q>
</pre></code>


## mdファイルの規格<!id md>
<a href="?Page=example_php#to_html">php版のto_html関数</a>や<a href="?Page=example_perl#to_html">perl版のto_html関数</a>でパースされます。
* \**斜体*\*, \*\***太字**\*\*, \``クォート`\`, \`\`\`コードブロック\`\`\`, \~\~~~削除線~~\~\~, \#見出し1から\#見出し6
* 順序リスト, 順序無しリスト (どちらもネストは未定義)
* `\|振り仮名\《ふりがな\》`を|振り仮名《ふりがな》に置換
* `\#見出しn&lt;!id name&gt;`を`&lt;hn id="name"&gt;見出しn&lt;/hn&gt;`に置換
* ファイル上の改行がそのまま表示(通常のmdは二回改行が必要, 行末に`\\`をつけると改行しない)
* 「&lt;math&gt;」と「&lt;/math&gt;」で囲まれた間は、数式をパースできます。<math>U=<over>1<>2</over>mv^2</math>
* &lt;over&gt;分子&lt;&gt;分母&lt;/over&gt;は、<over>分子<>分母</over>に置換されます。

サンプル
<code class="code"><pre>
**# h1見出し**
gaku-ura libのmdサンプルです。

**## h2見出し1**&lt;!<b>id</b> <s>h2_1</s>&gt;
\* 順序なしリスト1
\* 順序なしリスト2
\* 順序なしリスト3

**## h2見出し2**&lt;!<b>id</b> <s>h2_2</s>&gt;
&#49;. 順序ありリスト1
&#50;. 順序ありリスト2
&#51;. 順序ありリスト3

**### h3見出し**
<b>&lt;a</b> <b>href=</b><i>"#h2_1"</i><b>&gt;</b>h2見出し1へ<b>&lt;/a&gt;</b>
この行は、\\
途中で改行されません。

**### 公式**
* 万有引力
* <b>&lt;math&gt;</b>F = G<b>&lt;over&gt;</b>Mm<b>&lt;&gt;</b>r^2<b>&lt;/over&gt;</b><b>&lt;/math&gt;</b>
* <math>F = G<over>Mm<>r^2</over></math>
* クーロン力
* <b>&lt;math&gt;</b>F = K<b>&lt;over&gt;</b>q_1 q_2<b>&lt;&gt;</b>r^2<b>&lt;/over>&gt;</b><b>&lt;/math&gt;</b>
* <math>F = K<over>q_1 q_2<>r^2</over></math>
* LC共振回路
* <b>&lt;math&gt;</b>f = <b>&lt;over&gt;</b>1<b><></b>2π (LC)^(1/2)<b>&lt;/over&gt;</b><b>&lt;/math&gt;</b>
* <math>f = <over>1<>2π (LC)^(1/2)</over></math>
* 相対性理論
* <b>&lt;math&gt;</b>e = mc^2<b>&lt;/math&gt;</b>
* <math>e = mc^2</math>
* オイラーの公式
* <b>&lt;math&gt;</b>cosθ + isinθ = e^(iθ)<b>&lt;/math&gt;</b>
* <math>cosθ + isinθ = e^(iθ)</math>

**\### \|振仮名\《ふりがな\》**
\|難\《むずか\》しい\|漢字\《かんじ\》などに、ふりがなをつけられます。

</pre></code>

**注意点**: リストの次の行は空行を入れてください。
