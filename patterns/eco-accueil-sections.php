<?php
/**
 * Title: Éco-citoyen — Accueil : présentation et engagements
 * Slug: eco-citoyen/accueil-sections
 * Categories: featured
 * Description: Présentation, chiffres clés de Bruxelles et trois engagements.
 */
?>
<!-- wp:group {"className":"eco-accueil-a-propos","backgroundColor":"surface","layout":{"type":"default"}} -->
<div class="wp-block-group eco-accueil-a-propos has-surface-background-color has-background">
<!-- wp:group {"className":"eco-contenu-large","layout":{"type":"default"}} -->
<div class="wp-block-group eco-contenu-large">
<!-- wp:group {"tagName":"section","className":"eco-accueil-presentation","layout":{"type":"default"}} -->
<section class="wp-block-group eco-accueil-presentation">
<!-- wp:image {"className":"eco-accueil-potager","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full eco-accueil-potager"><img src="<?php echo esc_url( ( wp_get_attachment_url( 35 ) ?: get_stylesheet_directory_uri() . '/assets/img/accueil/potager.webp' ) ); ?>" alt="Des jeunes cultivent un potager collectif entouré d’immeubles."/><figcaption class="wp-element-caption">Illustration générée par IA (ChatGPT), décembre 2026</figcaption></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"eco-accueil-mission","layout":{"type":"default"}} -->
<div class="wp-block-group eco-accueil-mission">
<!-- wp:paragraph {"className":"eco-surtitre"} -->
<p class="eco-surtitre">QUI SOMMES-NOUS ?</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Ensemble, changeons nos habitudes.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Éco-citoyen accompagne les jeunes de 16 à 30 ans qui souhaitent réduire leur impact écologique. Notre objectif ? Rendre l’écologie plus simple, accessible et concrète. Découvre des conseils adaptés à ton quotidien et relève des défis à ton rythme, sans pression ni jugement.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"eco-accueil-chiffres","layout":{"type":"default"}} -->
<section class="wp-block-group eco-accueil-chiffres">
<!-- wp:heading -->
<h2 class="wp-block-heading">Pourquoi agir à Bruxelles ?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"eco-accueil-intro"} -->
<p class="eco-accueil-intro">Se déplacer, manger, se chauffer, faire ses achats… Nos habitudes quotidiennes ont un impact sur l’environnement. Découvre comment des gestes simples peuvent faire la différence.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"eco-accueil-grille","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group eco-accueil-grille">
<!-- wp:group {"className":"eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre","backgroundColor":"surface","layout":{"type":"default"}} -->
<div class="wp-block-group eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre has-surface-background-color has-background">
<!-- wp:image {"width":"32px","height":"32px","linkDestination":"none","className":"eco-accueil-icone"} -->
<figure class="wp-block-image is-resized eco-accueil-icone"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/accueil/mobilite.svg' ); ?>" alt="" style="width:32px;height:32px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Mobilité</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"eco-accueil-valeur"} -->
<p class="eco-accueil-valeur">1,7 kg de CO₂e</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Un trajet de seulement 10 km avec une voiture à essence moyenne représente environ 1,7 kg d’émissions en équivalent CO₂, fabrication comprise. Pour tes petits déplacements, privilégie le vélo, la marche ou les transports en commun.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"eco-accueil-source"} -->
<p class="eco-accueil-source">Source : <a href="https://impactco2.fr/outils/transport/voiture-compact-essence">ADEME – Impact CO₂</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre","backgroundColor":"surface","layout":{"type":"default"}} -->
<div class="wp-block-group eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre has-surface-background-color has-background">
<!-- wp:image {"width":"32px","height":"32px","linkDestination":"none","className":"eco-accueil-icone"} -->
<figure class="wp-block-image is-resized eco-accueil-icone"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/accueil/energie.svg' ); ?>" alt="" style="width:32px;height:32px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Énergie et éclairage</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"eco-accueil-valeur"} -->
<p class="eco-accueil-valeur">−7 %</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Baisser ton chauffage de 1 °C peut réduire sa consommation d’environ 7 %. Une ampoule LED peut aussi consommer jusqu’à dix fois moins d’électricité qu’une ancienne ampoule à incandescence.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"eco-accueil-source"} -->
<p class="eco-accueil-source">Sources : <a href="https://document.environnement.brussels/opac_css/elecfile/DOP_CahierNRJ-ProfPart1_FR.pdf#page=25">Bruxelles Environnement (PDF)</a> · <a href="https://agirpourlatransition.ademe.fr/particuliers/amenager-maison/meubler-equiper/bien-choisir-eclairage">ADEME</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre","backgroundColor":"surface","layout":{"type":"default"}} -->
<div class="wp-block-group eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre has-surface-background-color has-background">
<!-- wp:image {"width":"32px","height":"32px","linkDestination":"none","className":"eco-accueil-icone"} -->
<figure class="wp-block-image is-resized eco-accueil-icone"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/accueil/alimentation.svg' ); ?>" alt="" style="width:32px;height:32px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Alimentation</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"eco-accueil-valeur"} -->
<p class="eco-accueil-valeur">19 kg par an</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Chaque Bruxellois gaspille en moyenne 19 kg de nourriture par an au sein de son ménage. Planifier tes repas, conserver correctement tes aliments et cuisiner tes restes permet de limiter ce gaspillage.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"eco-accueil-source"} -->
<p class="eco-accueil-source">Source : <a href="https://environnement.brussels/blog-citoyen/conseils-pratiques/10-conseils-pour-reduire-le-gaspillage-alimentaire">Bruxelles Environnement</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre","backgroundColor":"surface","layout":{"type":"default"}} -->
<div class="wp-block-group eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre has-surface-background-color has-background">
<!-- wp:image {"width":"32px","height":"32px","linkDestination":"none","className":"eco-accueil-icone"} -->
<figure class="wp-block-image is-resized eco-accueil-icone"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/accueil/consommation.svg' ); ?>" alt="" style="width:32px;height:32px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Consommation responsable</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"eco-accueil-valeur"} -->
<p class="eco-accueil-valeur">2 700 litres d’eau</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>C’est la quantité d’eau douce estimée pour produire un seul t-shirt en coton. Acheter en seconde main et garder tes vêtements plus longtemps permet de limiter les besoins en nouvelles ressources.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"eco-accueil-source"} -->
<p class="eco-accueil-source">Source : <a href="https://www.europarl.europa.eu/pdfs/news/expert/2020/12/story/20201208STO93327/20201208STO93327_fr.pdf#page=2">Parlement européen (PDF)</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre","backgroundColor":"surface","layout":{"type":"default"}} -->
<div class="wp-block-group eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre has-surface-background-color has-background">
<!-- wp:image {"width":"32px","height":"32px","linkDestination":"none","className":"eco-accueil-icone"} -->
<figure class="wp-block-image is-resized eco-accueil-icone"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/accueil/recyclage.svg' ); ?>" alt="" style="width:32px;height:32px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Tri et recyclage</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"eco-accueil-valeur"} -->
<p class="eco-accueil-valeur">Environ 70 %</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>À Bruxelles, près de 70 % du contenu des sacs blancs serait constitué de déchets recyclables. En triant correctement tes emballages, tes papiers et tes déchets alimentaires, tu contribues à éviter leur incinération.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"eco-accueil-source"} -->
<p class="eco-accueil-source">Source : <a href="https://environnement.brussels/citoyen/documentation-et-outils/etat-des-lieux-de-lenvironnement/dechets-municipaux">Bruxelles Environnement</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre","backgroundColor":"surface","layout":{"type":"default"}} -->
<div class="wp-block-group eco-card eco-card--info eco-accueil-carte eco-accueil-chiffre has-surface-background-color has-background">
<!-- wp:image {"width":"32px","height":"32px","linkDestination":"none","className":"eco-accueil-icone"} -->
<figure class="wp-block-image is-resized eco-accueil-icone"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/accueil/eau.svg' ); ?>" alt="" style="width:32px;height:32px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Consommation d’eau</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"eco-accueil-valeur"} -->
<p class="eco-accueil-valeur">40 à 70 litres</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>C’est la quantité d’eau que tu peux économiser en prenant une douche plutôt qu’un bain. Pense aussi à couper le robinet lorsque tu te brosses les dents.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"eco-accueil-source"} -->
<p class="eco-accueil-source">Source : <a href="https://environnement.brussels/blog-citoyen/conseils-pratiques/10-bons-reflexes-pour-reduire-votre-consommation-deau">Bruxelles Environnement</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"eco-accueil-source eco-mention-ia"} -->
<p class="eco-accueil-source eco-mention-ia">Texte rédigé avec l’aide d’une IA, relu par l’équipe.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"eco-accueil-invitation","layout":{"type":"default"}} -->
<div class="wp-block-group eco-accueil-invitation">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Et si le changement commençait par toi ?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Pas besoin d’être parfait pour agir. Découvre les gestes qui correspondent à ton quotidien et avance à ton rythme.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/coach/' ) ); ?>">Découvrir mon impact</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"eco-accueil-confiance","backgroundColor":"fond","layout":{"type":"default"}} -->
<section class="wp-block-group eco-accueil-confiance has-fond-background-color has-background">
<!-- wp:group {"className":"eco-contenu-large","layout":{"type":"default"}} -->
<div class="wp-block-group eco-contenu-large">
<!-- wp:heading -->
<h2 class="wp-block-heading">Pourquoi nous faire confiance ?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Un accompagnement pensé pour toi, à chaque étape.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"eco-accueil-grille","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group eco-accueil-grille">
<!-- wp:group {"className":"eco-card eco-card--info eco-accueil-carte","layout":{"type":"default"}} -->
<div class="wp-block-group eco-card eco-card--info eco-accueil-carte">
<!-- wp:image {"width":"32px","height":"32px","linkDestination":"none","className":"eco-accueil-icone"} -->
<figure class="wp-block-image is-resized eco-accueil-icone"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/accueil/sources.svg' ); ?>" alt="" style="width:32px;height:32px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Des sources fiables</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Des conseils fondés sur des informations vérifiables.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-card eco-card--info eco-accueil-carte","layout":{"type":"default"}} -->
<div class="wp-block-group eco-card eco-card--info eco-accueil-carte">
<!-- wp:image {"width":"32px","height":"32px","linkDestination":"none","className":"eco-accueil-icone"} -->
<figure class="wp-block-image is-resized eco-accueil-icone"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/accueil/sans-jugement.svg' ); ?>" alt="" style="width:32px;height:32px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Sans jugement</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Chaque personne avance à son propre rythme.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"eco-card eco-card--info eco-accueil-carte","layout":{"type":"default"}} -->
<div class="wp-block-group eco-card eco-card--info eco-accueil-carte">
<!-- wp:image {"width":"32px","height":"32px","linkDestination":"none","className":"eco-accueil-icone"} -->
<figure class="wp-block-image is-resized eco-accueil-icone"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/img/accueil/actions.svg' ); ?>" alt="" style="width:32px;height:32px"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Des actions concrètes</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Des défis simples et adaptés à tes habitudes.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

