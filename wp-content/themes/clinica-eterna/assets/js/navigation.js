/**
 * Navegación móvil de Clinica Eterna.
 *
 * @package ClinicaEterna
 */
( function () {
	'use strict';

	function initSubmenus( navigation, menu ) {
		var desktop = window.matchMedia( '(min-width: 1280px)' );
		var records = [];
		var label = navigation.getAttribute( 'data-submenu-label' ) || '%s';

		function closeSubmenus( except ) {
			records.forEach( function ( record ) {
				if ( record !== except ) {
					record.item.classList.remove( 'is-submenu-open' );
					record.toggle.setAttribute( 'aria-expanded', 'false' );
				}
			} );
		}

		function openSubmenu( record ) {
			closeSubmenus( record );
			record.item.classList.add( 'is-submenu-open' );
			record.toggle.setAttribute( 'aria-expanded', 'true' );
		}

		menu.querySelectorAll( '.menu-item-has-children' ).forEach( function ( item, index ) {
			var panel = item.querySelector( ':scope > ul' );
			var link = item.querySelector( ':scope > a' );
			if ( ! panel || ! link ) {
				return;
			}
			var button = document.createElement( 'button' );
			panel.id = panel.id || 'ce-header-submenu-' + ( index + 1 );
			button.type = 'button';
			button.className = 'submenu-toggle';
			button.setAttribute( 'aria-label', label.replace( '%s', link.textContent.trim() ) );
			button.setAttribute( 'aria-controls', panel.id );
			button.setAttribute( 'aria-expanded', 'false' );
			item.insertBefore( button, panel );
			var record = { item: item, panel: panel, toggle: button };
			records.push( record );

			button.addEventListener( 'click', function () {
				if ( 'true' === button.getAttribute( 'aria-expanded' ) ) {
					closeSubmenus();
				} else {
					openSubmenu( record );
				}
			} );
			item.addEventListener( 'pointerenter', function ( event ) {
				if ( desktop.matches && 'touch' !== event.pointerType ) {
					openSubmenu( record );
				}
			} );
			item.addEventListener( 'pointerleave', function () {
				if ( desktop.matches && ! item.contains( document.activeElement ) ) {
					item.classList.remove( 'is-submenu-open' );
					button.setAttribute( 'aria-expanded', 'false' );
				}
			} );
			item.addEventListener( 'focusin', function ( event ) {
				if ( desktop.matches && event.target !== button ) {
					openSubmenu( record );
				}
			} );
			item.addEventListener( 'focusout', function ( event ) {
				if ( ! item.contains( event.relatedTarget ) ) {
					item.classList.remove( 'is-submenu-open' );
					button.setAttribute( 'aria-expanded', 'false' );
				}
			} );
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' !== event.key ) {
				return;
			}
			var open = records.filter( function ( record ) {
				return 'true' === record.toggle.getAttribute( 'aria-expanded' );
			} );
			if ( ! open.length ) {
				return;
			}
			event.preventDefault();
			var focused = open.find( function ( record ) {
				return record.item.contains( document.activeElement );
			} );
			closeSubmenus();
			if ( focused ) {
				focused.toggle.focus();
			}
		} );
		document.addEventListener( 'click', function ( event ) {
			if ( ! records.some( function ( record ) { return record.item.contains( event.target ); } ) ) {
				closeSubmenus();
			}
		} );
		navigation.setAttribute( 'data-ce-submenus-ready', '' );
		return closeSubmenus;
	}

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

		var closeSubmenus = initSubmenus( navigation, menu );
		var firstLink = menu.querySelector( 'a' );

		function isOpen() {
			return 'true' === toggle.getAttribute( 'aria-expanded' );
		}

		function closeMenu( returnFocus ) {
			closeSubmenus();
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
			if ( 'Escape' === event.key && ! event.defaultPrevented && isOpen() ) {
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
		window.matchMedia( '(min-width: 1280px)' ).addEventListener( 'change', function () {
			closeMenu( false );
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
				var items = viewport.querySelectorAll( '.ce-carousel__item' );
				var distance = items.length > 1
					? Math.abs( items[1].getBoundingClientRect().left - items[0].getBoundingClientRect().left )
					: viewport.clientWidth * 0.8;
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

			if ( carousel.closest( '.ce-home-section--objectives, .ce-home-section--technologies, .ce-about-v6-carousel' ) ) {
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
			if ( detail && ! detail.classList.contains( 'ce-v3-card__details' ) ) {
				detail.open = true;
			}
			target.scrollIntoView( { block: 'start' } );
		}

		window.addEventListener( 'hashchange', revealFragment );
		revealFragment();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
