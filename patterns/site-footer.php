<?php
/**
 * Title: Pie del sitio
 * Slug: cmj/site-footer
 * Categories: cmj
 * Inserter: false
 * Description: NAP, servicios, zonas, legales, firma y barra fija inferior de llamada en móvil.
 *
 * @package cerrajeros-majadahonda
 */

$cmj_b     = cmj_business();
$cmj_pages = cmj_pages();

$cmj_svc = '';
foreach ( cmj_service_slugs() as $cmj_slug ) {
	$cmj_svc .= '<li><a href="' . esc_url( cmj_url( $cmj_slug ) ) . '">' . esc_html( $cmj_pages[ $cmj_slug ]['title'] ) . '</a></li>';
}
$cmj_zones = '';
foreach ( cmj_sectors() as $cmj_s ) {
	$cmj_zones .= '<li>' . cmj_home_link( $cmj_s['id'], $cmj_s['name'] ) . '</li>';
}
$cmj_legal = '';
foreach ( array(
	'aviso-legal'            => 'Aviso Legal',
	'politica-de-privacidad' => 'Política de Privacidad',
	'politica-de-cookies'    => 'Política de Cookies',
) as $cmj_slug => $cmj_label ) {
	$cmj_legal .= '<li><a href="' . esc_url( cmj_legal_url( $cmj_slug ) ) . '">' . esc_html( $cmj_label ) . '</a></li>';
}

echo cmj_b_open( 'div', 'foot' );
echo cmj_b_open( 'div', 'wrap foot__grid' );
echo cmj_b_open( 'div', 'foot__brand' );
echo cmj_b_html( '<a class="brand brand--foot" href="' . esc_url( home_url( '/' ) ) . '">' . cmj_logo_svg( 52 ) . '<span class="brand__txt">Cerrajeros <span>Majadahonda</span></span></a><p>Cerrajería local y urgente para los vecinos de Majadahonda: aperturas sin daños, cambio de cerraduras, cerrojos de seguridad y cierres metálicos.</p>' );
echo '<!-- wp:pattern {"slug":"cmj/nap-contacto"} /-->' . "\n";
echo cmj_b_close( 'div' );
echo cmj_b_html(
	'<nav class="foot__col" aria-label="Servicios"><div class="footer-heading">Servicios</div><ul>' . $cmj_svc . '</ul></nav>'
	. '<nav class="foot__col" aria-label="Zonas de Majadahonda"><div class="footer-heading">Zonas de Majadahonda</div><ul>' . $cmj_zones . '<li>' . cmj_home_link( 'cobertura', 'Mapa de cobertura' ) . '</li></ul></nav>'
	. '<nav class="foot__col" aria-label="Empresa"><div class="footer-heading">Empresa</div><ul><li><a href="' . esc_url( cmj_url( 'quienes-somos' ) ) . '">Quiénes Somos</a></li><li><a href="' . esc_url( cmj_url( 'contacto' ) ) . '">Contacto</a></li><li>' . cmj_home_link( 'preguntas-frecuentes', 'Preguntas frecuentes' ) . '</li></ul></nav>'
);
echo cmj_b_close( 'div' );
echo cmj_b_html(
	'<div class="wrap foot__bottom"><p>© ' . esc_html( wp_date( 'Y' ) ) . ' ' . esc_html( $cmj_b['name'] ) . '</p><ul class="foot__legal">' . $cmj_legal . '</ul>'
	. '<p>Desarrollado por <a href="https://www.diania.dev/" target="_blank" rel="noopener">Diània</a></p></div>'
);
echo cmj_b_close( 'div' );
echo cmj_b_html( cmj_tel( cmj_icon_phone() . '<span>Urgencias Majadahonda 24h · ' . esc_html( $cmj_b['phone'] ) . '</span>', 'sticky-call' ) );
