/* Contrats CSS du zoom au survol, sans rendu navigateur. */
const test=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const read=f=>fs.readFileSync(path.join(__dirname,'..',f),'utf8');

test('zoom : valeurs dans le theme.json',()=>{
    const zoom=JSON.parse(read('theme.json')).settings.custom.zoom;
    assert.deepEqual(zoom,{carte:'1.03',bouton:'1.05'});
});

test('zoom : cartes et boutons, souris uniquement et rien en mouvement réduit',()=>{
    const card=read('assets/css/components/card.css'),chrome=read('assets/css/components/site-chrome.css');
    assert.match(card,/@media \(hover: hover\) and \(prefers-reduced-motion: no-preference\)\s*\{[^}]*eco-card--info:hover\s*\{\s*transform: scale\(var\(--wp--custom--zoom--carte/);
    assert.match(chrome,/@media \(hover: hover\) and \(prefers-reduced-motion: no-preference\)\s*\{[^}]*navigation-item__content:hover\s*\{\s*transform: scale\(var\(--wp--custom--zoom--bouton/);
    assert.match(chrome,/\.wp-element-button:hover:not\(:disabled\)/);
    assert.doesNotMatch(card+chrome,/transition:[^;]*box-shadow/);
});
