<?php
/**
 * Title: Servicio · Cambio de cerradura
 * Slug: cmj/servicio-cambio
 * Categories: cmj
 * Inserter: false
 * Description: Contenido completo de /cambio-de-cerradura/.
 *
 * @package cerrajeros-majadahonda
 */

$cmj_slug = 'cambio-de-cerradura';

echo cmj_page_hero(
	$cmj_slug,
	'Cambio de cerraduras y bombines',
	'Cambia tu bombín por uno antibumping y protege tu casa en Majadahonda',
	'Sustituimos cerraduras y bombines en viviendas y negocios de Majadahonda: cilindros de seguridad antibumping, antiganzúa, antitaladro y antirrotura, escudos protectores y cerraduras multipunto para puertas blindadas.',
	array( 'Bombines antibumping de alta seguridad', 'Escudos protectores y multipunto', 'Instalación inmediata en viviendas y negocios' )
);

echo cmj_section(
	'Cuándo conviene cambiar la cerradura o el bombín',
	cmj_ticks(
		array(
			'Al entrar a vivir en una casa o un piso, comprado o de alquiler: no sabes cuántas copias de la llave hay.',
			'Si has perdido las llaves o te las han robado, sobre todo si iban junto a algo con tu dirección.',
			'Después de un intento de robo o si ves marcas de manipulación en el bombín.',
			'Cuando la llave entra con dificultad, se atasca o hay que forzarla para girar.',
			'Si tu bombín es antiguo y no tiene protección antibumping, antiganzúa ni antirrotura.',
		)
	)
	. cmj_b_p( '¿Te has quedado fuera además? Empezamos por la <a href="' . esc_url( cmj_url( 'apertura-de-puertas' ) ) . '">apertura de la puerta sin daños</a> y después cambiamos el cilindro.' ),
	'',
	'Señales de alerta'
);

echo cmj_section(
	'Qué bombín de seguridad elegir para tu puerta',
	cmj_b_p( 'No todos los cilindros protegen igual. Estas son las protecciones que conviene conocer antes de cambiar:', 'sec__intro' )
	. cmj_cards(
		array(
			array( 'Antibumping', 'Impide la apertura por bumping, la técnica que golpea una llave manipulada para alinear los pitones de un cilindro convencional.' ),
			array( 'Antiganzúa', 'Pitones de seguridad y perfiles de llave complejos que dificultan la manipulación con ganzúas.' ),
			array( 'Antitaladro', 'Insertos de acero endurecido que protegen el cilindro frente a la perforación.' ),
			array( 'Antirrotura', 'Línea de rotura controlada: si se intenta partir el bombín, la parte interior sigue bloqueando la cerradura.' ),
			array( 'Escudo protector', 'Cubre el bombín por fuera para que no sobresalga y no se pueda agarrar ni extraer.' ),
			array( 'Cerradura multipunto', 'Varios puntos de anclaje entre la hoja y el marco; habitual en puertas blindadas de pisos y chalés.' ),
		)
	),
	'sec--alt',
	'Niveles de seguridad'
);

echo cmj_section(
	'Cambio de cerradura paso a paso',
	cmj_steps(
		array(
			array( 'Medición', 'Medimos el cilindro actual para que el nuevo encaje en tu cerradura sin obras ni ajustes forzados.' ),
			array( 'Elección', 'Te explicamos las opciones de seguridad que admite tu puerta y eliges con criterio.' ),
			array( 'Sustitución', 'Retiramos el bombín o la cerradura antigua e instalamos la nueva comprobando la alineación.' ),
			array( 'Prueba y llaves', 'Probamos el cierre desde dentro y desde fuera y te entregamos las llaves nuevas.' ),
		)
	),
	'',
	'Así trabajamos'
);

echo cmj_section(
	'Cambio de cerraduras en pisos, chalés y negocios de Majadahonda',
	cmj_b_p( 'En los pisos de la Avenida de España, la Gran Vía y el Valle del Arcipreste es frecuente encontrar cilindros antiguos vulnerables; en los comercios del Casco Antiguo y la Calle del Cristo, cerraduras de perfil estrecho en puertas de cristal; y en los chalés del Pinar del Plantío y el entorno del Monte del Pilar, cerraduras multipunto que conviene revisar por el desgaste de la intemperie.' )
	. cmj_b_p( 'Cubrimos las 15 zonas del municipio: ' . cmj_home_link( 'cobertura', 'consulta el mapa de cobertura' ) . '.' ),
	'sec--alt',
	'Cobertura'
);

echo cmj_service_tail( $cmj_slug, 'Preguntas frecuentes sobre el cambio de cerradura en Majadahonda' );
