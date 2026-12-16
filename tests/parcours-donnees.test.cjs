/* Recette des échanges de données du parcours, sans WordPress ni appel externe. */
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

function deferred(){
    let resolve,reject;
    const promise=new Promise((yes,no)=>{resolve=yes;reject=no;});
    return {promise,resolve,reject};
}
const tick=()=>new Promise(resolve=>setImmediate(resolve));
const reply=(data,status=200)=>({ok:status>=200&&status<300,status,json:async()=>data});
const run=(file,context)=>vm.runInNewContext(fs.readFileSync(path.join(__dirname,'../assets/js',file),'utf8'),context);

function element(props={}){
    const attrs={};
    const listeners={};
    return Object.assign({
        hidden:false,disabled:false,textContent:'',attrs,listeners,
        setAttribute:(name,value)=>{attrs[name]=value;},
        removeAttribute:name=>{delete attrs[name];},
        addEventListener:(name,fn)=>{listeners[name]=fn;},
        focus(){},scrollIntoView(){},before(){},append(){},insertAdjacentElement(){},
        querySelector(){return null;},querySelectorAll(){return [];}
    },props);
}

function coach({reducedMotion=false}={}){
    const requests=[],scrolls=[];
    const error=element({hidden:true});
    const result=element();
    const progress=element();
    const back=element();
    const submit=element({textContent:'Voir mon bilan'});
    const form=element();
    const quiz=element();
    const bilan=element({hidden:true});
    const notices=[];
    const recap=element();
    const percent=element();
    const questions=['trajet','frequence','viande'].map((name,i)=>{
        const radio=element({name,value:['voiture','4-plus','5-plus'][i],checked:true});
        const legend=element();
        return element({radio,dataset:{ecoTheme:i===2?'Alimentation':'Déplacements'},
            querySelector:s=>({
                'input[type="radio"]:checked':radio.checked?radio:null,
                'input':radio,'legend':legend,'button[type="submit"]':submit,
                '.eco-quiz-instruction':element()
            })[s]||null,
            querySelectorAll:()=>[radio,back]
        });
    });
    form.querySelectorAll=s=>({
        '[data-eco-question]':questions,
        'input[type="radio"]':questions.map(q=>q.radio),
        '[data-eco-quiz-back]':[back]
    })[s]||[];
    quiz.querySelector=s=>s==='.eco-quiz-formulaire'?form:element();
    bilan.querySelector=s=>s==='[data-coach-bilan-resultat]'?result:element();
    const root=element({
        scrollIntoView:options=>scrolls.push(options.behavior),
        querySelector:s=>({
            '[data-coach-quiz]':quiz,'[data-coach-bilan]':bilan,'[data-coach-error]':error,
            '#eco-quiz-progression':progress,'[data-eco-quiz-step]':recap,
            '[data-eco-quiz-percent]':percent,'[data-coach-reprendre]':element()
        })[s]||null,
        querySelectorAll:()=>[]
    });
    run('coach.js',{document:{readyState:'complete',querySelector:()=>root,createElement:()=>{const e=element();notices.push(e);return e;}},
        window:{ecoCoachConfig:{ajax:'/ajax',nonce:'test'},matchMedia:()=>({matches:reducedMotion})},URLSearchParams,
        fetch:(url,opts)=>{const d=deferred();requests.push({url,opts,...d});return d.promise;}
    });
    const send=()=>form.listeners.submit({preventDefault(){}});
    async function last(){await send();await send();}
    return {requests,error,result,progress,back,submit,questions,form,quiz,bilan,send,last,notices,scrolls};
}

