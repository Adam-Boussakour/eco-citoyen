<?php
/**
 * Title: Éco-citoyen — Questionnaire Mon impact
 * Slug: eco-citoyen/questionnaire
 * Categories: featured
 * Description: Questionnaire en trois étapes (déplacements et alimentation) avec panneau d’aide.
 */
?>
<!-- wp:html -->
<section class="eco-surface has-surface-background-color has-background eco-quiz" aria-labelledby="eco-quiz-titre">
  <header class="eco-quiz-entete">
    <h1 id="eco-quiz-titre">Découvrir mon impact</h1>
    <a class="eco-quiz-retour" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Retour à l’accueil"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/retour.svg' ); ?>" alt=""/></a>
    <p>Réponds à 3 questions : notre coach t’aide à comprendre tes habitudes et te propose des conseils personnalisés pour réduire progressivement ton impact écologique. <a href="<?php echo esc_url( home_url( '/comment-fonctionne-notre-coach/' ) ); ?>">Comment fonctionne notre coach ?</a></p>
    <p>Si tu demandes tes conseils personnalisés, tes trois réponses seront transmises à Claude (Anthropic), sans ton nom ni ton adresse e-mail.</p>
  </header>

  <div class="eco-quiz-avancement">
    <div><label for="eco-quiz-progression" data-eco-quiz-step>Question 1 sur 3 · Déplacements</label><span data-eco-quiz-percent aria-hidden="true">33 %</span></div>
    <progress id="eco-quiz-progression" value="1" max="3"></progress>
  </div>

  <div class="eco-quiz-corps">
    <form class="eco-quiz-formulaire" method="post" data-eco-bilan-url="<?php echo esc_url( home_url( '/bilan/' ) ); ?>">
      <fieldset data-eco-question="1" data-eco-theme="Déplacements" aria-describedby="eco-quiz-instruction-1">
        <legend tabindex="-1">Pour tes trajets courts, tu utilises le plus souvent…</legend>
        <label class="eco-quiz-choix">
          <input type="radio" name="trajet" value="voiture" required/>
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/voiture.svg' ); ?>" alt=""/>
          <span>La voiture</span>
        </label>
        <label class="eco-quiz-choix">
          <input type="radio" name="trajet" value="transport"/>
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/transport.svg' ); ?>" alt=""/>
          <span>Les transports en commun</span>
        </label>
        <label class="eco-quiz-choix">
          <input type="radio" name="trajet" value="marche-velo"/>
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/velo.svg' ); ?>" alt=""/>
          <span>Le vélo ou la marche</span>
        </label>
        <p id="eco-quiz-instruction-1" class="eco-quiz-instruction">Une seule réponse possible.</p>
        <div class="eco-quiz-actions"><button class="wp-element-button" type="submit">Valider ma réponse</button></div>
      </fieldset>

      <fieldset data-eco-question="2" data-eco-theme="Déplacements" aria-describedby="eco-quiz-instruction-2" hidden disabled>
        <legend tabindex="-1">Combien de jours par semaine utilises-tu la voiture ?</legend>
        <label class="eco-quiz-choix">
          <input type="radio" name="frequence" value="0-1" required/>
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/calendrier.svg' ); ?>" alt=""/>
          <span>0 à 1 jour</span>
        </label>
        <label class="eco-quiz-choix">
          <input type="radio" name="frequence" value="2-3"/>
          
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/calendrier.svg' ); ?>" alt=""/>
          <span>2 à 3 jours</span>
        </label>
        <label class="eco-quiz-choix">
          <input type="radio" name="frequence" value="4-plus"/>
          
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/calendrier.svg' ); ?>" alt=""/>
          <span>4 jours ou plus</span>
        </label>
        <p id="eco-quiz-instruction-2" class="eco-quiz-instruction">Une seule réponse possible.</p>
        <div class="eco-quiz-actions">
          <button type="button" class="wp-element-button eco-quiz-precedent" data-eco-quiz-back>Question précédente</button>
          <button type="submit" class="wp-element-button">Valider ma réponse</button>
        </div>
      </fieldset>

      <fieldset data-eco-question="3" data-eco-theme="Alimentation" aria-describedby="eco-quiz-instruction-3" hidden disabled>
        <legend tabindex="-1">Combien de repas avec de la viande manges-tu par semaine ?</legend>
        <label class="eco-quiz-choix">
          <input type="radio" name="viande" value="0-1" required/>
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/assiette.svg' ); ?>" alt=""/>
          <span>0 à 1 repas</span>
        </label>
        <label class="eco-quiz-choix">
          <input type="radio" name="viande" value="2-4"/>
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/assiette.svg' ); ?>" alt=""/>
          <span>2 à 4 repas</span>
        </label>
        <label class="eco-quiz-choix">
          <input type="radio" name="viande" value="5-plus"/>
          <img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/assiette.svg' ); ?>" alt=""/>
          <span>5 repas ou plus</span>
        </label>
        <p id="eco-quiz-instruction-3" class="eco-quiz-instruction">Une seule réponse possible.</p>
        <div class="eco-quiz-actions">
          <button type="button" class="wp-element-button eco-quiz-precedent" data-eco-quiz-back>Question précédente</button>
          <button type="submit" class="wp-element-button">Voir mon bilan</button>
        </div>
      </fieldset>

    </form>

    <aside class="eco-quiz-aide" aria-label="Aide au questionnaire">
      <div class="eco-quiz-picto"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/conseil.svg' ); ?>" alt=""/></div>
      <p class="eco-quiz-aide-titre"><strong>Petit conseil</strong></p>
      <p><strong>Pense à une semaine habituelle</strong></p>
      <p data-eco-conseil="1">Cours, travail, courses ou sorties : réponds selon tes habitudes.</p>
      <p data-eco-conseil="2" hidden>Compte les jours où tu utilises la voiture au cours d’une semaine habituelle.</p>
      <p data-eco-conseil="3" hidden>Compte les déjeuners et les dîners avec de la viande, à la maison comme à l’extérieur.</p>
      <p class="eco-quiz-rappel">Aucune mauvaise réponse. Avance à ton rythme, sans jugement.</p>
      <div class="eco-quiz-explication">
        <p class="eco-quiz-aide-titre"><strong>Comment répondre ?</strong></p>
        <p>Choisis la réponse la plus proche de tes habitudes. Une seule réponse est possible. Tu peux changer ton choix avant de valider.</p>
      </div>
      <details class="eco-quiz-explication-mobile">
        <summary>Comment répondre ?</summary>
        <p>Choisis la réponse la plus proche de tes habitudes. Une seule réponse est possible. Tu peux changer ton choix avant de valider.</p>
      </details>
    </aside>
  </div>
</section>
<!-- /wp:html -->
