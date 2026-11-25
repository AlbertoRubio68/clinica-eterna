( function () {
	'use strict';

	const config = window.clinicaEternaIntegrations;
	const panel = document.querySelector( '[data-ce-cookie-panel]' );
	const preferences = document.querySelector( '[data-ce-cookie-settings]' );
	const storageKey = 'ce_cookie_preferences_v1';
	const consentLifetime = 180 * 24 * 60 * 60 * 1000;
	let containerLoaded = false;
	let state = readConsent();

	function readConsent() {
		try {
			const value = JSON.parse( localStorage.getItem( storageKey ) );
			if ( value && typeof value.analytics === 'boolean' && typeof value.ads === 'boolean' &&
				value.expires > Date.now() ) {
				return value;
			}
		} catch {
			// La página sigue funcionando cuando el navegador bloquea el almacenamiento.
		}
		return null;
	}

	function googleConsent( value ) {
		return {
			analytics_storage: value?.analytics ? 'granted' : 'denied',
			ad_storage: value?.ads ? 'granted' : 'denied',
			ad_user_data: 'denied',
			ad_personalization: 'denied',
		};
	}

	function pushConsent( command, value ) {
		// Google procesa las entradas de Consent Mode como objetos Arguments.
		function gtag() {
			window.dataLayer.push( arguments );
		}
		gtag( 'consent', command, googleConsent( value ) );
	}

	function startMeasurement() {
		if ( containerLoaded || ! config.gtm || ! ( state?.analytics || state?.ads ) ) {
			return;
		}
		window.dataLayer = window.dataLayer || [];
		pushConsent( 'default', null );
		pushConsent( 'update', state );
		window.dataLayer.push( { 'gtm.start': Date.now(), event: 'gtm.js' } );
		window.dataLayer.push( { event: 'ce_site_view' } );
		const script = document.createElement( 'script' );
		script.async = true;
		script.referrerPolicy = 'no-referrer';
		script.src = 'https://www.googletagmanager.com/gtm.js?id=' + encodeURIComponent( config.gtm );
		document.head.append( script );
		containerLoaded = true;
	}

	if ( panel && preferences ) {
		const options = panel.querySelector( '#ce-cookie-options' );
		const custom = panel.querySelector( '[data-ce-consent="custom"]' );
		const analytics = options.querySelector( '[name="analytics"]' );
		const ads = options.querySelector( '[name="ads"]' );

		function showOptions( open ) {
			options.hidden = ! open;
			custom.setAttribute( 'aria-expanded', String( open ) );
		}

		preferences.hidden = false;
		panel.hidden = Boolean( state );
		preferences.addEventListener( 'click', function () {
			panel.hidden = false;
			analytics.checked = Boolean( state?.analytics );
			ads.checked = Boolean( state?.ads );
			showOptions( true );
			analytics.focus();
		} );

		panel.addEventListener( 'click', function ( event ) {
			const button = event.target.closest( '[data-ce-consent]' );
			if ( ! button ) {
				return;
			}
			const action = button.dataset.ceConsent;
			if ( 'custom' === action ) {
				showOptions( options.hidden );
				return;
			}
			const next = {
				analytics: 'accept' === action || ( 'save' === action && analytics.checked ),
				ads: 'accept' === action || ( 'save' === action && ads.checked ),
				expires: Date.now() + consentLifetime,
			};
			const changed = next.analytics !== state?.analytics || next.ads !== state?.ads;
			state = next;
			let saved = false;
			try {
				localStorage.setItem( storageKey, JSON.stringify( state ) );
				saved = true;
			} catch {
				// La elección se mantiene en la página actual.
			}
			if ( containerLoaded && changed ) {
				pushConsent( 'update', state );
				if ( saved ) {
					window.location.reload();
					return;
				}
			}
			panel.hidden = true;
			showOptions( false );
			preferences.focus( { preventScroll: true } );
			startMeasurement();
		} );
	}

	document.querySelectorAll( '[data-ce-load-map]' ).forEach( function ( button ) {
		button.hidden = false;
		button.addEventListener( 'click', function () {
			const map = button.closest( '[data-ce-map]' );
			const frame = document.createElement( 'iframe' );
			frame.title = config.mapTitle;
			frame.referrerPolicy = 'no-referrer';
			frame.src = map.dataset.ceMap;
			map.replaceChildren( frame );
			map.classList.remove( 'ce-map-preview' );
			frame.focus();
		}, { once: true } );
	} );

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
		if ( containerLoaded && ( state?.analytics || state?.ads ) && [ 'ce_contact_click', 'ce_booking_click' ].includes( action ) ) {
			window.dataLayer.push( { event: action } );
		}
	} );

	startMeasurement();
}() );
