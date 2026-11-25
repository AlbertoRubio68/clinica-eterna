/**
 * Navegación móvil de Clinica Eterna.
 *
 * @package ClinicaEterna
 */
( function () {
	'use strict';

	function initNavigation() {
		var toggle = document.querySelector( '.menu-toggle' );

		if ( ! toggle ) {
			return;
		}

		var navigation = toggle.closest( '.main-navigation' );
		var menuId = toggle.getAttribute( 'aria-controls' );
		var menu = menuId ? document.getElementById( menuId ) : null;

		if ( ! navigation || ! menu ) {
			toggle.hidden = true;
			return;
		}

		var firstLink = menu.querySelector( 'a' );

		function isOpen() {
			return 'true' === toggle.getAttribute( 'aria-expanded' );
		}

		function closeMenu( returnFocus ) {
			toggle.setAttribute( 'aria-expanded', 'false' );
			navigation.classList.remove( 'is-open' );

			if ( returnFocus ) {
				toggle.focus();
			}
		}

		function openMenu() {
			toggle.setAttribute( 'aria-expanded', 'true' );
			navigation.classList.add( 'is-open' );

			if ( firstLink ) {
				firstLink.focus();
			}
		}

		toggle.addEventListener( 'click', function () {
			if ( isOpen() ) {
				closeMenu( false );
			} else {
				openMenu();
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && isOpen() ) {
				closeMenu( true );
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( isOpen() && ! navigation.contains( event.target ) ) {
				closeMenu( false );
			}
		} );

		menu.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) {
				closeMenu( false );
			}
		} );
	}

	function initCarousels() {
		var carousels = document.querySelectorAll( '[data-ce-carousel], .ce-carousel' );

		Array.prototype.forEach.call( carousels, function ( carousel ) {
			var viewport = carousel.querySelector( '.ce-carousel__viewport' );
			var buttons = carousel.querySelectorAll( '[data-ce-carousel-action]' );

			if ( ! viewport || ! buttons.length ) {
				return;
			}

			function scrollCarousel( direction ) {
				var item = viewport.querySelector( '.ce-carousel__item' );
				var distance = item ? item.getBoundingClientRect().width + 10 : viewport.clientWidth * 0.8;
				var reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

				viewport.scrollBy( {
					left: direction * distance,
					behavior: reducedMotion ? 'instant' : 'smooth',
				} );
			}

			viewport.addEventListener( 'keydown', function ( event ) {
				if ( 'ArrowLeft' !== event.key && 'ArrowRight' !== event.key ) {
					return;
				}

				event.preventDefault();
				scrollCarousel( 'ArrowLeft' === event.key ? -1 : 1 );
			} );

			buttons.forEach( function ( button ) {
				button.addEventListener( 'click', function () {
					scrollCarousel( 'prev' === button.dataset.ceCarouselAction ? -1 : 1 );
				} );
			} );

			if ( carousel.closest( '.ce-home-section--objectives, .ce-home-section--technologies' ) ) {
				initCarouselEdges( carousel, viewport );
			}
		} );
	}

	function initCarouselEdges( carousel, viewport ) {
		var previous = carousel.querySelector( '[data-ce-carousel-action="prev"]' );
		var next = carousel.querySelector( '[data-ce-carousel-action="next"]' );

		if ( ! previous || ! next ) {
			return;
		}

		function syncControls() {
			var active = document.activeElement;
			var position = viewport.scrollLeft;
			var end = viewport.scrollWidth - viewport.clientWidth;

			// El desplazamiento puede incluir fracciones de píxel.
			previous.hidden = position <= 1;
			next.hidden = end - position <= 1;
			viewport.tabIndex = end > 1 ? 0 : -1;

			if ( ( active === previous || active === next ) && active.hidden ) {
				var other = active === previous ? next : previous;
				( other.hidden ? viewport : other ).focus( { preventScroll: true } );
			}
		}

		viewport.addEventListener( 'scroll', syncControls, { passive: true } );
		new ResizeObserver( syncControls ).observe( viewport );
		syncControls();
		carousel.setAttribute( 'data-ce-carousel-ready', '' );
	}

	function init() {
		initNavigation();
		initCarousels();

		function revealFragment() {
			var fragment;
			try {
				fragment = decodeURIComponent( window.location.hash.slice( 1 ) );
			} catch ( error ) {
				return;
			}
			var target = fragment ? document.getElementById( fragment ) : null;
			if ( ! target ) {
				return;
			}
			var detail = target.closest( 'details' ) || target.querySelector( 'details' );
			if ( detail ) {
				detail.open = true;
			}
			target.scrollIntoView( { block: 'start' } );
		}

		window.addEventListener( 'hashchange', revealFragment );
		revealFragment();

		if ( ! window.matchMedia( '(max-width: 767px)' ).matches ) {
			document.querySelectorAll( '.ce-v3-card__details--desktop-open' ).forEach( function ( details ) {
				details.open = true;
			} );
		}
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
