<?php
/**
 * Capa SEO: compatibilidad con plugins, fallback nativo (title, description,
 * canonical, Open Graph, Twitter Cards), robots e higiene de sitemaps.
 *
 * @package cerrajeros-majadahonda
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Datos SEO de la vista actual
 * ---------------------------------------------------------------------- */

/**
 * ID de la página que representa la vista actual (portada estática incluida).
 */
function cmj_seo_object_id() {
	if ( is_front_page() ) {
		return (int) get_option( 'page_on_front' );
	}
	return is_singular() ? get_queried_object_id() : 0;
}

/**
 * Title SEO: meta → valor por defecto de la URL → título.
 */
function cmj_seo_title() {
	$id   = cmj_seo_object_id();
	$slug = cmj_current_slug();
	$meta = $id ? get_post_meta( $id, '_cmj_seo_title', true ) : '';
	if ( $meta ) {
		return $meta;
	}
	if ( null !== $slug ) {
		return cmj_pages()[ $slug ]['seo'];
	}
	if ( is_404() ) {
		return 'Página no encontrada · ' . cmj_business()['name'];
	}
	if ( is_search() ) {
		return 'Búsqueda: ' . get_search_query( false ) . ' · ' . cmj_business()['name'];
	}
	return '';
}

/**
 * Meta description: meta → valor por defecto → extracto.
 */
function cmj_seo_description() {
	$id   = cmj_seo_object_id();
	$slug = cmj_current_slug();
	$meta = $id ? get_post_meta( $id, '_cmj_seo_description', true ) : '';
	if ( $meta ) {
		return $meta;
	}
	if ( null !== $slug ) {
		return cmj_pages()[ $slug ]['desc'];
	}
	if ( is_singular() ) {
		$excerpt = wp_strip_all_tags( get_the_excerpt( $id ) );
		return $excerpt ? wp_trim_words( $excerpt, 26, '…' ) : '';
	}
	return '';
}

/**
 * URL canónica (null = no indexable / sin canonical).
 */
function cmj_canonical_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return wp_get_canonical_url( get_queried_object_id() );
	}
	return null;
}

/**
 * Imagen social: destacada de la página → imagen OG del tema (JPG 1200×630).
 */
function cmj_social_image() {
	$id = cmj_seo_object_id();
	if ( $id && has_post_thumbnail( $id ) ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id( $id ), 'full' );
		if ( $img ) {
			return array(
				'url'    => $img[0],
				'width'  => (int) $img[1],
				'height' => (int) $img[2],
				'type'   => get_post_mime_type( get_post_thumbnail_id( $id ) ),
				'alt'    => get_post_meta( get_post_thumbnail_id( $id ), '_wp_attachment_image_alt', true ),
			);
		}
	}
	return array(
		'url'    => get_theme_file_uri( 'assets/img/og-cerrajeros-majadahonda.jpg' ),
		'width'  => 1200,
		'height' => 630,
		'type'   => 'image/jpeg',
		'alt'    => 'Cerrajeros Majadahonda 24 horas · 912 908 972',
	);
}

/* -------------------------------------------------------------------------
 * Fallback nativo (solo sin plugin SEO)
 * ---------------------------------------------------------------------- */

/**
 * Engancha el fallback cuando no hay plugin SEO.
 */
function cmj_seo_bootstrap() {
	if ( cmj_seo_plugin_active() ) {
		return;
	}
	add_filter( 'pre_get_document_title', 'cmj_filter_document_title', 20 );
	add_filter( 'document_title_separator', 'cmj_title_separator' );
	remove_action( 'wp_head', 'rel_canonical' );
	add_action( 'wp_head', 'cmj_print_seo_meta', 3 );
}
add_action( 'wp', 'cmj_seo_bootstrap' );

/**
 * <title>.
 *
 * @param string $title Title previo.
 */
function cmj_filter_document_title( $title ) {
	$seo = cmj_seo_title();
	// pre_get_document_title se imprime tal cual en <title>: hay que escapar aquí.
	return $seo ? esc_html( $seo ) : $title;
}

/**
 * Separador de títulos.
 */
function cmj_title_separator() {
	return '·';
}

/**
 * Description, canonical, Open Graph y Twitter Cards.
 */
