<?php
/**
 * Title: Contacto
 * Slug: cmj/contacto
 * Categories: cmj
 * Inserter: false
 * Description: Contenido completo de /contacto/.
 *
 * @package cerrajeros-majadahonda
 */

$cmj_list = '';
foreach ( cmj_sectors() as $cmj_s ) {
	$cmj_names = array();
	foreach ( $cmj_s['zones'] as $cmj_z ) {
		$cmj_names[] = $cmj_z[0];
	}
	$cmj_list .= '<li class="card box"><span class="card-title">' . cmj_home_link( $cmj_s['id'], $cmj_s['name'] ) . ' <small>CP ' . esc_html( implode( ' · ', $cmj_s['cps'] ) ) . '</small></span><p>' . esc_html( implode( ', ', $cmj_names ) ) . '.</p></li>';
}

echo cmj_page_hero(
	'contacto',
	'Contacto 24 horas',
	'Llámanos: te atendemos a cualquier hora en todo Majadahonda',
	'Para urgencias y para cualquier consulta sobre cerraduras, cerrojos o cierres metálicos, el camino más rápido es el teléfono. Atendemos las 24 horas, todos los días del año, festivos incluidos.',
	array( 'Llegada habitual en unos 20 minutos', 'Códigos postales 28220, 28221 y 28222', 'Atención directa, sin intermediarios' )
);

echo cmj_b_open( 'section', 'sec' );
echo cmj_b_open( 'div', 'wrap split' );
echo cmj_b_open( 'div', 'split__a' );
echo cmj_b_p( 'Datos de contacto', 'eyebrow' );
echo cmj_b_h( 'Teléfono y horario de Cerrajeros Majadahonda' );
echo '<!-- wp:pattern {"slug":"cmj/nap-contacto"} /-->' . "\n";
echo cmj_b_close( 'div' );
echo cmj_b_html( '<figure class="band__art">' . cmj_img( 'contacto-cordero-telefono', 'El cordero cerrajero hablando por un teléfono rojo mientras muestra un bombín de latón', array( 'preset' => 'half' ) ) . '</figure>' );
echo cmj_b_open( 'div', 'split__b' );
echo cmj_b_p( 'Para ir más rápido', 'eyebrow' );
echo cmj_b_h( 'Qué decirnos cuando llames' );
echo cmj_ticks(
	array(
		'La dirección exacta y la zona de Majadahonda.',
		'El tipo de puerta: piso, chalet, portal, local comercial o garaje.',
		'Qué ha pasado: llaves dentro, llave rota, cerradura bloqueada, cierre que no sube…',
		'Si hay una urgencia añadida, como un fuego encendido o una persona dependiente dentro (si hay riesgo para alguien, llama primero al 112).',
	)
);
echo cmj_b_close( 'div' );
echo cmj_b_close( 'div' );
echo cmj_b_close( 'section' );

echo cmj_section(
	'Zonas y códigos postales que cubrimos en Majadahonda',
	cmj_b_html( '<ul class="cards">' . $cmj_list . '</ul>' ),
	'sec--alt',
	'Cobertura'
);

echo cmj_section(
	'Preguntas frecuentes sobre el contacto',
	'<!-- wp:cmj/faq {"set":"contacto"} /-->' . "\n",
	'sec--faq',
	'Dudas habituales'
);
