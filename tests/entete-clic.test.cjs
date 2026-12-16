/* Contrats CSS du clic dans l'en-tête, sans rendu navigateur. */
const test=require('node:test');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const css=fs.readFileSync(path.join(__dirname,'..','assets/css/components/site-chrome.css'),'utf8');

test('en-tête : pas de contour au clic, contour conservé au clavier',()=>{
    assert.match(css,/:focus:not\(:focus-visible\)\s*\{\s*outline:\s*none;/);
    assert.match(css,/\.eco-entete a:focus-visible\s*\{\s*outline:/);
    assert.doesNotMatch(css,/:focus-visible\s*\{\s*outline:\s*none/);
});

test('changement de page : fond du site et fondu seulement sans mouvement réduit',()=>{
    assert.match(css,/html\s*\{\s*background-color:\s*var\(--wp--preset--color--fond\)/);
    assert.match(css,/@media \(prefers-reduced-motion: no-preference\)\s*\{\s*@view-transition\s*\{\s*navigation:\s*auto;/);
    assert.match(css,/\.eco-entete a\s*\{\s*-webkit-tap-highlight-color:\s*transparent;/);
});
