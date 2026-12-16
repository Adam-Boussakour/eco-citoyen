/* Connexion perdue : message clair et bouton « Réessayer » (Coach et Conseils).
 * Sans réseau, le site ne peut joindre ni le serveur ni l'IA : c'est une limite connue,
 * le plan B (version sans IA) ne prend le relais que si l'IA ne répond pas. */
(function () {
  const TEXTE = 'Connexion perdue. Vérifie ton réseau, puis réessaie.';
  window.ecoConnexion = {
    // navigator.onLine vaut false quand l'appareil n'a plus de réseau (wifi coupé, mode avion).
    perdue: () => navigator.onLine === false,
    afficher(zone, reessayer) {
      if (!zone) return;
      const bouton = document.createElement('button');
      bouton.type = 'button';
      bouton.className = 'wp-element-button eco-bouton-reessayer';
      bouton.textContent = 'Réessayer';
      bouton.addEventListener('click', () => {
        if (navigator.onLine === false) { bouton.blur(); return; } // toujours hors ligne : le message reste
        zone.hidden = true;
        zone.replaceChildren();
        reessayer();
      });
      zone.replaceChildren(document.createTextNode(TEXTE + ' '), bouton);
      zone.hidden = false;
      zone.scrollIntoView({ block: 'nearest' });
    },
  };
})();
