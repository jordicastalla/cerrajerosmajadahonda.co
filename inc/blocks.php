<?php
/**
 * Bloques dinámicos (render en servidor) + shortcodes equivalentes.
 *
 * - cmj/page-h1          · [cmj_page_h1]      H1 "cinta superior" (primer elemento tras <body>).
 * - cmj/site-nav         · —                  Barra de navegación verde pino.
 * - cmj/breadcrumbs      · [cmj_breadcrumbs]  Migas de pan (sincronizadas con BreadcrumbList).
 * - cmj/faq              · [cmj_faq set=""]   Preguntas frecuentes (sincronizadas con FAQPage).
 * - cmj/related-services · —                  Resto de servicios (enlazado interno).
 *
 * @package cerrajeros-majadahonda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registro de bloques y shortcodes.
 */
function cmj_register_blocks() {
	$common = array(
		'api_version' => 3,
		'category'    => 'theme',
		'supports'    => array(
			'html'     => false,
			'reusable' => false,
		),
	);

	register_block_type(
		'cmj/page-h1',
		$common + array(
			'title'           => 'H1 · Cinta superior',
			'description'     => 'Encabezado H1 de la página (campo "Encabezado H1" o título).',
			'render_callback' => 'cmj_render_page_h1',
		)
	);
	register_block_type(
		'cmj/site-nav',
		$common + array(
			'title'           => 'Navegación principal',
			'render_callback' => 'cmj_render_site_nav',
		)
	);
	register_block_type(
		'cmj/breadcrumbs',
		$common + array(
			'title'           => 'Migas de pan',
			'render_callback' => 'cmj_render_breadcrumbs',
		)
	);
	register_block_type(
		'cmj/faq',
		$common + array(
			'title'           => 'Preguntas frecuentes',
			'attributes'      => array(
				'set' => array(
					'type'    => 'string',
					'default' => 'home',
				),
			),
			'render_callback' => 'cmj_render_faq',
		)
	);
	register_block_type(
		'cmj/related-services',
		$common + array(
			'title'           => 'Otros servicios',
			'render_callback' => 'cmj_render_related_services',
		)
	);

	add_shortcode( 'cmj_page_h1', 'cmj_render_page_h1' );
	add_shortcode( 'cmj_breadcrumbs', 'cmj_render_breadcrumbs' );
	add_shortcode(
		'cmj_faq',
		function ( $atts ) {
			$atts = shortcode_atts( array( 'set' => 'home' ), $atts, 'cmj_faq' );
			return cmj_render_faq( $atts );
		}
	);
}
add_action( 'init', 'cmj_register_blocks' );

/**
 * Editor: vista previa de los bloques dinámicos con ServerSideRender (solo admin).
 */
