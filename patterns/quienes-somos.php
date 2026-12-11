<?php
/**
 * Title: Quiénes somos
 * Slug: cmj/quienes-somos
 * Categories: cmj
 * Inserter: false
 * Description: Contenido completo de /quienes-somos/.
 *
 * @package cerrajeros-majadahonda
 */

echo cmj_page_hero(
	'quienes-somos',
	'Quiénes somos',
	'Cerrajeros de Majadahonda, para los vecinos de Majadahonda',
	'Somos un equipo local de maestros cerrajeros. Cuando llamas al 912 908 972 hablas directamente con quien va a ir a tu casa o a tu negocio: sin centralitas y sin intermediarios.',
	array( 'Equipo local', 'Oficio artesanal', 'Trato directo 24 h' )
);

echo cmj_section(
	'Un oficio artesanal, hecho con calma y precisión',
	cmj_b_p( 'La cerrajería es un oficio de manos y de paciencia: entender cómo está construida una cerradura, notar cómo gira un cilindro y saber cuándo una puerta se puede abrir sin dañarla. Con esa forma de trabajar atendemos cada aviso, sea una apertura urgente de madrugada o el cambio tranquilo de un bombín.' )
	. cmj_b_p( 'Nuestro símbolo es un cordero maestro cerrajero: un guiño al carácter majariego y al entorno natural del Monte del Pilar, y un recordatorio de lo que queremos transmitir cuando llegamos a una urgencia: calma, oficio y soluciones.' ),
	'',
	'Nuestro oficio'
);

echo cmj_b_open( 'section', 'sec sec--alt' );
echo cmj_b_open( 'div', 'wrap' );
echo cmj_b_open( 'div', 'band__grid' );
echo cmj_b_html( '<figure class="band__art">' . cmj_img( 'quienes-somos-telefono', 'El cordero cerrajero atendiendo una llamada en su mesa de trabajo, con un teléfono rojo de disco y varios llaveros', array( 'preset' => 'half' ) ) . '</figure>' );
echo cmj_b_open( 'div', 'band__copy' );
echo cmj_b_p( 'Cómo trabajamos', 'eyebrow' );
echo cmj_b_h( 'Atención directa, sin intermediarios' );
echo cmj_b_p( 'Hay servicios de cerrajería que funcionan como centralitas y derivan el aviso a terceros. Nosotros no: el teléfono lo atiende el equipo que trabaja en Majadahonda, así que la información que te damos sobre tiempos y soluciones es de primera mano.' );
echo cmj_b_html( '<p class="band__cta">' . cmj_call_button() . '</p>' );
echo cmj_b_close( 'div' );
echo cmj_b_close( 'div' );
echo cmj_cards(
	array(
		array( 'Diagnóstico antes de actuar', 'Miramos la puerta y la cerradura antes de decidir. La técnica se elige según lo que hay, no al revés.' ),
		array( 'Lo menos invasivo primero', 'En aperturas, siempre se intenta primero la técnica no destructiva.' ),
		array( 'Explicaciones claras', 'Te contamos qué le pasa a tu cerradura y qué opciones tienes, sin tecnicismos innecesarios.' ),
		array( 'Todo el municipio', 'Cubrimos las 15 zonas de Majadahonda, del Casco Antiguo a Gran Plaza 2 y de El Carralero al Pinar del Plantío.' ),
	)
);
echo cmj_b_close( 'div' );
echo cmj_b_close( 'section' );

echo cmj_section(
	'Dónde trabajamos: todo Majadahonda',
	cmj_b_p( 'Organizamos el servicio en cuatro sectores para llegar rápido a cualquier punto del municipio: ' . cmj_home_link( 'sector-centro', 'Centro y Eje Histórico' ) . ', ' . cmj_home_link( 'sector-estacion', 'Eje Estación y Monte del Pilar' ) . ', ' . cmj_home_link( 'sector-norte', 'Norte y Urbanizaciones' ) . ' y ' . cmj_home_link( 'sector-sur', 'Sur y Eje Comercial' ) . '.' )
	. cmj_b_p( 'Nuestros servicios: <a href="' . esc_url( cmj_url( 'apertura-de-puertas' ) ) . '">apertura de puertas</a>, <a href="' . esc_url( cmj_url( 'cambio-de-cerradura' ) ) . '">cambio de cerraduras</a>, <a href="' . esc_url( cmj_url( 'instalacion-de-cerrojo' ) ) . '">instalación de cerrojos</a> y <a href="' . esc_url( cmj_url( 'cierres-metalicos' ) ) . '">cierres metálicos</a>.' ),
	'',
	'Cobertura'
);
