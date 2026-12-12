/**
 * Duco front end: header state, current-section nav, Plates lightbox.
 * No dependencies. Everything degrades to a plain page without JS.
 */
( () => {
	const t = Object.assign(
		{
			viewer: 'Fotoviewer',
			close: 'Sluiten',
			prev: 'Vorige',
			next: 'Volgende',
			prevPhoto: 'Vorige foto',
			nextPhoto: 'Volgende foto',
			viewLarge: 'Groter bekijken:',
			count: '%1$s van %2$s',
		},
		window.ducoL10n || {}
	);
	const esc = ( s ) => String( s ).replace( /[&<>"]/g, ( c ) => ( { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[ c ] ) );
	const reduceMotion = () => matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* Header goes solid once past the hero. */
	const header = document.querySelector( '.duco-header' );
	const hero = document.querySelector( '.duco-hero' );
	if ( header && hero && 'IntersectionObserver' in window ) {
		new IntersectionObserver(
			( [ en ] ) => header.classList.toggle( 'is-solid', ! en.isIntersecting ),
			{ rootMargin: '-64px 0px 0px 0px' }
		).observe( hero );
	}

	/* Mark the current section in the nav (one-page links only). */
	const links = [ ...document.querySelectorAll( '.duco-nav a[href*="#"]' ) ].filter(
		( a ) => a.pathname === location.pathname && a.hash
	);
	const sections = links.map( ( a ) => document.getElementById( decodeURIComponent( a.hash.slice( 1 ) ) ) ).filter( Boolean );
	if ( sections.length && 'IntersectionObserver' in window ) {
		const obs = new IntersectionObserver(
			( ents ) => ents.forEach( ( en ) => {
				if ( ! en.isIntersecting ) return;
				links.forEach( ( a ) => ( a.hash === '#' + en.target.id ? a.setAttribute( 'aria-current', 'true' ) : a.removeAttribute( 'aria-current' ) ) );
			} ),
			{ rootMargin: '-45% 0px -50% 0px' }
		);
		sections.forEach( ( s ) => obs.observe( s ) );
	}

	/* Plates lightbox: one per gallery. */
	document.querySelectorAll( '[data-duco-plates]' ).forEach( ( gallery ) => {
		const plates = [ ...gallery.querySelectorAll( '.duco-plate' ) ].sort(
			( a, b ) => +a.dataset.plate - +b.dataset.plate
		);
		if ( ! plates.length ) return;

		const data = plates.map( ( fig ) => {
			const img = fig.querySelector( 'img' );
			const cap = fig.querySelector( '.duco-plate__caption' );
			const frame = fig.querySelector( '.duco-frame' );
			return {
				fig,
				img,
				cap: cap ? cap.textContent.trim() : '',
				frame: frame ? frame.textContent.trim() : '',
			};
		} );

		const lb = document.createElement( 'dialog' );
		lb.className = 'duco-lb';
		lb.setAttribute( 'aria-label', t.viewer );
		lb.innerHTML = `
			<div class="duco-lb__inner">
				<div class="duco-lb__top">
					<span class="duco-frame" data-count></span>
					<button class="duco-icon-btn" type="button" data-close>${ esc( t.close ) }</button>
				</div>
				<div class="duco-lb__strip" tabindex="0"></div>
				<div class="duco-lb__bot">
					<p class="duco-lb__cap" data-cap></p>
					<div class="duco-lb__nav">
						<button class="duco-icon-btn" type="button" data-prev aria-label="${ esc( t.prevPhoto ) }">${ esc( t.prev ) }</button>
						<button class="duco-icon-btn" type="button" data-next aria-label="${ esc( t.nextPhoto ) }">${ esc( t.next ) }</button>
					</div>
				</div>
			</div>`;
		const strip = lb.querySelector( '.duco-lb__strip' );
		const capEl = lb.querySelector( '[data-cap]' );
		const countEl = lb.querySelector( '[data-count]' );

		data.forEach( ( d ) => {
			const f = document.createElement( 'figure' );
			const im = document.createElement( 'img' );
			im.src = d.img.currentSrc || d.img.src;
			if ( d.img.srcset ) {
				im.srcset = d.img.srcset;
				im.sizes = '100vw';
			}
			im.alt = d.img.alt;
			im.loading = 'lazy';
			im.decoding = 'async';
			f.appendChild( im );
			strip.appendChild( f );
		} );
		document.body.appendChild( lb );

		let cur = 0;
		let opener = null;
		const label = ( i ) => {
			cur = i;
			capEl.textContent = data[ i ].cap;
			countEl.textContent = `${ data[ i ].frame }  ·  ` + t.count.replace( '%1$s', i + 1 ).replace( '%2$s', data.length );
		};
		const go = ( i, smooth = true ) => {
			i = ( i + data.length ) % data.length;
			strip.children[ i ].scrollIntoView( {
				behavior: smooth && ! reduceMotion() ? 'smooth' : 'auto',
				block: 'nearest',
				inline: 'center',
			} );
			label( i );
		};
		const open = ( i ) => {
			opener = document.activeElement;
			if ( lb.showModal ) lb.showModal();
			else lb.setAttribute( 'open', '' );
			strip.querySelectorAll( 'img' ).forEach( ( im ) => ( im.loading = 'eager' ) );
			requestAnimationFrame( () => go( i, false ) );
			lb.querySelector( '[data-close]' ).focus();
		};
		const close = () => ( lb.close ? lb.close() : lb.removeAttribute( 'open' ) );

		// Wrap each photo in a button that opens the viewer.
		data.forEach( ( d, i ) => {
			const btn = document.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'duco-plate__open';
			btn.setAttribute( 'aria-label', t.viewLarge + ' ' + ( d.cap || d.img.alt || d.frame ) );
			const target = d.img.closest( 'a' ) || d.img;
			target.replaceWith( btn );
			btn.appendChild( d.img );
			btn.addEventListener( 'click', () => open( i ) );
		} );

		lb.addEventListener( 'close', () => opener && opener.focus() );
		lb.querySelector( '[data-close]' ).addEventListener( 'click', close );
		lb.querySelector( '[data-prev]' ).addEventListener( 'click', () => go( cur - 1 ) );
		lb.querySelector( '[data-next]' ).addEventListener( 'click', () => go( cur + 1 ) );
		lb.addEventListener( 'keydown', ( e ) => {
			if ( e.key === 'ArrowRight' ) {
				e.preventDefault();
				go( cur + 1 );
			}
			if ( e.key === 'ArrowLeft' ) {
				e.preventDefault();
				go( cur - 1 );
			}
		} );
		let st;
		strip.addEventListener( 'scroll', () => {
			clearTimeout( st );
			st = setTimeout( () => label( Math.round( strip.scrollLeft / strip.clientWidth ) ), 80 );
		} );
	} );
} )();
