<?php
/** Optimisation des ressources, métadonnées et garanties de cache du thème. */
defined( 'ABSPATH' ) || exit;

/**
 * Les images d'illustration connues sont plus petites que la fenêtre sur tablette/PC.
 * Valeurs conservatrices dérivées des colonnes et du wideSize (78rem).
 * Ne rien modifier aux autres images ni aux images de l'éditeur.
 */
function eco_dimensions_images( $html, $block ) {
    if ( is_admin() || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
        return $html;
    }
    $images = array(
        'accueil-velo.webp'      => array( 'accueil-velo.webp', '(min-width: 82rem) 44rem, (min-width: 64rem) 55vw, (min-width: 48rem) 46vw, 92vw' ),
        'potager.webp'           => array( 'accueil/potager.webp', '(min-width: 82rem) 31rem, (min-width: 64rem) 39vw, (min-width: 48rem) 46vw, 92vw' ),
        'inscription-parc.webp'  => array( 'compte/inscription-parc.webp', '(min-width: 82rem) 37rem, (min-width: 48rem) 46vw, 92vw' ),
        'connexion-maison.webp'  => array( 'compte/connexion-maison.webp', '(min-width: 82rem) 37rem, (min-width: 48rem) 46vw, 92vw' ),
    );
    $tags = new WP_HTML_Tag_Processor( $html );
    if ( ! $tags->next_tag( 'IMG' ) ) {
        return $html;
    }
    $src = $tags->get_attribute( 'src' );
    if ( ! is_string( $src ) ) {
        return $html;
    }
    $path = wp_parse_url( $src, PHP_URL_PATH );
    if ( ! is_string( $path ) ) {
        return $html;
    }
    $nom = basename( $path );
    // Ne jamais réécrire une illustration externe ou une variante recadrée.
    if ( ! isset( $images[ $nom ] ) || wp_parse_url( $src, PHP_URL_HOST ) !== wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ) {
        return $html;
    }
    $dimensions = null;
    $srcset = $tags->get_attribute( 'srcset' );
    if ( ! $tags->get_attribute( 'width' ) || ! $tags->get_attribute( 'height' ) || ! $srcset ) {
        // Les blocs insérés avant l'ajout de l'ID média peuvent n'avoir que le src.
        $id = attachment_url_to_postid( $src );
        if ( $id ) {
            $info = wp_get_attachment_image_src( $id, 'full' );
            if ( $info && wp_parse_url( $info[0], PHP_URL_PATH ) === $path ) {
                $dimensions = array( $info[1], $info[2] );
                if ( ! $srcset ) {
                    $srcset = wp_get_attachment_image_srcset( $id, 'full' );
                }
            }
        } elseif ( $src === get_stylesheet_directory_uri() . '/assets/img/' . $images[ $nom ][0] ) {
            $fichier = get_stylesheet_directory() . '/assets/img/' . $images[ $nom ][0];
            if ( is_readable( $fichier ) ) {
                $dimensions = wp_getimagesize( $fichier );
            }
        }
        // Réserver la place d'après les dimensions réelles, pas une valeur supposée.
        if ( $dimensions && ! empty( $dimensions[0] ) && ! empty( $dimensions[1] ) ) {
            if ( ! $tags->get_attribute( 'width' ) ) $tags->set_attribute( 'width', (string) $dimensions[0] );
            if ( ! $tags->get_attribute( 'height' ) ) $tags->set_attribute( 'height', (string) $dimensions[1] );
        }
    }
    if ( $srcset ) {
        $tags->set_attribute( 'srcset', $srcset );
        $tags->set_attribute( 'sizes', $images[ $nom ][1] );
    }
    // Le potager est sous l'introduction et les cartes d'étapes. Ne pas mettre
    // les premières images (hero et compte) en lazy : elles peuvent être le LCP.
    if ( 'potager.webp' === $nom ) {
        $tags->set_attribute( 'loading', 'lazy' );
        $tags->remove_attribute( 'fetchpriority' );
    }
    if ( ! $tags->get_attribute( 'decoding' ) ) {
        $tags->set_attribute( 'decoding', 'async' );
    }
    return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'eco_dimensions_images', 20, 2 );

/** Titres réellement structurants, et avertissement visible sur deux sources PDF.
 * Les paragraphes restent éditables dans Gutenberg ; le rendu ajoute la sémantique
 * de titre sans modifier les styles ou transformer les données chiffrées en titres.
 */
function eco_semantique_paragraphes( $html, $block ) {
    if ( is_admin() ) return $html;
    $classes = preg_split( '/\s+/', $block['attrs']['className'] ?? '' );
    $titres = array( 'eco-avantages-titre', 'eco-pied-section-titre', 'eco-pied-contact-titre' );
    if ( array_intersect( $titres, $classes ) ) {
        $tags = new WP_HTML_Tag_Processor( $html );
        if ( $tags->next_tag( 'P' ) && ! $tags->get_attribute( 'role' ) ) {
            $tags->set_attribute( 'role', 'heading' );
            $tags->set_attribute( 'aria-level', '2' );
            $html = $tags->get_updated_html();
        }
    }
    // Libellés des sources existantes uniquement ; aucun changement d'URL.
    if ( in_array( 'eco-accueil-source', $classes, true ) ) {
        if ( false !== strpos( $html, 'DOP_CahierNRJ-ProfPart1_FR.pdf' ) ) {
            $html = str_replace( '>Bruxelles Environnement</a>', '>Bruxelles Environnement (PDF)</a>', $html );
        }
        if ( false !== strpos( $html, '20201208STO93327_fr.pdf' ) ) {
            $html = str_replace( '>Parlement européen</a>', '>Parlement européen (PDF)</a>', $html );
        }
    }
    return $html;
}
add_filter( 'render_block_core/paragraph', 'eco_semantique_paragraphes', 20, 2 );

