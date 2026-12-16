/* Connexion perdue : message clair et bouton « Réessayer », sans WordPress ni réseau. */
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

function charger(enLigne){
    const navigator={onLine:enLigne};
    const document={createElement:tag=>({tag,type:'',className:'',textContent:'',enfants:[],listeners:{},
        addEventListener(n,f){this.listeners[n]=f;},append(...e){this.enfants.push(...e);},blur(){}})};
    const window={};
    vm.runInNewContext(fs.readFileSync(path.join(__dirname,'../assets/js/connexion.js'),'utf8'),{window,navigator,document});
    return {api:window.ecoConnexion,navigator};
}
function zone(){
    return {hidden:true,enfants:[],replaceChildren(...e){this.enfants=e;},scrollIntoView(){}};
}

test('hors ligne : message clair et bouton Réessayer', () => {
    const {api}=charger(false);
    const z=zone();
    assert.equal(api.perdue(),true);
    api.afficher(z,()=>{});
    assert.equal(z.hidden,false);
    assert.equal(z.enfants[0].textContent,'Connexion perdue. Vérifie ton réseau, puis réessaie.');
    const rangee=z.enfants[1];
    assert.match(rangee.className,/\beco-coach-actions\b/,'même rangée que les autres boutons du parcours');
    assert.equal(rangee.enfants[0].textContent,'Réessayer');
    assert.match(rangee.enfants[0].className,/\bwp-element-button\b/);
});

test('Réessayer relance seulement quand le réseau est revenu', () => {
    const {api,navigator}=charger(false);
    const z=zone(); let relances=0;
    api.afficher(z,()=>{relances++;});
    const bouton=z.enfants[1].enfants[0];
    bouton.listeners.click();
    assert.equal(relances,0,'toujours hors ligne : pas de nouvelle demande');
    assert.equal(z.hidden,false);
    navigator.onLine=true;
    bouton.listeners.click();
    assert.equal(relances,1);
    assert.equal(z.hidden,true);
});

test('en ligne : pas de connexion perdue', () => {
    assert.equal(charger(true).api.perdue(),false);
});
