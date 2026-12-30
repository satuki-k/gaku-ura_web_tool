/* エレメント取得ツール */
const $ID = (e)=>{return document.getElementById(e);};
const $QS = (e)=>{return document.querySelector(e);};
const $QSA = (e)=>{return document.querySelectorAll(e);};
const $HTML = (t)=>{return document.createElement(t);};
HTMLElement.prototype.updateText = function(t){
	const s = $HTML("div");
	s.innerHTML = t;
	if(this.textContent!==s.textContent) this.innerHTML=t;
	s.remove();
};
HTMLElement.prototype.$QS = function(e){return this.querySelector(e);};
HTMLElement.prototype.$QSA = function(e){return this.querySelectorAll(e);};
HTMLElement.prototype.$ATTR = function(k,v=undefined){return v===undefined?this.getAttribute(k):this.setAttribute(k,v);};
