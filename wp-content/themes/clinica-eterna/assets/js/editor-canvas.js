wp.domReady( function () {
	const editor = document.getElementById( 'editor' );
	if ( ! editor ) {
		return;
	}

	let canvas;
	let previewObserver;
	const detailSelector = '.ce-v3-card__details';

	function applyCanvasClasses() {
		previewObserver?.disconnect();
		const root = canvas?.contentDocument?.documentElement;
		if ( ! root ) {
			return;
		}
		root.classList.add( ...window.clinicaEternaCanvasClasses );

		if ( ! root.matches( '.ce-editorial-page--objectives, .ce-editorial-page--technology, .ce-editorial-page--catalogue' ) ) {
			return;
		}
		const initialized = new WeakSet();
		function previewDetails() {
			root.querySelectorAll( detailSelector ).forEach( function ( details ) {
				if ( ! initialized.has( details ) ) {
					initialized.add( details );
					// Espera al montaje del bloque antes de activar su estado de vista previa.
					canvas.contentWindow.requestAnimationFrame( function () {
						details.open = false;
					} );
				}
			} );
		}
		previewObserver = new MutationObserver( previewDetails );
		previewObserver.observe( root, { childList: true, subtree: true } );
		previewDetails();
	}

	function connectCanvas() {
		const nextCanvas = editor.querySelector( 'iframe[name="editor-canvas"]' );
		if ( nextCanvas === canvas ) {
			return;
		}

		canvas?.removeEventListener( 'load', applyCanvasClasses );
		previewObserver?.disconnect();
		canvas = nextCanvas;
		if ( canvas ) {
			canvas.addEventListener( 'load', applyCanvasClasses );
			applyCanvasClasses();
		}
	}

	// Gutenberg puede sustituir el iframe al cambiar la vista de edición.
	const observer = new MutationObserver( connectCanvas );
	observer.observe( editor, { childList: true, subtree: true } );
	connectCanvas();
} );
