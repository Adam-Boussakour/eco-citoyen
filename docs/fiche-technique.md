# Fiche technique : Éco-Citoyen

## 1. Présentation du projet

Éco-Citoyen est un site qui aide les utilisateurs à comprendre leur impact écologique et à améliorer leurs habitudes. Un quiz permet d'obtenir un bilan avec un score représentatif de cet impact. Des conseils personnalisés et des défis encouragent ensuite le passage à l'action.

Cette fiche décrit la version prévue du site. Les fonctionnalités décrites ne sont pas encore toutes développées. Elle évoluera avec les wireframes, les maquettes et le design system.

## 2. Parcours utilisateur

1. L'utilisateur arrive sur la page d'accueil.
2. Il clique sur « Découvrir mon impact ».
3. S'il n'est pas connecté, il doit créer un compte ou se connecter avant de poursuivre. S'il est déjà connecté, il accède directement au quiz.
4. Il répond au quiz et consulte son bilan.
5. Il découvre des conseils personnalisés par IA selon ses réponses.
6. Il choisit un défi, consulte ses étapes et suit sa progression.
7. Il retrouve ses défis en cours et l'historique des défis terminés.

Le compte permet de rattacher le bilan et le suivi des défis à un utilisateur.

## 3. Pages et contenus à produire

Les rubriques de navigation sont : Impact, Conseils, Défis, Mes progrès et Mon compte. Elles regroupent les pages ci-dessous ; elles ne nécessitent pas forcément chacune une page supplémentaire.

| Quoi : page et contenu | Comment : outil prévu | Pourquoi : besoin utilisateur |
| --- | --- | --- |
| Accueil : titre, image de présentation et bouton « Découvrir mon impact » | Page WordPress composée avec Gutenberg ; présentation dans le thème enfant | Comprendre le principe du site et commencer le parcours |
| Inscription : formulaire de création de compte et bouton de validation | Gestion des comptes WordPress et formulaire intégré au site ; solution exacte à choisir | Disposer d'un compte personnel pour conserver ses résultats et son suivi |
| Connexion : formulaire et bouton de validation | Authentification WordPress ; contrôle de l'accès côté serveur | Retrouver son compte et accéder au quiz sans refaire l'inscription |
| Quiz : questions à choix unique ou multiples, réponses, indicateur de progression et boutons de navigation | Structure intégrée à WordPress, JavaScript pour les interactions et traitement des réponses côté serveur | Décrire ses habitudes et comprendre son avancement dans le questionnaire |
| Bilan : score, habitudes positives et conseils | Calcul du score à partir des réponses ; affichage intégré au thème enfant | Situer son impact écologique et identifier les habitudes à améliorer |
| Conseils personnalisés : titre, recommandations et explications | Fonction IA appelée par le serveur à partir des réponses au quiz | Recevoir des conseils adaptés à ses propres choix |
| Choisir un défi : liste de défis avec titre et description | Contenus administrables dans WordPress ; cartes réutilisables | Trouver une action concrète à entreprendre |
| Détail du défi : titre, objectif, étapes et bouton pour commencer | Contenu WordPress et présentation dans le thème enfant ; enregistrement de la participation côté serveur | Comprendre l'engagement avant de commencer un défi |
| Historique des défis : défis terminés, titres, dates et accès aux détails | Données de suivi rattachées au compte et affichées dans WordPress | Retrouver les actions accomplies et constater ses progrès |
| Défi en cours : titre, étapes réalisées et restantes, progression et bouton d'action | Données de suivi côté serveur ; JavaScript pour actualiser l'interface après validation | Savoir quelle étape réaliser et suivre son avancement |

## 4. Sections et composants

| Quoi | Comment | Pourquoi |
| --- | --- | --- |
| En-tête, logo et navigation entre les rubriques | Éléments réutilisables du thème enfant et blocs Gutenberg adaptés | Garder des repères cohérents sur toutes les pages |
| Navigation mobile | Barre fixe en bas de l’écran, réalisée en CSS | Garder les cinq rubriques accessibles sur un petit écran |
| Pied de page | Identité et réseaux sociaux, rubriques « Le parcours », « Mon compte » et « Nos sources », encadré de contact et liens légaux | Regrouper les accès utiles et les informations secondaires |
| Titres, paragraphes, images et sections de présentation | Blocs Gutenberg | Permettre au client de modifier les contenus sans toucher au code |
| Boutons et liens | Éléments HTML adaptés à l'action, styles partagés dans le thème enfant | Rendre les actions identifiables et cohérentes |
| Formulaires d'inscription et de connexion | Champs avec libellés, validation côté serveur et retours d'erreur clairs | Faciliter l'accès au compte et signaler les corrections nécessaires |
| Questions, choix de réponse et progression du quiz | Champs de formulaire adaptés, CSS et JavaScript | Répondre facilement au clavier comme au toucher et savoir où l'on en est |
| Score et indicateur visuel du bilan | Valeur textuelle et représentation visuelle, par exemple une jauge | Expliquer le résultat sans dépendre uniquement de la couleur |
| Blocs d'habitudes positives et de conseils | Composants réutilisables dans le thème enfant | Rendre le bilan facile à parcourir |
| Cartes de défis et de conseils | Présentation partagée, responsive, alimentée par les contenus et données du site | Comparer les propositions et accéder à leur détail |
| Liste d'étapes et progression d'un défi | Composants de suivi liés au compte | Distinguer ce qui est réalisé de ce qui reste à faire |
| Messages de chargement, d'erreur et de confirmation | Zones de message accessibles et mises à jour par JavaScript | Informer l'utilisateur du résultat de ses actions |
| Aide « Comment répondre ? » | Explication dépliable dans la page, avec une balise native adaptée lorsque possible | Expliquer le quiz sans ouvrir une fenêtre supplémentaire |

