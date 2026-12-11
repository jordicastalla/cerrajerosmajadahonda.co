<?php
/**
 * Title: 404 · Urgencias
 * Slug: cmj/contenido-404
 * Categories: cmj
 * Inserter: false
 * Description: Pantalla 404 con el cordero cerrajero, llamada urgente y accesos a servicios y zonas.
 *
 * @package cerrajeros-majadahonda
 */

$cmj_links = '';
foreach ( cmj_service_slugs() as $cmj_slug ) {
	$cmj_links .= '<li><a href="' . esc_url( cmj_url( $cmj_slug ) ) . '">' . esc_html( cmj_pages()[ $cmj_slug ]['service'] ) . '</a></li>';
}
$cmj_links .= '<li>' . cmj_home_link( 'cobertura', 'Zonas de Majadahonda que cubrimos' ) . '</li>';
$cmj_links .= '<li><a href="' . esc_url( cmj_url( 'contacto' ) ) . '">Contacto 24 horas</a></li>';

echo cmj_b_open( 'section', 'hero hero--404' );
echo cmj_b_open( 'div', 'wrap hero__grid' );
echo cmj_b_open( 'div', 'hero__copy' );
echo cmj_b_p( 'Error 404', 'eyebrow' );
echo cmj_b_p( 'Esta página no existe, pero tu puerta sí tiene solución.', 'lead lead--big' );
echo cmj_b_p( 'Si estás fuera de casa o tu cerradura no funciona, llámanos: atendemos urgencias en todo Majadahonda las 24 horas.' );
echo cmj_b_html( '<div class="hero__cta">' . cmj_call_button() . '</div><ul class="links404">' . $cmj_links . '</ul>' );
echo cmj_b_close( 'div' );
echo cmj_b_html( '<figure class="hero__art">' . cmj_img( 'urgencia-cordero-puerta', 'El cordero cerrajero junto a una puerta de madera ya abierta, con un llavero en la mano', array( 'eager' => true, 'preset' => 'hero' ) ) . '</figure>' );
echo cmj_b_close( 'div' );
echo cmj_b_close( 'section' );
