/* Coach : questionnaire en 3 étapes et calcul du bilan (configuration fournie par functions.php). */
(function () {
    const config = window.ecoCoachConfig || {};
    function init() {
        const root = document.querySelector('#eco-coach-parcours');
        if (!root) return;
        const quiz = root.querySelector('[data-coach-quiz]');
        const bilan = root.querySelector('[data-coach-bilan]');
        const form = quiz.querySelector('.eco-quiz-formulaire');
        const questions = Array.from(form.querySelectorAll('[data-eco-question]'));
        const error = root.querySelector('[data-coach-error]');
        if (questions.length !== 3) { return; }
        let index = 0, answers = {...config.saved}, busy = false;
        form.querySelectorAll('input[type="radio"]').forEach(r=>{if(answers[r.name]===r.value)r.checked=true;});
        // Une erreur de sélection reste dans la question active, sous son texte d'aide.
        const validationErrors = questions.map((question, i) => {
            const notice = document.createElement('p');
            notice.className = 'eco-quiz-instruction eco-quiz-validation';
            notice.id = 'eco-coach-validation-'+i;
            notice.setAttribute('role','alert');
            notice.hidden = true;
            const instruction = question.querySelector('.eco-quiz-instruction');
            const actions = question.querySelector('.eco-quiz-actions');
            if (instruction) instruction.insertAdjacentElement('afterend',notice);
            else if (actions) actions.before(notice);
            else question.append(notice);
            return notice;
        });
        const clearError = () => {
            error.hidden = true; error.textContent = '';
            validationErrors.forEach(notice => {notice.hidden = true; notice.textContent = '';});
        };
        form.addEventListener('change', e => {
            if (e.target.matches('input[type="radio"]')) clearError();
        });
        function fail(message) { error.textContent = message; error.hidden = false; error.scrollIntoView({block:'nearest'}); }
        function show(panel) {
            [quiz,bilan].forEach(el => {el.hidden = el !== panel;});
            const phase = panel === quiz ? 'quiz' : 'bilan';
            root.querySelectorAll('[data-coach-complement]').forEach(el => {el.hidden = el.dataset.coachComplement !== phase;});
            clearError();
            const heading = panel.querySelector('h1');
            if (heading) {heading.setAttribute('tabindex','-1');heading.focus({preventScroll:true});}
            const reduceMotion=window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
            root.scrollIntoView({block:'start',behavior:reduceMotion?'auto':'smooth'});
        }
        function step(n, focus) {
            index = n;
            questions.forEach((q,i) => {q.hidden = i !== n; q.disabled = i !== n;});
            root.querySelectorAll('[data-eco-conseil]').forEach((el,i) => {el.hidden = i !== n;});
            const progress = root.querySelector('#eco-quiz-progression');
            progress.value = n+1;
            root.querySelector('[data-eco-quiz-step]').textContent = 'Question '+(n+1)+' sur '+questions.length+' · '+questions[n].dataset.ecoTheme;
            root.querySelector('[data-eco-quiz-percent]').textContent = Math.round((n+1)/questions.length*100)+' %';
            clearError();
            if (focus) questions[n].querySelector('legend').focus();
        }
        form.noValidate = true;
        form.addEventListener('submit',async e => {
            e.preventDefault();
            if (busy) return;
            const choice = questions[index].querySelector('input[type="radio"]:checked');
            if (!choice) {
                const notice = validationErrors[index];
                notice.hidden = false;
                notice.textContent = 'Choisis une réponse avant de continuer.';
                questions[index].querySelector('input').focus({preventScroll:true});
                return;
            }
            answers[choice.name] = choice.value;
            if (index < questions.length-1) {step(index+1,true);return;}
            const button = questions[index].querySelector('button[type="submit"]');
            busy=true;button.disabled=true;const original=button.textContent;button.textContent='Calcul en cours…';
            // Figer la réponse envoyée : revenir ou modifier le choix pendant le POST
            // pourrait afficher un bilan qui ne correspond plus aux réponses visibles.
            const controls = Array.from(questions[index].querySelectorAll('input, [data-eco-quiz-back]'), control => [control, control.disabled]);
            controls.forEach(([control]) => {control.disabled=true;});
            form.setAttribute('aria-busy','true');
            clearError();
            try {
                const data = new URLSearchParams({action:'eco_coach_bilan',nonce:config.nonce,...answers});
                const resp = await fetch(config.ajax,{method:'POST',credentials:'same-origin',body:data});
                const result = await resp.json().catch(() => null);
                if (!resp.ok || result?.success !== true || typeof result.data?.html !== 'string' || !result.data.html.trim()) {
                    fail(resp.status === 403 ? 'Ta session a expiré. Recharge la page.' :
                        (typeof result?.data?.message === 'string' ? result.data.message : 'Le bilan n’a pas pu être calculé. Réessaie.'));
                    return;
                }
                bilan.querySelector('[data-coach-bilan-resultat]').innerHTML=result.data.html;
                show(bilan);
            } catch (err) {
                if (window.ecoConnexion?.perdue()) {window.ecoConnexion.afficher(error,()=>form.requestSubmit(button));}
                else {fail('Impossible de calculer ton bilan. Vérifie ta connexion et réessaie.');}
            }
            finally {
                busy=false;button.disabled=false;button.textContent=original;
                controls.forEach(([control,disabled]) => {control.disabled=disabled;});
                form.removeAttribute('aria-busy');
            }
        });
        form.querySelectorAll('[data-eco-quiz-back]').forEach(b=>b.addEventListener('click',()=>{if(!busy)step(Math.max(0,index-1),true);}));
        root.querySelector('[data-coach-reprendre]').addEventListener('click',()=>{show(quiz);step(0,true);});
        // Hors ligne, ouvrir les conseils afficherait la page d'erreur du navigateur : message du site et bouton Réessayer.
        const voirConseils = root.querySelector('[data-coach-voir-conseils]');
        if (voirConseils) voirConseils.addEventListener('click', event => {
            if (!window.ecoConnexion?.perdue()) return;
            event.preventDefault();
            window.ecoConnexion.afficher(error, () => { location.href = voirConseils.href; });
        });
        step(0,false);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded',init); else init();
})();
