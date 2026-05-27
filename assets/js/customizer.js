/* global wp, jQuery */
/**
 * File customizer.js.
 *
 * Theme Customizer enhancements for a better user experience.
 *
 * Contains handlers to make Theme Customizer preview reload changes asynchronously.
 */

( function( $ ) {
	'use strict';

	// Site title and description.
	wp.customize( 'blogname', function( value ) {
		value.bind( function( to ) {
			$( '.site-title a' ).text( to );
		} );
	} );
	wp.customize( 'blogdescription', function( value ) {
		value.bind( function( to ) {
			$( '.site-description' ).text( to );
		} );
	} );

	// Header text color.
	wp.customize( 'header_textcolor', function( value ) {
		value.bind( function( to ) {
			if ( 'blank' === to ) {
				$( '.site-title, .site-description' ).css( {
					clip: 'rect(1px, 1px, 1px, 1px)',
					position: 'absolute',
				} );
			} else {
				$( '.site-title, .site-description' ).css( {
					clip: 'auto',
					position: 'relative',
				} );
				$( '.site-title a, .site-description' ).css( {
					color: to,
				} );
			}
		} );
	} );

	// General Options
	wp.customize('dark_mode_toggle', function (value) {
		value.bind(function (to) {
			if (to) {
				$('body').addClass('dark-mode');
			} else {
				$('body').removeClass('dark-mode');
			}
		});
	});

	wp.customize('border_radius', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--border-radius', to + 'px');
		});
	});

	wp.customize('container_width', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--container-width', to + 'px');
		});
	});

	// Colors
	wp.customize('primary_color', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--primary-color', to);
		});
	});

	wp.customize('secondary_color', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--secondary-color', to);
		});
	});

	wp.customize('background_color', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--background-color', to);
		});
	});

	wp.customize('text_color', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--text-color', to);
		});
	});

	wp.customize('link_color', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--link-color', to);
		});
	});

	wp.customize('link_hover_color', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--link-hover-color', to);
		});
	});

	// Base Colors
	wp.customize('base_text_color', function (value) {
		value.bind(function (to) {
			$('body, p, li, span, div, input, select, textarea').css('color', to);
		});
	});

	wp.customize('links_color', function (value) {
		value.bind(function (to) {
			$('a, a:visited').css('color', to);
		});
	});

	wp.customize('links_hover_color', function (value) {
		value.bind(function (to) {
			$('a:hover, a:focus').css('color', to);
		});
	});

	wp.customize('text_selection_color', function (value) {
		value.bind(function (to) {
			// Create or update selection styles
			let styleElement = document.getElementById('saykoai-selection-styles');
			if (!styleElement) {
				styleElement = document.createElement('style');
				styleElement.id = 'saykoai-selection-styles';
				document.head.appendChild(styleElement);
			}
			
			// Calculate text color based on background
			let textColor = '#ffffff';
			if (to.startsWith('#')) {
				const hex = to.replace('#', '');
				const r = parseInt(hex.substr(0, 2), 16);
				const g = parseInt(hex.substr(2, 2), 16);
				const b = parseInt(hex.substr(4, 2), 16);
				const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;
				textColor = luminance > 0.5 ? '#000000' : '#ffffff';
			}
			
			styleElement.textContent = `
				::selection { background-color: ${to}; color: ${textColor}; }
				::-moz-selection { background-color: ${to}; color: ${textColor}; }
			`;
		});
	});

	wp.customize('borders_color', function (value) {
		value.bind(function (to) {
			$('hr, .border, .wp-block-separator').css('border-color', to);
			$('table, th, td').css('border-color', to);
			$('.wp-block-table').css('border-color', to);
		});
	});

	// Heading Colors
	wp.customize('h1_color', function (value) {
		value.bind(function (to) {
			$('h1, h1 a, h1 a:visited').css('color', to);
		});
	});

	wp.customize('h2_color', function (value) {
		value.bind(function (to) {
			$('h2, h2 a, h2 a:visited').css('color', to);
		});
	});

	wp.customize('h3_color', function (value) {
		value.bind(function (to) {
			$('h3, h3 a, h3 a:visited').css('color', to);
		});
	});

	wp.customize('h4_color', function (value) {
		value.bind(function (to) {
			$('h4, h4 a, h4 a:visited').css('color', to);
		});
	});

	wp.customize('h5_color', function (value) {
		value.bind(function (to) {
			$('h5, h5 a, h5 a:visited').css('color', to);
		});
	});

	wp.customize('h6_color', function (value) {
		value.bind(function (to) {
			$('h6, h6 a, h6 a:visited').css('color', to);
		});
	});

	// Typography
	wp.customize('body_font_family', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--body-font-family', to);
		});
	});

	wp.customize('heading_font_family', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--heading-font-family', to);
		});
	});

	wp.customize('body_font_size', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--body-font-size', to + 'px');
		});
	});

	wp.customize('line_height', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--line-height', to);
		});
	});

	// Header
	wp.customize('header_height', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--header-height', to + 'px');
		});
	});

	wp.customize('logo_size', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--logo-size', to + 'px');
		});
	});

	wp.customize('menu_spacing', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--menu-spacing', to + 'px');
		});
	});

	wp.customize('header_padding_top', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--header-padding-top', to + 'px');
		});
	});

	wp.customize('header_padding_bottom', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--header-padding-bottom', to + 'px');
		});
	});

	wp.customize('sticky_header_height', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--sticky-header-height', to + 'px');
		});
	});

	wp.customize('mobile_header_height', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--mobile-header-height', to + 'px');
		});
	});

	wp.customize('header_border_width', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--header-border-width', to + 'px');
		});
	});

	wp.customize('header_shadow_blur', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--header-shadow-blur', to + 'px');
		});
	});

	wp.customize('header_shadow_spread', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--header-shadow-spread', to + 'px');
		});
	});

	wp.customize('header_opacity', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--header-opacity', to / 100);
		});
	});

	wp.customize('header_z_index', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--header-z-index', to);
		});
	});

	wp.customize('header_background_color', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--header-bg-color', to);
		});
	});

	wp.customize('header_text_color', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--header-text-color', to);
		});
	});

	wp.customize('show_header_search', function (value) {
		value.bind(function (to) {
			if (to) {
				$('.header-search').removeClass('hidden');
			} else {
				$('.header-search').addClass('hidden');
			}
		});
	});

	wp.customize('show_header_social', function (value) {
		value.bind(function (to) {
			if (to) {
				$('.header-social').removeClass('hidden');
			} else {
				$('.header-social').addClass('hidden');
			}
		});
	});

	// Footer
	wp.customize('footer_background_color', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--footer-bg-color', to);
		});
	});

	wp.customize('footer_text_color', function (value) {
		value.bind(function (to) {
			document.documentElement.style.setProperty('--footer-text-color', to);
		});
	});

	wp.customize('footer_copyright_text', function (value) {
		value.bind(function (to) {
			$('.site-info').html(to);
		});
	});

	wp.customize('show_footer_social', function (value) {
		value.bind(function (to) {
			if (to) {
				$('.footer-social').removeClass('hidden');
			} else {
				$('.footer-social').addClass('hidden');
			}
		});
	});

	wp.customize('show_back_to_top', function (value) {
		value.bind(function (to) {
			if (to) {
				$('.back-to-top').removeClass('hidden');
			} else {
				$('.back-to-top').addClass('hidden');
			}
		});
	});

	// Blog
	wp.customize('show_featured_image', function (value) {
		value.bind(function (to) {
			if (to) {
				$('.post-thumbnail').removeClass('hidden');
			} else {
				$('.post-thumbnail').addClass('hidden');
			}
		});
	});

	wp.customize('show_post_meta', function (value) {
		value.bind(function (to) {
			if (to) {
				$('.entry-meta').removeClass('hidden');
			} else {
				$('.entry-meta').addClass('hidden');
			}
		});
	});

	wp.customize('show_excerpt', function (value) {
		value.bind(function (to) {
			if (to) {
				$('.entry-summary').removeClass('hidden');
			} else {
				$('.entry-summary').addClass('hidden');
			}
		});
	});

	// WooCommerce
	if (typeof woocommerce !== 'undefined') {
		wp.customize('show_cart_icon', function (value) {
			value.bind(function (to) {
				if (to) {
					$('.site-header-cart').removeClass('hidden');
				} else {
					$('.site-header-cart').addClass('hidden');
				}
			});
		});
	}

	// Color scheme
	wp.customize( 'saykoai_primary_color', function( value ) {
		value.bind( function( to ) {
			document.documentElement.style.setProperty('--primary-color', to);
		} );
	} );

	wp.customize( 'saykoai_secondary_color', function( value ) {
		value.bind( function( to ) {
			document.documentElement.style.setProperty('--secondary-color', to);
		} );
	} );

	// Typography
	wp.customize( 'saykoai_body_font_family', function( value ) {
		value.bind( function( to ) {
			if (to) {
				$('body').css('font-family', to);
			}
		} );
	} );

	wp.customize( 'saykoai_heading_font_family', function( value ) {
		value.bind( function( to ) {
			if (to) {
				$('h1, h2, h3, h4, h5, h6').css('font-family', to);
			}
		} );
	} );

	// Layout
	wp.customize( 'saykoai_container_width', function( value ) {
		value.bind( function( to ) {
			$('.container').css('max-width', to + 'px');
		} );
	} );

	// Helper function for handling responsive values
	function handleResponsiveValue(setting, callback) {
		wp.customize(setting, function(value) {
			value.bind(function(to) {
				if (typeof to === 'object') {
					// Handle responsive values (desktop, tablet, mobile)
					const mediaQueries = {
						desktop: '(min-width: 1025px)',
						tablet: '(min-width: 768px) and (max-width: 1024px)',
						mobile: '(max-width: 767px)'
					};
					
					// Create or update the style element
					let styleId = 'saykoai-' + setting.replace(/\[|\]/g, '-');
					let styleEl = document.getElementById(styleId);
					
					if (!styleEl) {
						styleEl = document.createElement('style');
						styleEl.id = styleId;
						document.head.appendChild(styleEl);
					}
					
					// Build the CSS
					let css = '';
					for (const device in to) {
						if (to[device] && mediaQueries[device]) {
							css += `@media ${mediaQueries[device]} { ${callback(to[device])} }\n`;
						}
					}
					
					styleEl.innerHTML = css;
				} else {
					// Handle simple values
					const css = callback(to);
					
					let styleId = 'saykoai-' + setting.replace(/\[|\]/g, '-');
					let styleEl = document.getElementById(styleId);
					
					if (!styleEl) {
						styleEl = document.createElement('style');
						styleEl.id = styleId;
						document.head.appendChild(styleEl);
					}
					
					styleEl.innerHTML = css;
				}
			});
		});
	}

	// Example of using the responsive handler
	handleResponsiveValue('saykoai_body_font_size', function(value) {
		return `body { font-size: ${value}px; }`;
	});

	/**
	 * OpenAI Models Control
	 * Handles the OpenAI models checkbox control in the customizer
	 */
	(function() {
		'use strict';

		/**
		 * Validate number input
		 */
		function validateNumberInput( inputId, min, max ) {
			var $input = $( '#' + inputId );
			if ( ! $input.length ) {
				return;
			}

			// Validate on blur
			$input.on( 'blur', function() {
				var val = parseFloat( $( this ).val() );
				if ( isNaN( val ) || val < min ) {
					val = min;
				}
				if ( val > max ) {
					val = max;
				}
				$( this ).val( val );
			} );

			// Prevent mousewheel from changing number input value when focused
			$input.on( 'wheel', function( e ) {
				if ( $( this ).is( ':focus' ) ) {
					e.preventDefault();
				}
			} );
		}

		/**
		 * Initialize number inputs in modal
		 */
		function initNumberInputs() {
			// Initialize input tokens number input
			validateNumberInput( 'input-tokens-input', 0, 100000 );

			// Initialize output tokens number input
			validateNumberInput( 'output-tokens-input', 0, 100000 );
		}

		/**
		 * Initialize OpenAI Models Control
		 */
		function initOpenAIModelsControl() {
			$( '.saykoai-openai-models-control' ).each( function() {
				var $container = $( this );
				if ( $container.data( 'initialized' ) ) {
					return;
				}
				$container.data( 'initialized', true );

				var models = $container.data( 'models' ) || [];
				var $hiddenInput = $container.siblings( 'input[type="hidden"]' );
				var $modelsList = $container.find( '.models-list' );
				var $modal = $( '#saykoai-add-model-modal' );
				var $addBtn = $container.find( '.add-new-model-btn' );

				if ( ! $addBtn.length ) {
					return;
				}
				if ( ! $modal.length ) {
					return;
				}

				/**
				 * Update hidden input with current models
				 */
				function updateHiddenInput() {
					$hiddenInput.val( JSON.stringify( models ) ).trigger( 'change' );
				}

				/**
				 * Render models list
				 */
				function renderModels() {
					$modelsList.empty();
					if ( models.length === 0 ) {
						$modelsList.html( '<span class="text-gray-400 text-sm italic">No models added</span>' );
					} else {
						models.forEach( function( model ) {
							var modelId = model.id || '';
							var modelTitle = model.title || modelId;
							var $modelItem = $(
								'<span class="model-item inline-flex items-center gap-1 px-3 py-1 bg-saykoai-green text-gray-50 rounded-full text-sm cursor-pointer hover:bg-opacity-80" data-model-id="' +
								modelId +
								'"><span>' +
								modelTitle +
								'</span><span class="remove-model text-white hover:text-gray-200" title="Remove">×</span></span>'
							);
							$modelsList.append( $modelItem );
						} );
					}
				}

				/**
				 * Open modal and reset form
				 */
				function openModal() {
					// Check if modal exists
					if ( ! $modal.length ) {
						return;
					}

					// Reset form
					$( '#model-id-input' ).val( '' );
					$( '#model-title-input' ).val( '' );

					// Reset number inputs
					$( '#input-tokens-input' ).val( 0 );
					$( '#output-tokens-input' ).val( 0 );

					// Initialize number inputs
					initNumberInputs();

					// Remove hidden class and show modal
					$modal.removeClass( 'hidden' ).css( 'display', '' );
				}

				/**
				 * Close modal
				 */
				function closeModal() {
					$modal.addClass( 'hidden' ).css( 'display', 'none' );
				}

				/**
				 * Add predefined model
				 */
				function addPredefinedModel( modelId, modelTitle ) {
					// Check if model ID already exists
					var exists = models.some( function( m ) {
						return m.id === modelId;
					} );

					if ( exists ) {
						return;
					}

					// Add predefined model with default token values
					models.push( {
						id: modelId,
						title: modelTitle || modelId,
						input_tokens: 0,
						output_tokens: 0,
					} );

					updateHiddenInput();
					renderModels();
					updatePredefinedButtons();
				}

				/**
				 * Update predefined buttons state
				 */
				function updatePredefinedButtons() {
					$container.find( '.predefined-model-btn' ).each( function() {
						var $btn = $( this );
						var modelId = $btn.data( 'model-id' );
						var exists = models.some( function( m ) {
							return m.id === modelId;
						} );

						if ( exists ) {
							$btn.addClass(
								'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 cursor-not-allowed'
							)
								.removeClass(
									'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer'
								)
								.prop( 'disabled', true );
						} else {
							$btn.removeClass(
								'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400 cursor-not-allowed'
							)
								.addClass(
									'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer'
								)
								.prop( 'disabled', false );
						}
					} );
				}

				/**
				 * Add new model from modal
				 */
				function addModel() {
					var modelId = $( '#model-id-input' ).val().trim();
					var modelTitle = $( '#model-title-input' ).val().trim();
					var inputTokens = parseFloat( $( '#input-tokens-input' ).val() ) || 0;
					var outputTokens = parseFloat( $( '#output-tokens-input' ).val() ) || 0;

					if ( ! modelId ) {
						alert( 'Please enter a Model ID' );
						return;
					}

					// Check if model ID already exists
					var exists = models.some( function( m ) {
						return m.id === modelId;
					} );

					if ( exists ) {
						alert( 'A model with this ID already exists' );
						return;
					}

					// Add new model
					models.push( {
						id: modelId,
						title: modelTitle || modelId,
						input_tokens: inputTokens,
						output_tokens: outputTokens,
					} );

					updateHiddenInput();
					renderModels();
					updatePredefinedButtons();
					closeModal();
				}

				// Open modal
				$addBtn.on( 'click', function( e ) {
					e.preventDefault();
					e.stopPropagation();
					openModal();
				} );

				// Close modal
				$modal.on( 'click', '.modal-close, .modal-cancel', function() {
					closeModal();
				} );

				// Close on backdrop click
				$modal.on( 'click', function( e ) {
					if ( $( e.target ).hasClass( 'saykoai-modal' ) ) {
						closeModal();
					}
				} );

				// Handle form submission
				$( '#add-model-form' ).on( 'submit', function( e ) {
					e.preventDefault();
					addModel();
				} );

				// Save model button click
				$modal.on( 'click', '.modal-save', function( e ) {
					e.preventDefault();
					addModel();
				} );

				// Handle Enter key in input fields
				$modal.on( 'keydown', '#model-id-input, #model-title-input', function( e ) {
					if ( e.key === 'Enter' || e.keyCode === 13 ) {
						e.preventDefault();
						addModel();
					}
				} );

				// Remove model
				$container.on( 'click', '.remove-model', function( e ) {
					e.stopPropagation();
					var $modelItem = $( this ).closest( '.model-item' );
					var modelId = $modelItem.data( 'model-id' );
					models = models.filter( function( m ) {
						return m.id !== modelId;
					} );
					updateHiddenInput();
					renderModels();
					updatePredefinedButtons();
				} );

				// Add predefined model
				$container.on( 'click', '.predefined-model-btn:not(:disabled)', function( e ) {
					e.preventDefault();
					var modelId = $( this ).data( 'model-id' );
					var modelTitle = $( this ).data( 'model-title' );
					addPredefinedModel( modelId, modelTitle );
				} );

				// Initial render
				renderModels();
				updatePredefinedButtons();
			} );
		}

		// Initialize when document is ready
		function initializeControl() {
			// Try to initialize immediately
			initOpenAIModelsControl();

			// Also initialize when WordPress customizer is ready
			if ( typeof wp !== 'undefined' && wp.customize ) {
				wp.customize.bind( 'ready', function() {
					setTimeout( initOpenAIModelsControl, 100 );
				} );
			}
		}

		// Initialize on DOM ready
		if ( document.readyState === 'loading' ) {
			document.addEventListener( 'DOMContentLoaded', initializeControl );
		} else {
			// DOM is already ready
			initializeControl();
		}

		// Also try after a short delay to catch dynamically loaded controls
		setTimeout( initializeControl, 500 );
	})();

} )( jQuery );