/**
 * Primary navigation toggle.
 *
 * The only JavaScript the theme ships. Read the note at the top of
 * assets/css/components/site-header.css before changing anything here: the
 * menu is visible by default and this script is what collapses it. That
 * direction is deliberate, so that a script failure degrades to a long page
 * rather than to a site with no navigation.
 *
 * Consequence worth stating plainly: never move the collapsed state into CSS
 * as the default. If you do, a JS error hides the navigation permanently.
 */
( function () {
	'use strict';

	var header = document.querySelector( '[data-ghc-header]' );

	if ( ! header ) {
		return;
	}

	var toggle = header.querySelector( '[data-ghc-nav-toggle]' );
	var nav = header.querySelector( '[data-ghc-nav]' );

	if ( ! toggle || ! nav ) {
		return;
	}

	/*
	 * Announces that the enhanced behaviour is available. Until this line
	 * runs, CSS keeps the menu open and the toggle hidden.
	 */
	header.setAttribute( 'data-enhanced', 'true' );

	function setOpen( open ) {
		header.setAttribute( 'data-nav-open', open ? 'true' : 'false' );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	}

	setOpen( false );

	toggle.addEventListener( 'click', function () {
		setOpen( 'true' !== toggle.getAttribute( 'aria-expanded' ) );
	} );

	/*
	 * Escape closes and returns focus to the toggle. Without the focus move,
	 * a keyboard user closing the menu is left with focus on a now-hidden
	 * element and no idea where they are.
	 */
	document.addEventListener( 'keydown', function ( event ) {
		if ( 'Escape' !== event.key ) {
			return;
		}

		if ( 'true' === toggle.getAttribute( 'aria-expanded' ) ) {
			setOpen( false );
			toggle.focus();
		}
	} );

	/*
	 * Tabbing out of the open menu closes it. focusout fires before the new
	 * element receives focus, so relatedTarget is what to test.
	 */
	header.addEventListener( 'focusout', function ( event ) {
		if ( ! event.relatedTarget || ! header.contains( event.relatedTarget ) ) {
			setOpen( false );
		}
	} );

	/*
	 * Crossing into the desktop layout leaves data-nav-open stale. Reset it so
	 * shrinking the window again does not reopen a menu nobody opened.
	 */
	if ( window.matchMedia ) {
		/*
		 * Must stay in step with the desktop breakpoint in
		 * assets/css/components/site-header.css. If the two drift, the menu
		 * state is reset at a width where the toggle is still on screen.
		 */
		var desktop = window.matchMedia( '(min-width: 72rem)' );

		var sync = function ( event ) {
			if ( event.matches ) {
				setOpen( false );
			}
		};

		if ( desktop.addEventListener ) {
			desktop.addEventListener( 'change', sync );
		} else if ( desktop.addListener ) {
			desktop.addListener( sync );
		}
	}
}() );
