/**
 * Customizer Controls JavaScript
 *
 * Handles all custom customizer controls:
 * - OpenAI Models Control
 * - React Tabs Control
 * - Select Box Control
 *
 * @package Sayko AI
 */

( function( $ ) {
	'use strict';

	/**
	 * ============================================
	 * OpenAI Models Control
	 * ============================================
	 */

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
		validateNumberInput( 'input-tokens-input', 0, 100000 );
		validateNumberInput( 'output-tokens-input', 0, 100000 );
	}

	/** Known context window sizes (max total tokens) for display. Informational only. */
	var SAYKOAI_MODEL_MAX_TOKENS = {
		'gpt-5.2': 128000,
		'gpt-5.2-codex': 128000,
		'gpt-5-mini': 65000,
		'gpt-5-nano': 32000,
		'gpt-5.1': 65000,
		'gpt-5': 65000,
		'gpt-4.1': 32000,
		'gpt-4.1-mini': 32000,
		'gpt-4.1-nano': 16000,
		'gpt-4o': 32000,
		'gpt-4o-mini': 32000,
		'gpt-4-turbo': 128000,
		'gpt-4': 8192,
		'gpt-3.5-turbo': 16385
	};

	/** Models that do NOT support temperature (sending it causes errors). */
	function modelSupportsTemperature( modelId ) {
		if ( ! modelId || typeof modelId !== 'string' ) return false;
		var id = modelId.toLowerCase().trim();
		return id.indexOf( '-mini' ) === -1 && id.indexOf( '-nano' ) === -1;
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

			function updateMaxTotalTokensDisplay() {
				var modelId = $( '#model-id-input' ).val().trim();
				var val = SAYKOAI_MODEL_MAX_TOKENS[ modelId ];
				var $el = $( '#model-max-total-tokens' );
				if ( val != null ) {
					$el.val( String( val ) );
				} else {
					$el.val( '' );
					$el.attr( 'placeholder', 'Auto / unknown' );
				}
			}

			function updateFallbackSelect() {
				var currentId = $( '#model-id-input' ).val().trim();
				var $sel = $( '#model-fallback' );
				var currentVal = $sel.val();
				$sel.find( 'option:not([value=""])' ).remove();
				var defaultFallbackIds = [ 'gpt-5-mini', 'gpt-4.1-nano' ];
				var firstDefault = null;
				models.forEach( function( m ) {
					if ( ( m.id || '' ) === currentId ) return;
					var id = m.id || '';
					var title = ( m.title || id );
					$sel.append( $( '<option></option>' ).attr( 'value', id ).text( title ) );
					if ( ! firstDefault && defaultFallbackIds.indexOf( id ) !== -1 ) firstDefault = id;
				} );
				if ( currentVal === '' && firstDefault ) {
					$sel.val( firstDefault );
				}
			}

			/**
			 * Open modal (optionally prefilled for Quick Add)
			 *
			 * @param {string} [prefillId]           Optional model ID to prefill
			 * @param {string} [prefillTitle]        Optional model title to prefill
			 * @param {number} [prefillInput]        Optional default input tokens
			 * @param {number} [prefillOutput]       Optional default output tokens
			 * @param {string} [prefillTemperature]  Optional temperature ('default' or numeric string)
			 * @param {string} [prefillReasoning]    Optional reasoning effort (none/low/medium/high/xhigh)
			 */
			function openModal( prefillId, prefillTitle, prefillInput, prefillOutput, prefillTemperature, prefillReasoning ) {
				if ( ! $modal.length ) {
					return;
				}

				// Reset / prefill ID and title
				$( '#model-id-input' ).val( prefillId || '' );
				$( '#model-title-input' ).val( prefillTitle || '' );

				// Reset / prefill number inputs
				$( '#input-tokens-input' ).val(
					typeof prefillInput === 'number' && ! isNaN( prefillInput ) ? prefillInput : 0
				);
				$( '#output-tokens-input' ).val(
					typeof prefillOutput === 'number' && ! isNaN( prefillOutput ) ? prefillOutput : 0
				);

				// Temperature and reasoning: use prefills if provided, else sensible defaults
				var prefillIdLower = ( prefillId || '' ).toString().toLowerCase();
				var isSimpleModel = prefillIdLower.indexOf( '-mini' ) !== -1 || prefillIdLower.indexOf( '-nano' ) !== -1;
				$( '#model-temperature' ).val( prefillTemperature || 'default' );
				$( '#model-reasoning-effort' ).val( prefillReasoning || ( isSimpleModel ? 'none' : 'medium' ) );
				$( '#model-max-total-tokens' ).val( '' ).attr( 'placeholder', 'Auto / unknown' );
				$( '#model-endpoint-type' ).val( 'auto' );
				$( '#model-fallback' ).val( '' );

				// Initialize number inputs (includes temperature)
				initNumberInputs();

				updateMaxTotalTokensDisplay();
				updateFallbackSelect();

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
				var tempVal = ( $( '#model-temperature' ).val() || 'default' );
				var temperature = null;
				if ( tempVal !== 'default' ) {
					temperature = tempVal === '1.5+' ? 2 : parseFloat( tempVal );
					if ( isNaN( temperature ) || temperature < 0 || temperature > 2 ) temperature = null;
				}
				var reasoningEffort = ( $( '#model-reasoning-effort' ).val() || 'medium' );
				var maxTotalTokens = $( '#model-max-total-tokens' ).val().trim();
				var maxTotalTokensNum = maxTotalTokens ? parseInt( maxTotalTokens, 10 ) : null;
				if ( maxTotalTokensNum != null && isNaN( maxTotalTokensNum ) ) maxTotalTokensNum = null;
				var endpointType = ( $( '#model-endpoint-type' ).val() || 'auto' );
				var fallbackModel = ( $( '#model-fallback' ).val() || '' ).trim();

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

				var entry = {
					id: modelId,
					title: modelTitle || modelId,
					input_tokens: inputTokens,
					output_tokens: outputTokens,
					endpoint_type: endpointType,
					fallback_model: fallbackModel || null,
					reasoning_effort: reasoningEffort,
				};
				// Only add temperature when explicitly set (not "default") and model supports it
				if ( temperature != null && modelSupportsTemperature( modelId ) ) {
					entry.temperature = temperature;
				}
				if ( maxTotalTokensNum != null ) {
					entry.max_total_tokens = maxTotalTokensNum;
				}
				models.push( entry );

				updateHiddenInput();
				renderModels();
				updatePredefinedButtons();
				closeModal();
			}

			// Open modal from \"Add New Model\" button (blank form)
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

			// Quick Add: open modal prefilled with model specs from data attributes
			$container.on( 'click', '.predefined-model-btn:not(:disabled)', function( e ) {
				e.preventDefault();
				var $btn = $( this );
				var modelId = $btn.data( 'model-id' );
				var modelTitle = $btn.data( 'model-title' );
				var inputTokens = parseInt( $btn.data( 'input-tokens' ), 10 );
				var outputTokens = parseInt( $btn.data( 'output-tokens' ), 10 );
				var temperature = $btn.data( 'temperature' ) || 'default';
				var reasoningEffort = $btn.data( 'reasoning-effort' ) || 'none';
				if ( isNaN( inputTokens ) ) inputTokens = 0;
				if ( isNaN( outputTokens ) ) outputTokens = 0;
				openModal( modelId, modelTitle, inputTokens, outputTokens, temperature, reasoningEffort );
			} );

			// When model ID changes: update max tokens display, refresh fallback list
			$modal.on( 'input change', '#model-id-input', function() {
				updateMaxTotalTokensDisplay();
				updateFallbackSelect();
			} );

			// Initial render
			renderModels();
			updatePredefinedButtons();
		} );
	}

	/**
	 * ============================================
	 * React Tabs Control
	 * ============================================
	 */

	/**
	 * Initialize React Tabs Control
	 */
	function initReactTabsControl() {
		$( '.saykoai-react-tabs-control' ).each( function() {
			var $container = $( this );
			if ( $container.data( 'initialized' ) ) {
				return;
			}
			$container.data( 'initialized', true );

			var controlId = $container.data( 'control-id' );
			var sectionId = $container.data( 'section' );
			var currentTab = $container.data( 'active-tab' );
			var tabsId = $container.attr( 'id' );
			var availableTabs = $container.data( 'available-tabs' );
			var tabsArray = availableTabs ? availableTabs.split( ',' ) : [];

			// Initialize tabs when document is ready
			$( document ).ready( function() {
				// Wait a bit for other scripts to add tab classes to controls
				setTimeout( function() {
					initializeTabs();
					organizeControls();
				}, 200 );

				// Also try to organize again after longer delays in case controls are added later
				setTimeout( function() {
					organizeControls();
				}, 1000 );

				setTimeout( function() {
					organizeControls();
				}, 2000 );
			} );

			// Function to refresh control organization (can be called externally)
			window.saykoaiRefreshTabs = window.saykoaiRefreshTabs || {};
			window.saykoaiRefreshTabs[ controlId ] = function() {
				organizeControls();
				setActiveTab( currentTab );
			};

			function initializeTabs() {
				var $buttons = $container.find( '.saykoai-tab-button' );
				var $contents = $container.find( '.saykoai-tab-content' );

				setActiveTab( currentTab );

				// Handle tab button clicks - use multiple event handlers to ensure we catch everything
				$buttons.on( 'click touchstart mousedown', function( e ) {
					// Prevent ALL possible ways this could trigger a form submission or page refresh
					e.preventDefault();
					e.stopPropagation();
					e.stopImmediatePropagation();

					// Only handle click events for actual tab switching
					if ( e.type === 'click' ) {
						var tabId = $( this ).data( 'tab' );
						switchToTab( tabId );
					}

					return false;
				} );

				// Handle keyboard navigation
				$buttons.on( 'keydown', function( e ) {
					if ( e.key === 'Enter' || e.key === ' ' ) {
						e.preventDefault();
						e.stopPropagation();
						var tabId = $( this ).data( 'tab' );
						switchToTab( tabId );
						return false;
					}
				} );
			}

			// Listen for Customizer pane reflow (controls re-rendered)
			$( document ).on( 'pane-contents-reflowed', function() {
				if (
					typeof window.saykoaiRefreshTabs === 'object' &&
					typeof window.saykoaiRefreshTabs[ controlId ] === 'function'
				) {
					window.saykoaiRefreshTabs[ controlId ]();
				}
			} );

			function switchToTab( tabId ) {
				if ( tabId === currentTab ) return;

				organizeControls( tabId, function() {
					setActiveTab( tabId );

					try {
						sessionStorage.setItem( 'saykoai_tab_' + controlId, tabId );
					} catch ( e ) {}

					$( document ).trigger( 'saykoai:tab-changed', {
						controlId: controlId,
						sectionId: sectionId,
						tabId: tabId,
						previousTab: currentTab,
					} );

					currentTab = tabId;
				} );
			}

			function setActiveTab( tabId ) {
				var $buttons = $container.find( '.saykoai-tab-button' );
				var $contents = $container.find( '.saykoai-tab-content' );

				// Update button styles and aria attributes
				$buttons.each( function() {
					var $btn = $( this );
					var isActive = $btn.data( 'tab' ) === tabId;

					$btn.css( {
						background: isActive ? '#fff' : 'transparent',
						color: isActive ? '#1976d2' : '#666',
						'border-bottom': isActive ? '2px solid #1976d2' : '2px solid transparent',
						'font-weight': isActive ? '500' : '400',
					} ).attr( 'aria-pressed', isActive ? 'true' : 'false' );
				} );

				// Show/hide content
				$contents.each( function() {
					var $content = $( this );
					var isActive = $content.data( 'tab-content' ) === tabId;
					$content
						.removeClass( 'saykoai-tab-content-active' )
						.addClass( 'saykoai-tab-content-hidden' );
					if ( isActive ) {
						$content
							.removeClass( 'saykoai-tab-content-hidden' )
							.addClass( 'saykoai-tab-content-active' );
					}
				} );

				// Show/hide controls
				showHideControls( tabId );
			}

			function organizeControls( tabId, callback ) {
				tabsArray.forEach( function( tabIdItem ) {
					var $tabControls = $( '.saykoai-tab-' + tabIdItem );
					var $placeholder = $(
						'[data-tab-content="' + tabIdItem + '"] .tab-controls-placeholder'
					);

					$tabControls.each( function() {
						var $control = $( this );
						if ( $placeholder.length && ! $control.closest( '.tab-controls-placeholder' ).length ) {
							$control.appendTo( $placeholder );
						}
					} );
				} );

				setTimeout( function() {
					showHideControls( tabId || currentTab );
					if ( typeof callback === 'function' ) callback();
				}, 30 );
			}

			function showHideControls( activeTabId ) {
				tabsArray.forEach( function( tabIdItem ) {
					var $tabControls = $( '.saykoai-tab-' + tabIdItem );

					if ( tabIdItem === activeTabId ) {
						$tabControls.removeClass( 'saykoai-tab-hidden' ).addClass( 'saykoai-tab-active' );
					} else {
						$tabControls.removeClass( 'saykoai-tab-active' ).addClass( 'saykoai-tab-hidden' );
					}
				} );
			}

			// Listen for section focus
			if ( wp.customize && wp.customize.section ) {
				wp.customize.section( sectionId, function( section ) {
					section.expanded.bind( function( isExpanded ) {
						if ( isExpanded ) {
							setTimeout( function() {
								// Reorganize controls first
								organizeControls();

								// Try to restore tab from sessionStorage
								try {
									var storedTab = sessionStorage.getItem( 'saykoai_tab_' + controlId );
									if ( storedTab ) {
										setActiveTab( storedTab );
										currentTab = storedTab;
									} else {
										// Ensure current tab is properly displayed
										setActiveTab( currentTab );
									}
								} catch ( e ) {
									// Silently fail but still set active tab
									setActiveTab( currentTab );
								}
							}, 300 );
						}
					} );
				} );
			}

			// Prevent any form submissions in this container
			$container.on( 'submit', function( e ) {
				e.preventDefault();
				return false;
			} );
		} );
	}

	/**
	 * ============================================
	 * Select Box Control
	 * ============================================
	 */

	/**
	 * Initialize Select Box Control
	 */
	function initSelectBoxControl() {
		// Listen for changes on select box controls
		$( document ).on( 'change', '.saykoai-react-select-box-control input[type="hidden"]', function() {
			var controlId = $( this ).data( 'customize-setting-link' );
			var setting = wp.customize( controlId );
			if ( setting ) {
				setting.set( $( this ).val() );
			}
		} );
	}

	/**
	 * ============================================
	 * Initialization
	 * ============================================
	 */

	/**
	 * Initialize all controls
	 */
	function initializeAllControls() {
		initOpenAIModelsControl();
		initReactTabsControl();
		initSelectBoxControl();
	}

	// Initialize when document is ready
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initializeAllControls );
	} else {
		// DOM is already ready
		initializeAllControls();
	}

	// Also initialize when WordPress customizer is ready
	if ( typeof wp !== 'undefined' && wp.customize ) {
		wp.customize.bind( 'ready', function() {
			setTimeout( initializeAllControls, 100 );
		} );
	}

	// Also try after a short delay to catch dynamically loaded controls
	setTimeout( initializeAllControls, 500 );
} )( jQuery );
