<?php
/**
 * Helpers para patrones: generan marcado de bloques válido (sin avisos de
 * "contenido inesperado" en el editor) y componentes HTML reutilizables.
 *
 * @package cerrajeros-majadahonda
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------
 * Marcado de bloques
 * ------------------------------------------------------------------------ */

/**
 * Bloque core/paragraph.
 *
 * @param string $html  Contenido (admite enlaces y <strong>).
 * @param string $class Clase CSS opcional.
 */
function cmj_b_p( $html, $class = '' ) {
	$attrs = $class ? ' ' . wp_json_encode( array( 'className' => $class ) ) : '';
	$cls   = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	return "<!-- wp:paragraph{$attrs} -->\n<p{$cls}>{$html}</p>\n<!-- /wp:paragraph -->\n";
}

/**
 * Bloque core/heading (h2 por defecto).
 *
 * @param string $text  Texto.
 * @param int    $level Nivel 2-3.
 * @param string $id    Ancla opcional.
 */
function cmj_b_h( $text, $level = 2, $id = '' ) {
	$attrs = array();
	if ( 2 !== $level ) {
		$attrs['level'] = $level;
	}
	if ( $id ) {
		$attrs['anchor'] = $id;
	}
	$json   = $attrs ? ' ' . wp_json_encode( $attrs ) : '';
	$id_att = $id ? ' id="' . esc_attr( $id ) . '"' : '';
	return "<!-- wp:heading{$json} -->\n<h{$level} class=\"wp-block-heading\"{$id_att}>{$text}</h{$level}>\n<!-- /wp:heading -->\n";
}

/**
 * Bloque core/html.
 *
 * @param string $html HTML.
 */
function cmj_b_html( $html ) {
	return "<!-- wp:html -->\n{$html}\n<!-- /wp:html -->\n";
}

/**
 * Apertura de bloque core/group.
 *
 * @param string $tag    Etiqueta (section, div…).
 * @param string $class  Clases.
 * @param string $anchor id opcional.
 */
function cmj_b_open( $tag, $class, $anchor = '' ) {
	$attrs = array( 'className' => $class );
	if ( 'div' !== $tag ) {
		$attrs = array( 'tagName' => $tag ) + $attrs;
	}
	if ( $anchor ) {
		$attrs['anchor'] = $anchor;
	}
	$attrs['layout'] = array( 'type' => 'default' );
	$id_att          = $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '';
	return '<!-- wp:group ' . wp_json_encode( $attrs ) . " -->\n<{$tag}{$id_att} class=\"wp-block-group " . esc_attr( $class ) . "\">\n";
}

/**
 * Cierre de bloque core/group.
 *
 * @param string $tag Etiqueta.
 */
function cmj_b_close( $tag ) {
	return "</{$tag}>\n<!-- /wp:group -->\n";
}

/* ---------------------------------------------------------------------------
 * Componentes
 * ------------------------------------------------------------------------ */

/**
 * Botón de llamada terracota.
 *
 * @param string $label Texto.
 * @param string $extra Clases extra.
 */
function cmj_call_button( $label = 'Llamar al 912 908 972', $extra = '' ) {
	return cmj_tel( cmj_icon_phone() . '<span>' . esc_html( $label ) . '</span>', trim( 'btn btn--call btn--lg ' . $extra ) );
}

/**
 * Cabecera split de página interior (copy + ilustración LCP).
 *
 * @param string $slug    Slug de la página (para la imagen y el alt).
 * @param string $eyebrow Antetítulo.
 * @param string $title   Titular de apoyo (h2).
 * @param string $lead    Entradilla.
 * @param array  $points  Puntos clave.
 */
