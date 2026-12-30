/* 文字列ツール */
//エスケープ
function h(s){
	return s
	.replace(/&/g,"&amp;")
	.replace(/</g,"&lt;")
	.replace(/>/g,"&gt;")
	.replace(/"/g,"&quot;")
	.replace(/'/g,"&#39;");
}
//切り抜き
function subrpos(l,r,t){
	const s = t.indexOf(l);
	const e = t.indexOf(r, s+l.length);
	return (~s&&~e)?t.slice(s+l.length,e):"";
}
//切除
function remove_comment_rows(t,s,g){
	let p = "";
	while((p=subrpos(s,g,t))!=="") t=t.replace(s+p+g,"");
	return t;
}
function not_empty(s=""){
	if(s===null||s===undefined) return false;
	return s.replace(" ","").replace(/　|\s|\r|\n|\r\n/g,"")!=="";
}