function challenge(){
    const requests=[],navigations=[];
    const inputs=[0,1,2].map(value=>element({value,type:'checkbox',checked:false}));
    const bar=element({value:0,max:3});
    const txt=element(),status=element({classList:{add(){}}}),save=element(),badge=element({textContent:'En cours'});
    const form=element({action:'https://demo.invalid/mes-defis-en-cours/',dataset:{}});
    const card=element({querySelector:s=>({'progress':bar,'.eco-defi-progress-texte':txt,'.eco-defi-suivi-meta .eco-defi-badge':badge})[s]});
    form.closest=()=>card;
    form.querySelector=s=>({'.eco-defi-save-status':status,'.eco-defi-save':save})[s];
    form.querySelectorAll=()=>inputs;
    class FakeFormData{constructor(){this.entries=inputs.filter(i=>i.checked&&!i.disabled).map(i=>i.value);}append(){}}
    run('defis-suivi.js',{document:{querySelectorAll:()=>[form]},FormData:FakeFormData,URL,
        window:{location:{href:form.action,assign:url=>navigations.push(url)}},
        fetch:(url,opts)=>{const d=deferred();requests.push({url,opts,...d});return d.promise;}
    });
    function set(i,checked){inputs[i].checked=checked;form.listeners.change({target:inputs[i]});}
    function respond(i,count,remaining=1){requests[i].resolve(reply({success:true,data:{termine:count===3,count,total:3,stats:{defis_en_cours:remaining}}}));}
    return {requests,navigations,inputs,bar,status,save,badge,form,set,respond};
}

test('bilan : chargement, verrouillage du retour, puis succès',async()=>{
    const f=coach();await f.last();const pending=f.send();
    assert.equal(f.submit.disabled,true);assert.equal(f.back.disabled,true);
    assert.equal(f.form.attrs['aria-busy'],'true');
    assert.equal(f.questions[2].radio.disabled,true);
    f.back.listeners.click();assert.equal(f.progress.value,3);
    await f.send();assert.equal(f.requests.length,1);
    assert.equal(f.requests[0].opts.body.get('trajet'),'voiture');
    f.requests[0].resolve(reply({success:true,data:{html:'<p>Bilan</p>'}}));
    await pending;assert.equal(f.bilan.hidden,false);assert.equal(f.result.innerHTML,'<p>Bilan</p>');
    assert.equal(f.submit.disabled,false);assert.equal(f.back.disabled,false);
    assert.equal(f.form.attrs['aria-busy'],undefined);
    assert.deepEqual(f.scrolls,['smooth']);
});

test('bilan : préférence de mouvement réduit, défilement sans animation',async()=>{
    const f=coach({reducedMotion:true});await f.last();const pending=f.send();
    f.requests[0].resolve(reply({success:true,data:{html:'<p>Bilan</p>'}}));await pending;
    assert.deepEqual(f.scrolls,['auto']);assert.equal(f.bilan.hidden,false);
});

test('bilan : JSON vide, réponse invalide, session expirée et relance',async()=>{
    const f=coach();await f.last();
    let pending=f.send();f.requests[0].resolve(reply({success:true,data:{html:''}}));await pending;
    assert.equal(f.error.hidden,false);assert.match(f.error.textContent,/Réessaie/);
    assert.equal(f.bilan.hidden,true);assert.equal(f.back.disabled,false);
    pending=f.send();f.requests[1].resolve({ok:false,status:403,json:async()=>{throw SyntaxError();}});await pending;
    assert.match(f.error.textContent,/session a expiré/);
    pending=f.send();f.requests[2].reject(Error('Failed to fetch'));await pending;
    assert.match(f.error.textContent,/Vérifie ta connexion/);
    pending=f.send();f.requests[3].resolve(reply({success:true,data:{html:'<p>Bilan</p>'}}));await pending;
    assert.equal(f.bilan.hidden,false);assert.equal(f.error.hidden,true);
});

test('bilan : aucune réponse ne déclenche de requête',async()=>{
    const f=coach();f.questions[0].radio.checked=false;await f.send();
    assert.equal(f.requests.length,0);assert.equal(f.notices[0].hidden,false);
});

