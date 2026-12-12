<?php
/**
 * Title: Éco-citoyen — Connexion
 * Slug: eco-citoyen/connexion
 * Categories: featured
 * Description: Page Connexion : encadré « Me connecter » (ce que l’on retrouve et formulaire), puis les sections de l’accueil et le contact.
 * Keywords: eco, connexion, compte, formulaire
 */
?>
<!-- wp:group {"align":"full","className":"eco-accueil eco-inscription eco-connexion","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull eco-accueil eco-inscription eco-connexion">
<!-- wp:group {"className":"eco-accueil-introduction eco-motif","backgroundColor":"fond","layout":{"type":"default"}} -->
<div class="wp-block-group eco-accueil-introduction eco-motif has-fond-background-color has-background">
<!-- wp:shortcode -->
[eco_motif]
<!-- /wp:shortcode -->

<!-- wp:group {"className":"eco-contenu-large","layout":{"type":"default"}} -->
<div class="wp-block-group eco-contenu-large">
<!-- wp:group {"tagName":"section","className":"eco-surface eco-inscription-encadre","backgroundColor":"surface","layout":{"type":"default"}} -->
<section class="wp-block-group eco-surface eco-inscription-encadre has-surface-background-color has-background">
<!-- wp:group {"className":"eco-inscription-entete","layout":{"type":"default"}} -->
<div class="wp-block-group eco-inscription-entete">
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Me connecter</h1>
<!-- /wp:heading -->

<!-- wp:html -->
<a class="eco-quiz-retour eco-inscription-retour" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Retour à l’accueil"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/retour.svg' ); ?>" alt="" width="24" height="24"/></a>
<!-- /wp:html -->

<!-- wp:paragraph -->
<p>Content de te revoir ! Reprends là où tu t’étais arrêté·e.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-inscription-colonnes","layout":{"type":"default"}} -->
<div class="wp-block-group eco-inscription-colonnes">
<!-- wp:group {"className":"eco-inscription-avantages","layout":{"type":"default"}} -->
<div class="wp-block-group eco-inscription-avantages">
<!-- wp:image {"className":"eco-inscription-photo","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full eco-inscription-photo"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/compte/connexion-maison.webp' ); ?>" alt="Une jeune femme souriante se connecte sur son ordinateur portable, chez elle, entourée de plantes."/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"eco-avantages-titre"} -->
<p class="eco-avantages-titre"><strong>En te connectant, tu retrouves…</strong></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"eco-avantage eco-avantage--bilan","layout":{"type":"default"}} -->
<div class="wp-block-group eco-avantage eco-avantage--bilan">
<!-- wp:paragraph {"className":"eco-avantage-titre"} -->
<p class="eco-avantage-titre">Ton bilan</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"eco-form-mention"} -->
<p class="eco-form-mention">Ton dernier score t’attend.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-avantage eco-avantage--defis","layout":{"type":"default"}} -->
<div class="wp-block-group eco-avantage eco-avantage--defis">
<!-- wp:paragraph {"className":"eco-avantage-titre"} -->
<p class="eco-avantage-titre">Tes défis en cours</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"eco-form-mention"} -->
<p class="eco-form-mention">Reprends ta prochaine étape.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-avantage eco-avantage--progres","layout":{"type":"default"}} -->
<div class="wp-block-group eco-avantage eco-avantage--progres">
<!-- wp:paragraph {"className":"eco-avantage-titre"} -->
<p class="eco-avantage-titre">Tes progrès</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"eco-form-mention"} -->
<p class="eco-form-mention">Revois tout le chemin parcouru.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-inscription-formulaire","layout":{"type":"default"}} -->
<div class="wp-block-group eco-inscription-formulaire">
<!-- wp:shortcode -->
[eco_connexion]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"eco-citoyen/comment-ca-marche"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"eco-citoyen/accueil-sections"} /-->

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
