<?php
/**
 * Soportes del tema, limpieza del <head>, recursos críticos y helper de imágenes.
 *
 * @package cerrajeros-majadahonda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Soportes del tema.
 */
function cmj_theme_setup() {
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/css/critical.min.css', 'assets/css/main.css' ) );
	// Fuera los patrones de núcleo/remotos: menos ruido y menos peticiones en el editor.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'cmj_theme_setup' );
add_filter( 'should_load_remote_block_patterns', '__return_false' );

/**
 * Categoría propia de patrones.
 */
function cmj_pattern_category() {
	register_block_pattern_category( 'cmj', array( 'label' => __( 'Cerrajeros Majadahonda', 'cerrajeros-majadahonda' ) ) );
}
add_action( 'init', 'cmj_pattern_category' );

/**
 * Limpieza del <head> y de cabeceras: emojis, oEmbed, feeds, RSD, shortlink…
 */
function cmj_head_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );

	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );
	remove_action( 'template_redirect', 'rest_output_link_header', 11 );
	remove_action( 'template_redirect', 'wp_shortlink_header', 11 );

	// El skip-link de núcleo se inyecta por JS; el tema imprime uno propio en HTML.
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
	remove_action( 'wp_footer', 'the_block_template_skip_link' );
}
add_action( 'init', 'cmj_head_cleanup' );

/**
 * Versión de un recurso basada en su fecha de modificación.
 *
 * @param string $rel Ruta relativa al tema.
 */
function cmj_ver( $rel ) {
	$file = get_theme_file_path( $rel );
	return file_exists( $file ) ? CMJ_VERSION . '.' . filemtime( $file ) : CMJ_VERSION;
}

/**
 * Hoja principal: se carga sin bloquear el renderizado (el CSS crítico va inline).
 */
function cmj_enqueue_assets() {
	wp_enqueue_style( 'cmj-main', get_theme_file_uri( 'assets/css/main.css' ), array(), cmj_ver( 'assets/css/main.css' ) );

	// Estilos de núcleo que el CSS del tema ya cubre (los demás bloques conservan los suyos).
	foreach ( array( 'classic-theme-styles', 'wp-block-library', 'wp-block-library-theme', 'wp-block-paragraph', 'wp-block-heading', 'wp-block-group', 'wp-block-html', 'wp-block-template-part', 'wp-block-post-content' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'cmj_enqueue_assets', 20 );

/**
 * main.css asíncrono: preload + swap a stylesheet, con <noscript> de respaldo.
 *
 * @param string $tag    Etiqueta original.
 * @param string $handle Handle.
 * @param string $href   URL.
 */
function cmj_async_main_css( $tag, $handle, $href ) {
	if ( 'cmj-main' !== $handle || is_admin() ) {
		return $tag;
	}
	$href = esc_url( $href );
	return '<link rel="preload" href="' . $href . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n"
		. '<noscript><link rel="stylesheet" href="' . $href . '"></noscript>' . "\n";
}
add_filter( 'style_loader_tag', 'cmj_async_main_css', 10, 3 );

/**
 * Preloads (fuentes + imagen LCP), theme-color y favicon.
 * Prioridad 2: justo después de <meta charset>, viewport y <title>.
 */
function cmj_head_critical() {
	$fonts = array( 'assets/fonts/fraunces-600-700.woff2', 'assets/fonts/atkinson-hyperlegible-400.woff2' );
	foreach ( $fonts as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( $font ) ) );
	}

	$hero = cmj_current_hero();
	if ( $hero ) {
		$img = cmj_img_data( $hero, 'hero' );
		if ( $img ) {
			printf(
				'<link rel="preload" as="image" href="%1$s"%2$s fetchpriority="high">' . "\n",
				esc_url( $img['src'] ),
				$img['srcset'] ? ' imagesrcset="' . esc_attr( $img['srcset'] ) . '" imagesizes="' . esc_attr( $img['sizes'] ) . '"' : ''
			);
		}
	}

	echo '<meta name="theme-color" content="#143D2B">' . "\n";
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_theme_file_uri( 'assets/img/favicon.svg' ) ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/img/apple-touch-icon.png' ) ) );
	}
}
add_action( 'wp_head', 'cmj_head_critical', 2 );

