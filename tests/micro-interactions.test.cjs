/* Contrôles de la branche et des contrats CSS, sans mesure de rendu navigateur. */
const test=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const vm=require('node:vm');
const read=file=>fs.readFileSync(path.join(__dirname,'..',file),'utf8');

function fixture({reduced=false,desktop=true}={}){
    const events={},frames=[],writes=[],toggles=[];
    let top=900,frameId=0;
    function mq(matches){
        let change;
        return {matches,addEventListener:(name,fn)=>{change=fn;},set(value){this.matches=value;change();}};
    }
    const motion=mq(reduced),wide=mq(desktop);
    class Node{
        constructor(tag){
            this.tag=tag;this.children=[];this.attrs={};
            this.style=new Proxy({}, {set:(obj,key,value)=>{obj[key]=value;if(key==='strokeDashoffset')writes.push(value);return true;}});
            this.classList={toggle:(name,on)=>{toggles.push({node:this,on});}};
        }
        setAttribute(name,value){this.attrs[name]=value;}
        append(...nodes){this.children.push(...nodes);}
        replaceChildren(){this.children=[];}
        getTotalLength(){return 600;}
        getPointAtLength(l){return {x:l,y:l/2};}
    }
    function box(left,y,width,height){
        return {getBoundingClientRect:()=>({left,top:top+y,width,height,bottom:top+y+height})};
    }
    const cards=Array.from({length:6},(_,i)=>box(80+(i%3)*260,330+Math.floor(i/3)*280,220,220));
    const image=box(400,60,350,240);
    const section={...box(0,0,1000,1000),querySelectorAll:()=>cards,querySelector:()=>image,prepend(node){this.svg=node;}};
    const window={innerHeight:800,matchMedia:q=>q.includes('prefers-reduced-motion')?motion:wide,addEventListener:(name,fn)=>{events[name]=fn;}};
    class ResizeObserver{constructor(fn){this.fn=fn;}observe(){}}
    vm.runInNewContext(read('assets/js/branche.js'),{window,document:{querySelector:()=>section,createElementNS:(ns,tag)=>new Node(tag)},ResizeObserver,requestAnimationFrame:fn=>{frames.push(fn);return frameId++;}});
    return {motion,wide,section,frames,writes,toggles,scroll(){events.scroll();},flush(){while(frames.length)frames.shift()();},setTop(t){top=t;}};
}

test('branche : dessiner au scroll, regrouper les événements et éviter les écritures identiques',()=>{
    const f=fixture();assert.deepEqual(f.writes,[600]);
    f.scroll();f.scroll();assert.equal(f.frames.length,1);f.flush();
    assert.deepEqual(f.writes,[600]);assert.equal(f.toggles.length,0);
    f.setTop(200);f.scroll();f.flush();
    assert.equal(f.writes.at(-1),336);const leafCount=f.toggles.length;assert.ok(leafCount>0);
    f.scroll();f.flush();assert.equal(f.writes.length,2);assert.equal(f.toggles.length,leafCount);
    f.setTop(-900);f.scroll();f.flush();assert.equal(f.writes.at(-1),0);
    f.setTop(-1200);f.scroll();f.flush();assert.equal(f.writes.length,3);
});

test('branche : préférence réduite initiale, SVG statique et aucun travail au scroll',()=>{
    const f=fixture({reduced:true});assert.deepEqual(f.writes,[0]);assert.ok(f.toggles.length>0);
    f.setTop(200);f.scroll();assert.equal(f.frames.length,0);assert.deepEqual(f.writes,[0]);
});

test('branche : changement de préférence en direct, sans recharger',()=>{
    const f=fixture();f.setTop(200);f.scroll();f.flush();
    f.motion.set(true);assert.equal(f.writes.at(-1),0);f.scroll();assert.equal(f.frames.length,0);
    f.motion.set(false);assert.equal(f.writes.at(-1),336);
});

test('branche : mobile sans travail de tracé, puis tablette avec reconstruction',()=>{
    const f=fixture({desktop:false});assert.equal(f.section.svg.style.display,'none');assert.equal(f.writes.length,0);
    f.scroll();assert.equal(f.frames.length,0);
    f.wide.set(true);assert.equal(f.section.svg.style.display,'');assert.deepEqual(f.writes,[600]);
    f.wide.set(false);f.scroll();assert.equal(f.frames.length,0);
});

test('CSS : les transitions nouvelles sont déclarées seulement en mode sans préférence et utilisent les tokens',()=>{
    const common=read('assets/css/components/commun.css');
    const card=read('assets/css/components/card.css');
    const coach=read('assets/css/components/coach.css');
    const defis=read('assets/css/components/defis-en-cours.css');
    const theme=JSON.parse(read('theme.json'));
    assert.equal(theme.settings.custom.transition,'200ms ease');
    assert.match(common,/@keyframes eco-apparition\s*\{/);
    assert.match(common,/transform:\s*translateY\(var\(--wp--preset--spacing--xs\)\)/);
    assert.match(coach,/@media \(prefers-reduced-motion: no-preference\)\s*\{\s*#eco-coach-parcours \.eco-coach-conseils-grille\s*\{\s*animation:\s*eco-apparition var\(--wp--custom--transition\)/);
    assert.match(defis,/@media \(prefers-reduced-motion: no-preference\)\s*\{\s*\.eco-defi-save-status\[data-eco-save-state="saved"\][^\{]+\{\s*animation:\s*eco-apparition var\(--wp--custom--transition\)/);
    assert.match(card,/transition:\s*transform var\(--wp--custom--transition\);/);
    assert.doesNotMatch(card,/transition:[^;]*box-shadow/);
    assert.match(coach,/@media \(prefers-reduced-motion: reduce\)[\s\S]*?animation-duration:\s*1ms !important/);
});