test('défi : chargement, succès, puis zéro étape enregistrée',async()=>{
    const f=challenge();f.set(0,true);
    assert.equal(f.status.textContent,'Enregistrement…');assert.equal(f.form.attrs['aria-busy'],'true');
    assert.equal(f.status.attrs['data-eco-save-state'],undefined);
    f.respond(0,1);await tick();assert.equal(f.status.textContent,'Étapes enregistrées.');
    assert.equal(f.status.attrs['data-eco-save-state'],'saved');
    f.set(0,false);assert.equal(f.status.attrs['data-eco-save-state'],undefined);
    f.respond(1,0);await tick();assert.match(f.status.textContent,/Aucune étape cochée/);
    assert.equal(f.form.attrs['aria-busy'],undefined);
});

test('défi : les corrections rapides sont mises en file sans perdre le dernier choix',async()=>{
    const f=challenge();f.set(0,true);f.set(1,true);f.set(0,false);
    assert.deepEqual(f.requests[0].opts.body.entries,[0]);assert.equal(f.requests.length,1);
    f.respond(0,1);await tick();assert.equal(f.requests.length,2);
    assert.deepEqual(f.requests[1].opts.body.entries,[1]);
    f.respond(1,1);await tick();assert.equal(f.status.textContent,'Étapes enregistrées.');
});

test('défi : la validation finale verrouille les cases et ouvre l’état vide après le dernier défi',async()=>{
    const f=challenge();f.set(0,true);f.set(1,true);f.set(2,true);
    f.respond(0,1);await tick();
    assert.deepEqual(f.requests[1].opts.body.entries,[0,1,2]);
    assert.ok(f.inputs.every(i=>i.disabled));
    f.respond(1,3,0);await tick();
    assert.equal(f.badge.textContent,'Terminé');
    assert.match(f.status.textContent,/10 points/);
    assert.deepEqual(f.navigations,['https://demo.invalid/mes-defis-en-cours/?termine=1']);
});

test('défi : s’il reste un défi actif, ne pas rediriger la page',async()=>{
    const f=challenge();f.set(0,true);f.set(1,true);f.set(2,true);f.respond(0,1);await tick();
    f.respond(1,3,1);await tick();
    assert.equal(f.badge.textContent,'Terminé');assert.deepEqual(f.navigations,[]);
});

test('défi : erreur de session et réponse incorrecte laissent les étapes modifiables et la relance disponible',async()=>{
    const f=challenge();f.set(0,true);
    f.requests[0].resolve(reply({success:false,data:{}},403));await tick();
    assert.match(f.status.textContent,/session a expiré/);assert.equal(f.save.hidden,false);
    f.set(1,true);f.set(2,true);f.respond(1,2);await tick();
    assert.ok(f.inputs.every(i=>i.disabled));
    f.requests[2].resolve(reply({success:true,data:{termine:false,count:3,total:3}}));await tick();
    assert.match(f.status.textContent,/Impossible/);assert.equal(f.save.hidden,false);
    assert.equal(f.status.attrs['data-eco-save-state'],undefined);
    assert.ok(f.inputs.every(i=>!i.disabled));
    f.form.listeners.submit({preventDefault(){}});f.requests[3].reject(Error('offline'));await tick();
    assert.match(f.status.textContent,/Vérifie ta connexion/);assert.equal(f.save.hidden,false);
    assert.ok(f.inputs.every(i=>!i.disabled));
});

test('conseils : extension manquante, erreur explicite plutôt qu’un bouton inerte',()=>{
    const action=element(),error=element({hidden:true});
    const panel=element({querySelector:s=>({
        '[data-coach-relancer]':action,'[data-coach-error]':error
    })[s]||null});
    run('conseils.js',{window:{},document:{readyState:'complete',querySelector:()=>({querySelector:()=>panel})}});
    assert.equal(action.disabled,true);assert.equal(error.hidden,false);assert.match(error.textContent,/momentanément indisponible/);
});

test('conseils : sans bilan, laisser le message vide rendu côté PHP',()=>{
    run('conseils.js',{window:{},document:{readyState:'complete',querySelector:()=>({querySelector:()=>null})}});
});
