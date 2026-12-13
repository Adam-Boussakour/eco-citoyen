<?php
/**
 * Mon bilan : calcul du score à partir des réponses du questionnaire.
 *
 * - À la fin du questionnaire (page `impact`), le formulaire est envoyé au serveur.
 *   Les réponses sont vérifiées puis enregistrées dans le compte de la personne
 *   (table des membres Éco-citoyen), et la personne est redirigée vers la page `bilan`.
 * - La page « Mon bilan » affiche le résultat avec le shortcode [eco_bilan] :
 *   score sur 100, niveau, rappel des réponses, points forts et points à explorer.
 * - Le barème et les textes viennent de l'exemple validé avec l'équipe : chaque réponse
 *   vaut 100, 50 ou 0 points selon son impact, et le score est la moyenne des trois.
 */

defined( 'ABSPATH' ) || exit;

const ECO_PAGE_BILAN = 'bilan';

/**
 * Questions du questionnaire : réponses possibles (valeur => libellé, points)
 * et textes affichés selon la réponse choisie.
 */
function eco_bilan_questions() {
	return array(
		'trajet'    => array(
			'libelle'  => 'Trajets courts',
			'icone'    => 'voiture.svg',
			'reponses' => array(
				'marche-velo' => array( 'Le vélo ou la marche', 100 ),
				'transport'   => array( 'Les transports en commun', 50 ),
				'voiture'     => array( 'La voiture', 0 ),
			),
			'forts'    => array(
				'marche-velo' => 'Tu privilégies la mobilité douce.',
				'transport'   => 'Tu privilégies les transports collectifs.',
			),
			'explorer' => array(
				'transport' => 'Privilégier la marche ou le vélo lorsque c’est possible.',
				'voiture'   => 'Réduire les trajets courts en voiture.',
			),
		),
		'frequence' => array(
			'libelle'  => 'Jours en voiture',
			'icone'    => 'calendrier.svg',
			'reponses' => array(
				'0-1'    => array( '0 à 1 jour', 100 ),
				'2-3'    => array( '2 à 3 jours', 50 ),
				'4-plus' => array( '4 jours ou plus', 0 ),
			),
			'forts'    => array(
				'0-1' => 'Tu limites ton utilisation de la voiture.',
			),
			'explorer' => array(
				'2-3'    => 'Réduire progressivement les jours de voiture.',
				'4-plus' => 'Trouver des alternatives à la voiture.',
			),
		),
		'viande'    => array(
			'libelle'  => 'Repas avec viande',
			'icone'    => 'assiette.svg',
			'reponses' => array(
				'0-1'    => array( '0 à 1 repas', 100 ),
				'2-4'    => array( '2 à 4 repas', 50 ),
				'5-plus' => array( '5 repas ou plus', 0 ),
			),
			'forts'    => array(
				'0-1' => 'Tu privilégies une alimentation moins carnée.',
			),
			'explorer' => array(
				'2-4'    => 'Introduire davantage de repas végétariens.',
				'5-plus' => 'Réduire ta consommation de viande.',
			),
		),
	);
}

/**
 * Score sur 100, niveau sur l'échelle (1 à 3), message, points forts et points à explorer.
 */
function eco_bilan_resultat( $reponses, $bonus = 0 ) {
	$questions = eco_bilan_questions();
	$total     = 0;
	$forts     = array();
	$explorer  = array();

	foreach ( $questions as $nom => $question ) {
		$choix  = $reponses[ $nom ];
		$total += $question['reponses'][ $choix ][1];
		if ( isset( $question['forts'][ $choix ] ) ) {
			$forts[] = $question['forts'][ $choix ];
		}
		if ( isset( $question['explorer'][ $choix ] ) ) {
			$explorer[] = $question['explorer'][ $choix ];
		}
	}

	$score_initial = (int) round( $total / count( $questions ) );
	$bonus = max(0, (int) $bonus);
	$score = min(100, $score_initial + $bonus);

	if ( 100 === $score ) {
		$message = 'Excellent résultat !';
	} elseif ( $score >= 67 ) {
		$message = 'De très bonnes habitudes !';
	} elseif ( $score >= 34 ) {
		$message = 'Tu es sur la bonne voie !';
	} else {
		$message = 'Des habitudes à améliorer.';
	}

	return array(
		'score'    => $score,
		'score_initial' => $score_initial,
		'points_defis' => $bonus,
		'niveau'   => $score >= 67 ? 3 : ( $score >= 34 ? 2 : 1 ),
		'message'  => $message,
		'forts'    => $forts ? $forts : array( 'Tu as encore de belles possibilités de progression.' ),
		'explorer' => $explorer ? $explorer : array( 'Continue à maintenir tes bonnes habitudes !' ),
	);
}