function cmj_page_hero( $slug, $eyebrow, $title, $lead, $points = array() ) {
	$p    = cmj_pages()[ $slug ];
	$list = '';
	foreach ( $points as $point ) {
		$list .= '<li>' . esc_html( $point ) . '</li>';
	}
	$out  = cmj_b_open( 'section', 'hero hero--page' );
	$out .= cmj_b_open( 'div', 'wrap hero__grid' );
	$out .= cmj_b_open( 'div', 'hero__copy' );
	$out .= cmj_b_p( esc_html( $eyebrow ), 'eyebrow' );
	$out .= cmj_b_h( $title );
	$out .= cmj_b_p( $lead, 'lead' );
	$out .= cmj_b_html(
		'<div class="hero__cta">' . cmj_call_button() . '<span class="hero__note">Urgencias 24 h · festivos incluidos</span></div>'
		. ( $list ? '<ul class="ticks ticks--hero">' . $list . '</ul>' : '' )
	);
	$out .= cmj_b_close( 'div' );
	$out .= cmj_b_html( '<figure class="hero__art">' . cmj_img( $p['image'], $p['alt'], array( 'eager' => true, 'preset' => 'hero' ) ) . '</figure>' );
	$out .= cmj_b_close( 'div' );
	$out .= cmj_b_close( 'section' );
	return $out;
}

/**
 * Sección estándar con título y contenido.
 *
 * @param string $title   h2.
 * @param string $body    Marcado de bloques interior.
 * @param string $class   Clases extra de la sección.
 * @param string $eyebrow Antetítulo opcional.
 * @param string $anchor  id opcional.
 */
function cmj_section( $title, $body, $class = '', $eyebrow = '', $anchor = '' ) {
	$out  = cmj_b_open( 'section', trim( 'sec ' . $class ), $anchor );
	$out .= cmj_b_open( 'div', 'wrap' );
	if ( $eyebrow ) {
		$out .= cmj_b_p( esc_html( $eyebrow ), 'eyebrow' );
	}
	$out .= cmj_b_h( $title );
	$out .= $body;
	$out .= cmj_b_close( 'div' );
	$out .= cmj_b_close( 'section' );
	return $out;
}

/**
 * Rejilla de tarjetas sin encabezados (span.card-title).
 *
 * @param array $items [ [título, texto], … ].
 */
function cmj_cards( $items ) {
	$out = '<ul class="cards">';
	foreach ( $items as $item ) {
		$out .= '<li class="card box"><span class="card-title">' . esc_html( $item[0] ) . '</span><p>' . wp_kses_post( $item[1] ) . '</p></li>';
	}
	return cmj_b_html( $out . '</ul>' );
}

/**
 * Pasos numerados.
 *
 * @param array $items [ [título, texto], … ].
 */
function cmj_steps( $items ) {
	$out = '<ol class="steps">';
	foreach ( $items as $item ) {
		$out .= '<li class="box"><span class="card-title">' . esc_html( $item[0] ) . '</span><p>' . wp_kses_post( $item[1] ) . '</p></li>';
	}
	return cmj_b_html( $out . '</ol>' );
}

/**
 * Lista con checks.
 *
 * @param array $items Textos (admiten enlaces).
 */
function cmj_ticks( $items ) {
	$out = '<ul class="ticks">';
	foreach ( $items as $item ) {
		$out .= '<li>' . wp_kses_post( $item ) . '</li>';
	}
	return cmj_b_html( $out . '</ul>' );
}

/**
 * Enlace a una sección de la home (cobertura y sectores).
 *
 * @param string $hash  Ancla.
 * @param string $label Texto.
 */
function cmj_home_link( $hash, $label ) {
	return '<a href="' . esc_url( home_url( '/#' . $hash ) ) . '">' . esc_html( $label ) . '</a>';
}

/**
 * URL de una página legal: su permalink si existe publicada, "#" si aún no.
 *
 * @param string $slug Slug legal.
 */
function cmj_legal_url( $slug ) {
	$page = get_page_by_path( $slug );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '#';
}

/**
 * Bloques finales comunes de una página de servicio: FAQ + otros servicios.
 *
 * @param string $slug Slug del servicio.
 * @param string $faq_title Título de la sección FAQ.
 */
function cmj_service_tail( $slug, $faq_title ) {
	$out  = cmj_section( $faq_title, '<!-- wp:cmj/faq {"set":"' . esc_attr( $slug ) . '"} /-->' . "\n", 'sec--faq' );
	$out .= cmj_section( 'Otros servicios de cerrajería en Majadahonda', "<!-- wp:cmj/related-services /-->\n", 'sec--related' );
	return $out;
}
