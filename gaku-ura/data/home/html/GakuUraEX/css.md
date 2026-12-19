<!include GakuUraEX/code.css>
<!include GakuUraEX.js>
<!option robots 0>
<!option template default/lib/template.html>
# cssライブラリ
<a href="?Page=GakuUraEX::php#GakuUra::include_lib">php版GakuUra::include_lib</a>や\
<a href="?Page=GakuUraEX::perl#GakuUra::include_lib">perl版GakuUra::include_lib</a>でレンダリングされます。
<a href="?Page=GakuUraEX">ガイドへ戻る</a>

* <a href="?Page=GakuUraEX::php#include_lib">読み込み方法</a>
* <a href="#animation">animation.css</a>
* <a href="#tabs">tabs.css</a>

## animation.css<!id animation>
cssアニメーションのサンプルが定義されていますが、そのまま使うケースは限定的でしょう。

## tabs.css<!id tabs>
モーダル画面を作るためのスタイルです。

使用例1
<code class="code"><pre>
<b>&lt;div</b> <b>class=</b><i>"tabs"</i><b>&gt;</b>
&#9;<b>&lt;input</b> <b>type=</b><i>"radio"</i> <b>name=</b><i>"name"</i> <b>id=</b><i>"tab1"</i> <b>class=</b><i>"tab_in"</i> <b>checked</b><b>&gt;</b>
&#9;<b>&lt;label</b> <b>for=</b><i>"tab1"</i><b>&gt;</b>tab1<b>&lt;/label&gt;</b>
&#9;<b>&lt;div</b> <b>class=</b><i>"tab"</i><b>&gt;</b>this is tab1<b>&lt;/div&gt;</b>
&#9;<b>&lt;input</b> <b>type=</b><i>"radio"</i> <b>name=</b><i>"name"</i> <b>id=</b><i>"tab2"</i> <b>class=</b><i>"tab_in"</i><b>&gt;</b>
&#9;<b>&lt;label</b> <b>for=</b><i>"tab2"</i><b>&gt;</b>tab2<b>&lt;/label&gt;</b>
&#9;<b>&lt;div</b> <b>class=</b><i>"tab"</i><b>&gt;</b>this is tab2<b>&lt;/div&gt;</b>
&#9;<b>&lt;input</b> <b>type=</b><i>"radio"</i> <b>name=</b><i>"name"</i> <b>id=</b><i>"tab3"</i> <b>class=</b><i>"tab_in"</i><b>&gt;</b>
&#9;<b>&lt;label</b> <b>for=</b><i>"tab3"</i><b>&gt;</b>tab3<b>&lt;/label&gt;</b>
&#9;<b>&lt;div</b> <b>class=</b><i>"tab"</i><b>&gt;</b>this is tab3<b>&lt;/div&gt;</b>
<b>&lt;/div&gt;</b>
</pre></code>

使用例2
<code class="code"><pre>
<b>&lt;a</b> <b>href=</b><i>"#tab1"</i><b>&gt;</b>tab1<b>&lt;/a&gt;</b> <b>&lt;a</b> <b>href=</b><i>"#tab2"</i><b>&gt;</b>tab2<b>&lt;/a&gt;</b> <b>&lt;a</b> <b>href=</b><i>"#tab3"</i><b>&gt;</b>tab3<b>&lt;/a&gt;</b>
<b>&lt;div</b> <b>class=</b><i>"tabs_link"</i><b>&gt;</b>
&#9;<b>&lt;div</b> <b>class=</b><i>"tab tab_default"</i> <b>id=</b><i>"tab1"</i><b>&gt;</b>this is tab1<b>&lt;/div&gt;</b>
&#9;<b>&lt;div</b> <b>class=</b><i>"tab"</i> <b>id=</b><i>"tab2"</i><b>&gt;</b>this is tab2<b>&lt;/div&gt;</b>
&#9;<b>&lt;div</b> <b>class=</b><i>"tab"</i> <b>id=</b><i>"tab3"</i><b>&gt;</b>this is tab3<b>&lt;/div&gt;</b>
<b>&lt;/div&gt;</b>
</pre></code>

使用例3
<code class="code"><pre>
<b>&lt;label</b> <b>for=</b><i>"name"</i><b>&gt;</b>開く<b>&lt;/label&gt;</b>
<b>&lt;input</b> <b>type=</b><i>"checkbox"</i> <b>id=</b><i>"name"</i> <b>class=</b><i>"mmenu_in"</i><b>&gt;</b>
<b>&lt;div</b> <b>class=</b><i>"mmenu"</i><b>&gt;</b>
&#9;<b>&lt;label</b> <b>for=</b><i>"name"</i><b>&gt;</b>閉じる<b>&lt;/label&gt;</b>
&#9;this is menu
<b>&lt;/div&gt;</b>
</pre></code>

