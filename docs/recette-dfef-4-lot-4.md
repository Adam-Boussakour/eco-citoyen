# Recette DFEF #4 — lot 4 : optimisation, SEO et alertes

Issue [#68](https://github.com/Adam-Boussakour/eco-citoyen/issues/68), 16 décembre 2026.

## État de référence — avant déploiement

PageSpeed Insights, Lighthouse 13.8.0, mobile, session sans compte, mesures de l'audit du 16/12. Les scores ne sont pas les résultats de ce nouveau lot.

| Page | Performance | Accessibilité / bonnes pratiques / SEO | Poids | LCP | CLS |
| --- | ---: | --- | ---: | ---: | ---: |
| Accueil | 99 | 100 / 100 / 100 | 339 KiB | 2,0 s | 0 |
| Inscription | 100 | 100 / 100 / 100 | 374 KiB | 1,5 s | 0 |

Économies **estimées par Lighthouse**, et non réalisées : cache 317/351 KiB et livraison des images 175/168 KiB (Accueil/Inscription). Le document DFEF contient les captures de référence. Aucun gain mesuré après correction avant le déploiement.

## Relevé complémentaire sur la version en ligne (16/12)

- À la largeur du navigateur distant (1363 px CSS), la photo hero occupe environ 691 × 415 px, mais le fichier d'origine mesure 1229 × 728 px. Le potager occupe environ 490 × 326 px ; les attributs de l'accueil annoncent 1536 × 1024 et une largeur source pouvant monter à 100vw.
- Sur Inscription, la photo principale comporte déjà width=562, height=338 et srcset. C'est l'illustration du **potager** réutilisée plus bas qui n'a ni width/height, ni srcset ni sizes dans le HTML observé. Son fichier naturel est de 1536 × 1024 px.
- Les trois polices locales WOFF2 ont déjà `font-display: fallback` dans le CSS généré. Conserver cette stratégie explicitement évite de modifier un comportement correct sans preuve qu'un swap améliorerait le LCP ou le CLS.
- Le titre de l'accueil est « éco-citoyen » et la méta-description est identique à celle d'Inscription.
- Les deux propriétés `container-type: inline-size` sont dans le CSS **inline généré par WordPress** pour les grilles, pas dans les composants du thème enfant.

## Optimisations proposées dans le thème

| Action | Fichier / mécanisme |
| --- | --- |
| Déférer les scripts propres au thème tout en gardant les dépendances, les configurations inline avant le script et le versionnement par filemtime | `functions.php`, fonction `eco_enqueue_js` ; stratégie WordPress defer (6.3+) |
| Récupérer les dimensions et variantes des quatre illustrations connues depuis la médiathèque, sans réécrire les autres images, et adapter sizes aux colonnes du design system | `inc/optimisation.php`, filtre `render_block_core/image` ; si aucune variante n'existe, conserver l'image disponible |
| Charger le potager en lazy car il suit les sections d'introduction ; conserver le chargement prioritaire éventuel des images principales | Même filtre ; aucune image ni légende IA remplacée, aucune recompression aveugle |
| Rendre explicite le comportement actuel des polices | `theme.json`, fallback pour Nunito 800, Inter 400/700 |
| Individualiser les descriptions des pages et le titre de l'accueil ; ne pas indexer les pages réellement protégées par connexion | `inc/optimisation.php`, `functions.php` ; meta/OG, document_title_parts, wp_robots et sitemap WP (exclusion des pages privées uniquement) |
| Publier des garanties de non-cache sur les formulaires et les pages membre | `inc/optimisation.php` ; no-store/private et indicateur DONOTCACHEPAGE côté WordPress, sans révoquer les protections existantes |

Le WAVE et les métadonnées sont également traités ci-dessous. Le nouveau fichier est chargé par functions.php. Le code agit au rendu, y compris pour les blocs déjà enregistrés dans Gutenberg : pas de réimport global des pages ni de modification de la base.

Documentation technique des choix :
- [WordPress — wp_enqueue_script](https://developer.wordpress.org/reference/functions/wp_enqueue_script/) : stratégie defer et gestion des dépendances.
- [WordPress — WP_Font_Face](https://developer.wordpress.org/reference/classes/wp_font_face/) : valeurs font-display autorisées, dont fallback.
- [WordPress — wp_sitemaps_posts_query_args](https://developer.wordpress.org/reference/hooks/wp_sitemaps_posts_query_args/) : filtre des pages incluses.
- [MDN — container-type](https://developer.mozilla.org/en-US/docs/Web/CSS/Reference/Properties/container-type) : la valeur inline-size est une propriété CSS valide prise en charge par les navigateurs modernes.

## Qualification des alertes WAVE et Nu HTML

WAVE : 0 erreur rouge et 0 erreur de contraste, 14 alertes sur chacune des deux pages.

- **1 fieldset sans légende** : la vérification DOM a confirmé le fieldset `hidden-fields-container` de Contact Form 7, display:none, six champs input type=hidden, aucun champ utilisateur visible ni focusable. Ce n'est pas un groupe de questions visible ; ne pas modifier le composant interne de l'extension pour effacer artificiellement une alerte.
- **11 titres potentiels** : WAVE signale des textes qui ressemblent à des titres. Les vrais titres de groupes du pied de page et des avantages du compte reçoivent role=heading et aria-level=2 au rendu, sans changer l'apparence. Les surtitres décoratifs, chiffres de preuve, courts libellés de bénéfices et autres textes ne deviennent pas artificiellement des titres. Les H1/H2/H3 natifs existants sont conservés. Revérifier la liste WAVE et l'arbre d'accessibilité après déploiement : aucune promesse de disparition des 11 alertes.
- **2 documents PDF** : les liens Bruxelles Environnement (énergie) et Parlement européen (consommation) sont explicitement libellés « (PDF) » sur les blocs existants et dans le pattern. Les sources et les numéros de page ne sont pas changés. L'accessibilité de ces PDF tiers n'est pas prouvée.
- **Nu HTML** : les deux erreurs relatives à container-type proviennent du CSS généré par WordPress. Conserver la règle moderne utilisée pour les grilles ; noter la limite du validateur et contrôler le rendu réel plutôt que désactiver la propriété.
- **Réseaux sociaux** : Adam a demandé de conserver les icônes de Facebook/Instagram dans leur état actuel pour le jury. Elles ouvrent les pages d'accueil des deux services en nouvel onglet. Ce sont donc toujours des liens génériques, pas des profils du projet. Ne pas les présenter comme des comptes officiels.

## Cache et indexation : vérifications d'administration restantes

Le cache des fichiers statiques est une configuration serveur/extension, hors du thème. Les fichiers versionnés par filemtime permettent de renouveler leurs URL lors d'une modification. Vérifier les en-têtes HTTP des CSS, JS, WebP et WOFF2 sur le serveur et prévoir un cache long pour les ressources versionnées ; ne pas appliquer une durée longue aux pages HTML, aux formulaires, à l'API ou aux réponses personnelles.

- Dans les réglages WordPress, contrôler la stratégie de cache réellement activée (une seule extension si le cours le demande), les exclusions des sessions/chemins membres, inscription, connexion et API. Un cache situé avant le démarrage de WordPress doit respecter ses propres exclusions ; les en-têtes du thème ne suffisent pas à le garantir. Purger après installation du nouveau thème.
- Réglages > Lecture : vérifier que la visibilité publique souhaitée est activée. Ne pas forcer ce réglage dans le thème. Vérifier /wp-sitemap.xml après déploiement, présence des pages publiques et absence des pages qui exigent un compte.
- Aucun réglage d'administration ni cache serveur n'a été changé dans cette PR.

## Tests et recette après installation

`node --test tests/*.test.cjs` : 27 tests réussis, dont 6 nouveaux contrôles **statiques** des contrats de configuration (defer, polices, images, métadonnées, cache, PDF/réseaux). Les 21 tests JavaScript précédents passent. `git diff --check` : réussi. Le CLI PHP n'est pas disponible dans cet environnement : les nouvelles fonctions PHP doivent être vérifiées dans Local WP avant mise en production.

1. Installer le thème sur Local WP et vérifier les logs PHP, l'affichage Gutenberg et les images aux largeurs 375, 768, 1280 px. Vérifier dans le HTML les tailles et variantes du potager sur Inscription et l'effet de sizes dans la requête réellement chargée. Ne pas confondre résolution source et taille apparente ; vérifier aussi écran dense.
2. Contrôler dans Réseau que les scripts du thème ont defer (WordPress peut adapter la stratégie en fonction des dépendances), que les formulaires, les calculs, la navigation et la page Conseils fonctionnent. Vérifier les polices et mesurer le CLS.
3. Vérifier les titres/metadata, les PDF, le sitemap et le réglage Lecture. Tester les en-têtes de cache avec et sans compte ; vérifier le scénario avec deux comptes de test pour exclure une réponse personnalisée mise en cache.
4. Après installation et purge, relancer PageSpeed Insights/Lighthouse, mobile et ordinateur, sur les mêmes URL, dans des conditions comparables. Conserver captures, version Lighthouse, heure, poids, LCP, CLS et scores. Retester WAVE/Nu, puis documenter les écarts et rester prudent sur les variations d'une exécution.
5. Les pages privées et le module Eco IA restent à tester connecté. Garder #68 ouverte jusqu'à cette recette réelle ; aucun score après correction n'est annoncé ici.

## Correctif après déploiement : recalculs de branche.js (16/12)

Mesure PageSpeed Insights après le lot 4 (16/12, 04:33, Lighthouse 13.8.0) : Inscription ordinateur 89/100, TBT 290 ms (100 et 30 ms avant), confirmé sur deux exécutions. L'insight « Ajustement forcé de la mise en page » attribue environ 1,1 s de recalcul à `branche.js` (lignes de `construire()`). Hypothèse : le potager désormais chargé en lazy redimensionne la section après le chargement, ce qui relance plusieurs tracés complets.

Correction :
- `construire()` lit toutes les positions avant de modifier le SVG (viewBox et affichage écrits après la dernière mesure) ;
- aucun nouveau tracé quand la taille de la section n'a pas changé ;
- les redimensionnements (ResizeObserver, `load`) sont regroupés en un seul tracé par image via requestAnimationFrame ;
- la branche n'est tracée qu'à l'approche de la section (IntersectionObserver, marge 300 px), pas pendant le chargement de la page. Sans IntersectionObserver, comportement précédent.

`node --test tests/*.test.cjs` : 29 tests réussis, dont 2 nouveaux (tracé différé, regroupement et absence de reconstruction à taille identique).

À faire après déploiement : relancer PageSpeed Insights ordinateur et mobile sur l'Accueil et l'Inscription, vérifier visuellement la branche à 1280 et 768 px (tracé, feuilles, mode réduit) et noter les nouveaux scores dans l'audit.
