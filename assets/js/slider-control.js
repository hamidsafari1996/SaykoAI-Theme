/**
 * Slider Control JS
 *
 * @package Sayko AI
 */

( function( $ ) {
	'use strict';

	wp.customize.controlConstructor['saykoai-slider'] = wp.customize.Control.extend( {
		ready: function() {
			const control = this;
			const slider = control.container.find( '.saykoai-slider' );
			const valueInput = control.container.find( '.saykoai-slider-value' );
			const tooltip = control.container.find( '.saykoai-slider-tooltip' );
			const unit = control.params.unit || '';

			// Initialize tooltip position
			updateTooltipPosition( slider[0], tooltip[0] );

			// Update tooltip on slider input
			slider.on( 'input', function() {
				const value = $( this ).val();
				valueInput.val( value );
				tooltip.text( value + unit );
				updateTooltipPosition( this, tooltip[0] );
			} );

			// Update slider on number input change
			valueInput.on( 'change', function() {
				let value = parseFloat( $( this ).val() );
				const min = parseFloat( slider.attr( 'min' ) );
				const max = parseFloat( slider.attr( 'max' ) );

				// Ensure value is within min/max bounds
				value = value < min ? min : value;
				value = value > max ? max : value;

				$( this ).val( value );
				slider.val( value ).trigger( 'change' );
				tooltip.text( value + unit );
				updateTooltipPosition( slider[0], tooltip[0] );
			} );

			// Prevent mousewheel from changing number input value when focused
			valueInput.on( 'wheel', function( e ) {
				e.preventDefault();
			} );

			// Show tooltip on slider focus/hover
			slider.on( 'mouseenter focus', function() {
				tooltip.addClass( 'show' );
			} );

			// Hide tooltip on slider blur/mouseleave
			slider.on( 'mouseleave blur', function() {
				tooltip.removeClass( 'show' );
			} );
		}
	} );

	/**
	 * Update tooltip position based on slider thumb position
	 *
	 * @param {HTMLElement} slider - The slider element
	 * @param {HTMLElement} tooltip - The tooltip element
	 */
	function updateTooltipPosition( slider, tooltip ) {
		const min = parseFloat( slider.min );
		const max = parseFloat( slider.max );
		const value = parseFloat( slider.value );
		const percent = ( ( value - min ) / ( max - min ) ) * 100;
		
		// Position tooltip above the thumb
		tooltip.style.left = `calc(${percent}% + (${8 - percent * 0.15}px))`;
	}

} )( jQuery ); 