<?php
/**
 * Title: Éco-citoyen — Mon bilan
 * Slug: eco-citoyen/bilan
 * Categories: featured
 * Description: Page Mon bilan : encadré du résultat (score, réponses, points forts et à explorer), « Comment est calculé ton bilan ? » et contact.
 * Keywords: eco, bilan, score, résultat
 */
?>
<!-- wp:group {"align":"full","className":"eco-accueil eco-bilan","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull eco-accueil eco-bilan">
<!-- wp:group {"className":"eco-accueil-introduction eco-motif","backgroundColor":"fond","layout":{"type":"default"}} -->
<div class="wp-block-group eco-accueil-introduction eco-motif has-fond-background-color has-background">
<!-- wp:shortcode -->
[eco_motif]
<!-- /wp:shortcode -->

<!-- wp:group {"className":"eco-contenu-large","layout":{"type":"default"}} -->
<div class="wp-block-group eco-contenu-large">
<!-- wp:group {"tagName":"section","className":"eco-surface eco-bilan-encadre","backgroundColor":"surface","layout":{"type":"default"}} -->
<section class="wp-block-group eco-surface eco-bilan-encadre has-surface-background-color has-background">
<!-- wp:group {"className":"eco-inscription-entete eco-bilan-entete","layout":{"type":"default"}} -->
<div class="wp-block-group eco-inscription-entete eco-bilan-entete">
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Mon bilan</h1>
<!-- /wp:heading -->

<!-- wp:html -->
<a class="eco-quiz-retour eco-inscription-retour" href="<?php echo esc_url( home_url( '/impact/' ) ); ?>" aria-label="Retour au questionnaire"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/retour.svg' ); ?>" alt="" width="24" height="24"/></a>
<!-- /wp:html -->

<!-- wp:paragraph -->
<p>Un aperçu de tes habitudes pour choisir ta prochaine action.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:shortcode -->
[eco_bilan]
<!-- /wp:shortcode -->

<!-- wp:group {"className":"eco-bilan-suite","layout":{"type":"default"}} -->
<div class="wp-block-group eco-bilan-suite">
<!-- wp:group {"className":"eco-bilan-suite-texte","layout":{"type":"default"}} -->
<div class="wp-block-group eco-bilan-suite-texte">
<!-- wp:heading {"className":"eco-bilan-sous-titre"} -->
<h2 class="wp-block-heading eco-bilan-sous-titre">À toi de choisir la suite</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Découvre les conseils liés à tes réponses, puis choisis un défi.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"eco-bilan-boutons"} -->
<div class="wp-block-buttons eco-bilan-boutons">
<!-- wp:button {"className":"eco-bouton-contour"} -->
<div class="wp-block-button eco-bouton-contour"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/impact/' ) ); ?>">Refaire le quiz</a></div>
<!-- /wp:button -->

<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/conseils/' ) ); ?>">Voir mes conseils</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"wide","className":"eco-how-it-works","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide eco-how-it-works">
<!-- wp:heading {"className":"eco-steps-title"} -->
<h2 class="wp-block-heading eco-steps-title">Comment est calculé ton bilan ?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"eco-steps-intro"} -->
<p class="eco-steps-intro">Transparent, simple et sans jugement.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"eco-steps","layout":{"type":"grid"}} -->
<div class="wp-block-group eco-steps">
<!-- wp:group {"className":"eco-card eco-card--step","layout":{"type":"constrained"}} -->
<div class="wp-block-group eco-card eco-card--step">
<!-- wp:paragraph {"className":"eco-step-number"} -->
<p class="eco-step-number">1</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="eco-step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg></div>
<!-- /wp:html -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Tes réponses</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>On part de tes habitudes :<br>déplacements et alimentation.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-card eco-card--step","layout":{"type":"constrained"}} -->
<div class="wp-block-group eco-card eco-card--step">
<!-- wp:paragraph {"className":"eco-step-number"} -->
<p class="eco-step-number">2</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="eco-step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg></div>
<!-- /wp:html -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Des sources fiables</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tes réponses sont comparées<br>à des données publiques.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-card eco-card--step","layout":{"type":"constrained"}} -->
<div class="wp-block-group eco-card eco-card--step">
<!-- wp:paragraph {"className":"eco-step-number"} -->
<p class="eco-step-number">3</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="eco-step-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/><path d="M12 5 9.04 7.96a2.17 2.17 0 0 0 0 3.08c.82.82 2.13.85 3 .07l2.07-1.9a2.82 2.82 0 0 1 3.79 0l2.96 2.66"/><path d="m18 15-2-2"/><path d="m15 18-2-2"/></svg></div>
<!-- /wp:html -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Un score sur 100</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Une estimation de tes habitudes,<br>pas une note sur toi.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-zone-contact","backgroundColor":"surface","layout":{"type":"default"}} -->
<div class="wp-block-group eco-zone-contact has-surface-background-color has-background">
<!-- wp:group {"className":"eco-contenu-large","layout":{"type":"default"}} -->
<div class="wp-block-group eco-contenu-large">
<!-- wp:pattern {"slug":"eco-citoyen/contact"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
