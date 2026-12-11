<?php
/**
 * Title: Servicio · Instalación de cerrojo
 * Slug: cmj/servicio-cerrojo
 * Categories: cmj
 * Inserter: false
 * Description: Contenido completo de /instalacion-de-cerrojo/.
 *
 * @package cerrajeros-majadahonda
 */

$cmj_slug = 'instalacion-de-cerrojo';

echo cmj_page_hero(
	$cmj_slug,
	'Cerrojos de seguridad FAC y Lince',
	'Un segundo cierre que marca la diferencia en chalés, adosados y bajos de Majadahonda',
	'Instalamos cerrojos de seguridad FAC y Lince como refuerzo de la cerradura principal. Son especialmente recomendables en viviendas con acceso directo desde la calle o el jardín: chalés del Pinar del Plantío y del entorno del Monte del Pilar, adosados de El Tejar y bajos de todo el municipio.',
	array( 'Cerrojos FAC y Lince', 'Instalación limpia y garantizada', 'Refuerzo para chalés y bajos' )
);

echo cmj_section(
	'Por qué instalar un cerrojo de seguridad',
	cmj_ticks(
		array(
			'Añade un segundo punto de cierre independiente de la cerradura principal.',
			'Si alguien consigue manipular la cerradura, la puerta sigue retenida por el cerrojo.',
			'El cerradero atornillado al marco refuerza la puerta frente al apalancamiento.',
			'Con pomo interior, puedes bloquear la puerta desde dentro cuando estás en casa.',
			'Combinado con un <a href="' . esc_url( cmj_url( 'cambio-de-cerradura' ) ) . '">bombín antibumping</a>, eleva la seguridad de toda la puerta.',
		)
	),
	'',
	'Ventajas'
);

echo cmj_section(
	'Tipos de cerrojo que instalamos en Majadahonda',
	cmj_cards(
		array(
			array( 'Cerrojo de sobreponer con bombín', 'Llave de seguridad por fuera y pomo por dentro. La opción más habitual para reforzar la puerta de entrada.' ),
			array( 'Cerrojo con llave por ambos lados', 'Indicado cuando hay cristal cerca de la cerradura, para que no se pueda abrir desde fuera alcanzando el pomo.' ),
			array( 'Cerrojo con escudo protector', 'El bombín queda cubierto por un escudo que dificulta su extracción o rotura.' ),
		)
	),
	'sec--alt',
	'Modelos'
);

echo cmj_section(
	'Instalación de cerrojos paso a paso',
	cmj_steps(
		array(
			array( 'Estudio de la puerta', 'Revisamos el grosor de la hoja, el marco y el espacio disponible junto a la cerradura principal.' ),
			array( 'Elección del modelo', 'Te proponemos el cerrojo FAC o Lince que mejor encaja con tu puerta y tu forma de uso.' ),
			array( 'Montaje y anclaje', 'Taladrado limpio, fijación de la caja a la hoja y del cerradero reforzado al marco.' ),
			array( 'Ajuste y prueba', 'Comprobamos que el pestillo entra sin rozar y que el cierre es suave por dentro y por fuera.' ),
		)
	),
	'',
	'Así trabajamos'
);

echo cmj_section(
	'Cerrojos para chalés y bajos en Majadahonda',
	cmj_b_p( 'Las viviendas con más puntos de acceso son las que más se benefician de un segundo cierre: chalés independientes entre pinos en el Pinar del Plantío, urbanizaciones del entorno del Monte del Pilar, adosados de El Tejar, chalés de Los Satélites y Roza Martín y bajos con puerta a la calle en cualquier zona.' )
	. cmj_b_p( 'Instalamos cerrojos en los códigos postales 28220, 28221 y 28222: ' . cmj_home_link( 'cobertura', 'ver las 15 zonas que cubrimos' ) . '.' ),
	'sec--alt',
	'Cobertura'
);

echo cmj_service_tail( $cmj_slug, 'Preguntas frecuentes sobre la instalación de cerrojos en Majadahonda' );
