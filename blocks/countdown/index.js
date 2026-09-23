( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var __ = wp.i18n.__;

	var countdownStyles = [
		{ label: 'Style 1 – Red Ribbon', value: 'count-down-1.png' },
		{ label: 'Style 2 – Green Badge', value: 'count-down-2.png' },
		{ label: 'Style 3 – Blue Snow', value: 'count-down-3.png' },
		{ label: 'Style 4 – Gold Star', value: 'count-down-4.png' },
		{ label: 'Style 5 – Classic Box', value: 'count-down-5.png' },
	];

	function calculateDaysLeft() {
		var now = new Date();
		var year = now.getFullYear();
		var christmas = new Date( year, 11, 25 );
		if ( now > christmas ) {
			christmas = new Date( year + 1, 11, 25 );
		}
		var diff = christmas - now;
		return Math.ceil( diff / ( 1000 * 60 * 60 * 24 ) );
	}

	wp.blocks.registerBlockType( 'rs-christmas-santa/countdown', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps();

			var daysLeft = calculateDaysLeft();
			var displayText = daysLeft + ' ' + attributes.afterText;
			var isChristmas = daysLeft === 0;
			if ( isChristmas ) {
				displayText = __( 'Merry Christmas!', 'rs-christmas-santa' );
			}

			// Build the image URL
			var pluginUrl = ( window.rsCountdownBlockData && window.rsCountdownBlockData.pluginUrl ) || '';
			var imgUrl = pluginUrl + 'public/images/count-down/' + attributes.style;

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Countdown Settings', 'rs-christmas-santa' ), initialOpen: true },
						el( SelectControl, {
							label: __( 'Badge Style', 'rs-christmas-santa' ),
							value: attributes.style,
							options: countdownStyles,
							onChange: function ( val ) {
								setAttributes( { style: val } );
							},
						} ),
						el( TextControl, {
							label: __( 'Before Text', 'rs-christmas-santa' ),
							value: attributes.beforeText,
							onChange: function ( val ) {
								setAttributes( { beforeText: val } );
							},
						} ),
						el( TextControl, {
							label: __( 'After Text', 'rs-christmas-santa' ),
							value: attributes.afterText,
							onChange: function ( val ) {
								setAttributes( { afterText: val } );
							},
						} )
					)
				),
				el(
					'div',
					Object.assign( {}, blockProps, { className: blockProps.className + ' rs_count-down-main' } ),
					el(
						'div',
						{ className: 'rs_cr-count-down' },
						el( 'img', {
							src: imgUrl,
							alt: __( 'Christmas Countdown', 'rs-christmas-santa' ),
						} ),
						el(
							'div',
							{ className: 'rs_cr-count-down-content' },
							el(
								'p',
								null,
								attributes.beforeText
									? el( 'span', null, attributes.beforeText )
									: null,
								el( 'strong', null, displayText )
							)
						)
					)
				)
			);
		},
	} );
} )( window.wp );
