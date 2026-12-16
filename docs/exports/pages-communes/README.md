# Pages communes — export Gutenberg

Export des contenus éditoriaux du site Local WP au 13 décembre 2026. Les trois fichiers HTML conservent les commentaires de blocs WordPress originaux. Seul le contenu des pages est exporté : aucun compte, historique, métadonnée d'auteur, dump de base de données ou pièce jointe n'est inclus. L'adresse e-mail publique du projet dans les textes est conservée.

Mise à jour du 16 décembre 2026 : `comment-fonctionne-notre-coach.html` et `mentions-legales-et-credits.html` reprennent le contenu publié sur le site en ligne (mentions d'usage de l'IA, lien ChatGPT, section « Qui contrôle ? »). `donnees-personnelles.html` n'a pas été mis à jour dans ce commit.

| Titre | Slug | État dans Local WP | Modèle |
| --- | --- | --- | --- |
| Données personnelles | \`donnees-personnelles\` | Publié (conservation jusqu’à la fin du projet pédagogique) | \`eco-accueil\` |
| Comment fonctionne notre Coach | \`comment-fonctionne-notre-coach\` | Brouillon | \`eco-accueil\` |
| Mentions légales et crédits | \`mentions-legales-et-credits\` | Publié | \`eco-accueil\` |

## Reproduction sur WordPress

1. Sauvegarder l’instance de destination. Retrouver la page existante, ou en créer une en brouillon si absente. Pour Données personnelles, vérifier si l'ancienne Politique de confidentialité existe avant de créer une page supplémentaire.
2. Dans Gutenberg, ouvrir le menu Options puis Éditeur de code ; copier le contenu du fichier HTML correspondant dans le contenu de la page. Conserver les commentaires de blocs.
3. Régler le titre, le slug et le modèle \`eco-accueil\`, puis retourner à l’éditeur visuel. Vérifier les blocs, les classes \`eco-page-info\`, les shortcodes \`[eco_motif]\` et \`[eco_progres_contact]\` et les styles de la version cible. Le contenu est versionné ici, mais aucun déploiement automatique n'est réalisé par ce commit.
4. La durée de conservation a été confirmée : jusqu’à la fin du projet pédagogique, puis suppression. Valider le contenu du Coach et les mentions légales. Publier après validation, contrôler les liens du pied de page et la navigation.

La quatrième page commune, Contact, est encore un brouillon avec des espaces réservés dans l'export source. Elle n'est pas incluse dans cette sauvegarde ciblée des trois pages demandées.
