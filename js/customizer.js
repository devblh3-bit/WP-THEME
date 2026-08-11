/**
 * MotorDZ Customizer Live Preview JS.
 */
( function( $ ) {
	'use strict';

	wp.customize( 'hero_title', function( value ) {
		value.bind( function( to ) {
			$( '.hero-title' ).html( to );
		} );
	} );

	wp.customize( 'hero_subtitle', function( value ) {
		value.bind( function( to ) {
			$( '.hero-subtitle' ).text( to );
		} );
	} );

	wp.customize( 'phone', function( value ) {
		value.bind( function( to ) {
			$( '.contact-phone-text' ).text( to );
		} );
	} );

	wp.customize( 'warranty_text', function( value ) {
		value.bind( function( to ) {
			$( '.warranty-note' ).text( to );
		} );
	} );
} )( jQuery );
