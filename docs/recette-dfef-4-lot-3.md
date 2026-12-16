# Recette DFEF #4 — lot 3 : micro-interactions

Issue [#69](https://github.com/Adam-Boussakour/eco-citoyen/issues/69), 16 décembre 2026.

## Les trois micro-interactions

| Interaction | Déclencheur et réponse | Implémentation | Durée / propriétés | Préférence réduite |
| --- | --- | --- | --- | --- |
| Branche d'accueil | Défilement de la section « Qui sommes-nous ? / Pourquoi agir à Bruxelles ? » : la tige se dessine et les feuilles apparaissent | `assets/js/branche.js`, `assets/css/components/accueil.css`, tokens dans `theme.json` | 150 ms : stroke-dashoffset ; 400 ms : opacity et scale | Branche complète et statique, sans travail de défilement ; changement de préférence pris en compte sans recharger. Branche masquée sur mobile comme avant. |
| Arrivée des conseils | La grille de fiches est créée après le résultat du coach, qu'il soit avec ou sans IA | Grille produite dans `assets/js/conseils.js`, règle dans `assets/css/components/coach.css` ; keyframes communs | 200 ms ease : opacity de 0,85 à 1 et déplacement vertical de 4 px à 0 | Aucune animation du thème ; les conseils, liens et mentions sont visibles normalement. |
| Validation des étapes | Le serveur confirme l'enregistrement, pas simplement le clic ; le message de succès apparaît avec le nombre d'étapes | `assets/js/defis-suivi.js`, `assets/css/components/defis-en-cours.css` ; confirmation finale rendue par WordPress si retour à l'état vide | 200 ms ease : opacity et transform sur la confirmation, qui reste lisible et en vert | Message de succès vert et texte identique, sans animation ; le calcul des points est inchangé. |

Les deux nouvelles animations réemploient le même `@keyframes eco-apparition` dans `assets/css/components/commun.css`, la variable de transition existante du design system (200 ms ease) et l'espacement XS (4 px). Pas de nouvelle palette, de durée codée en dur ni de bibliothèque. Le contenu n'est jamais masqué en attente d'une animation.

## Propriétés animées et accessibilité

- Cartes réutilisables (`card.css`) : le survol continue de modifier l'ombre et de déplacer la carte. Seul transform est désormais animé ; box-shadow change en une seule fois, ce qui évite l'interpolation de l'ombre à chaque image. La suppression de cette interpolation ne change pas les états finaux.
- Tige de la branche : stroke-dashoffset reste une propriété qui peut demander une repeinture. Ce choix est volontaire, car il dessine précisément le chemin courbe correspondant à l'identité visuelle du site. Le script regroupe les événements scroll dans requestAnimationFrame, ne réécrit plus le décalage quand il est identique et ne modifie les classes des feuilles que lorsqu'elles changent d'état. En mobile et en préférence réduite, aucun dessin n'est planifié au défilement. Ce sont des optimisations de code, pas des gains de performance mesurés.
- Les animations nouvelles utilisent seulement opacity et transform. Le survol des cartes, le défilement lissé du bilan et l'animation SVG respectent désormais la préférence réduite dans leur comportement.
- Le thème limite les durées, délais et répétitions CSS de l'interface du module Eco IA lorsque le mouvement réduit est demandé. Le module lui-même n'est pas versionné ici : cela ne démontre pas le comportement de tous ses scripts ou animations propres.
- Les textes d'état, le focus clavier, les messages d'erreur, les liens, le score et le plan B sont indépendants des animations. Sans CSS d'animation, les mêmes fonctionnalités restent disponibles.

## Tests locaux

`node --test tests/*.test.cjs` : 21 tests réussis, dont 6 nouveaux (+ assertions de succès/erreur dans les tests des défis existants).

- Branche : groupement des scrolls, évitement des écritures identiques, préférence réduite initiale, changement de préférence en direct, passage mobile/tablette.
- CSS : présence des propriétés, du token de durée et des règles media attendues ; aucune transition de box-shadow.
- Bilan : défilement instantané en mode réduit, défilement lissé en mode normal.
- Défi : état visuel de confirmation posé seulement après succès et retiré lors du prochain envoi ; jamais sur une erreur.

`node --check` sur les trois scripts modifiés et `git diff --check` : réussis. Ces tests simulent le DOM et vérifient les déclarations CSS ; ils ne prouvent ni le rendu, ni la durée effectivement mesurée dans un navigateur, ni les performances du site en ligne.

## Recette et captures à faire après installation

1. Accueil à 1280 et 768 px : faire défiler la section de la branche, vérifier le tracé et les feuilles ; survoler une carte et vérifier que l'ombre garde l'aspect prévu. À 375 px, vérifier que la branche reste masquée sans laisser de vide.
2. Sur un compte de test, générer les conseils avec IA puis sans IA. Observer l'arrivée discrète de la grille, la visibilité immédiate des mentions et le fonctionnement des liens. Sur un défi, cocher une étape, attendre la confirmation et vérifier le retour visuel ; refaire une tentative en coupant le réseau avant l'envoi pour vérifier l'absence de faux succès.
3. Activer la préférence de mouvement réduit dans le navigateur ou le système : refaire les mêmes interactions et vérifier que tout reste visible et actionnable. Sur l'accueil, changer la préférence sans recharger et vérifier la branche complète. Vérifier également l'attente de l'IA et le plan B dans ce mode.
4. Si possible, enregistrer une trace Performance au scroll et au survol, avec captures des propriétés et durées avant/après. Ne pas inventer de gain Lighthouse ou de réduction mesurée de repaint.
5. Conserver des captures/courtes vidéos ou traces datées pour le dossier DFEF. Laisser #69 ouverte jusqu'à cette recette réelle.

Aucun changement des contenus, du barème ou des données, ni du prompt IA. Aucun déploiement effectué dans cette PR.
