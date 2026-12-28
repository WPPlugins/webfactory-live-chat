( function () {
	function loadWidget() {
		const widgetId = document.querySelector( 'meta[name="webfactory-live-chat-widget-id"]' )?.content;
		const widgetUrl = 'https://chatbox.webfactory.co.uk/scripts/chatbox.js';
		const existingScript = document.querySelector( 'script[src="' + widgetUrl + '"], script[src^="' + widgetUrl + '?"]' );
		if ( ! widgetId || existingScript ) {
			return;
		}

		// Set the ID before requesting the hosted script, even when WordPress scripts are combined.
		window.ChatboxConfig = window.ChatboxConfig || { key: widgetId };
		const script = document.createElement( 'script' );
		script.src = widgetUrl + '?v=20261203f';
		document.head.appendChild( script );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', loadWidget, { once: true } );
	} else {
		loadWidget();
	}
} )();
