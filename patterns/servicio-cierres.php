<?php
/**
 * Title: Servicio · Cierres metálicos
 * Slug: cmj/servicio-cierres
 * Categories: cmj
 * Inserter: false
 * Description: Contenido completo de /cierres-metalicos/.
 *
 * @package cerrajeros-majadahonda
 */

$cmj_slug = 'cierres-metalicos';

echo cmj_page_hero(
	$cmj_slug,
	'Cierres metálicos · comercios y garajes',
	'Tu persiana de comercio, abierta a tiempo: cierres metálicos en Gran Vía, Casco Antiguo y El Carralero',
	'Apertura urgente y reparación de cierres metálicos enrollables, persianas de comercio, candados de suelo y puertas de garaje en Majadahonda. También ajuste de puertas y carpintería metálica para que todo cierre bien y sin rozamientos.',
	array( 'Urgencias 24 h para comercios', 'Candados de suelo, lamas, ejes y guías', 'Puertas de garaje y carpintería metálica' )
);

echo cmj_section(
	'Averías de cierres metálicos que resolvemos',
	cmj_cards(
		array(
			array( 'Candado de suelo bloqueado', 'Oxidado, forzado o con la llave rota dentro: lo abrimos y, si hace falta, lo sustituimos por un candado blindado.' ),
			array( 'Cerradura central que no gira', 'Desgaste del cilindro o de la leva. Revisamos el mecanismo y cambiamos la cerradura si no tiene arreglo.' ),
			array( 'Lamas dobladas o descolgadas', 'Un golpe o un mal cierre deforma las lamas, que se enganchan en las guías y bloquean la persiana.' ),
			array( 'Eje y muelles descompensados', 'El cierre pesa demasiado, cae de golpe o no termina de subir: hay que revisar el eje enrollable y la tensión de los muelles.' ),
			array( 'Guías torcidas o sucias', 'La suciedad y los golpes frenan la persiana. Limpieza, enderezado y ajuste para que vuelva a correr.' ),
			array( 'Puertas de garaje y metálicas', 'Ajuste de hojas, bisagras, guías y cerraduras en puertas de garaje y carpintería metálica.' ),
		)
	),
	'',
	'Averías frecuentes'
);

echo cmj_section(
	'Cierres metálicos en los ejes comerciales de Majadahonda',
	cmj_b_p( '<strong>Gran Vía y Plaza de Colón:</strong> el eje comercial y de restauración del centro, con persianas que se suben y bajan a diario y sufren mucho desgaste.' )
	. cmj_b_p( '<strong>Casco Antiguo y Calle del Cristo:</strong> comercios tradicionales con cierres veteranos y puertas de cristal con cerraduras de perfil estrecho.' )
	. cmj_b_p( '<strong>El Carralero:</strong> el gran eje comercial y empresarial del municipio, con locales, naves y accesos de servicio en el entorno de Centro Oeste y Equinoccio.' )
	. cmj_b_p( 'Atendemos también cierres y garajes en el resto de zonas de Majadahonda: ' . cmj_home_link( 'cobertura', 'ver mapa de cobertura' ) . '.' ),
	'sec--alt',
	'Zonas comerciales'
);

echo cmj_section(
	'Cómo trabajamos con tu cierre metálico',
	cmj_steps(
		array(
			array( 'Aviso', 'Nos dices dónde está el local y qué hace el cierre: no sube, no baja, está bloqueado o se ha quedado a medias.' ),
			array( 'Apertura o desbloqueo', 'Lo primero es que puedas abrir o dejar el local cerrado y seguro.' ),
			array( 'Reparación', 'Cambiamos o ajustamos la pieza dañada: candado, cerradura, lamas, guías o eje.' ),
			array( 'Recomendaciones', 'Te indicamos el mantenimiento básico, como limpiar y engrasar guías y ejes, para evitar nuevas averías.' ),
		)
	),
	'',
	'Paso a paso'
);

echo cmj_service_tail( $cmj_slug, 'Preguntas frecuentes sobre cierres metálicos en Majadahonda' );