Dans `parts/footer.html`, les rubriques « Le parcours », « Mon compte » et « Nos sources » existent en listes sur ordinateur et en accordéons sur mobile. Mettre à jour un lien dans les deux versions.

Les composants seront conçus d'abord pour mobile, puis adaptés à la tablette et à l'ordinateur. Les cartes pourront s'empiler et les formulaires resteront lisibles sans défilement horizontal.

## 5. Contenus, médias et identité visuelle

| Quoi | Comment | Pourquoi |
| --- | --- | --- |
| Palette, typographies et espacements du design system | Réglages partagés dans `theme.json`, complétés par le CSS du thème enfant | Assurer la cohérence entre les maquettes et les pages du site |
| Mise en page et styles des composants | CSS organisé dans le thème enfant | Adapter le rendu aux supports et éviter les styles contradictoires |
| Textes de présentation, descriptions et explications | Contenus modifiables avec Gutenberg | Permettre au client de mettre le site à jour |
| Logo, icônes et images propres au thème | Ressources rangées dans `assets/img/` | Centraliser les ressources nécessaires au thème |
| Images ajoutées dans les pages | Médiathèque WordPress ; fichiers optimisés et textes alternatifs adaptés | Illustrer les contenus tout en maîtrisant le poids des pages |

Le thème enfant Éco-Citoyen utilise Twenty Twenty-Five comme parent (`Template: twentytwentyfive`). Les réglages du design system sont déclarés dans `theme.json` et les styles des composants se trouvent dans `assets/css/components/`.

## 6. Gestion des états de l'interface

| Quoi : état ou action | Comment | Pourquoi : information transmise |
| --- | --- | --- |
| Utilisateur connecté ou non connecté | Session WordPress et vérification côté serveur | Diriger vers le quiz ou vers l'inscription/connexion |
| Page active dans la navigation | Lien actif signalé par `aria-current="page"` et par son style. Sur mobile, la barre reste visible en bas de l’écran grâce au CSS. | Situer l’utilisateur dans le parcours |
| Réponse sélectionnée ou non sélectionnée | Champs natifs et styles de sélection ; JavaScript pour le parcours | Confirmer le choix effectué |
| Passage à la question suivante ou précédente | JavaScript et mise à jour de la progression | Situer l'utilisateur dans le quiz |
| Enregistrement du quiz ou d'une étape de défi | Requête au serveur, état de chargement, puis confirmation ou erreur | Éviter l'incertitude et les validations répétées |
| Génération des conseils IA en cours, réussie ou en échec | Appel côté serveur et messages dans l'interface | Expliquer l'attente et permettre une nouvelle tentative en cas d'échec |
| Défi non commencé, en cours ou terminé | Statut conservé côté serveur pour le compte concerné | Présenter l'action suivante et classer le défi dans le bon espace |
| Historique vide | Message explicatif avec lien vers les défis | Aider un nouvel utilisateur à commencer |
| Aide du quiz dépliée ou repliée | Composant dépliable dans la page | Donner une explication à la demande |

JavaScript gère les interactions visibles. Les contrôles d'accès, la validation des données et leur sauvegarde restent effectués côté serveur.

## 7. Données dynamiques et contrat JSON

### Données prévues

- Questions du quiz, choix proposés et pondérations du futur barème.
- Réponses de l'utilisateur et score calculé.
- Conseils personnalisés associés aux réponses du quiz.
- Catalogue de défis : identifiant, titre, description, objectif et étapes.
- Suivi personnel : défi choisi, étapes réalisées, statut et dates.

### Première idée de données à exploiter

Pour les essais, un fichier `data/defis.json` pourra contenir des exemples de défis. Le site pourra afficher ces données sous forme de cartes et de fiches détaillées. Cette proposition permet de développer et tester l'interface avant que le stockage définitif soit prêt.

En version finale, les défis pourront être administrés dans WordPress et le suivi personnel sera conservé côté serveur. La structure exacte de stockage et les échanges entre l'interface et le serveur restent à définir. Aucune API externe de données n'est encore choisie.

### Rôle de `Contrat.json`

