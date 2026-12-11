<?php
/**
 * Title: Home · Cobertura local (mapa SVG + 15 zonas + tabla diagnóstica)
 * Slug: cmj/home-cobertura
 * Categories: cmj
 * Description: Mapa esquemático SVG ligero con 4 chinchetas, selector de sector sin JS (todo el contenido visible para Googlebot) y tabla diagnóstica local.
 *
 * @package cerrajeros-majadahonda
 */

$cmj_b       = cmj_business();
$cmj_sectors = cmj_sectors();

/* --- Mapa esquemático SVG inline (< 4 KB, estilos como atributos para no engordar main.css) --- */
$cmj_pins = '';
foreach ( $cmj_sectors as $cmj_s ) {
	$cmj_pins .= sprintf(
		'<a class="pin pin--%1$d" href="#%2$s" style="text-decoration:none" aria-label="Sector %1$d: %3$s"><g transform="translate(%4$d %5$d)"><g class="pin__s"><path fill="#D94E34" stroke="#18261E" stroke-width="1.5" d="M0 0C-6-8-12-13-12-20a12 12 0 1 1 24 0C12-13 6-8 0 0Z"/><circle fill="#fff" cy="-20" r="7.5"/><text y="-16">%1$d</text></g></g></a>',
		$cmj_s['num'],
		esc_attr( $cmj_s['id'] ),
		esc_attr( $cmj_s['name'] ),
		$cmj_s['pin'][0],
		$cmj_s['pin'][1]
	);
}
$cmj_map = '<svg class="map" viewBox="0 0 400 280" role="img" aria-labelledby="map-t"><title id="map-t">Mapa esquemático de Majadahonda con los 4 sectores de servicio</title>'
	. '<path fill="#F4ECDF" stroke="#18261E" stroke-width="1.5" d="M52 70C80 38 140 22 196 24s104 10 142 36c34 24 46 72 30 118s-62 76-122 84-126 0-170-30C38 206 22 160 30 118c4-20 10-34 22-48Z"/>'
	. '<path fill="#143D2B" d="M292 150c28-14 64-10 74 20 8 28-16 60-48 66-26 4-48-14-48-38 0-22 6-40 22-48Z"/>'
	. '<g fill="#3B7A57"><circle cx="300" cy="172" r="5"/><circle cx="318" cy="160" r="4"/><circle cx="340" cy="168" r="5"/><circle cx="292" cy="206" r="4"/><circle cx="350" cy="206" r="4"/><circle cx="322" cy="222" r="5"/></g>'
	. '<g fill="none" stroke="#18261E" stroke-linecap="round"><path stroke="#E5A93C" stroke-width="7" d="M20 252c100-6 200 16 380-22"/><path stroke-width="3" d="M164 160l70-14M206 150c30 0 54 8 82 22M196 150l-48-44"/>'
	. '<path stroke-width="5" stroke-linecap="butt" d="M262 0c14 40 28 80 50 104 24 26 58 36 88 42"/><path stroke="#fff" stroke-width="2.5" stroke-linecap="butt" stroke-dasharray="5 5" d="M262 0c14 40 28 80 50 104 24 26 58 36 88 42"/></g>'
	. '<g stroke="#18261E" stroke-width="2"><rect fill="#fff" x="306" y="98" width="12" height="12" rx="2"/><rect fill="#E5A93C" x="190" y="144" width="12" height="12" rx="1"/></g>'
	. '<g font-size="10" font-weight="700" fill="#18261E"><text x="208" y="170">Plaza Mayor</text><text x="160" y="176" text-anchor="end">Gran Vía</text><text x="146" y="104" text-anchor="end">Av. de España</text><text x="240" y="141">Ctra. del Plantío</text><text x="264" y="40" text-anchor="end">Cercanías</text><text x="60" y="244">M-503</text><text x="176" y="16">↑ Las Rozas</text><text fill="#fff" x="318" y="196" text-anchor="middle">Monte del Pilar</text></g>'
	. '<g font-size="12" font-weight="700" text-anchor="middle" fill="#18261E">' . $cmj_pins . '</g>'
	. '</svg>';

/* --- Selector + fichas de sector (todo visible; el selector solo resalta) --- */
$cmj_pick = '<fieldset class="cov__pick"><legend>Elige tu sector para resaltarlo en el mapa</legend>';
foreach ( $cmj_sectors as $cmj_s ) {
	$cmj_pick .= sprintf(
		'<input type="radio" name="cmj-sector" id="s%1$d" value="%1$d"%3$s><label for="s%1$d"><span aria-hidden="true">%1$d</span>%2$s</label>',
		$cmj_s['num'],
		esc_html( $cmj_s['name'] ),
		1 === $cmj_s['num'] ? ' checked' : ''
	);
}
$cmj_pick .= '</fieldset>';

