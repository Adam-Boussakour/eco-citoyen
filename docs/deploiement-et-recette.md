# Déploiement et recette du site final — DFEF #4

Équipe 11 · 16 décembre 2026 · Site : https://ecocitoyen.emu.isfsc.be/

## 1. Ce qui est livré et ce qui doit rester intact

Les cinq lots sont versionnés dans GitHub. Une fusion ne met pas automatiquement à jour l'hébergement WordPress. Le thème enfant, les contenus en base, les médias et les extensions sont des éléments différents. La mise à jour prévue porte uniquement sur les fichiers du thème enfant : conserver la version en ligne de Coach, les pages, les modèles personnalisés, les utilisateurs et leurs métadonnées, les médias, les configurations Eco IA et Contact Form 7.

**Ne pas réimporter les anciens exports XML ni restaurer une base Local WP sur le site en ligne.** Les exports HTML des pages communes sont des références à comparer individuellement. Les images des défis se trouvent déjà dans la médiathèque du site ; ne pas les remplacer en masse. Ne pas écraser le thème parent. Ne jamais publier les données ou secrets d'une sauvegarde dans GitHub.

## 2. Préparer une version testable

1. Vérifier la fusion de toutes les PR de correction et la révision finale de `main`. Noter le SHA dans le journal de recette.
2. Sur le PC, dans **le dépôt Git du thème**, vérifier que `git status --short` ne signale pas de travail non sauvegardé. Mettre à jour la branche principale avec `git switch main` puis `git pull --ff-only origin main`. Utiliser une copie de travail séparée si nécessaire.
3. Vérifier les tests :

   ```sh
   node --test tests/*.test.cjs
   find . -type f -name '*.php' -not -path './.git/*' -exec php -l {} \;
   ```

   Sous Windows, utiliser Git Bash ou le shell de Local WP disposant de PHP. Toutes les erreurs PHP doivent être résolues avant installation. Les tests Node ne démarrent pas WordPress.

4. Créer une archive ZIP depuis la révision validée : un dossier racine portant **exactement le slug du thème enfant installé** (attendu : `eco-citoyen`, à vérifier), contenant `style.css`, `functions.php`, `theme.json`, `assets/`, `inc/`, `parts/`, `patterns/` et `templates/`. Par exemple, si le slug est confirmé :

   ```sh
   git archive --format=zip --prefix=eco-citoyen/ -o ../eco-citoyen-final.zip HEAD style.css functions.php theme.json assets inc parts patterns templates
   ```

   Vérifier le contenu et l'absence de fichiers sensibles. Ne pas utiliser un ZIP provenant d'un ancien commit ou d'un dossier local non synchronisé.
5. Installer sur un site Local WP isolé (versions de WordPress, PHP et extensions aussi proches que possible). Tester les routes, les formulaires, Eco IA si configuré, les pages et le rendu PHP ; consulter les logs. Si la copie locale du Coach est défectueuse, ne pas l'exporter vers la production : tester les autres fonctions et prévoir la recette du module en ligne. Ne jamais recopier les comptes réels dans un environnement de test non protégé.

## 3. Mise en ligne et retour arrière

- Obtenir les droits de mise à jour nécessaires. Dans l'administration, identifier le thème enfant actif et son dossier exact ; vérifier la présence du parent Twenty Twenty-Five. Sauvegarder la version en ligne du thème et prévoir une sauvegarde de la base et des médias via l'hébergement de l'école. Conserver ces sauvegardes hors GitHub.
- Si l'administration le permet : Apparence → Thèmes → Ajouter un thème → Téléverser, sélectionner le ZIP et vérifier qu'il propose **le remplacement du thème enfant existant**. Confirmer seulement après sauvegarde. Sinon, utiliser le gestionnaire de fichiers/SFTP autorisé par l'école ; ne pas contourner les permissions. Remplacer les fichiers du thème, sans changer le dossier ni désactiver les extensions. Si le thème est actif, ne pas activer un thème différent.
- Vérifier l'absence d'erreur critique PHP ; ouvrir l'accueil et les pages principales. Inspecter le HTML, les ressources effectivement chargées (notamment `site-chrome.js`) et leurs versions pour s'assurer de la livraison réelle. Les modifications de parties de modèles enregistrées en base peuvent prendre priorité sur les fichiers : les comparer si un changement visuel n'apparaît pas.
- Purger les caches applicables (page, CDN, fichiers) après installation. Vérifier que les routes privées, formulaires, sessions et API ne sont jamais cachés publiquement. Ne pas changer à l'aveugle les paramètres serveur.
- Si défaut bloquant : remettre les **fichiers du thème précédent** depuis la sauvegarde, purger le cache, contrôler le fonctionnement. Ne pas restaurer une ancienne base par défaut, car cela effacerait les nouvelles données des membres. Les corrections sont destinées à préserver les enregistrements existants ; si un incident affecte la base, faire intervenir l'administrateur avant toute restauration.

## 4. Recette fonctionnelle (après installation)

Utiliser une fenêtre privée pour les tests anonymes et des comptes dédiés pour les tests de membre. Ne pas modifier/supprimer le compte d'un vrai utilisateur ou un compte d'équipe. Anonymiser les preuves.