Un contrat JSON est prévu pour préciser les données échangées : noms des champs, types, champs obligatoires, réponses attendues et erreurs possibles. Il facilitera le travail commun entre les parties du projet et évitera que chaque membre utilise une structure différente. Son format exact sera défini avec les consignes des cours concernés.

Les fichiers de test du dépôt ne contiendront pas de données personnelles réelles.

### Score écologique

Le score représente l'impact écologique des habitudes déclarées dans le quiz (déplacements et alimentation). Le barème retenu est décrit dans la section « Sprint Week · Mon bilan » : 100, 50 ou 0 points par réponse, score égal à la moyenne, plus le score est haut, plus les habitudes sont écologiques.

Le calcul devra être documenté et reproductible. Tant qu'aucune méthode adaptée n'est retenue, le score sera présenté comme un indicateur pédagogique, sans prétendre mesurer précisément des émissions de CO₂.

## 8. Fonction intelligente

**Quoi ?** Produire des conseils écologiques personnalisés en fonction des réponses et des choix de l'utilisateur dans le quiz.

**Comment ?** Le serveur transmettra les informations nécessaires à un service IA. Le fournisseur et l'éventuelle extension restent à choisir. La réponse attendue pourra suivre une structure JSON : titre du conseil, recommandation, explication et catégorie. Le serveur vérifiera les données reçues avant leur affichage. Les clés d'API resteront sur le serveur, hors du dépôt et du navigateur.

**Pourquoi ?** Proposer des actions adaptées aux habitudes déclarées, avec une explication compréhensible, plutôt qu'une liste identique pour tous.

L'IA ne sera pas responsable du calcul du score : celui-ci reposera sur le barème à définir. Les données envoyées seront limitées aux informations utiles, sans transmettre inutilement l'identité ou l'adresse e-mail du compte. En cas d'indisponibilité, un message clair et des conseils généraux préparés à l'avance sont proposés comme solution de repli.

