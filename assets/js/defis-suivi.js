/* Mes défis en cours : enregistrement automatique des étapes cochées. */
(function(){
    document.querySelectorAll('.eco-defi-checklist').forEach(function(form){
        const card=form.closest('.eco-defi-suivi-carte'),bar=card.querySelector('progress'),txt=card.querySelector('.eco-defi-progress-texte'),status=form.querySelector('.eco-defi-save-status'),save=form.querySelector('.eco-defi-save');
        const inputs=Array.from(form.querySelectorAll('input[type=checkbox]'));
        let pending=false,queued=false,completed=false;
        save.hidden=true;
        function update(){
            const n=inputs.filter(input=>input.checked).length;
            bar.value=n;
            txt.textContent=n+' / '+bar.max+' étapes validées';
        }
        async function persist(){
            if(form.dataset.preview){status.textContent=bar.value===bar.max?'Aperçu : défi terminé, +10 points simulés.':'';return;}
            if(completed)return;
            if(pending){queued=true;return;}
            pending=true;queued=false;status.textContent='Enregistrement…';save.hidden=true;
            status.removeAttribute('data-eco-save-state');
            const body=new FormData(form);body.append('eco_defi_async','1');
            // La dernière étape valide définitivement le défi : figer le choix envoyé,
            // mais laisser les corrections intermédiaires se mettre en file d'attente.
            const final=bar.value===bar.max;
            const controls=inputs.map(input=>[input,input.disabled]);
            if(final)controls.forEach(([input])=>{input.disabled=true;});
            save.disabled=true;
            form.setAttribute('aria-busy','true');
            try{
                const response=await fetch(form.action,{method:'POST',body:body,credentials:'same-origin'});
                const json=await response.json().catch(()=>null);
                const data=json?.data;
                if(!response.ok||json?.success!==true||typeof data?.termine!=='boolean'||!Number.isInteger(data.count)||data.count<0||data.count>bar.max||data.total!==bar.max||data.termine!==(data.count===bar.max)){
                    status.textContent=response.status===403?'Ta session a expiré. Recharge la page.':'Impossible d’enregistrer. Réessaie.';
                    save.hidden=false;
                    return;
                }
                if(data.termine){
                    completed=true;queued=false;
                    inputs.forEach(input=>{input.checked=true;input.disabled=true;});
                    update();
                    const badge=card.querySelector('.eco-defi-suivi-meta .eco-defi-badge');
                    if(badge)badge.textContent='Terminé';
                    status.textContent='Bravo ! Défi terminé : +10 points gagnés.';
                    status.setAttribute('data-eco-save-state','saved');
                    status.classList.add('eco-defi-reussi');
                    // Le serveur fournit le vrai nombre de défis actifs, y compris ceux
                    // d'un autre onglet. Le dernier terminé doit afficher l'état vide PHP.
                    if(data.stats?.defis_en_cours===0){
                        const url=new URL(form.action,window.location.href);
                        url.searchParams.set('termine','1');
                        window.location.assign(url.href);
                    }
                }else if(!queued){
                    status.textContent=data.count===0?'Aucune étape cochée. Progression enregistrée.':'Étapes enregistrées.';
                    status.setAttribute('data-eco-save-state','saved');
                }
            }catch(e){
                status.textContent='Impossible d’enregistrer. Vérifie ta connexion et réessaie.';
                save.hidden=false;
            }finally{
                pending=false;
                form.removeAttribute('aria-busy');
                if(!completed){
                    save.disabled=false;
                    if(final)controls.forEach(([input,disabled])=>{input.disabled=disabled;});
                    if(queued)persist();
                }
            }
        }
        form.addEventListener('change',function(e){if(e.target.type==='checkbox'){update();persist();}});
        form.addEventListener('submit',function(e){e.preventDefault();if(!completed){update();persist();}});
    });
})();
