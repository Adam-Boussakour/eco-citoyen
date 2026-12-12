# eco-citoyen

## Concept et public

Création d’un site permettant aux citoyens d’évaluer leur impact écologique. Le site vise les jeunes de **16 à 30 ans** qui cherchent à améliorer leur impact écologique.

## Équipe et répartition des tâches

| Personne | Rôle principal | Tâches | GitHub |
| --- | --- | --- | --- |
| Adam | Chef de projet / UX-UI | Organisation du projet, répartition des tâches, suivi de l’avancement, wireframes, design system | [Adam-Boussakour](https://github.com/Adam-Boussakour) |
| Mohamed | Designer / Contenu | Moodboard, identité visuelle, recherche de contenus, rédaction, aide à la conception des interfaces | [Moha-Mad-19](https://github.com/Moha-Mad-19) |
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
