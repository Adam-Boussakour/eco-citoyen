/* Mes défis en cours : enregistrement automatique des étapes cochées. */
(function(){document.querySelectorAll('.eco-defi-checklist').forEach(function(form){
    const card=form.closest('.eco-defi-suivi-carte'),bar=card.querySelector('progress'),txt=card.querySelector('.eco-defi-progress-texte'),status=form.querySelector('.eco-defi-save-status'),save=form.querySelector('.eco-defi-save');
    let pending=false,queued=false,completed=false;
    save.hidden=bar.value!==bar.max;
    function update(){const n=form.querySelectorAll('input[type=checkbox]:checked').length;bar.value=n;txt.textContent=n+' / '+bar.max+' étapes validées';}
    async function persist(){
        if(form.dataset.preview){status.textContent=bar.value===bar.max?'Aperçu : défi terminé, +10 points simulés.':'';return;}
        if(completed)return;
        if(pending){queued=true;return;}pending=true;queued=false;status.textContent='Enregistrement…';save.hidden=true;
        const body=new FormData(form);body.append('eco_defi_async','1');
        try{const response=await fetch(form.action,{method:'POST',body:body,credentials:'same-origin'});const json=await response.json();if(!response.ok||!json.success)throw Error('save');if(json.data.termine){completed=true;queued=false;form.querySelectorAll('input[type=checkbox]').forEach(function(input){input.checked=true;input.disabled=true;});update();const badge=card.querySelector('.eco-defi-suivi-meta .eco-defi-badge');if(badge)badge.textContent='Terminé';status.textContent='Bravo ! Défi terminé : +10 points gagnés.';status.classList.add('eco-defi-reussi');}else{status.textContent='Étapes enregistrées.';}}
        catch(e){status.textContent='Impossible d’enregistrer. Réessaie.';save.hidden=false;}
        finally{pending=false;if(queued)persist();}
    }
    form.addEventListener('change',function(e){if(e.target.type==='checkbox'){update();persist();}});
    form.addEventListener('submit',function(e){e.preventDefault();update();persist();});
});})();
