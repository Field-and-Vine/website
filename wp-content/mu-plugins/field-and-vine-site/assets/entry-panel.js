/**
 * The "Project details" and "Listing details" panels in the block editor's
 * sidebar. The fields come from window.fieldAndVineEntryPanel, which the
 * plugin builds from its field list, and are saved with the entry as
 * registered post meta. The Order field writes the entry's menu_order, which
 * sets its place in its gallery.
 *
 * Projects and Listings are flat, so the editor's Parent setting, which it
 * shows in the "page-attributes" panel, is removed for them.
 */
( function ( wp, config ) {
	if ( ! wp || ! config ) {
		return;
	}

	var el = wp.element.createElement;
	var useSelect = wp.data.useSelect;
	var useEntityProp = wp.coreData.useEntityProp;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var useState = wp.element.useState;
	var Panel =
		( wp.editor && wp.editor.PluginDocumentSettingPanel ) ||
		( wp.editPost && wp.editPost.PluginDocumentSettingPanel );

	if ( ! Panel ) {
		return;
	}

	function controlProps( props ) {
		props.__nextHasNoMarginBottom = true;
		props.__next40pxDefaultSize = true;
		return props;
	}

	function EntryPanel() {
		var postType = useSelect( function ( select ) {
			return select( 'core/editor' ).getCurrentPostType();
		}, [] );
		var metaProp = useEntityProp( 'postType', postType, 'meta' );
		var meta = metaProp[ 0 ] || {};
		var setMeta = metaProp[ 1 ];
		var orderProp = useEntityProp( 'postType', postType, 'menu_order' );
		var orderInputState = useState( null );
		var orderInput = orderInputState[ 0 ];
		var setOrderInput = orderInputState[ 1 ];
		var listings = useSelect(
			function ( select ) {
				if ( ! config.listing ) {
					return null;
				}
				return select( 'core' ).getEntityRecords( 'postType', 'fv_listing', {
					per_page: 100,
					status: 'publish,future,draft,pending,private',
					orderby: 'title',
					order: 'asc',
					context: 'edit',
				} );
			},
			[]
		);

		function update( key, value ) {
			var next = Object.assign( {}, meta );
			next[ key ] = value;
			setMeta( next );
		}

		var controls = config.fields.map( function ( field ) {
			var value = meta[ field.key ] === undefined || meta[ field.key ] === null ? '' : String( meta[ field.key ] );
			var props = controlProps( {
				key: field.key,
				label: field.label,
				value: value,
				onChange: function ( next ) {
					update( field.key, next );
				},
			} );
			if ( field.help ) {
				props.help = field.help;
			}
			if ( field.choices ) {
				props.options = field.choices;
				return el( SelectControl, props );
			}
			return el( TextControl, props );
		} );

		if ( config.order ) {
			controls.unshift(
				el(
					TextControl,
					controlProps( {
						key: 'menu_order',
						type: 'number',
						step: 1,
						label: config.order.label,
						help: config.order.help,
						value: orderInput !== null ? orderInput : String( orderProp[ 0 ] || 0 ),
						onChange: function ( next ) {
							setOrderInput( next );
							var number = Number( next );
							if ( String( next ).trim() !== '' && Number.isInteger( number ) ) {
								orderProp[ 1 ]( number );
							}
						},
						onBlur: function () {
							setOrderInput( null );
						},
					} )
				)
			);
		}

		if ( config.listing ) {
			var options = [ { value: '0', label: config.listing.none } ];
			( listings || [] ).forEach( function ( listing ) {
				var title = ( listing.title && ( listing.title.raw || listing.title.rendered ) ) || '#' + listing.id;
				if ( listing.status !== 'publish' ) {
					title += ' (' + listing.status + ')';
				}
				options.push( { value: String( listing.id ), label: title } );
			} );
			var current = String( meta[ config.listing.key ] || 0 );
			if ( current !== '0' && ! options.some( function ( option ) { return option.value === current; } ) ) {
				options.push( { value: current, label: '#' + current } );
			}
			controls.push(
				el(
					SelectControl,
					controlProps( {
						key: config.listing.key,
						label: config.listing.label,
						help: config.listing.help,
						value: current,
						options: options,
						onChange: function ( next ) {
							update( config.listing.key, parseInt( next, 10 ) || 0 );
						},
					} )
				)
			);
		}

		return el(
			Panel,
			{ name: 'field-and-vine-entry-panel', title: config.title, className: 'field-and-vine-entry-panel' },
			el( 'div', { style: { display: 'grid', gap: '16px' } }, controls )
		);
	}

	wp.plugins.registerPlugin( 'field-and-vine-entry-panel', { render: EntryPanel } );

	var editorStore = wp.data.dispatch( 'core/editor' );
	if ( editorStore && editorStore.removeEditorPanel ) {
		editorStore.removeEditorPanel( 'page-attributes' );
	}
} )( window.wp, window.fieldAndVineEntryPanel );