/**
 * Réponses enregistrées dans le compte, ou null si la personne n'a pas encore fait le questionnaire.
 */
function eco_bilan_reponses_enregistrees() {
	if ( ! function_exists( 'eco_membre_bilan' ) ) { return null; }
	$bilan = eco_membre_bilan();
	if ( ! is_array( $bilan ) || ! is_array( $bilan['reponses'] ?? null ) ) { return null; }
	foreach ( eco_bilan_questions() as $nom => $question ) {
		$choix = $bilan['reponses'][ $nom ] ?? '';
		if ( ! is_string( $choix ) || ! isset( $question['reponses'][ $choix ] ) ) { return null; }
	}
	return $bilan['reponses'];
}

/**
 * Réception du questionnaire (page `impact`) et accès à la page `bilan`, avant tout affichage.
 */
function eco_controle_bilan() {
	if ( is_page( ECO_PAGE_QUESTIONNAIRE ) && eco_est_connecte_au_site()
		&& 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['eco_quiz_nonce'] ) ) {
		eco_enregistrer_questionnaire();
	}

	if ( ! is_page( ECO_PAGE_BILAN ) ) {
		return;
	}

	// Le bilan est personnel : sans compte, on passe par l'inscription ; sans réponses, par le questionnaire.
	if ( ! eco_est_connecte_au_site() ) {
		wp_safe_redirect( add_query_arg( 'redirect_to', rawurlencode( eco_url_page( ECO_PAGE_QUESTIONNAIRE ) ), eco_url_page( ECO_PAGE_INSCRIPTION ) ) );
		exit;
	}
	if ( ! eco_bilan_reponses_enregistrees() ) {
		wp_safe_redirect( eco_url_page( ECO_PAGE_QUESTIONNAIRE ) );
		exit;
	}
}
add_action( 'template_redirect', 'eco_controle_bilan', 5 );

/**
 * Vérifie les réponses envoyées, les enregistre dans le compte puis redirige vers Mon bilan.
 * Une réponse manquante ou inconnue renvoie au questionnaire sans rien enregistrer.
 */
function eco_enregistrer_questionnaire() {
	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['eco_quiz_nonce'] ) ), 'eco_quiz' ) ) {
		wp_safe_redirect( eco_url_page( ECO_PAGE_QUESTIONNAIRE ) );
		exit;
	}

	$reponses = array();
	foreach ( eco_bilan_questions() as $nom => $question ) {
		$choix = sanitize_key( wp_unslash( $_POST[ $nom ] ?? '' ) );
		if ( ! isset( $question['reponses'][ $choix ] ) ) {
			wp_safe_redirect( eco_url_page( ECO_PAGE_QUESTIONNAIRE ) );
			exit;
		}
		$reponses[ $nom ] = $choix;
	}

	$resultat = eco_bilan_resultat( $reponses );
	eco_membre_save_bilan(
		array(
			'reponses' => $reponses,
			'score'    => $resultat['score'],
			'date'     => current_time( 'mysql' ),
		)
	);

	wp_safe_redirect( eco_url_page( ECO_PAGE_BILAN ) );
	exit;
}

/**
 * Jeton de sécurité et adresse d'envoi transmis au script du questionnaire.
 */