/**
 * Le bloc Code court passe par wpautop : « [eco_inscription] » devient « <p>[eco_inscription]</p> »,
 * puis le <form> du code court se retrouve dans un <p> (HTML invalide, </p> orphelin au W3C).
 * On retire ce <p> autour des seuls formulaires de compte, sans toucher aux autres codes courts.
 */
function eco_formulaires_compte_sans_paragraphe( $html ) {
    if ( has_shortcode( $html, 'eco_inscription' ) || has_shortcode( $html, 'eco_connexion' ) ) {
        return shortcode_unautop( $html );
    }
    return $html;
}
add_filter( 'render_block_core/shortcode', 'eco_formulaires_compte_sans_paragraphe', 5 );

/** Descriptions distinctes pour le parcours, sans aucune réponse ou donnée du membre. */
function eco_meta_description() {
    $descriptions = array(
        'accueil' => 'Découvre ton impact écologique à Bruxelles, des conseils adaptés à tes habitudes et des défis simples pour agir à ton rythme avec Éco-citoyen.',
        'inscription' => 'Crée ton compte Éco-citoyen pour conserver ton bilan écologique, suivre tes défis et retrouver ta progression à chaque visite.',
        'connexion' => 'Connecte-toi à ton espace Éco-citoyen pour retrouver ton bilan, tes défis en cours et tes progrès.',
        'coach' => 'Réponds au questionnaire Éco-citoyen sur tes déplacements et ton alimentation pour découvrir ton bilan écologique.',
        'conseils' => 'Découvre des conseils écologiques adaptés à ton bilan et choisis des actions concrètes pour agir à ton rythme.',
        'defis' => 'Découvre les défis écologiques Éco-citoyen sur les déplacements et l’alimentation et choisis le prochain geste à réaliser.',
        'detail-du-defi' => 'Découvre les objectifs et les étapes d’un défi Éco-citoyen pour agir à ton rythme.',
        'mes-defis-en-cours' => 'Retrouve les étapes de tes défis écologiques et suis leur progression dans ton espace Éco-citoyen.',
        'progres' => 'Consulte ton score, tes défis terminés et les étapes réalisées dans ton espace de progrès Éco-citoyen.',
        'historique-des-defis' => 'Retrouve l’historique de tes défis écologiques réalisés avec Éco-citoyen.',
        'compte' => 'Retrouve tes informations de compte, gère ton profil et tes données personnelles dans ton espace Éco-citoyen.',
        'donnees-personnelles' => 'Découvre quelles données Éco-citoyen utilise, pourquoi elles sont conservées et comment exercer tes droits.',
        'comment-fonctionne-notre-coach' => 'Comprends comment le coach Éco-citoyen sélectionne ses conseils, utilise l’IA et gère ses limites.',
        'mentions-legales-et-credits' => 'Retrouve les informations sur l’équipe Éco-citoyen, la publication, les sources et les crédits du site.',
        'contact' => 'Une question sur Éco-citoyen ? Découvre comment contacter l’équipe du projet.',
    );
    if ( is_front_page() ) return $descriptions['accueil'];
    foreach ( $descriptions as $slug => $description ) {
        if ( is_page( $slug ) ) return $description;
    }
    return 'Éco-citoyen accompagne les jeunes de 16 à 30 ans à Bruxelles pour comprendre leurs habitudes et agir à leur rythme.';
}

add_filter( 'document_title_parts', function ( $parts ) {
    if ( is_front_page() ) {
        $parts['title'] = 'Éco-citoyen – Comprends ton impact écologique à Bruxelles';
        unset( $parts['tagline'] );
    }
    return $parts;
} );

/**
 * Pages réservées : elles ne sont pas des destinations de recherche publiques.
 * Respecter le réglage Lecture de WordPress, et conserver les exclusions déjà posées.
 */
add_filter( 'wp_robots', function ( $robots ) {
    if ( is_page( eco_pages_privees() ) ) {
        $robots['noindex'] = true;
    }
    return $robots;
} );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
    if ( 'page' !== $post_type ) return $args;
    $exclusions = (array) ( $args['post__not_in'] ?? array() );
    foreach ( eco_pages_privees() as $slug ) {
        $page = get_page_by_path( $slug );
        if ( $page ) $exclusions[] = (int) $page->ID;
    }
    $args['post__not_in'] = array_values( array_unique( $exclusions ) );
    return $args;
}, 10, 2 );

/** Protéger également les formulaires susceptibles de réafficher une donnée saisie,
 * et les pages publiques dont l'en-tête peut dépendre de l'état de connexion.
 * Les caches en amont de WordPress doivent aussi exclure ces réponses.
 */
add_action( 'template_redirect', function () {
    if ( is_user_logged_in() || is_page( array_merge( eco_pages_privees(), array( 'inscription', 'connexion' ) ) ) ) {
        if ( ! defined( 'DONOTCACHEPAGE' ) ) define( 'DONOTCACHEPAGE', true );
        nocache_headers();
        header( 'Cache-Control: no-store, private, max-age=0, must-revalidate' );
    }
}, -2 );