function cmj_editor_assets() {
	wp_enqueue_script(
		'cmj-editor',
		get_theme_file_uri( 'assets/js/editor.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-server-side-render', 'wp-block-editor', 'wp-data' ),
		cmj_ver( 'assets/js/editor.js' ),
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'cmj_editor_assets' );

/**
 * ¿Estamos pintando dentro del editor (REST / ServerSideRender)?
 */
function cmj_is_editor_preview() {
	return defined( 'REST_REQUEST' ) && REST_REQUEST;
}

/**
 * Texto del H1 de la vista actual.
 * Campo _cmj_custom_h1 → título de la página. En portada sin campo, H1 por defecto del tema.
 */
function cmj_h1_text() {
	if ( cmj_is_editor_preview() ) {
		$post_id = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
		if ( $post_id ) {
			$custom = get_post_meta( $post_id, '_cmj_custom_h1', true );
			return $custom ? $custom : get_the_title( $post_id );
		}
		return __( 'Encabezado H1 de la página', 'cerrajeros-majadahonda' );
	}
	if ( is_404() ) {
		return 'Página no encontrada · Cerrajeros Majadahonda 24 horas';
	}
	if ( is_search() ) {
		/* translators: %s: término buscado */
		return sprintf( __( 'Resultados de búsqueda: «%s»', 'cerrajeros-majadahonda' ), get_search_query( false ) );
	}
	if ( is_front_page() ) {
		$id     = (int) get_option( 'page_on_front' );
		$custom = $id ? get_post_meta( $id, '_cmj_custom_h1', true ) : '';
		return $custom ? $custom : cmj_pages()['']['h1'];
	}
	if ( is_singular() ) {
		$id     = get_queried_object_id();
		$custom = get_post_meta( $id, '_cmj_custom_h1', true );
		return $custom ? $custom : wp_strip_all_tags( get_the_title( $id ) );
	}
	if ( is_home() ) {
		$id = (int) get_option( 'page_for_posts' );
		return $id ? wp_strip_all_tags( get_the_title( $id ) ) : get_bloginfo( 'name' );
	}
	if ( is_archive() ) {
		return wp_strip_all_tags( get_the_archive_title() );
	}
	return get_bloginfo( 'name' );
}

/**
 * H1 "cinta superior" latón.
 */
function cmj_render_page_h1() {
	return '<h1 class="ribbon"><span class="ribbon__in"><span class="ribbon__dot" aria-hidden="true"></span>' . esc_html( cmj_h1_text() ) . '</span></h1>';
}

/**
 * Barra de navegación verde pino (con skip-link en HTML, sin JS).
 */
function cmj_render_site_nav() {
	$b       = cmj_business();
	$pages   = cmj_pages();
	$current = cmj_is_editor_preview() ? null : cmj_current_slug();

	$link = function ( $slug, $label ) use ( $current ) {
		$aria = ( $current === $slug ) ? ' aria-current="page"' : '';
		return '<a href="' . esc_url( cmj_url( $slug ) ) . '"' . $aria . '>' . esc_html( $label ) . '</a>';
	};

	$services = '';
	foreach ( cmj_service_slugs() as $slug ) {
		$services .= '<li>' . $link( $slug, $pages[ $slug ]['title'] ) . '</li>';
	}
	$in_services = in_array( $current, cmj_service_slugs(), true ) ? ' is-active' : '';

	return '<a class="skip" href="#contenido">Saltar al contenido</a>'
		. '<div class="nav"><div class="wrap nav__in">'
		. '<a class="brand" href="' . esc_url( home_url( '/' ) ) . '">' . cmj_logo_svg( 44 ) . '<span class="brand__txt">Cerrajeros <span>Majadahonda</span></span></a>'
		. '<nav class="menu" aria-label="Menú principal"><ul class="menu__list">'
		. '<li>' . $link( '', 'Inicio' ) . '</li>'
		. '<li class="dd' . $in_services . '"><details><summary>Servicios</summary><ul class="dd__list">' . $services . '</ul></details></li>'
		. '<li>' . $link( 'quienes-somos', 'Quiénes Somos' ) . '</li>'
		. '<li>' . $link( 'contacto', 'Contacto' ) . '</li>'
		. '</ul></nav>'
		. cmj_tel( cmj_icon_phone() . '<span>' . esc_html( $b['phone'] ) . '</span>', 'btn btn--call nav__call' )
		. '</div></div>';
}

/**
 * Elementos de la miga de pan: [ [nombre, url], … ].
 */
function cmj_breadcrumb_items() {
	if ( is_front_page() ) {
		return array();
	}
	$items = array( array( 'Inicio', home_url( '/' ) ) );
	if ( is_singular() ) {
		$id = get_queried_object_id();
		foreach ( array_reverse( get_post_ancestors( $id ) ) as $ancestor ) {
			$items[] = array( wp_strip_all_tags( get_the_title( $ancestor ) ), get_permalink( $ancestor ) );
		}
		$slug    = get_post_field( 'post_name', $id );
		$name    = ( is_page() && isset( cmj_pages()[ $slug ] ) ) ? cmj_pages()[ $slug ]['crumb'] : wp_strip_all_tags( get_the_title( $id ) );
		$items[] = array( $name, get_permalink( $id ) );
	} elseif ( is_404() ) {
		$items[] = array( 'Página no encontrada', '' );
	} elseif ( is_search() ) {
		$items[] = array( 'Búsqueda', '' );
	} elseif ( is_home() ) {
		$items[] = array( cmj_h1_text(), get_permalink( (int) get_option( 'page_for_posts' ) ) );
	} elseif ( is_archive() ) {
		$items[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	}
	return $items;
}

/**
 * Migas de pan visuales.
 */
function cmj_render_breadcrumbs() {
	if ( cmj_is_editor_preview() ) {
		return '<nav class="crumbs wrap" aria-label="Migas de pan"><ol><li><a href="#">Inicio</a></li><li><span aria-current="page">Página</span></li></ol></nav>';
	}
	$items = cmj_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return '';
	}
	$out  = '<nav class="crumbs wrap" aria-label="Migas de pan"><ol>';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $item ) {
		$out .= ( $i === $last )
			? '<li><span aria-current="page">' . esc_html( $item[0] ) . '</span></li>'
			: '<li><a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a></li>';
	}
	return $out . '</ol></nav>';
}

