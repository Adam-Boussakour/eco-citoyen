# Éco-citoyen — équipe 11 (ISFSC)

Site pédagogique destiné aux jeunes de 16 à 30 ans, pour comprendre leurs habitudes de mobilité et d’alimentation et agir progressivement, sans jugement.

**Site en ligne : [ecocitoyen.emu.isfsc.be](https://ecocitoyen.emu.isfsc.be/).** Ce dépôt versionne le thème enfant de Twenty Twenty-Five. La base de données du site, ses comptes, ses médias et les réglages des extensions ne sont pas inclus. Une PR fusionnée ne constitue pas un déploiement.

## Parcours final

Accueil → Créer un compte / Connexion → Coach (3 questions) → Bilan sur 100 → Mes conseils personnalisés (Eco IA ou mode sans IA) → Défis → Détail → Mes défis en cours → Progrès / Historique → Compte.

Quatre défis courts, indépendants du type de bilan, rapportent chacun 10 points à leur réalisation complète (score affiché plafonné à 100). L’espace personnel est protégé côté serveur ; les utilisateurs sont des abonnés WordPress, distincts des comptes de l’équipe. Le public peut consulter les pages d’information et le formulaire de contact sans compte.

## Équipe et répartition des tâches

| Personne | Rôle principal | Tâches | GitHub |
| --- | --- | --- | --- |
| Adam | Chef de projet / UX-UI | Organisation du projet, développement web, suivi de l’avancement, wireframes, design system | [Adam-Boussakour](https://github.com/Adam-Boussakour) |
| Mohamed | Designer / Contenu | Moodboard, identité visuelle, recherche de contenus, rédaction cahier des charges, aide à la conception des interfaces | [Moha-Mad-19](https://github.com/Moha-Mad-19) |
| Ensemble | Conception & validation | Brainstorming, choix graphiques, tests, corrections, préparation de la présentation finale | Adam et Mohamed |
| Professeur | Enseignant | Suivi pédagogique |  |

## Outils et dépendances

- **WordPress en ligne** à l’ISFSC ; Local WP pour les essais isolés avant déploiement.
- Thème parent **Twenty Twenty-Five**, thème enfant **Éco-Citoyen**, éditeur de blocs Gutenberg et compositions.
- **Eco IA** : module pédagogique installé et configuré sur le site en ligne ; catalogue et questionnaire CSV, Claude (Anthropic), plan B sans IA. Ne pas remplacer ses réglages à partir d'une ancienne installation locale.
- **Contact Form 7** : formulaire « Contact Éco-citoyen », configuration d'envoi dans WordPress.
- **Figma** : maquettes et icônes ; **ChatGPT** : illustrations générées ; **GitHub** et **VS Code** : gestion du code et des tâches.
- Node.js pour les tests du dépôt ; PHP et environnement WordPress pour la recette complète.

## Arborescence

```text
eco-citoyen/
├── style.css                 Identité du thème et parent
├── theme.json                Tokens et styles globaux
├── functions.php             Rendu, styles, coach, défis, progrès, compte
├── inc/
│   ├── comptes.php            Sessions, profil, métadonnées, suppression
│   ├── inscription.php       Inscription et protection des routes
│   ├── connexion.php         Connexion et récupération du mot de passe
│   ├── bilan.php             Questions, barème et calcul du bilan
│   └── optimisation.php      Images, sémantique, métadonnées et cache
├── parts/                    En-tête et pied de page
├── templates/                Modèles Accueil et inscription/connexion
├── patterns/                 Compositions Gutenberg réutilisables
├── assets/
│   ├── css/components/       Styles des composants et des pages
│   ├── js/                   Questionnaire, conseils, défis, navigation, animations
│   ├── fonts/                Nunito et Inter (WOFF2)
│   └── img/                  Illustrations WebP et icônes SVG
├── tests/                    Tests Node.js (JavaScript et contrats statiques)
└── docs/                     Fiche technique, recettes et exports historiques
```

## Conventions

- Ne pas travailler directement dans `main`.
- Une tâche = une issue et une branche `feature/nom-de-la-tache`.
- Noms des branches en minuscules, sans espace ni accent.
- Messages de commits explicites en français, par exemple `Ajout de la section presentation`.
- Ouvrir une pull request vers `main`, avec une description des changements et des vérifications.
- L’autre membre relit et approuve avant la fusion. L’auteur ne valide pas lui-même sa PR.

Ne jamais committer de mots de passe, clés API, données d'utilisateurs, sauvegardes de base de données ou captures non anonymisées. Vérifier les accès des enseignants au dépôt : [issue #2](https://github.com/Adam-Boussakour/eco-citoyen/issues/2).

## Installation, vérifications et remise DFEF #4

- [Fiche technique finale](docs/fiche-technique.md) : où modifier chaque partie, fonctionnement des comptes, du bilan, de l'IA et des défis.
- [Déploiement et recette](docs/deploiement-et-recette.md) : sauvegardes, installation du thème, tests de bout en bout, mesures et retour arrière.
- Recettes des corrections : [lot 1 responsive/clavier](docs/recette-dfef-4.md), [lot 2 données/IA](docs/recette-dfef-4-lot-2.md), [lot 3 micro-interactions](docs/recette-dfef-4-lot-3.md), [lot 4 optimisation](docs/recette-dfef-4-lot-4.md).
- [Exports des pages communes](docs/exports/pages-communes/README.md) et [instructions historiques](docs/installation-accueil.md) : références de contenu, pas des sauvegardes complètes ni des instructions de mise en production.

Depuis la racine du dépôt, exécuter :

```sh
node --test tests/*.test.cjs
find . -type f -name '*.php' -not -path './.git/*' -exec php -l {} \;
```

Les tests Node.js ne remplacent ni l'exécution PHP/WordPress ni la recette dans un vrai navigateur. Les scores Lighthouse de référence du 16 décembre 2026 sont antérieurs au déploiement des corrections DFEF : consulter les recettes pour les preuves et les limites. Aucun résultat après optimisation n'est annoncé avant mesure réelle.