/**
 * CSS crítico inline. Prioridad 9: después de los estilos globales de theme.json
 * (wp_print_styles, prioridad 8) para que el tema gane a igualdad de especificidad.
 */
function cmj_print_critical_css() {
	$critical = get_theme_file_path( 'assets/css/critical.min.css' );
	if ( file_exists( $critical ) ) {
		echo '<style id="cmj-critical">' . file_get_contents( $critical ) . '</style>' . "\n"; // phpcs:ignore
	}
}
add_action( 'wp_head', 'cmj_print_critical_css', 9 );

/**
 * Imagen de cabecera (candidata LCP) de la vista actual.
 */
function cmj_current_hero() {
	if ( is_404() ) {
		return 'error-404-cordero-movil';
	}
	$slug = cmj_current_slug();
	if ( null !== $slug ) {
		return cmj_pages()[ $slug ]['image'];
	}
	return '';
}

/**
 * Presets de "sizes" para cada uso de imagen.
 *
 * @param string $preset Nombre del preset.
 */
function cmj_sizes( $preset ) {
	$map = array(
		'hero'  => '(min-width: 960px) 520px, (min-width: 600px) 440px, 88vw',
		'card'  => '(min-width: 960px) 560px, 92vw',
		'half'  => '(min-width: 960px) 540px, 92vw',
		'wide'  => '(min-width: 1240px) 1200px, 96vw',
		'small' => '(min-width: 960px) 340px, 70vw',
	);
	return isset( $map[ $preset ] ) ? $map[ $preset ] : $map['card'];
}

/**
 * Datos de una ilustración del tema (src, srcset, dimensiones reales leídas del fichero).
 * Variantes esperadas: nombre.webp (1200) + nombre-800/-640/-480.webp.
 *
 * @param string $name   Nombre sin extensión.
 * @param string $preset Preset de sizes.
 */
function cmj_img_data( $name, $preset = 'card' ) {
	static $cache = array();
	$key = $name . '|' . $preset;
	if ( isset( $cache[ $key ] ) ) {
		return $cache[ $key ];
	}
	$rel  = 'assets/img/' . $name . '.webp';
	$path = get_theme_file_path( $rel );
	if ( ! file_exists( $path ) ) {
		$cache[ $key ] = null;
		return null;
	}
	$dims   = function_exists( 'wp_getimagesize' ) ? wp_getimagesize( $path ) : getimagesize( $path );
	$srcset = array();
	foreach ( array( 480, 640, 800 ) as $w ) {
		$v = 'assets/img/' . $name . '-' . $w . '.webp';
		if ( file_exists( get_theme_file_path( $v ) ) ) {
			$srcset[] = get_theme_file_uri( $v ) . ' ' . $w . 'w';
		}
	}
	$src = get_theme_file_uri( $rel );
	if ( $srcset && $dims ) {
		$srcset[] = $src . ' ' . (int) $dims[0] . 'w';
	}
	$cache[ $key ] = array(
		'src'    => $src,
		'width'  => $dims ? (int) $dims[0] : 0,
		'height' => $dims ? (int) $dims[1] : 0,
		'srcset' => implode( ', ', $srcset ),
		'sizes'  => cmj_sizes( $preset ),
	);
	return $cache[ $key ];
}

/**
 * <img> optimizada: width/height explícitos, srcset, y carga eager+high solo en cabeceras.
 *
 * @param string $name   Nombre de la ilustración.
 * @param string $alt    Texto alternativo.
 * @param array  $args   eager (bool), preset (string), class (string).
 */
function cmj_img( $name, $alt, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'eager'  => false,
			'preset' => 'card',
			'class'  => '',
		)
	);
	$img = cmj_img_data( $name, $args['preset'] );
	if ( ! $img ) {
		return '';
	}
	$attrs = sprintf(
		'src="%1$s" alt="%2$s" width="%3$d" height="%4$d"',
		esc_url( $img['src'] ),
		esc_attr( $alt ),
		$img['width'],
		$img['height']
	);
	if ( $img['srcset'] ) {
		$attrs .= sprintf( ' srcset="%1$s" sizes="%2$s"', esc_attr( $img['srcset'] ), esc_attr( $img['sizes'] ) );
	}
	$attrs .= $args['eager'] ? ' loading="eager" fetchpriority="high"' : ' loading="lazy" decoding="async"';
	if ( $args['class'] ) {
		$attrs .= ' class="' . esc_attr( $args['class'] ) . '"';
	}
	return '<img ' . $attrs . '>';
}

