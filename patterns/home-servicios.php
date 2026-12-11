<?php
/**
 * Title: Home · Grid escalonado de 4 servicios
 * Slug: cmj/home-servicios
 * Categories: cmj
 * Description: Rejilla 2x2 asimétrica con filete, sombra dura e ilustración de cada especialidad.
 *
 * @package cerrajeros-majadahonda
 */

$cmj_titles = array(
	'apertura-de-puertas'    => 'Apertura de puertas sin daños',
	'cambio-de-cerradura'    => 'Cambio de cerraduras y bombines',
	'instalacion-de-cerrojo' => 'Instalación de cerrojos de seguridad',
	'cierres-metalicos'      => 'Cierres metálicos y persianas de comercio',
);
$cmj_grid = '<div class="svc-grid">';
$cmj_i    = 0;
foreach ( $cmj_titles as $cmj_slug => $cmj_title ) {
	++$cmj_i;
	$cmj_p     = cmj_pages()[ $cmj_slug ];
	$cmj_grid .= '<article class="svc box svc--' . $cmj_i . '">'
		. '<div class="svc__art">' . cmj_img( $cmj_p['image'], $cmj_p['alt'], array( 'preset' => 'card' ) ) . '</div>'
		. '<div class="svc__body"><span class="svc__num" aria-hidden="true">0' . $cmj_i . '</span>'
		. '<h3><a class="svc__link" href="' . esc_url( cmj_url( $cmj_slug ) ) . '">' . esc_html( $cmj_title ) . '</a></h3>'
		. '<p>' . esc_html( $cmj_p['short'] ) . '</p>'
		. '<span class="svc__more" aria-hidden="true">Ver servicio →</span></div></article>';
}
$cmj_grid .= '</div>';

echo cmj_section(
	'Servicios de cerrajería en Majadahonda',
	cmj_b_p( 'Cuatro especialidades y un mismo oficio: que tu puerta abra cuando tiene que abrir y no se abra cuando no debe. Elige tu caso y te contamos cómo lo resolvemos en cualquier zona del municipio.', 'sec__intro' )
	. cmj_b_html( $cmj_grid ),
	'sec--services',
	'Cerrajería Majadahonda',
	'servicios'
);
