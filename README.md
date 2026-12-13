# eco-citoyen

## Concept et public

Création d’un site permettant aux citoyens d’évaluer leur impact écologique. Le site vise les jeunes de **16 à 30 ans** qui cherchent à améliorer leur impact écologique.

## Équipe et répartition des tâches

| Personne | Rôle principal | Tâches | GitHub |
| --- | --- | --- | --- |
| Adam | Chef de projet / UX-UI | Organisation du projet, développement web, suivi de l’avancement, wireframes, design system | [Adam-Boussakour](https://github.com/Adam-Boussakour) |
| Mohamed | Designer / Contenu | Moodboard, identité visuelle, recherche de contenus, rédaction cahier des charges, aide à la conception des interfaces | [Moha-Mad-19](https://github.com/Moha-Mad-19) |
| Ensemble | Conception & validation | Brainstorming, choix graphiques, tests, corrections, préparation de la présentation finale | Adam et Mohamed |
| Professeur | Enseignant | Suivi pédagogique |  |


## Outils

- **WordPress**, installé en local.
- **GitHub**, pour le dépôt, les branches, les commits, les pull requests, les issues et le tableau Projects.
- **Visual Studio Code**, pour modifier les fichiers.

## Arborescence du thème enfant

```text
eco-citoyen/
├── .gitignore
├── README.md
├── style.css
├── functions.php
├── theme.json
├── inc/                   # Inscription, connexion, accès au questionnaire et calcul du bilan (PHP)
├── parts/                 # En-tête et pied de page
├── templates/             # Modèles Accueil et Compte (sections communes)
├── patterns/              # Compositions (accueil, étapes, contact, questionnaire, inscription)
├── docs/                  # Fiche technique du projet
└── assets/
    ├── css/
    │   └── components/     # Carte, introduction, en-tête, pied de page, formulaires et inscription
    ├── js/                 # Scripts du questionnaire et de la branche décorative
    ├── fonts/              # Nunito et Inter au format WOFF2
    └── img/                # dont compte/ : photo de la page Inscription
```

## Conventions

- Ne pas travailler directement dans `main`.
- Une tâche = une issue et une branche `feature/nom-de-la-tache`.
- Noms des branches en minuscules, sans espace ni accent.
- Messages de commits explicites en français, par exemple `Ajout de la section presentation`.
- Ouvrir une pull request vers `main`, avec une description des changements et des vérifications.
- L’autre membre relit et approuve avant la fusion. L’auteur ne valide pas lui-même sa PR.

## Atelier DFEF #3/4 — socle graphique, Accueil et Mon impact

Cette livraison couvre le socle graphique, la page Accueil et le questionnaire de Mon impact. La page Mon bilan est en place pour la redirection du quiz.

- `theme.json` : palette, typographies, espacements et tokens des composants.
- `assets/css/components/card.css` : cartes, grille, survol, focus et centrage de la dernière carte en tablette.
- `assets/css/components/hero.css` : introduction, bouton principal et image responsive.
- `assets/css/components/site-chrome.css` : en-tête, barre de navigation fixe en bas sur mobile et pied de page.
- `assets/css/components/commun.css` regroupe le motif, le surtitre et la carte blanche.
- `assets/css/components/accueil.css` organise les sections de la page Accueil.
- `assets/css/components/form.css` met en forme les champs du formulaire de contact.
- `assets/css/components/impact.css` met en page le questionnaire et son panneau d’aide.
- `assets/css/components/parcours.css` et `coach.css` : mise en page du parcours membre et présentation des conseils du Coach.
- `assets/css/components/defis.css`, `defis-suivi.css` et `defis-en-cours.css` : pages Défis, Détail du défi et Mes défis en cours.
- `assets/css/components/progres.css`, `progres-historique.css` et `compte.css` : pages Progrès, Historique des défis et Compte.
- Ces huit feuilles sont chargées par `eco_enqueue_parcours_styles` (`functions.php`), uniquement sur les pages qui les utilisent.
- `assets/js/impact.js` gère la progression du quiz, le focus et la redirection vers Mon bilan.
- `functions.php` : chargement des styles des composants et marquage du lien de navigation actif.
- `patterns/eco-accueil-introduction.php`, `patterns/eco-accueil-sections.php` et `patterns/eco-etapes.php` fournissent les compositions d’introduction, de présentation et d’étapes.
- `patterns/eco-contact.php` et `patterns/eco-questionnaire.php` fournissent le formulaire de contact et le questionnaire de Mon impact.
- `templates/eco-accueil.html` : modèle de l’Accueil sans titre automatique.
- `parts/header.html` et `parts/footer.html` : parties de modèle communes.
- `assets/img/accueil-velo.webp` et `assets/img/accueil/potager.webp` sont les images optimisées de l’Accueil, chacune avec un texte alternatif.
- `docs/fiche-technique.md` : fiche technique du projet et choix des ateliers.

Voir les [instructions d’installation et de reproduction des pages](docs/installation-accueil.md).
Les deux pages ont été vérifiées en local à 375, 768 et 1280 px. Les captures et la relecture de la pull request font partie de la remise.
