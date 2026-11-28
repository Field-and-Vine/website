/**
 * Shows the company's site details in the editor wherever a block is bound
 * to "field-and-vine/site-links", using the values the theme passes in
 * window.fieldAndVineSiteLinks. They are set under Settings → Site details,
 * so blocks bound to them can't be edited in place.
 */
( function ( wp, config ) {
	if ( ! wp || ! wp.blocks || ! wp.blocks.registerBlockBindingsSource || ! config ) {
		return;
	}

	wp.blocks.registerBlockBindingsSource( {
		name: 'field-and-vine/site-links',
		label: config.label,
		getValues: function ( args ) {
			var values = {};
			Object.keys( args.bindings || {} ).forEach( function ( attribute ) {
				var source = args.bindings[ attribute ].args || {};
				var value = config.values[ source.key ];
				values[ attribute ] = value ? value : ( config.labels[ source.key ] || source.key ) + ': ' + config.empty;
			} );
			return values;
		},
		canUserEditValue: function () {
			return false;
		},
	} );
} )( window.wp, window.fieldAndVineSiteLinks );