function eco_bilan_donnees_questionnaire() {
	if ( is_page( ECO_PAGE_QUESTIONNAIRE ) ) {
		wp_localize_script(
			'eco-impact',
			'ecoQuiz',
			array(
				'nonce' => wp_create_nonce( 'eco_quiz' ),
				'url'   => eco_url_page( ECO_PAGE_QUESTIONNAIRE ),
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'eco_bilan_donnees_questionnaire', 20 );

/**
 * Shortcode [eco_bilan] : score, échelle, réponses, points forts et points à explorer.
 */
function eco_render_bilan() {
	$reponses = eco_bilan_reponses_enregistrees();
	if ( ! $reponses ) {
		return '';
	}

	$questions = eco_bilan_questions();
	$resultat  = eco_bilan_resultat( $reponses, function_exists('eco_defis_points_membre') ? eco_defis_points_membre() : 0 );
	$niveaux   = array( 1 => 'À améliorer', 2 => 'En bonne voie', 3 => 'Exemplaire' );
	$icones    = get_stylesheet_directory_uri() . '/assets/img/impact/';

	ob_start();
	?>
	<div class="eco-bilan-resultat">
		<section class="eco-bilan-score" aria-labelledby="eco-bilan-score-titre">
			<h2 id="eco-bilan-score-titre" class="eco-bilan-sous-titre">Ton score</h2>
			<div class="eco-bilan-anneau">
				<svg viewBox="0 0 120 120" aria-hidden="true" focusable="false">
					<circle class="eco-bilan-anneau-fond" cx="60" cy="60" r="52" pathLength="100"/>
					<circle class="eco-bilan-anneau-valeur" cx="60" cy="60" r="52" pathLength="100"
						stroke-dasharray="<?php echo esc_attr( $resultat['score'] ); ?> 100"/>
				</svg>
				<p class="eco-bilan-chiffre"><strong><?php echo esc_html( $resultat['score'] ); ?></strong> <span>/ 100</span></p>
			</div>
			<?php if ( $resultat['points_defis'] > 0 ) : ?>
				<p class="eco-defis-note"><?php echo esc_html( 'Score du questionnaire : ' . $resultat['score_initial'] . '/100 · +' . $resultat['points_defis'] . ' points de défis (maximum 100).' ); ?></p>
			<?php endif; ?>
			<p class="eco-bilan-badge"><?php echo esc_html( $niveaux[ $resultat['niveau'] ] ); ?></p>
			<p class="eco-bilan-message"><?php echo esc_html( $resultat['message'] ); ?></p>
			<ol class="eco-bilan-echelle" aria-label="<?php echo esc_attr( 'Échelle : niveau ' . $niveaux[ $resultat['niveau'] ] ); ?>">
				<?php foreach ( $niveaux as $numero => $nom ) : ?>
					<li class="<?php echo $numero <= $resultat['niveau'] ? 'is-atteint' : ''; ?><?php echo $numero === $resultat['niveau'] ? ' is-actuel' : ''; ?>"
						<?php echo $numero === $resultat['niveau'] ? 'aria-current="step"' : ''; ?>><?php echo esc_html( $nom ); ?></li>
				<?php endforeach; ?>
			</ol>
		</section>

		<div class="eco-bilan-details">
			<section aria-labelledby="eco-bilan-reponses-titre">
				<h2 id="eco-bilan-reponses-titre" class="eco-bilan-sous-titre">Tes réponses</h2>
				<dl class="eco-bilan-reponses">
					<?php foreach ( $questions as $nom => $question ) : ?>
						<div>
							<dt><img src="<?php echo esc_url( $icones . $question['icone'] ); ?>" alt="" width="20" height="20"><?php echo esc_html( $question['libelle'] ); ?></dt>
							<dd><?php echo esc_html( $question['reponses'][ $reponses[ $nom ] ][0] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</section>

			<div class="eco-bilan-pistes">
				<section aria-labelledby="eco-bilan-forts-titre">
					<h3 id="eco-bilan-forts-titre" class="eco-bilan-etiquette">Points forts</h3>
					<ul>
						<?php foreach ( $resultat['forts'] as $texte ) : ?>
							<li><?php echo esc_html( $texte ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>
				<section aria-labelledby="eco-bilan-explorer-titre">
					<h3 id="eco-bilan-explorer-titre" class="eco-bilan-etiquette">À explorer</h3>
					<ul>
						<?php foreach ( $resultat['explorer'] as $texte ) : ?>
							<li><?php echo esc_html( $texte ); ?></li>
						<?php endforeach; ?>
					</ul>
				</section>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'eco_bilan', 'eco_render_bilan' );
