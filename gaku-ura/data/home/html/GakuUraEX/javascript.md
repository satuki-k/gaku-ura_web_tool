<!include GakuUraEX/code.css>
<!include GakuUraEX.js>
<!option template default/lib/template.html>
<!option css_standalone 1>
# javascriptライブラリ
<a href="?Page=GakuUraEX::php#GakuUra::include_lib">php版GakuUra::include_lib</a>や\
<a href="?Page=GakuUraEX::perl#GakuUra::include_lib">perl版GakuUra::include_lib</a>でレンダリングされます。
<a href="?Page=GakuUraEX">ガイドへ戻る</a>

* <a href="?Page=GakuUraEX::php#include_lib">読み込み方法</a>
* <a href="#element">element.js</a>
* <a href="#string">string.js</a>
* <a href="#keyboard">keyboard.js</a>
* <a href="#popup">popup.js</a>
* <a href="#reload_csrf">reload_csrf.js</a>

## 軽量化を無効化するには
ソースコード中に、<span class="pg_function">#!<i>option</i> notminify;</span> と書き込みます。

## element.js<!id element>
* <span class="pg_function"><b>object</b> $ID(<s>id_name</s>)</span> id属性の値からDOMを取得します。
* <span class="pg_function"><b>object</b> $QS(<s>css_selector</s>)</span> cssセレクタでDOMを取得します。
* <span class="pg_function"><b>object</b> $QSA(<s>css_selector</s>)</span> cssセレクタで全部のDOMを取得します。
* <span class="pg_function"><b>object</b> $HTML(<s>tag</s>)</span> tagのhtml要素を作成します。
* <span class="pg_function"><b>HTMLElement</b>.updateText(<s>html_text</s>)</span> HTMLElement.innerHTMLを、textContentで比較して新しければ更新します。

使用例
```
<q>/\* 一行目にinclude命令は書かない。シェバンと混同するため。 \*/</q>
<i>#!include</i> <s>element.js</s>;
<b>const</b> h1 = $QS(<s>'h1'</s>).innerHTML;
console.log(<s>'h1の内容:'</s>+h1);
$QS(<s>"h1"</s>).updateText(h1+<s>"(更新)"</s>);<q>//h1の中身が書き換わる</q>
setTimeout(()=>{$QS(<s>"h1"</s>).updateText(h1+<s>"(更新)"</s>);},<i>3000</i>);<q>//二回目以降は同じ内容なので書き換わらない</q>
```

## string.js<!id string>
* <span class="pg_function"><b>string</b> h(<s>string</s>)</span> &lt;&gt;&quot;&#39;を&amp;lt;&amp;gt;&amp;quot;&amp;#39;に変換する。
* <span class="pg_function"><b>string</b> subrpos(<s>開始文字列</s>, <s>終了文字列</s>, <s>対象文字列</s>)</span> 対象文字列の中から、開始文字列と終了文字列で囲まれた中身を取り出す。
* <span class="pg_function"><b>string</b> remove_comment_rows(<s>対象文字列</s>,<s>開始文字列</s>,<s>終了文字列</s>)</span> 対象文字列から、開始文字列と終了文字列で囲まれた部分を削除した文字列を返す。
* <span class="pg_function"><b>bool</b> not_empty(<s>string</s>)</span> 文字列が可視であるか判定する。空に見える全角・半角スペースと改行だけで構成された文字列はfalseとなる。

使用例
```
<q>/\* 一行目にinclude命令は書かない。シェバンと混同するため。 \*/</q>
<i>#!include</i> <s>element.js</s>;
<i>#!include</i> <s>string.js</s>;
console.log(<s>'このページのhtmlタグの中身: '</s>+h($QS(<s>'html'</s>).innerHTML));
<b>while</b> (!not_empty(prompt(<s>'何か入力してね'</s>)));<q>// ちゃんと入力するまで終わらない。</q>
```

## keyboard.js<!id keyboard>
* <span class="pg_function"><b>bool</b> isCtrlKey(event)</span> ctrlキーまたはMacOSでそれに相当するキーを押しているか判定。
* <span class="pg_function"><b>bool</b> isEnterKey(event)</span> エンターキー(改行キー)を押したか判定。

使用例
```
<q>/\* 一行目にinclude命令は書かない。シェバンと混同するため。 \*/</q>
<i>#!include</i> <s>keyboard.js</s>;
window.addEventListener(<s>'keydown'</s>, (e)=>{
	<b>if</b>(isCtrlKey(e)) alert(<s>'ctrlキーを押しました。'</s>);
	<b>if</b>(isEnterKey(e)) alert(<s>'エンターキーを押しました。'</s>);
});
```

## popup.js<!id popup>
window.alert、window.confirmのメッセージやボタンをカスタムしたい場合に使用します。
ポップアップウィンドウにはid="POPUP"、okボタンにはid="POPUP_OK"、noボタンにはid="POPUP_NO"が付加されます。

* <span class="pg_function"><b>object</b> POPUP(追加style=<s>""</s>)</span> POPUPクラスのコンストラクターです。
* <span class="pg_function">alert(message, okボタンのテキスト=<s>""</s>)</span> メッセージウィンドウを表示します。okボタンを押すと閉じられます。
* <span class="pg_function"><b>bool</b> confirm(message, yes=<s>""</s>, no=<s>""</s>)</span> yes/no選択式のウィンドウを表示します。いずれかのボタンを押すと閉じて、押されたほうのボタンがyesかnoをtrue falseで返します。

使用例
```
<q>/\* 一行目にinclude命令は書かない。シェバンと混同するため。 \*/</q>
<i>#!include</i> <s>popup.js</s>;
<b>const</b> popup = <b>new</b> POPUP();
<b>async</b> <b>function</b> question(q){
	<b>return</b> <b>await</b> popup.confirm(q);
}
<b>if</b> (<b>await</b> question()){
	<b>await</b> popup.alert(<s>'okボタンを押しました。'</s>);
} <b>else</b> {
	<b>await</b> popup.alert(<s>'noボタンを押しました。'</s>);
}
```

## reload_csrf.js<!id reload_csrf>
* <span class="pg_function"><b>bool</b> reload_csrf(<s>inputタグのname属性値</s>)</span> csrfトークンを再取得・設定することを想定した関数です。csrfトークンを設定しているinputタグのname属性値を引数に与えます。成功か失敗をtrue falseで返します。

使用例
```
<q>/\* 一行目にinclude命令は書かない。シェバンと混同するため。 \*/</q>
<i>#!include</i> <s>element.js</s>;
<i>#!include</i> <s>reload_csrf.js</s>;
$ID(<s>"form"</s>).addEventListener(<s>"submit"</s>, ()=>{
	<b>await</b> reload_csrf(<s>"csrf_token"</s>);
});
```
