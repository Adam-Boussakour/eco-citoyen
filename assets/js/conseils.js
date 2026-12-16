/* Conseils : mise en forme des propositions de l'extension Eco IA et demande automatique après le bilan. */
(function(){
  const cfg = window.ecoConseilsConfig || {};
  const assets = cfg.assets || '';
  const defis = cfg.defis || '';
  const conseilsInputs = cfg.inputs || {};
  const autoGenerate = !!cfg.autoGenerate;
  function initConseils(){
    const root = document.querySelector('#eco-coach-parcours');
    const panel = root?.querySelector('[data-coach-ia]');
    if(!panel) return; // Sans bilan, le PHP affiche déjà l'état vide et son bouton.
    const result = panel?.querySelector('.ecologis__resultat');
    const form=panel.querySelector('.ecologis__formulaire');
    const action=panel.querySelector('[data-coach-relancer]');
    const error=panel.querySelector('[data-coach-error]');
    if(!result || !form || !form.querySelector('button[type="submit"]')){
      // L'extension doit être présente pour générer des conseils ou utiliser son plan B.
      // Ne pas laisser un bouton inerte et ne pas inventer un résultat de secours.
      if(action)action.disabled=true;
      if(error){error.hidden=false;error.textContent='Le coach est momentanément indisponible. Tu peux revenir à ton bilan et réessayer plus tard.';}
      return;
    }
    const elt = (tag, cls, text) => {const e=document.createElement(tag); if(cls)e.className=cls; if(text)e.textContent=text; return e;};
    const heading = panel.querySelector('h1');
    const header = elt('div','eco-coach-conseils-entete');
    const headingText = elt('div');
    const subtitle = elt('p','','Voici des conseils choisis pour toi, à partir de ton bilan.');
    const badge = elt('span','eco-coach-score-puce');
    badge.hidden=true;
    const back = panel.querySelector('[data-coach-retour-bilan]');
    heading.before(header); headingText.append(heading,subtitle); header.append(headingText,badge,back);
    back.className='eco-quiz-retour eco-coach-retour-icone'; back.setAttribute('aria-label','Retour à mon bilan'); back.replaceChildren();
    const backImg=elt('img'); backImg.src=assets+'retour.svg'; backImg.alt=''; back.append(backImg);
    const score=panel.dataset.score, level=panel.dataset.level;
    badge.hidden=!score; if(score)badge.textContent='Ton bilan : '+score+'/100'+(level?' · '+level:'');
    function iconFor(title){
      const label=title.toLowerCase();
      if(/vélo|velo|marche|pied|trajet court/.test(label))return 'velo.svg';
      if(/tram|bus|transport|métro|metro/.test(label))return 'transport.svg';
      if(/voiture|covoit|automobile/.test(label))return 'voiture.svg';
      if(/repas|viande|végét|veget|légumineuse|alimentation|cuisine/.test(label))return 'assiette.svg';
      return 'conseil.svg';
    }
    function decorate(){
      const cards=result.querySelector('.ecologis__cartes');
      if(!cards||cards.dataset.coachDesign)return;
      const articles=Array.from(cards.querySelectorAll(':scope > .ecologis__carte'));
      if(!articles.length)return;
      cards.dataset.coachDesign='1';
      const grid=elt('div','eco-coach-conseils-grille');
      cards.before(grid); cards.hidden=true;
      const primary=articles[0]; primary.classList.add('eco-coach-conseil-principal');
      const others=elt('section','eco-coach-autres-pistes');
      const otherTitle=elt('h3','','Autres pistes');others.append(otherTitle);
      articles.forEach((card,i)=>{
        const title=card.querySelector('h4');
        if(title){const titleRow=elt('div','eco-coach-conseil-titre');const icon=elt('span','eco-coach-conseil-picto');const img=elt('img');img.src=assets+iconFor(title.textContent);img.alt='';icon.append(img);title.before(titleRow);titleRow.append(icon,title);}
        const summary=Array.from(card.children).find(e=>e.tagName==='P'&&!e.classList.contains('ecologis__pour-vous')&&!e.classList.contains('ecologis__precaution'));
        if(summary)summary.classList.add('eco-coach-resume');
        const why=card.querySelector('.ecologis__pour-vous');
        if(why){const strong=why.querySelector('strong');if(strong)strong.textContent='Pourquoi ?';}
        if(i===0){
          card.prepend(elt('span','eco-coach-recommande','✓ Recommandé pour toi'));
          const link=elt('a','wp-element-button eco-coach-defis-lien','Voir les défis'); link.href=defis;card.append(link);grid.append(card);
        }else{
          if(why){const info=elt('details','eco-coach-pourquoi');info.append(elt('summary','','Pourquoi ce conseil ?'));why.before(info);info.append(why);const strong=why.querySelector('strong');if(strong)strong.remove();}
          others.append(card);
        }
      });
      if(articles.length>1)grid.append(others);
      const oldHeading=Array.from(result.children).find(e=>e.tagName==='H3');if(oldHeading)oldHeading.hidden=true;
      const transparency=elt('div','eco-coach-transparence');
      Array.from(result.children).filter(e=>e.tagName==='P').forEach(e=>transparency.append(e));
      result.append(transparency);
    }
    const demo=panel.querySelector('.ecologis__bascule');
    const version=panel.querySelector('.ecologis__version');
    const mention=panel.querySelector('.ecologis__mention');
    if(mention){mention.classList.add('eco-coach-transparence');result.after(mention);}
    if(demo){ // Sélecteur visible par tous : permet de passer en mode sans IA en cas de panne.
      
      const details=elt('details','eco-coach-demo');details.append(elt('summary','','Mode du coach : avec ou sans IA')); if(version)details.append(version);details.append(demo);result.parentElement.append(details);
    }else if(version){version.hidden=true;}
    new MutationObserver(decorate).observe(result,{childList:true,subtree:true});decorate();
    function requestAdvice(){
      if(!form || !action)return;
      const button=form.querySelector('button[type="submit"]');
      if(!button || button.disabled)return;
      if(window.ecoConnexion?.perdue()){window.ecoConnexion.afficher(error,requestAdvice);return;}
      if(Object.keys(conseilsInputs).length!==3){error.hidden=false;error.textContent='Impossible de retrouver les trois réponses. Reviens à ton bilan.';return;}
      for(const [name,value] of Object.entries(conseilsInputs)){
        const radio=Array.from(form.querySelectorAll('input[type="radio"]')).find(r=>r.name===name && r.value===value);
        if(!radio){error.hidden=false;error.textContent='Impossible de retrouver les réponses. Reviens à ton bilan.';return;}
        radio.checked=true;radio.dispatchEvent(new Event('change',{bubbles:true}));
      }
      error.hidden=true;
      form.requestSubmit(button);
      action.textContent='Actualiser mes conseils';
    }
    if(action)action.addEventListener('click',requestAdvice);
    // Connexion coupée pendant la demande : l'extension affiche son erreur générale ; on la remplace par le message clair.
    const messages=panel.querySelector('.ecologis__messages');
    if(messages)new MutationObserver(()=>{
      if(window.ecoConnexion?.perdue() && messages.querySelector('.ecologis__message--erreur')){messages.replaceChildren();window.ecoConnexion.afficher(error,requestAdvice);}
    }).observe(messages,{childList:true,subtree:true});
    if(autoGenerate){
      // Le clic sur le bouton du bilan constitue la demande explicite.
      const start=()=>{ const url=new URL(location.href); url.searchParams.delete('generer'); history.replaceState(null,'',url.href); requestAdvice(); };
      if(document.readyState==='complete')setTimeout(start,0);else window.addEventListener('load',start,{once:true});
    }
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',initConseils);else initConseils();
})();
