# Recette DFEF #4 — lot 1 : responsive et clavier

Issue [#67](https://github.com/Adam-Boussakour/eco-citoyen/issues/67), constat du 16 décembre 2026.

## Avant correction : site en ligne

- Accueil, navigateur Chrome distant, largeur CSS 1363 px : le lien « Aller au contenu » est atteint en Tab/Maj+Tab ; Entrée permet de poursuivre à partir du premier bouton de contenu. Les 38 contrôles suivants (liens, formulaire, pied de page) sont atteints et visibles ; contour 2 px constaté.
- Inscription, même largeur : 54 contrôles tabulables sont atteints jusqu'au pied de page, sans blocage ni focus hors de l'écran. Les 53 contrôles ordinaires ont un contour 2 px ; le lien d’évitement utilise le contour natif. Espace coche puis décoche la case « J’ai lu la page Données personnelles » ; Maj+Tab revient au champ Mot de passe. Aucun formulaire n'a été soumis.
- Ce contrôle ne démontre ni les tailles exactes de l'issue, ni le zoom 200 %, ni la visibilité du focus sous la barre fixe en conditions mobiles. Le raccourci zoom du navigateur distant n'a pas modifié la largeur CSS.

## Correction

- La barre mobile réserve sa hauteur réelle (y compris les libellés repliés et l'éventuelle zone de sécurité).
- Le focus clavier ou programmatique qui serait recouvert par la barre est défilé juste au-dessus, sans animation. Les éléments déjà visibles et les liens de la barre ne déclenchent pas ce déplacement.
- Sur un écran très bas (moins de 384 px CSS de hauteur, sous 768 px de largeur), le menu reste dans le flux plutôt que de recouvrir le contenu (paysage ou zoom élevé).
- Le comportement sans JavaScript garde une réserve minimale et un scroll-padding CSS, sans désactiver la navigation.

## Contrôles de code

`node --test tests/site-chrome.test.cjs` : 5 tests unitaires locaux (hauteur, redimensionnement, focus masqué, focus visible, retour en mode statique, focus périmé et contrôle haut). Les tests simulent les dimensions et événements du navigateur : ils ne constituent pas une recette CSS sur WordPress.

`node --check assets/js/site-chrome.js` et `git diff --check` : réussis.

## À refaire après installation sur WordPress

- Accueil, Inscription, Coach, Conseils, Défis : 375 / 768 / 1280 px, zoom navigateur 200 %, y compris écran étroit et bas.
- Tab et Maj+Tab jusqu'au pied de page ; vérifier que le bouton ciblé reste visible au-dessus de la barre. Entrée/Espace pour les contrôles natifs. Pour les pages privées, utiliser un compte de test.
- Tester la rotation de l'écran et un agrandissement du texte : la réserve de place doit suivre la hauteur de la barre.
- Capturer la preuve après correction et comparer la nouvelle mesure Lighthouse aux résultats du 16/12/2026.
- Laisser l'issue ouverte tant que ces vérifications n'ont pas été réalisées.

Ne pas publier de données personnelles (identifiants, e-mails, réponses au questionnaire) dans les captures ou le dépôt.
