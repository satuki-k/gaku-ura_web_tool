/* 管理機能 */
#!include element.js;
#!include popup.js;
#!include string.js;
#!include keyboard.js;
#!include reload_csrf.js;
const popup = new POPUP();
let move_file = 0;
const maxfc = parseInt($ID("max_file_uploads").value??20);
const b = document.body.style.background;
const g = document.createElement("pre");//クリックメニュー
g.classList.add("cmenu");
document.body.append(g);
const f = $ID('file_list');
const r = f.children;
function prs(m){
	const f = $ID("fparea");
	f.innerHTML = m?m:"";
	m?f.classList.add("note"):f.classList.remove("note");
}
function sp(e){e.stopPropagation();}
function pd(e){e.preventDefault();}
function sc(){$QS('[type="submit"]').click();}
async function _s(e){
	pd(e);
	if(await reload_csrf("csrf_token")) $ID("form").submit();
}
async function _r(c){
	if (c === 302){
		if(await popup.confirm("ログアウトしました。リロードしてください。")) location.reload();
	} else if (c === 403){
		popup.alert("編集権限がありません。");
	} else if (c === 404){
		if(await popup.confirm("ファイルまたはディレクトリが存在しません。")) location.reload();
	} else {
		return true;
	}
	return false;
}
async function edit_s(u,k,v){
	try{
		const l = u+"&async";
		const r = await fetch(l);
		if (r.ok){
			const t = await r.json();
			const j = {"csrf_token":t["CSRF_TOKEN"],"name":t["NAME"],"submit":t["SUBMIT_TYPE"],"new_name":"","new_path":"","perm":"no"};
			j[k] = v;
			const p = await new URLSearchParams(j);
			const s = await fetch(l,{
				referrer:l,
				method:"POST",
				headers:{"content-type":"application/x-www-form-urlencoded"},
				body:p.toString()
			});
			return _r(s.status);
		}
		return _r(r.status);
	}catch{
		await popup.alert("失敗しました。");
	}
	return false;
}
async function dg(e){
	if(e.type!=="dragleave") pd(e);
	document.body.style.background = e.type==="dragover"?"#eef":b;
	if(!e.type==="drop") return;
	if(move_file)return popup.alert("別の操作を実行中です。");
	const l = e.dataTransfer.files;
	if(l.length) prs("uploading files...");
	let n = 0;
	for (let c=0,i=0;i < l.length;++i,++c){
		move_file = 1;
		const f = l[i];
		if(f.type===""&&(f.size===0||f.size===4096)){
			await popup.alert("フォルダを検出しました。手動入力してください。");
			if (!n || (await popup.confirm("複数のフォルダはアップロード出来ません。すでに添付したフォルダを破棄しますか。"))){
				$ID("folder").click();
				n++;
			} else {
				const j = $ID("name");
				$ID("new").value = "folder";
				if(j.value!=="") j.value+="\\";
				j.value += f.name;
			}
			continue;
		}
		if (c === maxfc){
			if(await popup.confirm("ファイル数が多いです。ここまでか、これ以降のどちらを投稿しますか?<br>(ここから:"+f.name+")","ここまで","これ以降")) break;
			$ID("files").innerHTML = "";
			c = 0;
		}
		const p = document.createElement("input");
		const d = new DataTransfer();
		p.type = "file";
		p.name = "file"+i;
		p.style.display = "none";
		d.items.add(f);
		p.files = d.files;
		$ID("files").appendChild(p);
	}
	if(n) await popup.alert("確認");
	if((await reload_csrf("csrf_token"))&&l.length>0) sc();
}
function mclose(e){
	g.style.display="none";
	$QSA('.select_row').forEach((i)=>{
		i.classList.remove("select_row");
		i.removeAttribute("id");
	});
}
function fmc(e){
	if(g.style.display==="none") sp(e);
	if(!isCtrlKey(e)) mclose(e);
	this.classList.toggle("select_row");
}
function fmo(e){
	sp(e);
	if(!(~(this.getAttribute("class")??"").indexOf("select_row"))) mclose(e);
	this.classList.add("select_row");
	mopen(e);
}
function fmd(e){
	pd(e);
	this.querySelector(".file_name").click();
}
function fm(){
	mclose(0);
	let i = r.length;
	while (i--){
		r[i].style.userSelect = "none";
		[["click",fmc],["contextmenu",fmo],["dblclick",fmd]].forEach((j)=>{
			r[i].removeEventListener(j[0],j[1]);
			r[i].addEventListener(j[0],j[1]);
		});
	}
}
function mv(e){
	pd(e);
	const r = f.querySelector(".select_row");
	const a = r.querySelector(".file_name");
	const fname = a.textContent;
	const ed = r.querySelector(".edit_link");
	const n = document.createElement("input");
	const l = document.createElement("tr");
	const d = document.createElement("td");
	mclose(e);
	n.type = "text";
	n.style.width = "100%";
	n.value = n.placeholder = fname;
	d.colSpan = 4;
	d.append(n);
	l.append(d);
	r.style.display = "none";
	r.after(l);
	n.setSelectionRange(0, n.value.lastIndexOf("."));
	n.focus();
	const rn = async (e)=>{
		n.onblur = null;
		n.onkeydown = null;
		if (e.key!=="Escape" && fname!==n.value && /^[^"'&?\/\\|\[\]\*=]+$/.test(n.value)){
			if (await edit_s(ed.href,"new_name",n.value)){
				const i = new RegExp(fname+"$");
				const j = a.href.replace(i, n.value);
				ed.href = ed.href.replace(a.href, j);
				a.href = j;
				a.setAttribute("url", a.getAttribute("url").replace(i, n.value));
				a.textContent = n.value;
			}
		}
		l.remove();
		r.style.display = "table-row";
	};
	n.onblur = rn;
	n.onkeydown = async (e)=>{
		if(isEnterKey(e)||e.key==="Escape") await rn(e);
	};
}
async function rm(e, s){
	pd(e);
	g.style.display = "none";
	move_file = 1;
	const n = [];
	s.forEach((i)=>{
		const a = i.querySelector(".file_name");
		n.push(a.innerHTML);
	});
	if (!(await popup.confirm('<div style="overflow-y:scroll;max-height:50vh;">'+n.join("　")+"</div> を削除しますか？ 実行すると<b>停止できません。</b>"))){
		return(move_file=0);
	}
	prs("removing files...");
	for (let i = 0;i < s.length;++i){
		if (await edit_s(s[i].querySelector(".edit_link").href,"remove","yes")){
			s[i].remove();
			fm();
		}
	}
	move_file = 0;
	await reload_csrf("csrf_token");
	prs(0);
}
async function extract(e, s){
	pd(e);
	move_file = 1;
	const n = [];
	s.forEach((i)=>{
		const a = i.querySelector('.file_name');
		n.push(a.innerHTML);
	});
	prs("extracting files...");
	for (let i = 0;i < s.length;++i){
		await edit_s(s[i].querySelector(".edit_link").href, "extract", "yes");
		fm();
	}
	move_file = 0;
	await reload_csrf("csrf_token");
	prs(0);
	location.reload();
}
function mopen(e){
	pd(e);
	if(move_file) return popup.alert("別の操作を実行中です。");
	if(g.style.display!=="none") mclose(e);
	const s = f.querySelectorAll(".select_row");
	const cd = (new URL(location)).searchParams.get("Dir")??"";
	const qd = "?Dir="+cd;
	const m = {
		"h":cd.slice(cd.lastIndexOf("/")+1),"o":null,"extract":null,"e":null,"sql":null,"v":0,"a":null,
		"download":["この階層をﾀﾞｳﾝﾛｰﾄﾞ",qd+"&download"],
		"download_zip":["この階層をﾀﾞｳﾝﾛｰﾄﾞ(zip)",qd+"&type=zip&download"],
		"rm":0,"mv":0};
	if (s && s.length > 1){
		m.rm = 1;
		m.extract = 1;
		s.forEach((i)=>{
			const a = i.querySelector(".file_name");
			if(a.getAttribute("class")==="dir"||!{EXTRACT_TYPE}.test(a.textContent)) m.extract=0;
		});
	} else if (s && s.length){
		const a = s[0].querySelector(".file_name");
		const a2 = s[0].querySelector(".edit_link");
		const _d = a.classList.contains("dir");
		const u = a.getAttribute("url");
		m.h = a.textContent;
		if (_d){
			m.o = ["📂開く",a.href];
			m.e = ["✍編集する",a2.href];
		} else {
			m.o = ["✍開く(編集)",a2.href];
			if (a.textContent.endsWith(".db")){
				let u = a.href.replace(/(Menu=[^&]*)/, "Menu=edit_db");
				if(!(~u.indexOf("Menu="))) u+="&Menu=edit_db";
				m.sql = ["📗SQLで編集",u];
			}
			m.v = ["👁ブラウザで見る",a.href+"&download",1];
		}
		if(u.length) m.a=["🔗WEBページとして開く",u,1];
		m.download = ["📥ダウンロード",a.href+"&download"];
		if(_d) m.download_zip=["📥ダウンロード(zip)",a.href+"&type=zip&download"];
		m.rm = 1;
		if(!_d&&{EXTRACT_TYPE}.test(a.textContent)) m.extract=1;
		m.mv = 1;
	}
	g.innerHTML = "<p>"+(m.h??"")+"</p>";
	for (const k of Object.keys(m)){
		if(!m[k]||typeof(m[k])===typeof("")) continue;
		const o = document.createElement("a");
		o.href = "#";
		if (k === "extract"){
			o.innerHTML = "📂すべて展開";
			o.addEventListener("click", (e)=>{extract(e,s)});
		} else if (k === "rm"){
			o.innerHTML = "🗑削除 (D)";
			o.accessKey = "d";
			o.addEventListener("click", (e)=>{rm(e,s)});
		} else if (k === "mv"){
			o.innerHTML = "✍名前を変更 (R)";
			o.accessKey = "r";
			o.addEventListener("click", mv);
		} else {
			o.innerHTML = m[k][0];
			o.href = m[k][1];
			if(k.startsWith("download")) o.download=1;
			if(m[k][2]) o.target="_blank";
		}
		g.append(o);
		o.addEventListener("click", mclose);
	}
	g.style.display = "block";
	g.style.left = Math.min(e.pageX-scrollX,innerWidth-g.offsetWidth)+"px";
	g.style.top = Math.min(e.pageY-scrollY,innerHeight-g.offsetHeight)+"px";
}
function _k(e){
	if (g.style.display !== "none"){
		if(e.key==="Escape") return mclose(e);
		const a = $QS('[accesskey="'+e.key+'"]');
		if (a){
			pd(e);
			a.click();
		}
	} else if (isCtrlKey(e)){
		if (e.key === "a"){
			pd(e);
			for(let i=0;i<r.length;++i) r[i].classList.add("select_row");
		}
	}
}
$ID("form").addEventListener("submit", _s);
["dragover","dragleave","drop"].forEach((i)=>{document.body.addEventListener(i,dg);});
["file","folder","group"].forEach((i)=>{$ID(i).addEventListener("change",sc);});
[g,$ID("POPUP")].forEach((i)=>{i.addEventListener("click",sp);});
[["click",mclose],["keydown",_k],["contextmenu",mopen]].forEach((i)=>{
	window.addEventListener(i[0],i[1]);
});
fm();
