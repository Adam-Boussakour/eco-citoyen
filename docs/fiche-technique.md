# Éco-citoyen — fiche technique du site final

Équipe 11 · ISFSC · 16 décembre 2026

Cette fiche décrit le code versionné à l'issue des lots de corrections DFEF #4. Elle ne garantit pas que tous ces fichiers sont déjà installés sur le site en ligne. Les contenus enregistrés dans WordPress et la configuration des extensions doivent aussi être contrôlés. L'[ancienne fiche technique](https://github.com/Adam-Boussakour/eco-citoyen/blob/291d255a39b00b693d35586e25c3276cbb0e3c52/docs/fiche-technique.md) reste consultable dans l'historique Git pour les étapes intermédiaires.

## 1. Architecture : thème, éditeur et base de données

Le site en ligne est https://ecocitoyen.emu.isfsc.be/. Le thème enfant Éco-Citoyen hérite de Twenty Twenty-Five (déclaration `Template: twentytwentyfive` dans `style.css`). Il ne faut pas modifier le parent. `functions.php` enregistre les styles et scripts, les shortcodes et les filtres de rendu, et charge les modules PHP de `inc/`. Les fichiers HTML/PHP du thème décrivent les modèles et les compositions, non une copie complète du site.

| Élément | Où le modifier |
| --- | --- |
| Texte, images et blocs enregistrés dans une page | Administration → Pages → page concernée → Modifier (Gutenberg) |
| Modèle de page, en-tête, pied de page | Apparence → Éditeur → Modèles / compositions → parties de modèle ; fichiers `templates/` et `parts/` |
| Palette, typographie et styles globaux | `theme.json` ; Apparence → Éditeur → Styles |
| Composition réutilisable | `patterns/eco-*.php` ; insertion via le sélecteur de compositions |
| Interface dynamique construite par PHP | Shortcode, filtre ou fonction de rendu dans `functions.php` ou `inc/` |
| Formulaire de contact et destination d'envoi | Contact Form 7 → Formulaires de contact → Contact Éco-citoyen |
| Questionnaire/catalogue IA, niveau de liberté du prompt | Réglages du module Eco IA sur l'instance WordPress ; pas dans le dépôt du thème |
| Photos importées | Médias → Médiathèque ; fichiers physiques dans `wp-content/uploads/` |
| Membres, bilans et défis | Utilisateurs WordPress et métadonnées ; jamais dans les fichiers du thème |

Les modifications faites dans l'Éditeur de site peuvent être enregistrées en base et avoir priorité sur les fichiers du thème. Un pattern inséré comme blocs ordinaires n'est pas rétroactivement modifié par l'édition de son fichier ; un shortcode est au contraire recalculé au rendu. Ainsi, modifier la page Coach dans Gutenberg ne suffit pas à modifier son questionnaire dynamique. Ne pas supprimer des personnalisations enregistrées sans avoir comparé les deux versions.

## 2. Design system et ressources

La maquette Figma guide la composition et les interactions. `theme.json` centralise les couleurs (principale #257A4B, survol #1C603A, fond #E1F2E8, surface #FFFFFF, texte #383838, texte discret #506458, erreur #B33B36), les styles globaux, les tailles et les espacements. Les titres utilisent Nunito 800, les textes Inter 400/700. Les trois polices WOFF2 sont locales dans `assets/fonts/` ; stratégie `font-display: fallback`.

| Fichiers dans `assets/css/components/` | Utilité |
| --- | --- |
| `commun.css`, `card.css`, `hero.css`, `form.css` | Composants communs, surfaces, ombres, boutons, cartes, formulaire et introduction |
| `site-chrome.css` | Navigation responsive, focus, en-tête, barre fixe mobile, pied de page |
| `accueil.css` | Composition de l'accueil et décoration |
| `inscription.css`, `connexion.css` | Formulaires d'accès |
| `parcours.css`, `coach.css`, `bilan.css` | Pages du parcours, questionnaire, conseils et bilan |
| `defis.css`, `defis-suivi.css`, `defis-en-cours.css` | Catalogue, détail, checklists |
| `progres.css`, `progres-historique.css`, `compte.css` | Statistiques, historique et compte |

Les enqueues de `functions.php` limitent les feuilles de styles spécialisées aux pages concernées. Le code reprend les tokens WordPress plutôt que de multiplier les valeurs locales. Le nouveau `site-chrome.js` adapte la réserve de place à la hauteur réelle du menu mobile et protège la visibilité du focus. `branche.js` anime la branche décorative ; les états de survol/focus et animations non essentielles respectent la réduction des mouvements dans les corrections DFEF.

### Images et crédits

| Ressource | Origine déclarée par l'équipe | Emplacement |
| --- | --- | --- |
| Illustration vélo (Accueil) | Générée par ChatGPT | `assets/img/accueil-velo.webp` |
| Potager (Accueil / sections réutilisées) | Générée par ChatGPT | `assets/img/accueil/potager.webp` |
| Parc (Inscription) et maison (Connexion) | Générées par ChatGPT | `assets/img/compte/inscription-parc.webp`, `assets/img/compte/connexion-maison.webp` |
| Icônes de l'accueil et du questionnaire | Figma (origine confirmée par l'équipe) | `assets/img/accueil/*.svg`, `assets/img/impact/*.svg` |
| 4 images des défis | Générées par ChatGPT, importées en WebP par l'équipe | Médiathèque WordPress ; slugs `defi-repas-vegetal`, `defi-plus-de-vegetal`, `defi-bouger-autrement`, `defi-proteines-vegetales` |

Les photos du thème servent aux compositions ; une image insérée dans Gutenberg peut ensuite pointer vers une copie de la médiathèque. `eco_defis_photo_id()` retrouve les images des défis par leur slug. Les SVG sont vectoriels, contrairement aux WebP matriciels ; ils restent nets lorsque leur taille varie. Les chemins exacts dans `uploads/`, les ids et les variantes générées sont propres à l'installation et doivent être consultés dans Médias. Le rendu optimisé de certains blocs Image est dans `inc/optimisation.php` (dimensions, variantes disponibles, `sizes`, chargement différé du potager). Ne pas prétendre avoir vérifié une licence individuelle d'icône : les crédits de l'équipe renseignent l'origine. Vérifier les sources textuelles et leurs liens dans chaque fiche.

## 3. Sections et pages

| Page / section | Fichiers et mécanisme |
| --- | --- |
| Accueil `/` : introduction | `templates/eco-accueil.html`, `patterns/eco-accueil-introduction.php`, `hero.css`, `accueil.css` |
| Accueil : présentation, chiffres sourcés, cartes, étapes | `patterns/eco-accueil-sections.php`, `patterns/eco-etapes.php`, `card.css`, Gutenberg |
| Contact partagé | `patterns/eco-contact.php`, shortcode `[contact-form-7 title="Contact Éco-citoyen"]`, `commun.css`, `form.css`, réutilisé aussi via `eco_coach_render_contact()` |
| En-tête / navigation | `parts/header.html`, `site-chrome.css`, `site-chrome.js`, logique de liens actifs dans `functions.php` |
| Pied de page | `parts/footer.html`, `site-chrome.css`, liens et ajustements au rendu dans `functions.php` et `inc/optimisation.php` |
| Créer un compte `/inscription/` | `templates/eco-compte.html`, `patterns/eco-inscription.php`, shortcode `[eco_inscription]`, `inc/inscription.php`, `inc/comptes.php` |
| Connexion `/connexion/` | Même modèle, `patterns/eco-connexion.php`, shortcode `[eco_connexion]`, `inc/connexion.php`, `inc/comptes.php` |
| Coach `/coach/` et bilan | `patterns/eco-questionnaire.php`, `eco-coach-calcul-bilan.php`, `eco-coach-apres-questionnaire.php`, `inc/bilan.php`, `coach.js`, fonctions de rendu dans `functions.php` |
| Conseils `/conseils/` | `functions.php`, `[eco_ia_coach]`, `conseils.js`, `tutoiement.js`, module Eco IA installé |
| Choisir un défi `/defis/`, détail `/detail-du-defi/?defi=…` | Blocs de page Gutenberg et catalogue/rendu dynamique de `functions.php`, styles Défis ; voir les quatre clés actives ci-dessous |
| Mes défis en cours `/mes-defis-en-cours/` | `[eco_defis_en_cours]`, `functions.php`, `defis-suivi.js`, styles de suivi |
| Progrès `/progres/` et historique `/historique-des-defis/` | Shortcodes de statistiques/listes/historique, `functions.php`, styles Progrès |
| Compte `/compte/` | Shortcodes de profil/identité/déconnexion, `functions.php`, `inc/comptes.php`, `compte.css` |
| Données personnelles, Comment fonctionne notre Coach, Mentions légales et crédits | Contenus Gutenberg dans les pages correspondantes ; exports ciblés dans `docs/exports/pages-communes/` |

Les sources et les icônes sociales du pied de page ouvrent un nouvel onglet. Leurs liens sociaux restent génériques (Facebook/Instagram), par choix de l'équipe pour le jury. Le contact se trouve notamment à `/#contact` ; le formulaire prévu comprend prénom, nom, adresse e-mail, objet, message. Les réglages de livraison des e-mails et la page Contact indépendante restent à confirmer : ne pas confondre présence du formulaire et réception réelle de son message. Les trois exports des pages communes ne représentent pas nécessairement leur dernière version en ligne (Données personnelles notamment).

## 4. Comptes et données personnelles

**Architecture actuelle : utilisateurs WordPress**, non l'ancienne extension à table indépendante. Les commentaires historiques de certains fichiers d'inscription peuvent encore mentionner l'ancien système ; le code exécuté dans `inc/comptes.php` est la référence.

- Inscription : validation serveur des champs et du nonce, consentement, e-mail valide et unique, prénom/nom (max. 100 caractères) et mot de passe d'au moins 12 caractères avec un chiffre. `eco_membre_register()` utilise `wp_insert_user()` avec rôle `subscriber`, crée un identifiant unique, laisse WordPress hacher le mot de passe, enregistre `eco_consentement`, ouvre la session et redirige.
- Connexion : `eco_membre_login()` appelle `wp_signon()` avec e-mail et mot de passe. Rôle abonné sans permission d'édition = membre (`eco_membre_est_membre()`). Un compte d'équipe n'est pas assimilé à un membre ; l'équipe utilise l'administration. Cookie de session WordPress, durée d'authentification membre 12 h ou 30 j avec « Rester connecté·e ». Déconnexion par POST et nonce, `wp_logout()`.
- Accès : `eco_pages_privees()` et `eco_proteger_espace_membre()` dans `inc/inscription.php` vérifient la session avant le rendu ou les écritures. Un visiteur est redirigé vers Inscription avec sa destination interne autorisée ; pas de simple masquage via CSS ou JS. Un aperçu explicite `?apercu=1` est réservé aux administrateurs et à certaines pages. Il ne donne pas les données d'un autre membre. Les abonnés sont redirigés de l'administration vers leur compte (AJAX autorisé).
- Modification : les shortcodes de la page Compte présentent les données et le formulaire ; `eco_membre_modifier_profil()` traite la mise à jour et les vérifications. La récupération de mot de passe utilise les clés WordPress, avec expiration de 30 min.
- Protection : nonces WordPress, contrôle des droits et des entrées en PHP, redirections internes validées, limitation de tentatives par IP et e-mail avec transients, requêtes préparées pour la progression, échappement à l'affichage. Les limites du cache externe et des réglages de sécurité nécessitent une recette réelle.
- Stockage : tables WordPress préfixées `users` et `usermeta` (préfixe variable), notamment `eco_consentement`, `eco_bilan`, `eco_progression`. L'adresse e-mail publique de contact n'est pas un secret ; mots de passe, profils réels et clé API ne doivent jamais être mis sur GitHub.

**Supprimer mon compte.** Le bouton ouvre le formulaire de confirmation, qui demande mot de passe actuel et coche explicite. Le POST est traité par `eco_membre_supprimer_compte()` : vérification du membre courant, du nonce, de la confirmation, limite de tentatives et `wp_check_password()`. `eco_membre_supprimer()` appelle `wp_delete_user()` sur l'id du membre courant après contrôle du rôle. L'utilisateur WordPress et ses métadonnées sont effacés ; la session est fermée et un message de confirmation est affiché sur `/compte/?suppression=ok`. Cela ne supprime pas automatiquement une éventuelle sauvegarde ou un message de contact indépendant. La [suppression de compte #40](https://github.com/Adam-Boussakour/eco-citoyen/issues/40) exige toujours un test réel avec un compte dédié. Sa description reflète une architecture plus ancienne : le projet utilise désormais des abonnés WP ; les comptes d'équipe doivent rester protégés.

## 5. Questionnaire et bilan : logique déterministe

Le questionnaire du Coach offre trois questions à trois choix (3 × 3 × 3 = 27 combinaisons). La question 2 concerne la fréquence du moyen choisi à la question 1, pas systématiquement la voiture.

| Question | Valeurs internes et points |
| --- | --- |
| Trajets courts | `marche-velo` = 100 ; `transport` = 50 ; `voiture` = 0 |
| Jours d'utilisation / semaine | `0-1`, `2-3`, `4-plus` = 100, 50, 0 si voiture ; sinon 100 pour les trois |
| Repas avec viande / semaine | `0-1` = 100 ; `2-4` = 50 ; `5-plus` = 0 |

`eco_bilan_questions()` et `eco_bilan_resultat()` dans `inc/bilan.php` définissent le barème et les textes associés aux réponses. Score initial = moyenne arrondie des trois valeurs. Exemple voiture 2–3 jours et 2–4 repas avec viande : (0 + 50 + 50)/3 = 33. Le score affiché inclut les bonus des défis, plafonnés à 100. Niveaux : à améliorer <34 ; en bonne voie 34–66 ; exemplaire ≥67. Message distinct à 100. Le score est un repère pédagogique, pas une mesure de CO₂ ni une évaluation médicale.

`coach.js` gère les étapes et la soumission AJAX `eco_coach_bilan`. Le serveur valide nonce, session et réponses autorisées, calcule le bilan et l'enregistre via `eco_membre_save_bilan()`. Un membre qui revient au Coach retrouve son bilan et peut modifier ses réponses. Le bilan ne dépend pas de Claude ; le score fonctionne également si l'IA est indisponible.

## 6. Conseils et IA

`eco_coach_ai_inputs()` traduit les trois valeurs du questionnaire WordPress vers les identifiants attendus par Eco IA :

| Clé du module | Correspondances |
| --- | --- |
| `q1` | `marche-velo` → `velo-ou-marche` ; `transport` → `transports-en-commun` ; `voiture` → `voiture` |
| `q2` | `0-1` → `0-1-jour` ; `2-3` → `2-3-jours` ; `4-plus` → `4-jours-ou-plus` |
| `q3` | `0-1` → `0-1-repas` ; `2-4` → `2-4-repas` ; `5-plus` → `5-repas-ou-plus` |

Le thème rend `[eco_ia_coach]` et `conseils.js` remplit les choix depuis le bilan et pilote l'affichage. Le mode avec/sans IA est présenté par l'intégration ; le module Eco IA est responsable de ses règles, de l'appel à Claude (Anthropic), de la sélection de trois fiches et du plan B. Les 12 fiches du catalogue pédagogique sont définies dans les tableurs de l'équipe, pas par génération libre de défis. Le réglage pédagogique retenu dans le rapport IAD est **Prudent** (fiches seules, personnalisation limitée) ; vérifier qu'il est effectivement actif dans l'administration. Les conditions de fallback documentées par le cours sont notamment une réponse tardive (plus de 10 s) ou une fiche inexistante/désactivée ; tester sur une instance isolée avant de considérer ces protections validées. Le plugin et sa clé API ne font pas partie de ce dépôt.

Le texte affiché informe que seules les trois réponses sont transmises à Claude, sans nom ni e-mail (minimisation des données). Le mapping du thème ne contient pas l'identité ; la requête réellement produite par le module externe doit être vérifiée dans son code/documentation ou sur une instance de test. L'IA n'est pas un expert médical, ne mesure pas l'empreinte carbone et peut se tromper. Les fiches inactives ne devraient pas être transmises selon les règles du module ; confirmer son comportement. La page « Comment fonctionne notre Coach » explique le rôle et les limites de l'IA.

**Cas limite conservé intentionnellement.** La valeur `velo-ou-marche` regroupe cyclistes et piétons ; elle peut faire remonter les fiches 5 (« Garder son vélo en bon état ») et 7 (« Combiner transports et marche »), même pour un piéton qui ne possède pas de vélo. Le plan B du tour 1 présentait déjà ces fiches : la cause vient du filtrage des tableurs, pas uniquement de l'IA. Les séparer en `velo` et `marche` ferait passer à 36 combinaisons et exigerait une adaptation du code, du catalogue, des anciens bilans et des conseils destinés aux piétons. L'équipe a choisi de conserver les 27 combinaisons et de documenter cette limite. Voir [recette lot 2](recette-dfef-4-lot-2.md). Ne pas annoncer sa résolution.

**Limite connue : pas de conseils sans connexion.** Le plan B (version sans IA) prend le relais quand l'IA ne répond pas (délai dépassé, panne de Claude, mode « Sans IA »), pas quand l'appareil du visiteur perd sa connexion : sans réseau, le site ne peut joindre ni le serveur ni l'IA. Dans ce cas, le Coach et la page Conseils affichent « Connexion perdue. Vérifie ton réseau, puis réessaie. » avec un bouton « Réessayer » (`assets/js/connexion.js`, test `tests/connexion.test.cjs`). Recette : ouvrir la page, couper le wifi, demander les conseils, puis rallumer le wifi et cliquer sur « Réessayer ».

## 7. Défis et progression

`eco_defis_catalogue()` dans `functions.php` contient les définitions ; seules les quatre clés retournées par `eco_defis_ids_actifs()` sont actives :

| Clé | Titre | Catégorie |
| --- | --- | --- |
| `vegetal` | Un repas végétal (mis en avant) | Alimentation |
| `portions` | Plus de végétal dans l’assiette | Alimentation |
| `bouger` | Bouger autrement | Déplacements |
| `proteines` | Varier ses protéines végétales | Alimentation |

Chaque défi est court, facile, d'une semaine et composé de trois étapes. Il n'est pas généré par l'IA ni filtré selon le bilan. L'utilisateur choisit librement. Le catalogue et les blocs donnent accès au détail par clé autorisée. Un POST « Commencer ce défi » vérifié (membre/nonce) appelle `eco_defis_demarrer()`, enregistre l'état `en_cours` puis redirige vers Mes défis en cours.

`[eco_defis_en_cours]` affiche les checklists des défis actifs à partir des données du membre. Sans défi actif, il propose « Aucun défi en cours », invitation et bouton Découvrir les défis. `defis-suivi.js` pilote les cases et le retour d'état, tandis que `eco_defis_enregistrer_etapes()` valide les indices d'étape, vérifie le statut, met à jour le JSON `eco_progression` et calcule les compteurs. L'état final `termine` attribue 10 points ; les écritures comparent l'ancienne valeur (`eco_membre_progression_remplacer()`) pour éviter les doubles récompenses, et une répétition d'un défi terminé n'ajoute pas de points. Les compteurs de défis terminés, défis en cours, étapes et points sont dérivés des enregistrements et actualisés lors des écritures. Le score est `min(100, score_initial + points_defis)`. Même si le score affiché plafonne, l'historique conserve les défis réalisés.

Progrès utilise les shortcodes `eco_progres_stat`, `eco_progres_liste`, `eco_progres_reussites`, `eco_progres_historique` et `eco_progres_contact`. Le contexte de membre et les fonctions de statistiques dans `functions.php` lisent le bilan et les défis pour alimenter les compteurs. Le site ne prétend pas disposer d'une mesure environnementale objective ou d'une vérification indépendante des actes.

## 8. Qualité, limites et maintenance

Les quatre premiers lots DFEF apportent : navigation/clavier et responsive ; fiabilité du parcours, données et IA ; micro-interactions accessibles ; chargement, SEO, sémantique et cache. Le cinquième actualise la documentation. Les contrôles Node.js testent la logique JavaScript et certains contrats statiques PHP/configuration, pas toutes les fonctionnalités WordPress. L'environnement de préparation ne dispose pas du CLI PHP : vérifier la syntaxe et les interactions dans Local WP.

Les mesures Lighthouse mobiles du 16/12 (avant déploiement) sont 99/100/100/100 pour Accueil et 100/100/100/100 pour Inscription ; WAVE signale zéro erreur et zéro erreur de contraste, mais 14 alertes par page. Ces résultats ne prouvent pas une conformité exhaustive ni une optimisation déjà réalisée. Les autres pages, les tests connectés, le zoom et la comparaison après déploiement sont à documenter.

Restent notamment à vérifier : accès enseignants (#2), suppression réelle d'un membre de test (#40), réception du formulaire, activation du niveau Prudent, fallback, réglages serveur/cache, responsive et accessibilité des pages privées. Les liens génériques vers les réseaux sociaux et le cas vélo/marche sont des limites acceptées par l'équipe. Voir la [procédure de déploiement et recette](deploiement-et-recette.md) et les [recettes des lots](../README.md#installation-vérifications-et-remise-dfef-4).
