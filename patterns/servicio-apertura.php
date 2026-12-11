<?php
/**
 * Title: Servicio · Apertura de puertas
 * Slug: cmj/servicio-apertura
 * Categories: cmj
 * Inserter: false
 * Description: Contenido completo de /apertura-de-puertas/.
 *
 * @package cerrajeros-majadahonda
 */

$cmj_slug = 'apertura-de-puertas';

echo cmj_page_hero(
	$cmj_slug,
	'Apertura de puertas · 24 horas',
	'¿Te has quedado fuera? Abrimos tu puerta en Majadahonda sin romper la cerradura',
	'Llaves olvidadas dentro, puerta cerrada de golpe, llave perdida o rota en el bombín. Acudimos a pisos, adosados y chalés de todo Majadahonda con herramientas de apertura no destructiva, también en puertas blindadas y acorazadas.',
	array( 'Llegada habitual en unos 20 minutos', 'Técnicas de apertura no destructivas', 'Pisos, adosados, chalés y portales' )
);

echo cmj_section(
	'Aperturas de puertas más habituales en Majadahonda',
	cmj_b_p( 'Cada apertura empieza por entender qué ha pasado y qué puerta tenemos delante. Estos son los avisos que más atendemos en el municipio:', 'sec__intro' )
	. cmj_cards(
		array(
			array( 'Puerta cerrada de golpe', 'La llave se ha quedado dentro y la puerta solo está retenida por el resbalón. Es la apertura más rápida y suele resolverse sin tocar el cilindro.' ),
			array( 'Puerta cerrada con llave', 'Si la cerradura tiene la vuelta echada hay que trabajar sobre el cilindro. Antes de elegir la técnica identificamos el modelo de bombín y su protección.' ),
			array( 'Llave rota dentro del bombín', 'Extraemos el fragmento con útiles específicos. Si el cilindro ha quedado dañado, se sustituye por uno nuevo con sus llaves.' ),
			array( 'Llave perdida o robada', 'Abrimos la puerta y te recomendamos cambiar el bombín, porque quien tenga esas llaves podría entrar. Puedes aprovechar la visita para el <a href="' . esc_url( cmj_url( 'cambio-de-cerradura' ) ) . '">cambio de cerradura</a>.' ),
			array( 'Puertas blindadas y acorazadas', 'Muy presentes en los chalés del Pinar del Plantío, el entorno del Monte del Pilar y Los Satélites. Requieren revisar el escudo y la cerradura multipunto antes de actuar.' ),
			array( 'Portales y zonas comunes', 'Resbalones desgastados y cerraduras eléctricas de portales comunitarios, frecuentes en la Carretera del Plantío, La Sacedilla y El Tejar.' ),
		)
	),
	'',
	'Casos reales de apertura'
);

echo cmj_section(
	'Cómo hacemos una apertura de puerta sin daños',
	cmj_steps(
		array(
			array( 'Llamada', 'Nos cuentas qué ha pasado, el tipo de puerta y la dirección. Te indicamos el tiempo estimado de llegada a tu zona.' ),
			array( 'Llegada', 'Salimos hacia tu dirección en Majadahonda; el tiempo de llegada habitual es de unos 20 minutos.' ),
			array( 'Diagnóstico', 'Revisamos la puerta, la cerradura y el bombín para elegir la técnica menos invasiva posible.' ),
			array( 'Apertura', 'Aplicamos técnicas no destructivas, como la apertura por el resbalón o la manipulación del cilindro. Si fuera imprescindible sustituir el bombín, te lo explicamos antes.' ),
			array( 'Comprobación', 'Verificamos que la cerradura funciona y, si el cilindro es vulnerable al bumping o a la rotura, te explicamos las opciones de mejora.' ),
		)
	),
	'sec--alt',
	'Paso a paso'
);

echo cmj_section(
	'Apertura de puertas en todas las zonas de Majadahonda',
	cmj_b_p( 'En el Casco Antiguo y la Gran Vía abundan los pisos en edificios clásicos y residenciales; en El Tejar y La Sacedilla, los adosados y bloques bajos; y en el Pinar del Plantío, el entorno del Monte del Pilar, Los Satélites y Roza Martín, los chalés independientes con cerraduras multipunto. Atendemos aperturas en las 15 zonas del municipio, en los códigos postales 28220, 28221 y 28222.' )
	. cmj_b_p( 'Consulta el ' . cmj_home_link( 'cobertura', 'mapa de cobertura por sectores' ) . ' o revisa la ' . cmj_home_link( 'cobertura', 'tabla de averías habituales por tipo de puerta' ) . '.' ),
	'',
	'Cobertura'
);

echo cmj_service_tail( $cmj_slug, 'Preguntas frecuentes sobre apertura de puertas en Majadahonda' );
