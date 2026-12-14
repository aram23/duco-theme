/**
 * Duco front end: current-section nav, Plates lightbox, portfolio slider.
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
			photo: 'foto',
			prevWedding: 'Vorige bruiloft',
			nextWedding: 'Volgende bruiloft',
			weddings: 'Bruiloften',
		},
		window.ducoL10n || {}
	);
	const esc = ( s ) => String( s ).replace( /[&<>"]/g, ( c ) => ( { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[ c ] ) );
	const reduceMotion = () => matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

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
			const moment = fig.querySelector( '.duco-plate__moment' );
			return {
				fig,
				img,
				cap: cap ? cap.textContent.trim() : '',
				moment: moment ? moment.textContent.trim() : '',
			};
		} );

		const lb = document.createElement( 'dialog' );
		lb.className = 'duco-lb';
		lb.setAttribute( 'aria-label', t.viewer );
		lb.innerHTML = `
			<div class="duco-lb__inner">
				<div class="duco-lb__top">
					<span class="duco-frame" data-count></span>
					<span class="duco-plate__moment" data-moment></span>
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
		const momentEl = lb.querySelector( '[data-moment]' );
		const pad = ( n ) => String( n ).padStart( 2, '0' );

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
			countEl.textContent = `${ pad( i + 1 ) } / ${ pad( data.length ) }`;
			momentEl.textContent = data[ i ].moment;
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
			btn.setAttribute( 'aria-label', t.viewLarge + ' ' + ( d.cap || d.img.alt || `${ t.photo } ${ i + 1 }` ) );
			const target = d.img.closest( 'a' ) || d.img;
			target.replaceWith( btn );
			btn.appendChild( d.img );
			btn.addEventListener( 'click', () => open( i ) );
		} );

		/* Desktop: pack whole photos into two columns. The markup stays in
		   gallery order, so Tab and screen readers go 01, 02, 03… Each photo
		   spans its own height (plus the gap) in a grid of 1px rows. */
		if ( gallery.classList.contains( 'duco-plates' ) && ! gallery.classList.contains( 'duco-plates--cropped' ) ) {
			const wide = matchMedia( '(min-width: 901px)' );
			let frame;
			const pack = () => {
				cancelAnimationFrame( frame );
				frame = requestAnimationFrame( () => {
					const on = wide.matches;
					gallery.classList.toggle( 'is-masonry', on );
					plates.forEach( ( fig ) => {
						fig.style.gridRowEnd = '';
						if ( on ) {
							const gap = parseFloat( getComputedStyle( fig ).marginBottom ) || 0;
							fig.style.gridRowEnd = 'span ' + Math.ceil( fig.getBoundingClientRect().height + gap );
						}
					} );
				} );
			};
			pack();
			wide.addEventListener( 'change', pack );
			if ( 'ResizeObserver' in window ) {
				const ro = new ResizeObserver( pack );
				plates.forEach( ( fig ) => ro.observe( fig ) );
			} else {
				addEventListener( 'resize', pack );
				gallery.querySelectorAll( 'img' ).forEach( ( im ) => im.addEventListener( 'load', pack ) );
			}
		}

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
	/* Portfolio slider: the row scrolls natively (touch, trackpad, keys);
	   these buttons step one wedding at a time. No autoplay. */
	document.querySelectorAll( '.duco-slider' ).forEach( ( slider ) => {
		const track = slider.querySelector( '.duco-cards' );
		const slides = track ? [ ...track.children ] : [];
		if ( ! slides.length ) return;
		const section = slider.closest( 'section' );
		const heading = section && section.querySelector( 'h2' );
		track.id = track.id || 'duco-slider-' + Math.random().toString( 36 ).slice( 2, 8 );
		track.tabIndex = 0;
		track.setAttribute( 'aria-label', heading ? heading.textContent.trim() : t.weddings );

		const pad = ( n ) => String( n ).padStart( 2, '0' );
		const nav = document.createElement( 'div' );
		nav.className = 'duco-slider__nav';
		nav.innerHTML = `
			<span class="duco-frame" aria-hidden="true"></span>
			<button class="duco-slider__btn" type="button" data-prev aria-controls="${ track.id }" aria-label="${ esc( t.prevWedding ) }">${ esc( t.prev ) }</button>
			<button class="duco-slider__btn" type="button" data-next aria-controls="${ track.id }" aria-label="${ esc( t.nextWedding ) }">${ esc( t.next ) }</button>`;
		const foot = section && section.querySelector( '.duco-slider__foot' );
		( foot || slider ).appendChild( nav );
		const count = nav.querySelector( '.duco-frame' );
		const prev = nav.querySelector( '[data-prev]' );
		const next = nav.querySelector( '[data-next]' );

		const max = () => track.scrollWidth - track.clientWidth;
		const current = () => {
			const x = track.scrollLeft;
			let i = 0;
			slides.forEach( ( s, k ) => {
				if ( s.offsetLeft <= x + 2 ) i = k;
			} );
			return x >= max() - 2 ? slides.length - 1 : i;
		};
		const update = () => {
			const fits = max() <= 2;
			nav.hidden = fits;
			count.textContent = `${ pad( current() + 1 ) } / ${ pad( slides.length ) }`;
			prev.disabled = track.scrollLeft <= 2;
			next.disabled = track.scrollLeft >= max() - 2;
		};
		const step = ( dir ) => {
			const x = track.scrollLeft;
			const target = dir > 0
				? slides.find( ( s ) => s.offsetLeft > x + 2 )
				: [ ...slides ].reverse().find( ( s ) => s.offsetLeft < x - 2 );
			track.scrollTo( {
				left: target ? Math.min( target.offsetLeft, max() ) : ( dir > 0 ? max() : 0 ),
				behavior: reduceMotion() ? 'auto' : 'smooth',
			} );
		};

		prev.addEventListener( 'click', () => step( -1 ) );
		next.addEventListener( 'click', () => step( 1 ) );
		track.addEventListener( 'keydown', ( e ) => {
			if ( e.target !== track ) return;
			if ( e.key === 'ArrowRight' || e.key === 'ArrowLeft' ) {
				e.preventDefault();
				step( e.key === 'ArrowRight' ? 1 : -1 );
			}
		} );
		let raf;
		track.addEventListener( 'scroll', () => {
			cancelAnimationFrame( raf );
			raf = requestAnimationFrame( update );
		}, { passive: true } );
		if ( 'ResizeObserver' in window ) new ResizeObserver( update ).observe( track );
		track.querySelectorAll( 'img' ).forEach( ( img ) => img.addEventListener( 'load', update ) );
		update();
	} );
} )();
