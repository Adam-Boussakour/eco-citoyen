/* Conseils : textes de l'extension Eco IA passés au tutoiement (liste fournie par functions.php). */
( function ( remplacements ) {
    function corrige( racine ) {
        var marcheur = document.createTreeWalker( racine, NodeFilter.SHOW_TEXT );
        var noeud;
        while ( ( noeud = marcheur.nextNode() ) ) {
            var texte = noeud.nodeValue.replace( /[\u00a0\u202f]/g, ' ' ); // Espaces insécables de l'extension ramenées à des espaces simples pour la comparaison.
            var nouveau = texte;
            for ( var i = 0; i < remplacements.length; i++ ) {
                nouveau = nouveau.split( remplacements[ i ][0] ).join( remplacements[ i ][1] );
            }
            if ( nouveau !== texte ) {
                noeud.nodeValue = nouveau;
            }
        }
        racine.querySelectorAll( 'p' ).forEach( function ( p ) {
            if ( ! p.hidden && 0 === p.textContent.trim().indexOf( 'Vos réponses' ) ) {
                var lien = p.querySelector( 'a.eco-ia-lien-donnees' ); // Le lien « En savoir plus sur vos données » reste visible.
                var cible = document.querySelector( '.eco-coach-confidentialite' );
                if ( lien && cible ) { cible.append( ' ', lien ); }
                p.hidden = true;
            }
        } );
    }
    function demarre() {
        var zone = document.getElementById( 'eco-coach-parcours' ) || document.body;
        corrige( zone );
        new MutationObserver( function () {
            corrige( zone );
        } ).observe( zone, { childList: true, subtree: true, characterData: true } );
    }
    if ( 'loading' === document.readyState ) {
        document.addEventListener( 'DOMContentLoaded', demarre );
    } else {
        demarre();
    }
} )( window.ecoTutoiement || [] );
