/**
 * Editor: vista previa de los bloques dinámicos del tema (sin build, solo admin).
 */
( function ( wp ) {
	if ( ! wp || ! wp.blocks || ! wp.serverSideRender ) {
		return;
	}
	var el = wp.element.createElement;
	var SSR = wp.serverSideRender;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var names = [ 'cmj/page-h1', 'cmj/site-nav', 'cmj/breadcrumbs', 'cmj/faq', 'cmj/related-services' ];

	names.forEach( function ( name ) {
		wp.blocks.registerBlockType( name, {
			icon: 'admin-network',
			edit: function ( props ) {
				var postId = wp.data.select( 'core/editor' ) && wp.data.select( 'core/editor' ).getCurrentPostId
					? wp.data.select( 'core/editor' ).getCurrentPostId()
					: 0;
				return el(
					'div',
					useBlockProps(),
					el( SSR, {
						block: name,
						attributes: props.attributes,
						urlQueryArgs: postId ? { post_id: postId } : {},
					} )
				);
			},
			save: function () {
				return null;
			},
		} );
	} );
} )( window.wp );