$cmj_cards = '<div class="sectors">';
foreach ( $cmj_sectors as $cmj_s ) {
	$cmj_cards .= '<article class="sector box sector--' . $cmj_s['num'] . '" id="' . esc_attr( $cmj_s['id'] ) . '">'
		. '<div class="sector__head"><span class="sector__num" aria-hidden="true">' . $cmj_s['num'] . '</span>'
		. '<h3>' . esc_html( $cmj_s['name'] ) . '</h3>'
		. '<span class="sector__cp">CP ' . esc_html( implode( ' · ', $cmj_s['cps'] ) ) . '</span></div><ul class="zones">';
	foreach ( $cmj_s['zones'] as $cmj_z ) {
		$cmj_cards .= '<li><span class="zone__n">' . esc_html( $cmj_z[0] ) . '</span>'
			. '<span class="zone__d">' . esc_html( $cmj_z[1] ) . '</span>'
			. '<span class="zone__km">Plaza Mayor: ' . esc_html( $cmj_z[2] ) . ' · Estación: ' . esc_html( $cmj_z[3] ) . '</span></li>';
	}
	$cmj_cards .= '</ul></article>';
}
$cmj_cards .= '</div>';

$cmj_ui = '<div class="cov">' . $cmj_pick . '<div class="cov__grid"><figure class="cov__map box">' . $cmj_map
	. '<figcaption>Mapa esquemático (no a escala). Distancias aproximadas a la Plaza Mayor y a la Estación de Cercanías.</figcaption></figure>'
	. $cmj_cards . '</div></div>';

/* --- Tabla diagnóstica local --- */
$cmj_rows = '';
foreach ( cmj_diagnostic_rows() as $cmj_r ) {
	$cmj_rows .= '<tr><th scope="row" data-label="Tipo de puerta">' . esc_html( $cmj_r[0] ) . '</th>'
		. '<td data-label="Zona habitual">' . esc_html( $cmj_r[1] ) . '</td>'
		. '<td data-label="Problema frecuente">' . esc_html( $cmj_r[2] ) . '</td>'
		. '<td data-label="Qué conviene revisar">' . wp_kses_post( $cmj_r[3] ) . '</td></tr>';
}
$cmj_table = '<div class="table-wrap box"><table class="diag"><caption class="sr-only">Tipo de puerta, zona habitual de Majadahonda, problema frecuente y qué conviene revisar</caption>'
	. '<thead><tr><th scope="col">Tipo de puerta</th><th scope="col">Zona habitual</th><th scope="col">Problema frecuente</th><th scope="col">Qué conviene revisar</th></tr></thead>'
	. '<tbody>' . $cmj_rows . '</tbody></table></div>';

echo cmj_section(
	'Cerrajeros en todos los barrios y urbanizaciones de Majadahonda',
	cmj_b_p( 'Majadahonda suma ' . esc_html( $cmj_b['population'] ) . ' habitantes (' . esc_html( $cmj_b['population_y'] ) . ') repartidos entre un casco histórico de calles peatonales, ejes comerciales como la Gran Vía o El Carralero y urbanizaciones de chalés junto al Monte del Pilar. Cada zona tiene sus puertas y sus averías típicas, por eso organizamos el servicio en <strong>4 sectores y 15 zonas</strong> que cubren los códigos postales 28220, 28221 y 28222.', 'sec__intro' )
	. cmj_b_html( '<figure class="cov__vignette box">' . cmj_img( 'mapa-zonas-majadahonda', 'Tres viñetas del cordero cerrajero: en una plaza con soportales y fuente, en el andén de una estación de tren entre pinos y chalés, y ante edificios comerciales y viviendas', array( 'preset' => 'wide' ) ) . '</figure>' )
	. cmj_b_html( $cmj_ui )
	. cmj_b_h( 'Averías habituales por tipo de puerta y zona de Majadahonda', 3 )
	. cmj_b_p( 'Lo que más vemos en cada tipo de puerta del municipio y qué conviene revisar antes de que la avería vaya a más.', 'sec__intro' )
	. cmj_b_html( $cmj_table ),
	'sec--coverage',
	'Cobertura local · 4 sectores · 15 zonas',
	'cobertura'
);
