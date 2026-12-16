/**
 * Branche décorative de l'accueil : part du bas de l'introduction, passe derrière
 * la photo du potager puis dessine un S derrière les cartes de « Pourquoi agir à Bruxelles ? ».
 * Elle se dessine au défilement. Pour la retirer : supprimer ce fichier et son enqueue dans functions.php.
 */
( function () {
	const section = document.querySelector( '.eco-accueil-a-propos' );
	if ( ! section ) {
		return;
	}

	const NS = 'http://www.w3.org/2000/svg';
	// Même feuille que le logo et le motif du thème (contour + nervure).
	const FEUILLE = 'M4 20C0 8 10 3 21 3C21 15 15 23 4 20ZM4 20L17 7';
	const mouvement = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	const grandEcran = window.matchMedia( '(min-width: 48rem)' );

	const svg = document.createElementNS( NS, 'svg' );
	svg.setAttribute( 'class', 'eco-branche' );
	svg.setAttribute( 'aria-hidden', 'true' );
	svg.setAttribute( 'focusable', 'false' );
	const tige = document.createElementNS( NS, 'path' );
	tige.setAttribute( 'class', 'eco-branche-tige' );
	const groupeFeuilles = document.createElementNS( NS, 'g' );
	svg.append( tige, groupeFeuilles );
	section.prepend( svg );

	let longueur = 0;
	let feuilles = [];
	let dernierVisible = null;
	let derniereTaille = '';
	let reconstruction = null;

	function centre( el, base ) {
		const r = el.getBoundingClientRect();
		return { x: r.left - base.left + r.width / 2, y: r.top - base.top + r.height / 2, haut: r.top - base.top, bas: r.bottom - base.top, gauche: r.left - base.left, largeur: r.width };
	}


	// Catmull-Rom centripète convertie en courbes de Bézier : passe par chaque point
	// avec des virages réguliers, sans boucle ni angle.
	function courbeLisse( pts ) {
		const P = [
			[ 2 * pts[ 0 ][ 0 ] - pts[ 1 ][ 0 ], 2 * pts[ 0 ][ 1 ] - pts[ 1 ][ 1 ] ],
			...pts,
			[ 2 * pts[ pts.length - 1 ][ 0 ] - pts[ pts.length - 2 ][ 0 ], 2 * pts[ pts.length - 1 ][ 1 ] - pts[ pts.length - 2 ][ 1 ] ],
		];
		const dist = ( a, b ) => Math.max( 1e-6, Math.sqrt( Math.hypot( b[ 0 ] - a[ 0 ], b[ 1 ] - a[ 1 ] ) ) );
		let d = `M ${ pts[ 0 ][ 0 ] } ${ pts[ 0 ][ 1 ] }`;
		for ( let i = 1; i < P.length - 2; i++ ) {
			const [ p0, p1, p2, p3 ] = [ P[ i - 1 ], P[ i ], P[ i + 1 ], P[ i + 2 ] ];
			const d1 = dist( p0, p1 );
			const d2 = dist( p1, p2 );
			const d3 = dist( p2, p3 );
			const b1 = [ 0, 1 ].map( ( k ) => ( d1 * d1 * p2[ k ] - d2 * d2 * p0[ k ] + ( 2 * d1 * d1 + 3 * d1 * d2 + d2 * d2 ) * p1[ k ] ) / ( 3 * d1 * ( d1 + d2 ) ) );
			const b2 = [ 0, 1 ].map( ( k ) => ( d3 * d3 * p1[ k ] - d2 * d2 * p3[ k ] + ( 2 * d3 * d3 + 3 * d3 * d2 + d2 * d2 ) * p2[ k ] ) / ( 3 * d3 * ( d3 + d2 ) ) );
			d += ` C ${ b1[ 0 ] } ${ b1[ 1 ] }, ${ b2[ 0 ] } ${ b2[ 1 ] }, ${ p2[ 0 ] } ${ p2[ 1 ] }`;
		}
		return d;
	}

	function construire() {
		// Lectures d'abord, écritures ensuite : aucune modification du DOM avant la
		// dernière mesure, pour éviter les recalculs de mise en page forcés.
		const base = section.getBoundingClientRect();
		const cartes = section.querySelectorAll( '.eco-accueil-carte' );
		const image = section.querySelector( '.eco-accueil-potager' );

		// Même point de rupture que le CSS du thème (48rem) : la branche est masquée sur mobile.
		if ( ! image || cartes.length < 6 || ! grandEcran.matches ) {
			derniereTaille = '';
			svg.style.display = 'none';
			longueur = 0;
			return;
		}

		// Même taille qu'au dernier tracé : rien à reconstruire.
		const taille = `${ Math.round( base.width ) }x${ Math.round( base.height ) }`;
		if ( taille === derniereTaille && longueur ) {
			dessiner();
			return;
		}

		const img = centre( image, base );
		img.droite = img.gauche + img.largeur;
		const c1 = centre( cartes[ 0 ], base );
		const c2 = centre( cartes[ 1 ], base );
		const c3 = centre( cartes[ 2 ], base );
		const c4 = centre( cartes[ 3 ], base );
		const c5 = centre( cartes[ 4 ], base );
		const c6 = centre( cartes[ 5 ], base );

		derniereTaille = taille;
		svg.setAttribute( 'viewBox', `0 0 ${ base.width } ${ base.height }` );
		svg.style.display = '';

		const gauche = Math.max( 16, c1.gauche - 45 );
		const droite = Math.min( base.width - 16, c3.gauche + c3.largeur + 45 );
		const rangee1 = c1.y + 30;
		const rangee2 = c4.bas - 35;

		// Points de passage du tracé ; la courbe lisse qui les relie est calculée plus bas.
		const points = [
			[ img.gauche + img.largeur * 0.35, -10 ], // bas de l'introduction
			[ img.gauche + img.largeur * 0.4, img.y ], // derrière la photo
			[ img.droite + 40, img.bas - 10 ], // ressort en bas à droite de l'image
			[ droite, c1.haut + 40 ], // marge de droite
			[ droite - 20, rangee1 + 20 ], // virage en bas à droite
			[ c2.x, rangee1 - 15 ], // derrière la 1re rangée, vers la gauche
			[ gauche, ( c1.bas + c4.haut ) / 2 + 20 ], // marge de gauche
			[ c4.x, rangee2 ], // derrière la 2e rangée, vers la droite
			[ c5.x + c5.largeur * 0.35, rangee2 + 5 ],
			[ c6.gauche + c6.largeur * 0.55, base.height + 6 ], // vers la section suivante
		];
		const d = courbeLisse( points );
		tige.setAttribute( 'd', d );
		longueur = tige.getTotalLength();
		dernierVisible = null;
		tige.style.strokeDasharray = longueur;

		groupeFeuilles.replaceChildren();
		feuilles = [];
		const pas = 90;
		for ( let l = 30, i = 0; l < longueur - 40; l += pas, i++ ) {
			const p = tige.getPointAtLength( l );
			const q = tige.getPointAtLength( Math.min( l + 1, longueur ) );
			const angle = ( Math.atan2( q.y - p.y, q.x - p.x ) * 180 ) / Math.PI;
			const cote = i % 2 ? 1 : -1;
			const g = document.createElementNS( NS, 'g' );
			g.setAttribute( 'transform', `translate(${ p.x } ${ p.y }) rotate(${ angle + cote * 45 + 45 })` );
			const f = document.createElementNS( NS, 'path' );
			f.setAttribute( 'd', FEUILLE );
			f.setAttribute( 'transform', 'scale(1.4) translate(-4 -20)' );
			f.setAttribute( 'class', 'eco-branche-feuille' + ( i % 3 === 2 ? ' eco-branche-feuille--claire' : '' ) );
			g.append( f );
			groupeFeuilles.append( g );
			feuilles.push( { el: f, position: l, visible: false } );
		}
		dessiner();
	}

	function dessiner() {
		if ( ! longueur ) {
			return;
		}
		let progres = 1;
		if ( ! mouvement.matches ) {
			const r = section.getBoundingClientRect();
			progres = ( window.innerHeight * 0.8 - r.top ) / r.height;
			progres = Math.max( 0, Math.min( 1, progres ) );
		}
		const visible = longueur * progres;
		// Eviter de redessiner le SVG lorsque la section est entièrement au-dessus
		// ou au-dessous de la fenêtre, ou si la valeur n'a pas changé.
		if ( visible === dernierVisible ) return;
		dernierVisible = visible;
		tige.style.strokeDashoffset = longueur - visible;
		feuilles.forEach( ( f ) => {
			const actif = f.position <= visible;
			if ( f.visible !== actif ) {
				f.visible = actif;
				f.el.classList.toggle( 'is-visible', actif );
			}
		} );
	}

	let attente = null;
	window.addEventListener( 'scroll', () => {
		if ( attente !== null || mouvement.matches || ! longueur ) {
			return;
		}
		attente = requestAnimationFrame( () => {
			attente = null;
			dessiner();
		} );
	}, { passive: true } );
	// Prendre en compte une préférence système modifiée sans recharger la page.
	mouvement.addEventListener( 'change', dessiner );

	// Un seul tracé par image affichée, même si plusieurs redimensionnements arrivent
	// (chargement différé des images, polices, barre de navigation).
	function planifier() {
		if ( reconstruction !== null ) {
			return;
		}
		reconstruction = requestAnimationFrame( () => {
			reconstruction = null;
			construire();
		} );
	}

	function demarrer() {
		grandEcran.addEventListener( 'change', construire );
		new ResizeObserver( planifier ).observe( section );
		window.addEventListener( 'load', planifier );
		construire();
	}

	// La section est sous la ligne de flottaison : la branche n'est tracée qu'à
	// l'approche de la section, pas pendant le chargement de la page.
	if ( 'IntersectionObserver' in window ) {
		const approche = new window.IntersectionObserver( ( entrees ) => {
			if ( entrees.some( ( e ) => e.isIntersecting ) ) {
				approche.disconnect();
				demarrer();
			}
		}, { rootMargin: '300px 0px' } );
		approche.observe( section );
	} else {
		demarrer();
	}
} )();
