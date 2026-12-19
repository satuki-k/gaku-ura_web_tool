/* 検索機能 */
#!include element.js;
#!include string.js;
#!include keyboard.js;
const lang = ($QS("h1")??$QS("title")).textContent.replace(/[^a-zA-Z0-9-\/_]+$/,"").toLowerCase();
const qid = "__search_command";
const rid = qid+"_result";
function mkinput(){
	const p = document.createElement("p");
	const l = document.createElement("label");
	const i = document.createElement("input");
	const r = document.createElement("ol");
	p.style.textAlign = "right";
	i.type = "search";
	i.id = qid;
	r.id = rid;
	i.style.fontSize = i.style.height = "1em";
	i.placeholder = lang==="html/md"?"構文を検索":"関数・変数を検索";
	r.classList.add("result_select");
	l.append(i);
	p.append(l);
	$QS("h1").after(p);
	p.after(r);
	i.addEventListener("input", search);
}
function search(e){
	e.preventDefault();
	$ID(rid).innerHTML = "";
	const q = $ID(qid).value;
	if(q==="") return search_error(true);
	const hits = {};
	const hits_keys = [];
	$QSA('.pg_function,li b,.code p').forEach((i)=>{
		let c = i.textContent;
		const d = c.indexOf(q);
		if (c!=="" && ~d){
			const m = Math.max(0,d-25);
			const l = i.offsetWidth+"px";
			const r = i.offsetHeight+"px";
			if(c.length>50) c=c.slice(m,Math.min(c.length,m+d+25))+"...";
			if (!(""+d+c in hits)){
				hits[""+d+c] = [c,i];
				hits_keys.push(""+d+c);
			}
		}
	});
	if(hits_keys.length<1) return search_error();
	hits_keys.sort();
	for (let i = 0;i < Math.min(10,hits_keys.length);++i){
		const k = hits_keys[i];
		const o = document.createElement("li");
		o.innerHTML = h(hits[k][0]).replace(q,'<b style="color:#ff0;background:#000;">'+q+'</b>');
		o.onclick = ()=>{
			hits[k][1].scrollIntoView();
			const s = hits[k][1].style.background;
			hits[k][1].style.background = "#ff0";
			setTimeout(()=>{hits[k][1].style.background=s;},3000);
		};
		$ID(rid).append(o);
	}
	search_error(true);
}
function search_error(s=0){
	if(!s) $ID(rid).innerHTML = "";
	$ID(qid).style.background = s?"#fff":"#f50";
}
function focus_input(e){
	if (isCtrlKey(e) && e.key == "f"){
		e.preventDefault();
		$ID(qid).focus();
	}
}
if (lang){
	mkinput();
	window.addEventListener("keydown", focus_input);
}