function cmj_print_seo_meta() {
	$desc      = cmj_seo_description();
	$canonical = cmj_canonical_url();
	$title     = wp_get_document_title();
	$img       = cmj_social_image();
	$id        = cmj_seo_object_id();

	$out = array();
	if ( $desc ) {
		$out[] = '<meta name="description" content="' . esc_attr( $desc ) . '">';
	}
	if ( $canonical && ! is_404() && ! is_search() ) {
		$out[] = '<link rel="canonical" href="' . esc_url( $canonical ) . '">';
	}

	if ( $canonical ) {
		$og = array(
			'og:locale'    => 'es_ES',
			'og:type'      => is_front_page() ? 'website' : 'article',
			'og:title'     => $title,
			'og:url'       => $canonical,
			'og:site_name' => cmj_business()['name'],
		);
		if ( $desc ) {
			$og['og:description'] = $desc;
		}
		foreach ( $og as $prop => $content ) {
			$out[] = '<meta property="' . esc_attr( $prop ) . '" content="' . esc_attr( $content ) . '">';
		}
		if ( $id && ! is_front_page() ) {
			$out[] = '<meta property="article:modified_time" content="' . esc_attr( get_post_modified_time( 'c', true, $id ) ) . '">';
		}
		$out[] = '<meta property="og:image" content="' . esc_url( $img['url'] ) . '">';
		if ( $img['width'] ) {
			$out[] = '<meta property="og:image:width" content="' . (int) $img['width'] . '">';
			$out[] = '<meta property="og:image:height" content="' . (int) $img['height'] . '">';
		}
		if ( $img['type'] ) {
			$out[] = '<meta property="og:image:type" content="' . esc_attr( $img['type'] ) . '">';
		}
		if ( $img['alt'] ) {
			$out[] = '<meta property="og:image:alt" content="' . esc_attr( $img['alt'] ) . '">';
		}
		$out[] = '<meta name="twitter:card" content="summary_large_image">';
		$out[] = '<meta name="twitter:title" content="' . esc_attr( $title ) . '">';
		if ( $desc ) {
			$out[] = '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">';
		}
		$out[] = '<meta name="twitter:image" content="' . esc_url( $img['url'] ) . '">';
	}

	echo implode( "\n", $out ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}

/* -------------------------------------------------------------------------
 * Robots (siempre activo; con Yoast/Rank Math manda el plugin)
 * ---------------------------------------------------------------------- */

/**
 * ¿Es una página legal provisional?
 */
function cmj_is_legal_page() {
	if ( ! is_page() ) {
		return false;
	}
	return in_array( get_post_field( 'post_name', get_queried_object_id() ), cmj_legal_slugs(), true );
}

/**
 * noindex, follow en búsquedas, 404 y páginas legales provisionales.
 *
 * @param array $robots Directivas.
 */
function cmj_filter_robots( $robots ) {
	if ( is_search() || is_404() || cmj_is_legal_page() ) {
		unset( $robots['max-image-preview'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'cmj_filter_robots', 20 );

/* -------------------------------------------------------------------------
 * Sitemaps nativos (wp-sitemap.xml)
 * ---------------------------------------------------------------------- */

/**
 * Fuera el proveedor de usuarios (y taxonomías si no hay blog).
 *
 * @param WP_Sitemaps_Provider $provider Proveedor.
 * @param string               $name     Nombre.
 */
function cmj_sitemap_providers( $provider, $name ) {
	if ( 'users' === $name ) {
		return false;
	}
	return $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'cmj_sitemap_providers', 10, 2 );

/**
 * Un sub-sitemap desactivado (p. ej. wp-sitemap-users-1.xml) devuelve 404 en lugar
 * de la portada con estado 200 que deja WordPress por defecto.
 */
function cmj_sitemap_missing_provider_404() {
	$name = get_query_var( 'sitemap' );
	if ( ! $name || 'index' === $name || ! function_exists( 'wp_sitemaps_get_server' ) ) {
		return;
	}
	$server = wp_sitemaps_get_server();
	if ( $server->sitemaps_enabled() && ! $server->registry->get_provider( $name ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'cmj_sitemap_missing_provider_404', 5 );

/**
 * Taxonomías del sitemap: solo las que tengan términos con contenido.
 *
 * @param array $taxonomies Taxonomías.
 */
function cmj_sitemap_taxonomies( $taxonomies ) {
	unset( $taxonomies['post_format'] );
	foreach ( array_keys( $taxonomies ) as $tax ) {
		$count = wp_count_terms(
			array(
				'taxonomy'   => $tax,
				'hide_empty' => true,
			)
		);
		if ( is_wp_error( $count ) || ! (int) $count ) {
			unset( $taxonomies[ $tax ] );
		}
	}
	return $taxonomies;
}
add_filter( 'wp_sitemaps_taxonomies', 'cmj_sitemap_taxonomies' );

/**
 * Tipos de contenido del sitemap: fuera "post" si no hay entradas publicadas.
 *
 * @param array $post_types Tipos.
 */
function cmj_sitemap_post_types( $post_types ) {
	if ( isset( $post_types['post'] ) && ! (int) wp_count_posts( 'post' )->publish ) {
		unset( $post_types['post'] );
	}
	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'cmj_sitemap_post_types' );

/**
 * Excluye las páginas legales del sitemap.
 *
 * @param array  $args      Argumentos de WP_Query.
 * @param string $post_type Tipo.
 */
function cmj_sitemap_exclude_legal( $args, $post_type ) {
	if ( 'page' !== $post_type ) {
		return $args;
	}
	$ids = array();
	foreach ( cmj_legal_slugs() as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$ids[] = $page->ID;
		}
	}
	if ( $ids ) {
		$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), $ids );
	}
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'cmj_sitemap_exclude_legal', 10, 2 );
