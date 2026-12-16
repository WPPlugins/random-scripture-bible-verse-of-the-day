/**
 * The block's settings in the editor. The verse itself is made on the server (render.php); the editor
 * shows that output. Plain script, no build step.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var ServerSideRender = wp.serverSideRender;
	var data = window.randomScriptureEditor || {};
	var topics = data.topics && data.topics.length ? data.topics : [ { value: 'hope', label: 'Hope' } ];

	wp.blocks.registerBlockType( 'random-scripture/verse', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var blockProps = useBlockProps();

			function setter( name ) {
				return function ( value ) {
					var change = {};
					change[ name ] = value;
					props.setAttributes( change );
				};
			}

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Verse', 'random-scripture-bible-verse-of-the-day' ) },
						el( SelectControl, {
							label: __( 'Show', 'random-scripture-bible-verse-of-the-day' ),
							value: attributes.mode,
							options: [
								{ value: 'today', label: __( 'Verse of the day', 'random-scripture-bible-verse-of-the-day' ) },
								{ value: 'random', label: __( 'A random verse (changes about every hour)', 'random-scripture-bible-verse-of-the-day' ) },
								{ value: 'topic', label: __( 'A verse on a topic (changes every day)', 'random-scripture-bible-verse-of-the-day' ) },
							],
							onChange: setter( 'mode' ),
							__nextHasNoMarginBottom: true,
						} ),
						'topic' === attributes.mode
							? el( SelectControl, {
								label: __( 'Topic', 'random-scripture-bible-verse-of-the-day' ),
								value: attributes.topic,
								options: topics,
								onChange: setter( 'topic' ),
								__nextHasNoMarginBottom: true,
							} )
							: null,
						el( SelectControl, {
							label: __( 'Translation', 'random-scripture-bible-verse-of-the-day' ),
							value: attributes.translation,
							options: [
								{ value: 'bsb', label: 'Berean Standard Bible (BSB)' },
								{ value: 'kjv', label: 'King James Version (KJV)' },
								{ value: 'web', label: 'World English Bible (WEB)' },
							],
							onChange: setter( 'translation' ),
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					blockProps,
					// Only the verse settings: the spacing and font size are already on this wrapper.
					el( ServerSideRender, {
						block: 'random-scripture/verse',
						attributes: {
							mode: attributes.mode,
							topic: attributes.topic,
							translation: attributes.translation,
						},
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
