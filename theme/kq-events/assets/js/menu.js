// Opens and closes the mobile menu.
// The CSS shows or hides the menu by reading the button's aria-expanded value.
( function () {
	const button = document.querySelector( '.menu-toggle' );

	if ( ! button ) {
		return;
	}

	button.addEventListener( 'click', function () {
		const isOpen = button.getAttribute( 'aria-expanded' ) === 'true';
		button.setAttribute( 'aria-expanded', String( ! isOpen ) );
	} );

	// Escape closes the menu and puts the focus back on the button.
	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' && button.getAttribute( 'aria-expanded' ) === 'true' ) {
			button.setAttribute( 'aria-expanded', 'false' );
			button.focus();
		}
	} );
}() );
