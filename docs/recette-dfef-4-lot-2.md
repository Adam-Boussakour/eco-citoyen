# Recette DFEF #4 — lot 2 : données et intégration Eco IA

Issue [#71](https://github.com/Adam-Boussakour/eco-citoyen/issues/71), 16 décembre 2026.

## Échanges de données contrôlés

Le thème enfant envoie le bilan et les défis à WordPress sur la même origine. Le bilan ne contacte pas Claude : il poste les trois réponses et le nonce à `admin-ajax.php` avec l'action `eco_coach_bilan`. WordPress contrôle la session, le nonce et les valeurs autorisées, calcule le score, enregistre le bilan, puis renvoie son HTML. Les défis postent le nonce, l'identifiant du défi et les numéros des étapes cochées à la page `mes-defis-en-cours`. Le serveur valide les étapes et conserve la progression du membre ; la récompense est calculée côté serveur.

| État | Défi : enregistrement des étapes | Bilan |
| --- | --- | --- |
| Chargement | « Enregistrement… », `aria-busy` ; verrouillage des cases pendant la validation finale | « Calcul en cours… », `aria-busy` ; réponses et retour verrouillés |
| Chargé | « Étapes enregistrées. », ou confirmation des 10 points quand le serveur confirme la fin | Affichage du HTML non vide reçu en succès ; focus du titre du bilan |
| Vide | 0 étape cochée : progression vide enregistrée et message explicite. Après le dernier défi, retour à l'état vide rendu côté PHP (« Aucun défi en cours »). | Pas de requête sans réponse ; sur Conseils, le PHP propose de faire le questionnaire si aucun bilan n'existe. Un HTML vide en réponse à un calcul est une erreur, pas un bilan valide. |
| Erreur | Session expirée, réseau ou réponse invalide : message lisible, cases de nouveau utilisables et bouton de relance | Message contextualisé, retour et relance réactivés, choix conservés |

Les changements rapides des étapes sont sérialisés ; le dernier choix est envoyé après la requête en cours. La dernière étape pouvant attribuer définitivement des points, les cases sont verrouillées une fois son envoi commencé. Aucun changement de barème ni de données stockées. Le retour à la liste vide se base sur le nombre de défis actifs déclaré par le serveur, pas sur le nombre de cartes affichées dans la fenêtre.

La page Conseils affiche aussi un message explicite si le formulaire de l'extension Eco IA manque ou ne peut pas être utilisé ; elle n'invente pas de conseils de secours. La demande répétée reste déléguée au bouton du module.

## Contrôle de code et données personnelles

- Relecture de `functions.php` : `eco_coach_ai_inputs()` traduit uniquement les trois réponses vers q1, q2, q3 ; aucun nom ni e-mail dans cette configuration du thème.
- Les objets JavaScript `ecoCoachConfig` et `ecoConseilsConfig` transportent respectivement URL/nonce/réponses enregistrées et URL des ressources/entrées du coach/indicateur de demande. Le nonce WordPress n'est pas une clé de fournisseur d'IA.
- Recherche statique de motifs usuels de clés privées et clés d'API (Anthropic, GitHub, AWS et clés PEM) dans les scripts, le PHP du thème, le README et le .gitignore : aucun résultat. La configuration locale est exclue par .gitignore. Ce contrôle n'inclut ni l'historique Git, ni les fichiers d'une extension installée, ni les paramètres privés du serveur ; il ne constitue donc pas une preuve d'absence de tout secret.
- Le code du module Eco IA n'est pas dans ce dépôt de thème. La requête réelle `/eco/v1/ia`, son payload complet, le délai de secours et la validation enseignante du contrat restent à contrôler sur WordPress.

## Cas limite du tour 2 (S10) : vélo ou marche

Les deux CSV nommés « Coach-questions-Equipe-11-corrige.csv » et « Coach-base-Equipe-11-corrige.csv », datés du 15 décembre, confirment la cause dans les données : le filtre q1 a une seule valeur `velo-ou-marche`. La fiche 5 « Garder son vélo en bon état » conserve cette valeur et la fiche 7 « Combiner transports et marche » accepte `transports-en-commun; velo-ou-marche`. Même sans IA, ces deux fiches peuvent donc être retenues alors que le visiteur marche à pied et ne possède pas de vélo. Le niveau Prudent ne change pas cette règle.

Piste étudiée : séparer `velo` et `marche`, réserver la fiche 5 à `velo` et la fiche 7 à `transports-en-commun`. Elle ferait passer le questionnaire de 27 à 36 combinaisons. Elle exige de mettre à jour le questionnaire WordPress, la conversion des réponses vers Eco IA, les textes du bilan, les CSV et de gérer les anciens bilans portant `marche-velo`. Il faudrait également des fiches de mobilité réellement adaptées à la marche.

**Décision de l'équipe pour cette livraison : conserver le questionnaire actuel et documenter la limite.** Le barème, les anciennes données et la version du module ne changent pas. Ne pas présenter le cas limite comme corrigé. Les copies CSV consultées ne prouvent pas à elles seules la configuration exacte importée sur le serveur en ligne.

## Résultats automatisés locaux

`node --test tests/*.test.cjs` : 15 tests réussis, dont 10 nouveaux :
- Calcul du bilan : verrouillage, retour neutralisé et succès ; JSON vide, réponse non valide, session expirée, erreur réseau et relance ; absence de réponse.
- Étapes : chargement, succès, zéro étape ; enchaînement rapide des cases ; validation finale et redirection ; présence d'un autre défi ; erreur de session/JSON/réseau et relance.
- Conseils : extension absente et état sans bilan.

Les cinq tests du lot 1 passent toujours. Les réponses et le DOM sont simulés. Aucun compte réel, base WordPress ou service IA n'a été sollicité par ces tests.

## Recette à effectuer sur l'installation de test, puis sur le site en ligne

1. Avec un compte de test, ouvrir Coach, répondre aux trois questions, vérifier le chargement, essayer de revenir pendant la sauvegarde, puis vérifier le score et les réponses dans le bilan. Déclencher une coupure réseau avant l'envoi et contrôler la relance.
2. Démarrer un défi, cocher une étape, la décocher, puis recharger pour vérifier le zéro enregistré. Cocher rapidement les autres étapes, observer l’enregistrement puis valider le dernier défi. Vérifier la confirmation, l'état vide si aucun autre défi actif, et les compteurs dans Progrès. Utiliser uniquement des comptes de test.
3. Sur Conseils, ouvrir les outils de développement (Réseau et Console). Sur la requête du module `/eco/v1/ia`, contrôler dans cet environnement que seuls les champs nécessaires au conseil sont transmis ; vérifier la réponse, les statuts, et l'absence de clé du fournisseur dans le client. Masquer tous les identifiants, cookies, nonces et données de compte dans les preuves.
4. Via le mode sans IA prévu dans le module, refaire le cas normal et le cas limite S10. Comparer les fiches du plan B. Dans une installation de test isolée, utiliser une réponse simulée ou un réglage prévu par l'extension pour provoquer le délai et la fiche inexistante/désactivée, sans consommer d'appel Claude si possible. Vérifier que le secours est affiché et signalé comme tel. Ne pas modifier le service IA en production pour simuler une panne.
5. Conserver les captures/mesures et faire valider le contrat par l'enseignante. Ne pas clore #71 tant que ces vérifications manquent.

Aucun changement de prompt, de CSV, de module Eco IA ni de configuration de production dans cette PR.
