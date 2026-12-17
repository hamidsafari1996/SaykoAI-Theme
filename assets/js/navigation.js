/**
 * File navigation.js.
 *
 * Handles off-canvas navigation below 1280px, nested submenu expansion,
 * and keyboard focus support for dropdown menus.
 */
( function() {
	const siteNavigation = document.getElementById( 'site-navigation' );

	if ( ! siteNavigation ) {
		return;
	}

	const button = siteNavigation.querySelector( '.menu-toggle' );
	const closeButton = siteNavigation.querySelector( '.menu-close' );
	const menuPanel = siteNavigation.querySelector( '.menu-panel' );
	const menu = siteNavigation.querySelector( '#primary-menu, .primary-menu' );
	const overlay = siteNavigation.querySelector( '.menu-overlay' );
	const mq = window.matchMedia( '(max-width: 1279px)' );

	if ( ! button || ! menu ) {
		if ( button ) {
			button.style.display = 'none';
		}
		return;
	}

	if ( ! menu.classList.contains( 'nav-menu' ) ) {
		menu.classList.add( 'nav-menu' );
	}

	function closeAllSubmenus() {
		menu.querySelectorAll( '.submenu-open' ).forEach( function( item ) {
			item.classList.remove( 'submenu-open' );
		} );
		menu.querySelectorAll( '.submenu-toggle' ).forEach( function( toggle ) {
			toggle.setAttribute( 'aria-expanded', 'false' );
		} );
	}

	const FOCUSABLE_SELECTOR =
		'a[href], button:not([disabled]), textarea, input, select, [tabindex]:not([tabindex="-1"])';

	/**
	 * Focusable menu links/toggles in the panel (close button handled separately).
	 */
	function getMenuPanelMenuFocusables() {
		const panel = menuPanel || menu;
		if ( ! panel ) {
			return [];
		}

		return Array.from( panel.querySelectorAll( FOCUSABLE_SELECTOR ) ).filter( function( el ) {
			if ( closeButton && el === closeButton ) {
				return false;
			}
			return el.offsetParent !== null && ! el.hasAttribute( 'hidden' ) && ! el.closest( '[hidden]' );
		} );
	}

	/**
	 * Keep keyboard focus inside the mobile menu panel (Theme Review / a11y).
	 */
	function handleMobileMenuTab( event ) {
		if ( event.key !== 'Tab' || ! siteNavigation.classList.contains( 'toggled' ) || ! mq.matches ) {
			return;
		}

		if ( ! closeButton ) {
			return;
		}

		const menuFocusables = getMenuPanelMenuFocusables();
		if ( ! menuFocusables.length ) {
			return;
		}

		const firstMenu = menuFocusables[0];
		const lastMenu = menuFocusables[ menuFocusables.length - 1 ];
		const active = document.activeElement;

		if ( event.shiftKey ) {
			if ( active === closeButton ) {
				event.preventDefault();
				lastMenu.focus();
			} else if ( active === firstMenu ) {
				event.preventDefault();
				closeButton.focus();
			}
			return;
		}

		if ( active === lastMenu ) {
			event.preventDefault();
			closeButton.focus();
		} else if ( active === closeButton ) {
			event.preventDefault();
			firstMenu.focus();
		}
	}

	function setNavOpen( isOpen ) {
		siteNavigation.classList.toggle( 'toggled', isOpen );
		button.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
		if ( isOpen && mq.matches ) {
			button.setAttribute( 'tabindex', '-1' );
		} else {
			button.removeAttribute( 'tabindex' );
		}
		document.body.classList.toggle( 'sa-nav-open', isOpen );

		if ( overlay ) {
			if ( isOpen ) {
				overlay.removeAttribute( 'hidden' );
			} else {
				overlay.setAttribute( 'hidden', '' );
			}
		}

		if ( ! isOpen ) {
			closeAllSubmenus();
		} else if ( closeButton ) {
			closeButton.focus();
		}
	}

	function closeNav() {
		setNavOpen( false );
		button.focus();
	}

	function toggleNav() {
		setNavOpen( ! siteNavigation.classList.contains( 'toggled' ) );
	}

	button.addEventListener( 'click', function( event ) {
		event.preventDefault();
		event.stopPropagation();
		toggleNav();
	} );

	if ( closeButton ) {
		closeButton.addEventListener( 'click', function( event ) {
			event.preventDefault();
			event.stopPropagation();
			closeNav();
		} );
	}

	if ( overlay ) {
		overlay.addEventListener( 'click', closeNav );
	}

	document.addEventListener( 'click', function( event ) {
		if ( ! siteNavigation.classList.contains( 'toggled' ) ) {
			return;
		}

		const panel = menuPanel || menu;
		if ( ! panel.contains( event.target ) && event.target !== button && ! button.contains( event.target ) ) {
			closeNav();
		}
	} );

	document.addEventListener( 'keydown', function( event ) {
		if ( event.key === 'Escape' && siteNavigation.classList.contains( 'toggled' ) ) {
			closeNav();
			return;
		}
		handleMobileMenuTab( event );
	} );

	function ensureSubmenuToggles() {
		const parents = menu.querySelectorAll( '.menu-item-has-children, .page_item_has_children' );

		parents.forEach( function( parent ) {
			if ( parent.querySelector( ':scope > .submenu-toggle' ) ) {
				return;
			}

			const link = parent.querySelector( ':scope > a' );
			const submenu = parent.querySelector( ':scope > ul' );

			if ( ! link || ! submenu ) {
				return;
			}

			if ( ! submenu.id ) {
				submenu.id = 'submenu-' + ( parent.id || Math.random().toString( 36 ).slice( 2, 9 ) );
			}

			const toggle = document.createElement( 'button' );
			toggle.type = 'button';
			toggle.className = 'submenu-toggle';
			toggle.setAttribute( 'aria-expanded', 'false' );
			toggle.setAttribute( 'aria-controls', submenu.id );
			toggle.setAttribute(
				'aria-label',
				( link.textContent || '' ).trim() + ' submenu'
			);

			toggle.addEventListener( 'click', function( event ) {
				event.preventDefault();
				event.stopPropagation();

				const isOpen = parent.classList.toggle( 'submenu-open' );
				toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			} );

			link.after( toggle );
		} );
	}

	ensureSubmenuToggles();

	function onViewportChange() {
		if ( ! mq.matches ) {
			setNavOpen( false );
		}
	}

	if ( typeof mq.addEventListener === 'function' ) {
		mq.addEventListener( 'change', onViewportChange );
	} else if ( typeof mq.addListener === 'function' ) {
		mq.addListener( onViewportChange );
	}

	const links = menu.getElementsByTagName( 'a' );

	for ( const link of links ) {
		link.addEventListener( 'focus', toggleFocus, true );
		link.addEventListener( 'blur', toggleFocus, true );
	}

	/**
	 * Sets or removes .focus class on an element for keyboard dropdowns.
	 */
	function toggleFocus( event ) {
		if ( mq.matches ) {
			return;
		}

		let self = event.target;

		while ( self && ! self.classList.contains( 'nav-menu' ) ) {
			if ( 'li' === self.tagName.toLowerCase() ) {
				if ( 'focus' === event.type ) {
					self.classList.add( 'focus' );
				} else {
					self.classList.remove( 'focus' );
				}
			}
			self = self.parentNode;
		}
	}
}() );