| Contrôle | Attendu | Preuve à collecter |
| --- | --- | --- |
| Accueil, pages d'information et contact | Accès sans compte ; liens et sources fonctionnels ; formulaire complet et retour d'envoi | Capture et réception contrôlée du message ; pas d'e-mail privé visible |
| Accès direct aux routes privées et menus | Programme, Compte, Coach et Défis redirigent vers inscription sans session ; redirections internes sûres | URL et capture, puis reprise après inscription |
| Inscription et connexion | Erreurs utiles ; création abonné ; connexion et déconnexion ; profil isolé ; expiration conforme | Comptes de test A/B, vérification des rôles et absence d'accès admin |
| Coach | 3 questions ; validation des choix ; bilan déterministe et sauvegardé ; modification du bilan sans perdre défis | Vérifier trois profils type (0, 33, 100), dont voiture/fréquence dépendante |
| Conseils avec IA | 3 fiches du catalogue actif ; réponses transmises comme prévu ; niveau Prudent vérifié ; indication de l'IA et de ses limites | Captures de plusieurs profils ; ne pas enregistrer les clés ou données personnelles |
| Conseils sans IA / plan B | Mode sans IA fonctionnel même sans réponse de l'IA ; test du retour de secours sur environnement isolé | Capture d'un résultat sans IA et test du fallback ; pas de sabotage du service de production |
| Défis : aucun, démarrer, étapes | État vide minimal ; 4 défis ; détail correct ; checklist persistante après rechargement | Captures des différents états |
| Défi terminé et progrès | 10 points une seule fois ; compteurs et historique cohérents ; score affiché ≤100 | Avant/après, double clic/rechargement, reprise après reconnexion |
| Isolation et cache | A ne voit jamais B ; session expirée refuse les écritures ; pages privées non mises en cache partagé | Deux sessions simultanées ; contrôle des en-têtes et du cache serveur |
| Compte et suppression (#40) | Profil/mot de passe ; mauvais mot de passe refusé ; compte de test supprimé après confirmation ; bilan/défis effacés | Vérifier A dans Utilisateurs avant/après, reconnexion impossible, B et équipe intacts |
| Accessibilité et responsive | 375, 768, 1280 px et zoom 200 % ; clavier, focus, menu visible, réduction des animations, formulaire et état de chargement | Captures sur les tailles requises, tester aussi orientation paysage et vrai mobile |
| Images et SEO | Dimensions, variantes réellement chargées, alternatives, titres/descriptions distincts, sitemap public sans pages protégées | HTML, Réseau, sitemap ; aucun changement inutile des réglages Lecture |

Les essais historiques de phase 2 et les contrôles Node.js ne remplacent pas cette recette. Vérifier séparément les pages côté membre : les outils publics anonymes voient sinon seulement la redirection vers Inscription.

## 5. Comparer les audits avant/après

Conserver les conditions de mesure (URL, appareil, version Lighthouse, heure, connexion, mode navigation privée sans extensions perturbatrices, session anonyme ou membre). Relancer Lighthouse/PageSpeed Insights en mobile et ordinateur, puis WAVE et validation HTML. Pour les pages privées, faire un test Lighthouse dans le navigateur connecté avec un compte dédié. Ne pas comparer des redirections à de vraies pages membres.

| Mesure de référence mobile du 16/12, avant ces lots | Accueil | Inscription |
| --- | ---: | ---: |
| Performance | 99 | 100 |
| Accessibilité | 100 | 100 |
| Bonnes pratiques | 100 | 100 |
| SEO | 100 | 100 |
| Poids transféré (audit) | 339 KiB | 374 KiB |
| LCP | 2,0 s | 1,5 s |
| CLS | 0 | 0 |
| WAVE erreurs / contraste / alertes | 0 / 0 / 14 | 0 / 0 / 14 |

Compléter les résultats après déploiement, sans inventer des gains : des scores déjà élevés peuvent fluctuer. Joindre les preuves (captures, exports Lighthouse, résultats WAVE, pages et liens vers les PR/issues) au document DFEF. Les économies estimées par Lighthouse ne sont pas des gains mesurés. Pour chaque anomalie, indiquer l'impact, la correction, la preuve et l'état « corrigé et vérifié », « corrigé dans le code, à vérifier » ou « limite retenue ».

## 6. Suivi GitHub et décision de clôture

- [Lot 1](recette-dfef-4.md), [lot 2](recette-dfef-4-lot-2.md), [lot 3](recette-dfef-4-lot-3.md), [lot 4](recette-dfef-4-lot-4.md) : recettes des changements. Ne clôturer les issues concernées qu'après la recette correspondante.
- [#70 — documentation](https://github.com/Adam-Boussakour/eco-citoyen/issues/70) : README, fiche technique, guide final ; relire et valider ce document.
- [#2 — accès enseignants](https://github.com/Adam-Boussakour/eco-citoyen/issues/2) : vérifier dans Settings → Collaborators que les enseignants concernés ont reçu et accepté l'accès ou peuvent lire le dépôt ; le dépôt ne fournit pas à lui seul cette preuve. Ne pas supposer qu'une invitation a été acceptée.
- [#40 — suppression](https://github.com/Adam-Boussakour/eco-citoyen/issues/40) : garder ouverte jusqu'au test de suppression d'un compte dédié. L'ancienne description doit être interprétée selon l'architecture actuelle (abonné WordPress, jamais un administrateur).
- Cas vélo/marche et liens sociaux génériques : limites assumées, documentées, à expliquer au jury. Ne pas les présenter comme résolues.

**Journal après déploiement à compléter** : SHA installé, date/heure, personne ayant réalisé la mise à jour, sauvegarde vérifiée, versions WordPress/PHP/Eco IA, tests réussis/échoués, mesures et preuves, décision de maintien ou retour arrière. Ne pas inscrire d'informations de connexion ni de données personnelles.
