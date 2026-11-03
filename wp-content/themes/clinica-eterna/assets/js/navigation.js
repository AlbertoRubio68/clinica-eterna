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

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', initNavigation );
	} else {
		initNavigation();
	}
}() );
