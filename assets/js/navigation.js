/**
 * File navigation.js.
 *
 * Handles off-canvas navigation below 1280px, nested submenu expansion,
 * and keyboard focus support for dropdown menus.
 *
 * Mobile a11y (WordPress.org / WCAG): the closed off-canvas panel and any
 * collapsed submenus stay out of the tab order. Tab/Shift+Tab wrap only among
 * painted controls while the panel is open.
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

	const FOCUSABLE_SELECTOR =
		'a[href], button:not([disabled]), textarea, input, select, [tabindex]:not([tabindex="-1"])';

	/**
	 * Include nodes that already have tabindex="-1" so a lock/unlock pass can
	 * restore them. The hamburger lives outside the panel and is never locked.
	 */
	const LOCKABLE_SELECTOR =
		'a[href], button:not([disabled]), textarea, input, select, [tabindex]';

	/**
	 * Whether the node is painted and can reasonably receive keyboard focus.
	 *
	 * offsetParent is not enough: the off-canvas panel uses transform (not
	 * display:none) and collapsed submenus use visibility/max-height, so they
	 * still have an offsetParent and remain in the browser tab order.
	 *
	 * @param {Element} el Element to test.
	 * @return {boolean} True when the element should participate in Tab.
	 */
	function isVisibleForKeyboard( el ) {
		if ( ! el || el.nodeType !== 1 ) {
			return false;
		}

		if ( el.hasAttribute( 'hidden' ) || el.closest( '[hidden]' ) ) {
			return false;
		}

		if ( el.closest( '[inert]' ) ) {
			return false;
		}

		if ( el.closest( '[aria-hidden="true"]' ) ) {
			return false;
		}

		let node = el;
		while ( node && node.nodeType === 1 ) {
			const style = window.getComputedStyle( node );
			if ( 'none' === style.display || 'hidden' === style.visibility || 'collapse' === style.visibility ) {
				return false;
			}
			if ( parseFloat( style.opacity ) === 0 ) {
				return false;
			}
			node = node.parentElement;
		}

		return el.offsetWidth > 0 || el.offsetHeight > 0 || el.getClientRects().length > 0;
	}

	/**
	 * inert + aria-hidden on a container (modern browsers honor inert; older
	 * ones ignore it and still need tabindex="-1" on descendants).
	 *
	 * @param {Element|null} el   Container.
	 * @param {boolean}      lock Whether to take the subtree out of the a11y tree.
	 */
	function setContainerInert( el, lock ) {
		if ( ! el ) {
			return;
		}

		if ( lock ) {
			el.setAttribute( 'aria-hidden', 'true' );
			el.setAttribute( 'inert', '' );
		} else {
			el.removeAttribute( 'aria-hidden' );
			el.removeAttribute( 'inert' );
		}
	}

	/**
	 * @param {Element|null} container Root to scan.
	 * @param {boolean}      lock      True to force tabindex="-1".
	 */
	function setDescendantTabIndex( container, lock ) {
		if ( ! container ) {
			return;
		}

		container.querySelectorAll( LOCKABLE_SELECTOR ).forEach( function( el ) {
			if ( lock ) {
				el.setAttribute( 'tabindex', '-1' );
			} else if ( '-1' === el.getAttribute( 'tabindex' ) ) {
				el.removeAttribute( 'tabindex' );
			}
		} );
	}

	/**
	 * Keep collapsed mobile submenus out of sequential focus while the panel
	 * is open. Desktop flyouts are left alone so hover/focus-within still works.
	 */
	function syncCollapsedSubmenuFocus() {
		const mobile = mq.matches;
		const submenus = menu.querySelectorAll( '.menu-item-has-children > ul, .page_item_has_children > ul' );

		submenus.forEach( function( submenu ) {
			const parent = submenu.parentElement;
			const collapse = mobile && parent && ! parent.classList.contains( 'submenu-open' );

			setContainerInert( submenu, collapse );
			setDescendantTabIndex( submenu, collapse );
		} );
	}

	/**
	 * When the off-canvas drawer is closed it is only translated off-screen,
	 * so every link inside it is still in the document tab order (logo →
	 * hamburger → hidden panel links). Lock the whole panel on mobile until
	 * it is opened; then unlock it and re-apply submenu locks only.
	 */
	function syncMobileMenuFocus() {
		const panel = menuPanel || menu;
		const mobile = mq.matches;
		const open = siteNavigation.classList.contains( 'toggled' );

		if ( ! mobile ) {
			setContainerInert( panel, false );
			setDescendantTabIndex( panel, false );
			syncCollapsedSubmenuFocus();
			return;
		}

		if ( ! open ) {
			setContainerInert( panel, true );
			setDescendantTabIndex( panel, true );
			return;
		}

		setContainerInert( panel, false );
		setDescendantTabIndex( panel, false );
		syncCollapsedSubmenuFocus();
	}

	function closeAllSubmenus() {
		menu.querySelectorAll( '.submenu-open' ).forEach( function( item ) {
			item.classList.remove( 'submenu-open' );
		} );
		menu.querySelectorAll( '.submenu-toggle' ).forEach( function( toggle ) {
			toggle.setAttribute( 'aria-expanded', 'false' );
		} );
	}

	/**
	 * Visible tab stops inside the off-canvas panel, in DOM order.
	 * Close is first in markup, then only painted menu links/toggles.
	 *
	 * @return {Element[]}
	 */
	function getMobileMenuTabStops() {
		const panel = menuPanel || menu;
		if ( ! panel ) {
			return [];
		}

		return Array.from( panel.querySelectorAll( FOCUSABLE_SELECTOR ) ).filter( isVisibleForKeyboard );
	}

	/**
	 * Trap Tab inside the open off-canvas panel.
	 *
	 * If focus is already on a hidden control (or has left the visible set),
	 * wrap to the first/last *visible* stop instead of following native order
	 * into collapsed submenus.
	 */
	function handleMobileMenuTab( event ) {
		if ( event.key !== 'Tab' || ! siteNavigation.classList.contains( 'toggled' ) || ! mq.matches ) {
			return;
		}

		const tabStops = getMobileMenuTabStops();
		if ( ! tabStops.length ) {
			return;
		}

		const first = tabStops[ 0 ];
		const last = tabStops[ tabStops.length - 1 ];
		const active = document.activeElement;
		const index = tabStops.indexOf( active );

		if ( event.shiftKey ) {
			if ( index <= 0 ) {
				event.preventDefault();
				last.focus();
			}
			return;
		}

		// Forward Tab: last visible → close (first in DOM); close → first visible item.
		if ( -1 === index || index === tabStops.length - 1 ) {
			event.preventDefault();
			first.focus();
		} else if ( 0 === index && tabStops[ 1 ] ) {
			event.preventDefault();
			tabStops[ 1 ].focus();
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
		}

		syncMobileMenuFocus();

		if ( isOpen && closeButton ) {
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
				syncMobileMenuFocus();

				if ( ! isOpen && submenu.contains( document.activeElement ) ) {
					toggle.focus();
				}
			} );

			link.after( toggle );
		} );
	}

	ensureSubmenuToggles();
	syncMobileMenuFocus();

	function onViewportChange() {
		if ( ! mq.matches ) {
			setNavOpen( false );
		}
		syncMobileMenuFocus();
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
