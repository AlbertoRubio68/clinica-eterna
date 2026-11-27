( function () {
	'use strict';

	const config = window.clinicaEternaIntegrations;
	const maps = new Map();
	let containerLoaded = false;

	function localizeFaz() {
		document.querySelectorAll( '[data-faz-tag="detail-close"]' ).forEach( button => {
			if ( button.getAttribute( 'aria-label' ) !== config.fazCloseLabel ) {
				button.setAttribute( 'aria-label', config.fazCloseLabel );
			}
		} );
		document.querySelectorAll( '.faz-btn-revisit' ).forEach( button => {
			if ( button.getAttribute( 'aria-label' ) !== config.fazRevisitLabel ) {
				button.setAttribute( 'aria-label', config.fazRevisitLabel );
			}
		} );
		document.querySelectorAll( 'input[id^="fazSwitch"], input[id^="fazCategoryDirect"]' ).forEach( input => {
			const name = input.getAttribute( 'aria-label' )?.replace( /\s+(?:enabled|disabled),\s+(?:enable|disable).*$/, '' );
			if ( name && name !== input.getAttribute( 'aria-label' ) ) {
				input.setAttribute( 'aria-label', name );
			}
		} );
	}
	// FAZ rebuilds the preference dialog when it is reopened.
	if ( config.faz ) {
		new MutationObserver( localizeFaz ).observe( document.body, { childList: true, subtree: true, attributes: true, attributeFilter: [ 'aria-label' ] } );
		localizeFaz();
	}

	// Old theme preferences do not become consent in FAZ.
	try {
		localStorage.removeItem( 'ce_cookie_preferences_v1' );
	} catch {
		// Optional services remain blocked if storage is unavailable.
	}

	function allowed( category ) {
		const consent = window.getFazConsent?.();
		return Boolean( config.faz && consent?.isUserActionCompleted && consent.categories?.[ category ] === true );
	}

	function startMeasurement() {
		if ( containerLoaded || ! config.gtm || ! allowed( 'analytics' ) ) {
			return;
		}
		window.dataLayer = window.dataLayer || [];
		window.dataLayer.push( { 'gtm.start': Date.now(), event: 'gtm.js' } );
		window.dataLayer.push( { event: 'ce_site_view' } );
		const script = document.createElement( 'script' );
		script.async = true;
		script.referrerPolicy = 'no-referrer';
		script.src = 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent( config.gtm );
		document.head.append( script );
		containerLoaded = true;
	}

	// FAZ owns the inert iframe and releases it only for Functional consent.
	document.querySelectorAll( '[data-ce-map]' ).forEach( function ( map ) {
		maps.set( map, { loaded: false } );
		const button = map.querySelector( '[data-ce-load-map]' );
		button.hidden = ! config.faz;
		button.textContent = config.mapSettingsLabel;
		button.addEventListener( 'click', function () {
			document.querySelector( '[data-faz-open-preferences]' )?.click();
		} );
	} );

	function syncConsent() {
		if ( ( containerLoaded && ! allowed( 'analytics' ) ) ||
			Array.from( maps.values() ).some( entry => entry.loaded && ! allowed( 'functional' ) ) ) {
			// Stop already running tags and embeds after consent withdrawal.
			window.location.reload();
			return;
		}
		maps.forEach( function ( entry, map ) {
			if ( ! allowed( 'functional' ) ) {
				return;
			}
			entry.loaded = true;
			map.classList.remove( 'ce-map-preview' );
			map.querySelectorAll( 'p, button, a' ).forEach( element => element.remove() );
		} );
		startMeasurement();
	}
	document.addEventListener( 'fazcookie_consent_ready', syncConsent );
	document.addEventListener( 'fazcookie_consent_update', syncConsent );
	syncConsent();

	document.querySelectorAll( '[data-ce-request]' ).forEach( function ( form ) {
		form.addEventListener( 'submit', function () {
			form.querySelector( '[type="submit"]' ).disabled = true;
		} );
		window.addEventListener( 'pageshow', function () {
			form.querySelector( '[type="submit"]' ).disabled = false;
		} );
	} );

	document.addEventListener( 'click', function ( event ) {
		const action = event.target.closest( '[data-ce-contact-action]' )?.dataset.ceContactAction;
		if ( containerLoaded && allowed( 'analytics' ) && [ 'ce_contact_click', 'ce_booking_click' ].includes( action ) ) {
			window.dataLayer.push( { event: action } );
		}
	} );
}() );