**Choix des défis (décision de l'équipe).** Les défis ne sont pas générés par l'IA : ils viennent d'un catalogue rédigé par l'équipe. Ils sont communs à tous les membres et ne dépendent pas du bilan. Chaque défi terminé ajoute 10 points au score. La personnalisation se fait dans le bilan et dans les conseils du coach.

## 9. Contraintes

| Domaine | Contrainte |
| --- | --- |
| Outils | Utiliser WordPress, Gutenberg et un thème enfant. Les contenus doivent être modifiables sans toucher au code. |
| Affichage et accessibilité | Concevoir d’abord pour mobile, puis adapter aux autres écrans. Garder des textes lisibles, des contrastes suffisants et une navigation accessible au clavier. Tester sur les principaux navigateurs. |
| Performance | Optimiser les images, limiter les extensions et utiliser au maximum deux familles de polices. |
| Sécurité et IA | Protéger les données des utilisateurs, ne pas mettre de mots de passe ou de clés d’API sur GitHub et appeler l’IA depuis le serveur. |
| Organisation et collaboration | Ranger clairement les fichiers, travailler avec des branches et des Pull Requests, puis mettre le site sur le serveur de l’école. |

## 10. Phase 2 · Compositions et formulaire

- « Étapes » et « Contact » sont des compositions de thème insérées dans Accueil et Mon impact. Chaque insertion peut être adaptée dans Gutenberg.
- Installer Contact Form 7 sur le serveur de destination, puis créer ou importer le formulaire sous le titre exact « Contact Éco-citoyen ». La composition recherche le formulaire par son titre, ce qui évite de reprendre son identifiant local. Si un bloc Contact Form 7 est utilisé à la place du shortcode, sélectionner de nouveau le formulaire dans Gutenberg.
- Les champs obligatoires sont `prenom`, `email`, `objet` et `message`. Configurer le destinataire et l’expéditeur du serveur de destination, puis utiliser `[email]` pour l’en-tête Reply-To. En local, les essais arrivent dans Mailpit.
- Le visuel des cyclistes et du tram est exporté en WebP et importé dans la médiathèque locale avec un texte alternatif. Sur un autre site, importer le WebP et sélectionner l’image dans le bloc. La provenance du visuel reste à renseigner si une banque d’images a été utilisée.

## 11. Phase 3 · Choix de personnalisation

- **Styles globaux.** Dans `theme.json`, les réglages partagés définissent la palette, les polices et les espacements. Les styles des titres, boutons et liens s’appliquent aux nouvelles pages et se règlent au même endroit dans **Éditeur › Styles**.
- **CSS des composants.** Les feuilles de `assets/css/components/` gèrent le survol des cartes, le focus visible, la barre mobile fixe, le motif de feuilles et les accordéons. Elles réutilisent les variables du thème pour les valeurs graphiques.
- **Contenu Gutenberg.** Le client peut modifier les textes, remplacer les images et réorganiser les sections dans l’éditeur. Les compositions Étapes et Contact fournissent une structure à réutiliser, et les parties de modèle permettent de modifier l’en-tête et le pied de page une seule fois pour tout le site.
- **Quiz Mon impact.** Le HTML structure les questions avec des groupes de boutons radio et des libellés accessibles. Le JavaScript gère la progression, le focus et la redirection vers Mon bilan. Modifier la logique du parcours demande une intervention dans le code.
- **Blocs natifs.** Les blocs Gutenberg servent à construire les pages et les grilles, ce qui évite de charger Bootstrap et de dupliquer les styles de `theme.json`. Le client retrouve les mêmes réglages et contrôles dans son éditeur WordPress.

## Sprint Week · Habillage de l’accueil

### Motif de feuilles de la section « Nous contacter »

- **Quoi.** La zone de contact de l’accueil reprend le motif de feuilles de l’introduction : feuilles vertes sur fond blanc, formulaire dans une carte blanche.
- **Comment.** Dans `functions.php`, la fonction `eco_zone_contact_motif` (filtre `render_block_core/group`) ajoute à l’affichage le motif existant (`eco_render_motif`) et la classe `eco-motif` au groupe qui porte la classe `eco-zone-contact`. Elle retire aussi le fond blanc de la section `eco-contact` intérieure pour laisser voir le motif. Le style de la carte du formulaire se trouve à la fin de `assets/css/components/accueil.css`.
- **Pourquoi.** Relier visuellement la fin de la page à l’introduction, sans dupliquer le motif dans le contenu.
- Le contenu Gutenberg et la composition Contact ne sont pas modifiés : le motif est ajouté au rendu de la page. Les zones de contact portant la classe `eco-zone-contact` reçoivent le motif, sauf celles de Mon impact et de Mon bilan, qui gardent un fond blanc uni.

### Branche décorative animée

- **Quoi.** Une branche vert pâle part du bas de l’introduction, passe derrière la photo du potager, puis dessine un S derrière les cartes de « Pourquoi agir à Bruxelles ? » jusqu’à la section suivante. Elle se dessine pendant le défilement et ses feuilles apparaissent au fur et à mesure.
- **Comment.**
  - `assets/js/branche.js` crée un SVG décoratif dans la section `eco-accueil-a-propos`. Le tracé est calculé à partir de la position réelle de la photo (`eco-accueil-potager`) et des six cartes (`eco-accueil-carte`) : il s’adapte à la largeur de l’écran et aux contenus modifiés dans Gutenberg. Les points de passage sont réunis dans la liste `points`, reliée par une courbe lisse.
  - La feuille reprend le dessin de l’icône `feuille` du thème.
  - `functions.php` charge le script sur l’accueil, l’inscription et la connexion (`eco_enqueue_branche_script`).
  - Le style se trouve dans `assets/css/components/accueil.css`. Les valeurs graphiques sont déclarées dans `theme.json` sous `settings.custom.branche` : `epaisseur`, `contour-feuille`, `echelle-feuille-depart`, `duree-trace` et `duree-feuille`. La couleur utilise la variable `fond`.
- **Pourquoi.** Rendre la page plus vivante et guider le regard vers les cartes, sans ajouter de contenu.
- **Accessibilité et responsive.** Le SVG est décoratif (`aria-hidden`), ne capte pas les clics et passe derrière les contenus. Avec la préférence « réduire les animations », la branche s’affiche sans animation. Sous 48rem (mobile), elle est masquée. Si la photo ou une des six cartes est retirée, la branche ne s’affiche pas.
- **Retirer la branche.** Supprimer `assets/js/branche.js`, la fonction `eco_enqueue_branche_script` dans `functions.php`, le bloc « Branche décorative » dans `accueil.css` et le groupe `branche` dans `theme.json`.

## Sprint Week · Inscription et accès au questionnaire

### Page Inscription

- **Quoi.** La page `/inscription/` reprend la maquette « Créer mon compte » : à gauche la photo et les trois avantages du compte, à droite le formulaire (prénom, nom, adresse e-mail, mot de passe, case des conditions), le bouton « Créer mon compte » et le lien « J’ai déjà un compte ». Dessous viennent « Comment ça marche ? », les sections de l’accueil et « Nous contacter ».
- **Comment.**
  - La composition `patterns/eco-inscription.php` (*Éco-citoyen — Inscription*) construit la page avec des blocs Gutenberg. Les textes, la photo et les avantages restent modifiables dans l’éditeur. Les sections du bas réutilisent les compositions existantes (Étapes, Accueil : présentation et engagements, Contact).
  - Le formulaire est affiché par le shortcode `[eco_inscription]`, défini dans `inc/inscription.php` (chargé par `functions.php`).
  - Le traitement est fait côté serveur, avant l’affichage de la page (`template_redirect`) : jeton de sécurité (nonce), champs obligatoires, adresse e-mail valide et pas déjà utilisée, mot de passe de 8 caractères minimum dont un chiffre, conditions acceptées. Le compte est créé avec `wp_insert_user` (rôle par défaut du site, l’adresse e-mail sert d’identifiant), la personne est connectée puis envoyée au questionnaire.
  - En cas d’erreur, la page se réaffiche avec un résumé des erreurs (annoncé aux lecteurs d’écran et qui reçoit le focus), un message sous chaque champ concerné et les valeurs déjà saisies, sauf le mot de passe.
  - « J’ai déjà un compte » mène à la page Connexion, en gardant l’adresse de retour (`redirect_to`).
  - Styles : `assets/css/components/inscription.css` ; les champs partagent les règles de `form.css` avec le formulaire de contact. Nouvelles valeurs dans `theme.json` sous `settings.custom.compte` : `taille-pastille`, `taille-icone` et `taille-case`. Les icônes des avantages reprennent `impact`, `defis` et `progres` de `settings.custom.icones`. Le fond à feuilles de l’introduction reprend la méthode de l’accueil : classe `eco-motif` et shortcode `[eco_motif]`.
  - La photo vient de la maquette Figma (WebP, 49 Ko). Sur la page, elle est dans la médiathèque avec son texte alternatif, comme les photos de l’accueil : le client peut la remplacer dans le bloc Image. La copie `assets/img/compte/inscription-parc.webp` sert seulement d’image par défaut à la composition. Sur le serveur de l’école, importer la photo dans la médiathèque puis la sélectionner dans le bloc.
  - Les textes du formulaire (libellés, aides et messages d’erreur) sont écrits dans `inc/inscription.php` et ne se modifient pas dans Gutenberg. Ils vont avec la vérification côté serveur : chaque message correspond à une règle contrôlée par le code, et un champ renommé dans l’éditeur ne serait plus reconnu. Le reste de l’encadré (titre, phrase d’introduction, photo, avantages) reste modifiable dans Gutenberg.
- **Pourquoi.** Créer un compte permet de rattacher le bilan et les défis à une personne (parcours, point 3).

### Accès au questionnaire selon la connexion

- **Quoi.** Le bouton « Découvrir mon impact » mène au Coach (`/coach/`) ; l’ancienne adresse `/impact/` y redirige. Une personne connectée arrive directement au questionnaire ; une personne non connectée est redirigée vers l’inscription. Une personne déjà connectée qui ouvre l’inscription est envoyée au questionnaire.
- **Connecté au site.** Seuls les comptes créés par l’inscription (rôle Abonné) comptent comme « connectés ». Un compte d’équipe qui peut modifier le contenu (administrateur, éditeur, auteur) est traité comme un visiteur non connecté : il voit l’inscription et ne peut pas ouvrir le questionnaire. Pour tester le questionnaire, il faut un compte créé par l’inscription. Si un membre de l’équipe crée un compte alors qu’il est connecté à l’admin, sa session passe sur ce nouveau compte.
- **Comment.** La fonction `eco_controle_acces` (`inc/inscription.php`, action `template_redirect`) vérifie la session avant l’affichage avec `eco_est_connecte_au_site()` : `is_user_logged_in()` et absence du droit `edit_posts`. Le contrôle est fait sur la page `impact` elle-même et non sur le bouton : il s’applique aussi au lien « Impact » du menu et à une adresse tapée directement. L’adresse de retour (`redirect_to`) est limitée au site (`wp_validate_redirect`).
- **Pourquoi.** Le contrôle d’accès reste côté serveur (section 6). Les boutons et liens du contenu Gutenberg n’ont pas à être modifiés.
- **Pages nécessaires.** Les slugs `impact` et `inscription` sont utilisés par le code (constantes `ECO_PAGE_QUESTIONNAIRE` et `ECO_PAGE_INSCRIPTION`). Sur le serveur de l’école, créer la page « Inscription » avec ce slug et y insérer la composition *Éco-citoyen — Inscription*.

## Sprint Week · Connexion

### Page Connexion

- **Quoi.** La page `/connexion/` reprend la maquette « Me connecter » : à gauche la photo et ce que l’on retrouve en se connectant (bilan, défis en cours, progrès), à droite le formulaire (adresse e-mail, mot de passe, case « Rester connecté·e », lien « Mot de passe oublié ? »), le bouton « Me connecter » puis « Créer mon compte ». Dessous viennent les mêmes sections que l’inscription.
- **Comment.**
  - La composition `patterns/eco-connexion.php` (*Éco-citoyen — Connexion*) reprend la structure de l’inscription. Elle garde les classes de l’inscription (`eco-inscription-…`) pour partager la mise en page, et ajoute la classe `eco-connexion` pour ce qui lui est propre.
  - Le formulaire est affiché par le shortcode `[eco_connexion]`, défini dans `inc/connexion.php` (chargé par `functions.php`). Les champs réutilisent la fonction `eco_champ_inscription` avec le contexte `connexion`.
  - Le traitement est fait côté serveur, avant l’affichage (`template_redirect`) : jeton de sécurité (nonce), adresse e-mail valide, mot de passe rempli, puis connexion avec `wp_signon`. « Rester connecté·e » prolonge la session (`remember`).
  - Si l’adresse ou le mot de passe est faux, un seul message général s’affiche, pour ne pas révéler si un compte existe avec cette adresse. L’adresse saisie est conservée, pas le mot de passe.
  - Après la connexion, la personne part vers sa destination (le questionnaire par défaut). Un compte d’équipe (droit `edit_posts`) part vers l’administration. Une personne déjà connectée au site qui ouvre la connexion est envoyée directement au questionnaire.
  - « Mot de passe oublié ? » utilise la page de réinitialisation de WordPress (`wp_lostpassword_url`).
  - Styles : `assets/css/components/connexion.css` complète `inscription.css` (séparateurs, ligne des options, « Pas encore de compte ? »), uniquement avec les valeurs de `theme.json`.
  - La photo vient de la maquette Figma (`assets/img/compte/connexion-maison.webp`, 25 Ko, 574 px de large). Comme pour l’inscription, la remplacer par une image de la médiathèque sur le serveur de l’école.
  - La branche décorative est aussi chargée sur cette page. Les liens « Créer mon compte » et « Me connecter » du pied de page mènent à `/inscription/` et `/connexion/`.
- **Pages nécessaires.** Créer la page « Connexion » avec le slug `connexion` (constante `ECO_PAGE_CONNEXION`), le modèle *Accueil Éco-citoyen — sans titre automatique*, et y insérer la composition *Éco-citoyen — Connexion*.

## Sprint Week · Mon bilan

### Page Mon bilan

- **Quoi.** La page `/bilan/` reprend la maquette « Mon bilan » : score sur 100 dans un anneau, niveau (À améliorer, En bonne voie, Exemplaire) et message, rappel des trois réponses, points forts et points à explorer, puis « À toi de choisir la suite » (Refaire le quiz, Voir mes conseils). Dessous : « Comment est calculé ton bilan ? » et « Nous contacter » sur fond blanc uni, comme dans la maquette.
- **Barème (exemple validé avec l’équipe).**
  - Chaque réponse vaut 100, 50 ou 0 points selon son impact ; le score est la moyenne des trois réponses, arrondie.
  - Trajets courts : vélo ou marche 100, transports en commun 50, voiture 0. Jours par semaine (fréquence du moyen choisi) : pour la voiture, 0 à 1 jour 100, 2 à 3 jours 50, 4 jours ou plus 0 ; pour les transports en commun, le vélo ou la marche, toujours 100. Repas avec viande : 0 à 1 repas 100, 2 à 4 repas 50, 5 repas ou plus 0.
  - Message : 100 « Excellent résultat ! », à partir de 67 « De très bonnes habitudes ! », à partir de 34 « Tu es sur la bonne voie ! », sinon « Des habitudes à améliorer. ». Niveau de l’échelle : Exemplaire à partir de 67, En bonne voie à partir de 34, sinon À améliorer.
  - Points forts et points à explorer : un texte prédéfini par réponse (tableau `eco_bilan_questions()` dans `inc/bilan.php`). Sans point fort : « Tu as encore de belles possibilités de progression. » ; avec un score de 100 : « Continue à maintenir tes bonnes habitudes ! ».
- **Comment.**
  - À la dernière question, `assets/js/impact.js` envoie les trois réponses au serveur avec un jeton de sécurité (nonce transmis par `wp_localize_script`). Les questions masquées sont réactivées juste avant l’envoi, sinon le navigateur n’envoie pas leurs réponses.
  - `inc/bilan.php` vérifie chaque réponse (valeur attendue uniquement), calcule le résultat et l’enregistre dans le compte (méta utilisateur `eco_bilan` : réponses, score, date), puis redirige vers Mon bilan. Le bilan est donc conservé d’une visite à l’autre, comme promis sur la page Inscription.
  - Le résultat est affiché par le shortcode `[eco_bilan]`, inséré dans la composition `patterns/eco-bilan.php` (*Éco-citoyen — Mon bilan*). Le titre, l’introduction, « À toi de choisir la suite » et les cartes restent modifiables dans Gutenberg.
  - Accès : sans compte du site, `/bilan/` renvoie vers l’inscription ; sans questionnaire rempli, vers Mon impact.
  - Styles : `assets/css/components/bilan.css`. Nouvelles valeurs dans `theme.json` sous `settings.custom.bilan` : `taille-anneau`, `epaisseur-anneau` et `largeur-bouton`. L’anneau est un SVG dont le cercle vert utilise `pathLength="100"` : sa longueur visible correspond directement au score.
- **Accessibilité.** Le score est écrit en chiffres à côté de l’anneau (décoratif, `aria-hidden`) ; l’échelle est une liste dont le niveau atteint porte `aria-current`. Les réponses forment une liste de définitions.
- **Pages nécessaires.** La page « Mon bilan » (slug `bilan`, constante `ECO_PAGE_BILAN`) utilise le modèle *Accueil Éco-citoyen — sans titre automatique* et la composition *Éco-citoyen — Mon bilan*.

## Suivi des modifications et vérifications · 12 décembre 2026

### Menu et questionnaire Mon impact

- Le menu de l’en-tête utilise désormais « Accueil », « Mon impact », « Mes conseils », « Mes défis » et « Mes progrès ». Les adresses des rubriques et les classes utilisées pour leurs icônes sont conservées dans `parts/header.html`.
- Le questionnaire comporte trois questions : moyen de transport pour les trajets courts, nombre de jours par semaine où ce moyen de transport est utilisé et nombre de repas avec de la viande par semaine.
- La troisième question est « Combien de repas avec de la viande manges-tu par semaine ? ». Les choix sont « 0 à 1 repas », « 2 à 4 repas » et « 5 repas ou plus » ; le pictogramme est `assets/img/impact/assiette.svg`.
- `patterns/eco-questionnaire.php` fournit les questions et les conseils. `assets/js/impact.js` calcule la progression à partir du nombre de questions : 33 %, 67 %, puis 100 %. La deuxième question mène à la troisième ; seule la dernière propose « Voir mon bilan ».
- L’encadré du questionnaire reçoit une ombre comme les autres surfaces, sans bordure. Le contact de Mon impact conserve un fond blanc uni, sans motif de feuilles.

### Compositions du thème et contenu enregistré dans WordPress

Une composition insérée comme des blocs ordinaires est copiée dans le contenu de la page, en base de données. Modifier le fichier PHP de la composition ne met pas automatiquement cette copie à jour. C’était la cause du questionnaire resté à deux questions et de l’ancienne couleur de la page Connexion.

- **Mon impact, en local :** seul l’ancien bloc HTML du questionnaire a été remplacé par `<!-- wp:pattern {"slug":"eco-citoyen/questionnaire"} /-->`. Cette référence reprend la composition du thème au rendu ; les autres sections de la page ont été conservées. Pour modifier directement ses questions dans Gutenberg, il faudrait remplacer cette référence par des blocs indépendants.
- **Connexion, en local :** la composition corrigée a été réinsérée dans la page. Son encadré principal reste une copie de blocs ; ses sections référencées par `wp:pattern` continuent à lire les compositions du thème. Les six cartes « Pourquoi agir à Bruxelles ? » ont un fond blanc ; la zone « Nous contacter » a un fond blanc avec les feuilles vertes, comme prévu pour Inscription.
- **Sauvegardes :** le contenu antérieur des pages modifiées a été sauvegardé avant remplacement.
- **Déploiement :** Git transporte les fichiers du thème, pas les pages ni les réglages enregistrés dans la base WordPress. Sur le serveur de destination, installer les compositions et choisir les modèles ; remplacer les anciennes copies si nécessaire. Pour Mon impact, conserver les autres sections et remplacer uniquement le questionnaire.

### Pages installées dans WordPress local

| Page | Slug | Modèle | Contenu installé |
| --- | --- | --- | --- |
| Connexion | `connexion` | `eco-accueil` — Accueil Éco-citoyen, sans titre automatique | Composition « Éco-citoyen — Connexion », avec `[eco_connexion]` et les sections partagées |
| Mon bilan | `bilan` | `eco-accueil` — Accueil Éco-citoyen, sans titre automatique | Composition « Éco-citoyen — Mon bilan », avec `[eco_bilan]`, les explications du calcul et le contact |

Les détails du formulaire de connexion et du barème du bilan sont décrits dans les sections Sprint Week correspondantes. L’installation des pages est faite ; elle ne suffit pas à valider tout le parcours connecté.

### Vérifications réalisées

| Élément | Vérification | Résultat observé |
| --- | --- | --- |
| Fichiers du thème | Syntaxe PHP, JavaScript et JSON des fichiers modifiés ; SVG de l’assiette ; contrôle des différences Git | Contrôles réussis avant les commits concernés |
| Questionnaire | Rendu WordPress après remplacement du bloc HTML | Trois questions et les trois propositions sur la viande présentes |
| Connexion | Affichage local de la composition et envoi du formulaire vide | Page affichée ; messages pour l’adresse e-mail et le mot de passe manquants |
| Connexion | Envoi d’identifiants invalides | Message général « L’adresse e-mail ou le mot de passe est incorrect. » |
| Couleurs de Connexion | Lecture des styles calculés et contrôle visuel du contact | Six cartes blanches ; contact blanc avec motif de feuilles |
| Calcul de Mon bilan | Les 27 combinaisons possibles des trois questions | Moyennes arrondies et messages conformes au barème ; listes de points forts et à explorer non vides |
| Accès à Mon bilan | Ouverture de `/bilan/` sans connexion | Redirection vers l’inscription |

### Vérifications restant à faire

- Avec un compte du site, vérifier une connexion réussie et la redirection vers le questionnaire. Vérifier séparément la destination d’un compte d’équipe vers l’administration et le comportement de « Rester connecté·e ».
- Terminer le questionnaire dans le navigateur, contrôler l’arrivée sur Mon bilan, le score, les trois réponses et les textes affichés pour plusieurs combinaisons.
- Vérifier que les réponses et le score sont enregistrés dans le bon compte, puis retrouvés après une nouvelle connexion ; vérifier qu’un compte sans réponses est renvoyé vers Mon impact.
- Contrôler le rendu de Mon bilan sur mobile et ordinateur, le clavier et les lecteurs d’écran. Le contrôle du calcul ne constitue pas un contrôle visuel de cette page.
- Vérifier la réinitialisation du mot de passe et les e-mails sur le serveur de destination. Le lien utilise actuellement la page WordPress, qui n’a pas l’habillage du site.

### État des pull requests au 12 décembre 2026

Les quatre pull requests ci-dessous sont ouvertes et non fusionnées au moment de cette mise à jour. Leur publication ne vaut ni approbation par le binôme ni validation complète du parcours.

| Pull request | Objet | Suite prévue |
| --- | --- | --- |
| [#21](https://github.com/Adam-Boussakour/eco-citoyen/pull/21) | Restauration des contributions documentaires : rôles, section Atelier DFEF, arborescence et titres numérotés | Relecture de la documentation ; conserver ces corrections lors des fusions suivantes |
| [#22](https://github.com/Adam-Boussakour/eco-citoyen/pull/22) | Menu, troisième question et ajustements d’affichage | Première des trois PR fonctionnelles à relire puis fusionner |
| [#23](https://github.com/Adam-Boussakour/eco-citoyen/pull/23) | Connexion et harmonisation des couleurs | Après #22 |
| [#24](https://github.com/Adam-Boussakour/eco-citoyen/pull/24) | Mon bilan et enregistrement des réponses | Après #23 |

Les branches fonctionnelles partagent un historique : l’ordre prévu est #22 → #23 → #24, avec « Create a merge commit » pour conserver les liens entre les commits. L’autre membre relit et approuve avant la fusion, conformément aux conventions du README. Cette mise à jour documentaire ne fusionne aucune PR.

## Sprint Week · Sections communes

### Modèle « Compte Éco-citoyen »

- **Quoi.** Les pages Inscription et Connexion utilisent le modèle `templates/eco-compte.html` (*Compte Éco-citoyen — sections communes*). Le modèle place le contenu de la page (l’encadré « Créer mon compte » ou « Me connecter ») dans l’introduction à fond de feuilles, puis ajoute « Comment ça marche ? », les sections de l’accueil (Qui sommes-nous, Pourquoi agir à Bruxelles ?, Pourquoi nous faire confiance ?) et la section contact « Une question ou besoin d’aide ? ».
- **Pourquoi.** Une composition insérée dans une page y est copiée : chaque page gardait sa propre version des sections du bas, et les copies avaient commencé à diverger (couleur des cartes, titre du contact). Dans un modèle, les compositions sont lues dans les fichiers du thème à chaque affichage : une section commune n’existe plus qu’une fois, est suivie dans Git et se déploie telle quelle sur le serveur de l’école.
- **Comment.** Le contenu de chaque page ne contient plus que son encadré (compositions *Éco-citoyen — Inscription* et *Éco-citoyen — Connexion*). Les sections communes restent les compositions `eco-citoyen/comment-ca-marche`, `eco-citoyen/accueil-sections` et `eco-citoyen/contact`. Le modèle est déclaré dans `theme.json` (`customTemplates`).
- **Attention.** Ne pas modifier ce modèle dans l’Éditeur de site : WordPress en enregistrerait une copie dans la base de données, qui remplacerait le fichier du thème. Les sections communes se modifient dans les fichiers `patterns/`.

### Installation et vérifications du modèle Compte

- Inscription et Connexion utilisent en local le modèle `eco-compte`. Leur contenu a été remplacé par le seul encadré correspondant, après sauvegarde. Aucun modèle n’a été créé dans la base par l’Éditeur de site.
- `eco_render_compte_shortcode` dans `functions.php` exécute les shortcodes Contact Form 7 et `eco_motif` dans les blocs du modèle Compte, hors du filtre `the_content`. Le formulaire Contact reste fonctionnel dans les sections communes.
- Le bouton « Compte » et son groupe ne rétrécissent plus dans l’en-tête ; son texte reste sur une ligne (`white-space: nowrap`).
- Sur le serveur de destination, appliquer le modèle Compte aux deux pages et réinsérer uniquement leur composition d’encadré. Cette migration du contenu et du modèle attribué aux pages est en base WordPress et n’est pas transportée par Git.
- Vérifications locales : Inscription et Connexion contrôlées déconnecté à 375, 768 et 1280 px ; sections communes et formulaire Contact présents une seule fois. Après correction, le bouton Compte reste sur une ligne aux trois largeurs, sans débordement horizontal détecté.
