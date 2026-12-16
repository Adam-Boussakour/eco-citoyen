/* Connexion perdue : message clair et bouton « Réessayer », sans WordPress ni réseau. */
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

function charger(enLigne){
    const navigator={onLine:enLigne};
    const document={createElement:()=>{
        const b={type:'',className:'',textContent:'',listeners:{},addEventListener(n,f){this.listeners[n]=f;},blur(){}};
        return b;
    },createTextNode:t=>({texte:t})};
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
    assert.equal(z.enfants[0].texte,'Connexion perdue. Vérifie ton réseau, puis réessaie. ');
    assert.equal(z.enfants[1].textContent,'Réessayer');
});

test('Réessayer relance seulement quand le réseau est revenu', () => {
    const {api,navigator}=charger(false);
    const z=zone(); let relances=0;
    api.afficher(z,()=>{relances++;});
    const bouton=z.enfants[1];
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