/**
 * Isotipo SVG inline: cabeza de cordero + llave de latón.
 *
 * @param int $size Tamaño en px.
 */
function cmj_logo_svg( $size = 44 ) {
	return '<svg class="logo" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><circle cx="24" cy="24" r="22.5" fill="#E5A93C" stroke="#18261E" stroke-width="1.5"/><g fill="#F3E3CB" stroke="#18261E" stroke-width="1.3" stroke-linejoin="round"><path d="M10.2 21.4c-3.2-.2-5.6-1.6-6.4-3.2 2.4-1.3 5.6-1.2 8 .4ZM37.8 21.4c3.2-.2 5.6-1.6 6.4-3.2-2.4-1.3-5.6-1.2-8 .4Z"/></g><g fill="#18261E"><circle cx="15.5" cy="14.5" r="4.6"/><circle cx="20.5" cy="10.8" r="4.9"/><circle cx="27.5" cy="10.8" r="4.9"/><circle cx="32.5" cy="14.5" r="4.6"/><circle cx="13.2" cy="20.5" r="4.2"/><circle cx="34.8" cy="20.5" r="4.2"/><circle cx="13.8" cy="26.8" r="4.3"/><circle cx="34.2" cy="26.8" r="4.3"/><circle cx="17" cy="32.2" r="4.4"/><circle cx="31" cy="32.2" r="4.4"/><circle cx="24" cy="34.6" r="4.8"/></g><path d="M24 14.4c5 0 8.2 2.8 8.2 7.4 0 2.4-.9 4.3-2.2 6-1.4 2.7-3.5 4.8-6 4.8s-4.6-2.1-6-4.8c-1.3-1.7-2.2-3.6-2.2-6 0-4.6 3.2-7.4 8.2-7.4Z" fill="#F3E3CB" stroke="#18261E" stroke-width="1.2"/><g fill="#18261E"><circle cx="20" cy="13.6" r="3.4"/><circle cx="24" cy="12.4" r="3.6"/><circle cx="28" cy="13.6" r="3.4"/></g><path d="M16.4 19.4h15.2M17 19.6c0 2.8.6 4.6 3.2 4.6s2.9-1.9 2.9-4.6ZM31 19.6c0 2.8-.6 4.6-3.2 4.6s-2.9-1.9-2.9-4.6Z" fill="#18261E" stroke="#18261E" stroke-width="1.3" stroke-linejoin="round"/><path d="M18.6 20.8l1.4 1.6M26.5 20.8l1.4 1.6" stroke="#FFFFFF" stroke-width=".9" stroke-linecap="round" opacity=".75"/><ellipse cx="24" cy="28.4" rx="1.7" ry="1.1" fill="#18261E"/><path d="M21.6 30.4q2.4 1.6 4.8 0" fill="none" stroke="#18261E" stroke-width="1" stroke-linecap="round"/></svg>';
}

/**
 * Fuera los presets por defecto de núcleo (paleta, degradados, duotonos, tamaños,
 * espaciados, sombras y proporciones): ~8 KB menos de CSS inline en cada página.
 * Los presets del tema (theme.json) se mantienen intactos.
 *
 * @param WP_Theme_JSON_Data $theme_json Datos por defecto.
 */
function cmj_strip_core_presets( $theme_json ) {
	$data  = $theme_json->get_data();
	$paths = array(
		array( 'color', 'palette' ),
		array( 'color', 'gradients' ),
		array( 'color', 'duotone' ),
		array( 'typography', 'fontSizes' ),
		array( 'spacing', 'spacingSizes' ),
		array( 'shadow', 'presets' ),
		array( 'dimensions', 'aspectRatios' ),
	);
	foreach ( $paths as $path ) {
		if ( isset( $data['settings'][ $path[0] ][ $path[1] ] ) ) {
			$data['settings'][ $path[0] ][ $path[1] ] = array();
		}
	}
	return new WP_Theme_JSON_Data( $data, 'default' );
}
add_filter( 'wp_theme_json_data_default', 'cmj_strip_core_presets' );