/**
 * Preguntas frecuentes con <details> nativo. Registra el conjunto pintado para el JSON-LD.
 *
 * @param array $attrs Atributos (set).
 */
function cmj_render_faq( $attrs ) {
	$set  = isset( $attrs['set'] ) ? sanitize_key( $attrs['set'] ) : 'home';
	$faqs = cmj_faqs( $set );
	if ( ! $faqs ) {
		return '';
	}
	$GLOBALS['cmj_faq_rendered'][ $set ] = true;
	$out                                 = '<div class="faq">';
	foreach ( $faqs as $i => $faq ) {
		$out .= '<details class="faq__item box"' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $faq[0] ) . '</summary><p>' . esc_html( $faq[1] ) . '</p></details>';
	}
	return $out . '</div>';
}

/**
 * Otros servicios (excluye el actual): enlazado interno entre las 4 páginas money.
 */
function cmj_render_related_services() {
	$current = cmj_is_editor_preview() ? null : cmj_current_slug();
	$pages   = cmj_pages();
	$out     = '<ul class="related">';
	foreach ( cmj_service_slugs() as $slug ) {
		if ( $slug === $current ) {
			continue;
		}
		$out .= '<li><a class="related__a box" href="' . esc_url( cmj_url( $slug ) ) . '"><span class="related__t">' . esc_html( $pages[ $slug ]['service'] ) . ' en Majadahonda <span aria-hidden="true">→</span></span><span class="related__d">' . esc_html( $pages[ $slug ]['short'] ) . '</span></a></li>';
	}
	return $out . '</ul>';
}

/**
 * Bloque core/post-content vacío: no imprimir el contenedor (DOM más limpio).
 *
 * @param string $html  HTML del bloque.
 * @param array  $block Bloque.
 */
function cmj_skip_empty_post_content( $html, $block ) {
	if ( 'core/post-content' === $block['blockName'] && '' === trim( wp_strip_all_tags( $html, true ) ) && false === strpos( $html, '<img' ) ) {
		return '';
	}
	return $html;
}
add_filter( 'render_block', 'cmj_skip_empty_post_content', 10, 2 );

/**
 * Mini-script (≈300 bytes) para cerrar el desplegable "Servicios" al pulsar fuera o Escape.
 * Mejora progresiva: sin JS el <details> funciona igual.
 */
function cmj_footer_inline_js() {
	if ( is_admin() ) {
		return;
	}
	$js = 'document.addEventListener("click",function(e){document.querySelectorAll(".dd details[open]").forEach(function(d){d.contains(e.target)||d.removeAttribute("open")})});document.addEventListener("keydown",function(e){"Escape"===e.key&&document.querySelectorAll(".dd details[open]").forEach(function(d){d.removeAttribute("open");d.querySelector("summary").focus()})});';
	wp_print_inline_script_tag( $js );
}
add_action( 'wp_footer', 'cmj_footer_inline_js', 99 );
