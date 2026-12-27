/* 管理機能 データベース */
#!include element.js;
#!include string.js;
#!include reload_csrf.js;
#!include popup.js;
#!include keyboard.js;
const popup = new POPUP();
const dbtype = $ID("dbtype").value;
function sc(){$QS('[type="submit"]').click();}
function mkt(e){
	e.preventDefault();
	const mem_s = document.body.style.overflowY;
	document.body.style.overflowY = "hidden";
	const h = $HTML("div");
	const b = $HTML("p");
	const c = $HTML("button");
	const d = $HTML("button");
	const m = $HTML("button");
	const f = $HTML("div");
	const tn = $HTML("input");
	const tl = $HTML("lable");
	const isid = $HTML("input");
	const isidl = $HTML("lable");
	const tb = $HTML("table");
	const tr = $HTML("tr");
	const thead = $HTML("thead");
	const tbody = $HTML("tbody");
	const error_msg = $HTML("p");
	const col_list = ["text","select","checkbox","text(1)"];
	h.classList.add("full_screen");
	b.style = "display:flex;margin-top:1em;";
	f.style = "padding:1em;";
	error_msg.style = "color:#ae3803;";
	tn.type = "text";
	tn.name = "new_name";
	isid.type = "checkbox";
	isid.name = "isadd_id";
	isid.value = isid.checked = true;
	[c,d,m].forEach((i)=>{i.classList.add("blue_btn")});
	m.style.background = "#0f0";
	m.style.marginLeft = "1em";
	c.textContent = "☓キャンセル";
	d.textContent = "↵作　成";
	m.textContent = "+列を追加";
	b.append(c);
	b.append(d);
	tl.innerHTML = "name:";
	tl.append(tn);
	isidl.innerHTML = " PRIMARY KEYを作成:";
	isidl.append(isid);
	h.innerHTML = "<h2>SQL文を作成</h2>";
	h.append(error_msg);
	["col","type","not null","default value"].forEach((i)=>{
		const th = $HTML("th");
		th.style.border = "solid 1px";
		th.textContent = i;
		tr.append(th);
	});
	thead.append(tr);
	tb.append(thead);
	tb.append(tbody);
	const mkcol = ()=>{
		const tr = $HTML("tr");
		col_list.forEach((j)=>{
			const i = remove_comment_rows(j, "(", ")");
			const td = $HTML("td");
			td.style.border = "solid 1px";
			if (i === "select"){
				const p  = $HTML(i);
				p.name = j;
				["TEXT","INTEGER","REAL","BOOL","INT","BLOB","DATE","NUMERIC"].forEach((j)=>{
					const o = $HTML("option");
					o.value = o.textContent = j;
					p.append(o);
				});
				td.append(p);
			} else {
				const p = $HTML("input");
				p.name = j;
				p.type = i;
				td.append(p);
				if(i==="text") p.addEventListener("keydown", (e)=>{
					if(isEnterKey(e)) mkcol();
					if ((e.keyCode===8||e.keyCode===46)&&p.value===""&&tbody.children.length>1){
						e.preventDefault();
						tr.remove();
						tbody.querySelector('input').focus();
					}
				});
			}
			tr.append(td);
			tr.querySelector('input').focus();
		});
		tbody.append(tr);
	};
	m.addEventListener("click", mkcol);
	f.append(tl);
	f.append(isidl);
	f.append(m);
	f.append(tb);
	h.append(f);
	h.append(b);
	document.body.append(h);
	const msg = (s)=>{
		error_msg.innerHTML = s;
	};
	const back = ()=>{
		h.remove();
		document.body.style.overflowY = mem_s;
	};
	c.addEventListener("click", back);
	d.addEventListener("click", ()=>{
		if (tn.value === ""){
			msg("tableの名前が入力されていません。");
			return tn.focus();
		}
		const tname = tn.value;
		const c = tbody.children;
		const cols = [];
		for (let i = 0;i < c.length;++i){
			let disable = 0;
			const col = [];
			col_list.forEach((k)=>{
				const j = remove_comment_rows(k, "(", ")");
				const v = c[i].querySelector((j==="select"?j:"input")+'[name="'+k+'"]');
				//最初の項目は必須
				if (disable || !v || (k===col_list[0]&&v.value==="")){
					return disable = 1;
				} else {
					const d = j==="checkbox"?v.checked:v.value;
					col.push(d);
				}
			});
			if(!disable) cols.push(col);
		}
		let sql = "CREATE TABLE IF NOT EXISTS "+tn.value+" (";
		if (isid.checked){
			if (dbtype === "sqlite"){
				sql += "id INTEGER PRIMARY KEY AUTOINCREMENT,";
			} else {
				sql += "id INT PRIMARY KEY AUTO_INCREMENT,";
			}
		}
		const d = [];
		cols.forEach((i)=>{
			let c = i[0]+" "+i[1];
			if(i[2]) c+=" NOT NULL";
			if(i[3]!=="") c+=" DEFAULT "+i[3];
			d.push(c);
		});
		sql += d.join(", ")+");";
		const i = $ID("query");
		i.value = sql;
		back();
		i.focus();
	});
	mkcol();
	tn.focus();
}
const p = $HTML("p");
const mt = $HTML("button");
const mf = $HTML("select");
const tn = $ID("table").value;
const fn = #!include users/js/table_cmd.json;;//json埋め込み
const rs = $HTML("pre");
$ID("form").after(rs);
mf.name = "sql_fn";
for (const [k,v] of Object.entries(fn)){
	const o = $HTML("option");
	o.value = o.textContent = k;
	mf.append(o);
}
mt.textContent = "+table作成";
mt.style = "background:#0e0;color:#fff;";
p.append(mf);
p.append(mt);
$ID("form").before(p);
mt.addEventListener("click", mkt);
mf.addEventListener("change", ()=>{
	const v = mf.value;
	mf.selectedIndex = 0;
	const i = $ID("query");
	const s = subrpos("(",")", v);
	if(tn&&($ID("export").checked=(s==="export"))) return sc();
	if(s==="import") return $ID("file").click();
	if (tn){
		i.value = fn[v].replace("{TABLE}", " "+tn+" ");
		i.focus();
	}
});
$ID("ctable").addEventListener("change", sc);

$ID("file").addEventListener("change", async ()=>{
	const c = await popup.confirm($ID("fstrtl").textContent+"?", "YES", "NO");
	const l = $HTML("label");
	const i = $HTML("input");
	$ID("fstrt").checked = c;
	l.textContent = $ID("import").textContent;
	i.type = "text";
	i.placeholder = $ID("import_name").placeholder;
	l.append(i);
	i.addEventListener("input", ()=>{
		$ID("import_name").value = i.value;
	});
	await popup.alert(l, "OK");
	sc();
});
$ID("form").addEventListener("submit", async (e)=>{
	e.preventDefault();
	if (await reload_csrf("csrf_token")){
		if (not_empty($ID("query").value)){
			const f = new FormData($ID("form"));
			const x = new XMLHttpRequest();
			x.addEventListener("load", (e)=>{
				const r = x.responseText;
				r&&!r.startsWith("<")?rs.innerHTML=$ID("query").value+"\n"+r+"\n"+rs.innerHTML:location.reload();
				$ID("query").value = "";
			});
			x.open("POST", location.href);
			x.send(f);
		} else {
			$ID("form").submit();
		}
		$ID("export").checked = false;
	}
});
window.addEventListener("keydown", (e)=>{
	if (isCtrlKey(e) && e.key==="s"){
		e.preventDefault();
		sc();
	}
});

