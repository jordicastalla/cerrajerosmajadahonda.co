<?php
/**
 * Datos de negocio: fuente única de verdad.
 *
 * Todo lo que se repite (NAP, zonas, servicios, FAQs, SEO por página) vive aquí
 * y lo consumen por igual los patrones, los bloques dinámicos y el JSON-LD.
 * Así el HTML visible y el Schema nunca se desincronizan.
 *
 * @package cerrajeros-majadahonda
 */

defined( 'ABSPATH' ) || exit;

/**
 * NAP y datos generales del negocio.
 */
function cmj_business() {
	return array(
		'name'         => 'Cerrajeros Majadahonda',
		'phone'        => '912 908 972',
		'phone_e164'   => '+34912908972',
		'locality'     => 'Majadahonda',
		'region'       => 'Comunidad de Madrid',
		'country'      => 'ES',
		'postal_codes' => array( '28220', '28221', '28222' ),
		'population'   => '73.625',
		'population_y' => 'INE 2025',
		'hours_label'  => 'Disponibles 24 horas, todos los días del año (festivos incluidos)',
		'wikipedia'    => 'https://es.wikipedia.org/wiki/Majadahonda',
	);
}

/**
 * Enlace telefónico listo para imprimir.
 *
 * @param string $label Texto visible. Por defecto, el teléfono.
 * @param string $class Clases CSS.
 */
function cmj_tel( $label = '', $class = '' ) {
	$b     = cmj_business();
	$label = $label ? $label : $b['phone'];
	return sprintf(
		'<a class="%1$s" href="tel:%2$s">%3$s</a>',
		esc_attr( $class ),
		esc_attr( $b['phone_e164'] ),
		$label
	);
}

/**
 * Icono de teléfono inline (decorativo).
 */
function cmj_icon_phone() {
	return '<svg class="ico" aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 24 24"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2Z"/></svg>';
}

/**
 * Las 15 zonas de Majadahonda agrupadas en 4 sectores.
 * Distancias aproximadas (datos del briefing del cliente).
 */
function cmj_sectors() {
	return array(
		array(
			'id'    => 'sector-centro',
			'num'   => 1,
			'name'  => 'Centro y Eje Histórico',
			'cps'   => array( '28220', '28221' ),
			'pin'   => array( 196, 150 ),
			'zones' => array(
				array( 'Casco Antiguo y Plaza Mayor', 'Calle peatonal, Iglesia de Santa Catalina, Calle del Cristo, comercios tradicionales y edificios clásicos.', '0 m', '2,2 km' ),
				array( 'Gran Vía y Plaza de Colón', 'Eje comercial y de restauración, Avenida de España, Casa de la Cultura y pisos residenciales.', '400 m', '2,0 km' ),
				array( 'Cerro del Aire y Las Norias', 'Entorno del Auditorio, biblioteca, centro de salud y urbanizaciones próximas a la Carretera del Plantío.', '800 m', '1,4 km' ),
				array( 'La Granadilla y Cerro de la Mina', 'Zona residencial familiar con polideportivos, parques y colegios.', '650 m', '2,8 km' ),
			),
		),
		array(
			'id'    => 'sector-estacion',
			'num'   => 2,
			'name'  => 'Eje Estación y Monte del Pilar',
			'cps'   => array( '28220', '28221' ),
			'pin'   => array( 312, 98 ),
			'zones' => array(
				array( 'La Sacedilla y La Estación', 'Entorno de la Estación de Cercanías de Majadahonda, pinares y urbanizaciones.', '2,3 km', '100 m' ),
				array( 'El Tejar', 'Chalés adosados y bloques bajos en el límite con Las Rozas.', '1,7 km', '650 m' ),
				array( 'Pinar del Plantío', 'Chalés independientes entre pinos junto al Monte del Pilar y la Carretera del Plantío.', '2,6 km', '2,3 km' ),
				array( 'Entorno Monte del Pilar', 'Urbanizaciones y accesos perimetrales del bosque protegido de 243 hectáreas.', '3,0 km', '1,3 km' ),
			),
		),
		array(
			'id'    => 'sector-norte',
			'num'   => 3,
			'name'  => 'Norte y Urbanizaciones',
			'cps'   => array( '28220', '28222' ),
			'pin'   => array( 168, 64 ),
			'zones' => array(
				array( 'Valle del Arcipreste', 'Barrio residencial tranquilo articulado en torno al parque con pista de atletismo.', '950 m', '3,0 km' ),
				array( 'Avenida de Guadarrama y Huerta Vieja', 'Eje norte junto al Centro Deportivo Huerta Vieja y el Polideportivo Príncipe Felipe.', '950 m', '2,6 km' ),
				array( 'Coto Blanco y Cerro del Espino', 'Viviendas junto al Gran Parque Felipe VI y el Estadio Cerro del Espino.', '1,7 km', '2,0 km' ),
				array( 'Gran Plaza 2 y Zona Norte', 'Nuevas promociones residenciales y entorno comercial Gran Plaza 2 junto a Las Rozas.', '3,0 km', '4,8 km' ),
			),
		),
		array(
			'id'    => 'sector-sur',
			'num'   => 4,
			'name'  => 'Sur y Eje Comercial',
			'cps'   => array( '28220', '28222' ),
			'pin'   => array( 120, 214 ),
			'zones' => array(
				array( 'El Carralero', 'Gran eje comercial y empresarial con Centro Oeste, Equinoccio, Milenium y Palacio de Hielo.', '2,0 km', '3,0 km' ),
				array( 'Valle de la Oliva y Puerta de Hierro', 'Entorno del Hospital Universitario Puerta de Hierro, polideportivo y urbanizaciones nuevas.', '2,7 km', '3,5 km' ),
				array( 'Los Satélites y Roza Martín', 'Urbanizaciones residenciales y chalés al oeste del municipio rodeados de campo.', '3,4 km', '5,4 km' ),
			),
		),
	);
}

/**
 * Lista plana de las 15 zonas (para Schema areaServed y textos).
 */
function cmj_zone_names() {
	$out = array();
	foreach ( cmj_sectors() as $s ) {
		foreach ( $s['zones'] as $z ) {
			$out[] = $z[0];
		}
	}
	return $out;
}

/**
 * Tabla diagnóstica local: tipo de puerta | zona | problema | qué revisar.
 * Los enlaces se resuelven con cmj_url().
 */
function cmj_diagnostic_rows() {
	return array(
		array(
			'Puerta de chalet independiente',
			'Entorno del Monte del Pilar y Pinar del Plantío',
			'Desgaste por intemperie y desajustes en cierres multipunto.',
			'Revisar estado del cilindro, escudo protector e <a href="' . esc_url( cmj_url( 'instalacion-de-cerrojo' ) ) . '">instalación de cerrojo</a>.',
		),
		array(
			'Puerta de piso residencial',
			'Avenida de España, Gran Vía y Valle del Arcipreste',
			'Cilindros antiguos vulnerables o llaves olvidadas dentro.',
			'Valorar <a href="' . esc_url( cmj_url( 'cambio-de-cerradura' ) ) . '">cambio de cerradura</a> con bombín antibumping o <a href="' . esc_url( cmj_url( 'apertura-de-puertas' ) ) . '">apertura sin daños</a>.',
		),
		array(
			'Puerta de portal comunitario',
			'Carretera del Plantío, La Sacedilla y El Tejar',
			'Desgaste del resbalón y averías por tránsito continuo.',
			'Revisar ajuste del muelle cierrapuertas y cerradura eléctrica.',
		),
		array(
			'Cierre de local comercial o nave',
			'Entorno de Gran Vía y El Carralero',
			'Bloqueos en candados de suelo, lamas o ejes enrollables.',
			'Reparación urgente o apertura de <a href="' . esc_url( cmj_url( 'cierres-metalicos' ) ) . '">cierres metálicos</a>.',
		),
		array(
			'Puerta de cristal de negocio u oficina',
			'Calle del Cristo y Casco Antiguo',
			'Desajustes en el marco o fallo en cerraduras de perfil estrecho.',
			'Comprobar compatibilidad del bombín y punto de anclaje.',
		),
	);
}

/**
 * Páginas del sitio: slug => datos SEO, H1 por defecto, miga de pan e imagen de cabecera.
 * '' es la portada.
 */
function cmj_pages() {
	return array(
		''                       => array(
			'title'  => 'Inicio',
			'crumb'  => 'Inicio',
			'h1'     => 'Cerrajeros Majadahonda 24 horas · Cerrajería urgente en todo el municipio',
			'seo'    => 'Cerrajeros Majadahonda 24h · Urgencias · 912 908 972',
			'desc'   => 'Cerrajeros en Majadahonda disponibles 24 horas. Llegamos en 20 minutos a cualquier zona del municipio para aperturas sin daños: 912 908 972.',
			'image'  => 'hero-cordero-cerrajero',
			'alt'    => 'La mascota de Cerrajeros Majadahonda: un cordero negro con gafas de sol y chaleco verde que lleva al hombro una gran llave dorada y un bombín en la mano',
		),
		'apertura-de-puertas'    => array(
			'title'   => 'Apertura de Puertas',
			'crumb'   => 'Apertura de Puertas',
			'h1'      => 'Apertura de puertas en Majadahonda sin daños, 24 horas',
			'seo'     => 'Apertura de Puertas en Majadahonda 24h · 912 908 972',
			'desc'    => '¿Te has dejado las llaves dentro? Apertura de puertas urgente en Majadahonda sin romper la cerradura en pisos y chalés: 912 908 972.',
			'image'   => 'servicio-apertura',
			'alt'     => 'El cordero cerrajero abriendo con ganzúas la cerradura de una puerta de madera',
			'service' => 'Apertura de puertas sin daños',
			'short'   => 'Pisos, adosados y chalés con puertas blindadas o acorazadas. Técnicas no destructivas siempre que la cerradura lo permite.',
		),
		'cambio-de-cerradura'    => array(
			'title'   => 'Cambio de Cerradura',
			'crumb'   => 'Cambio de Cerradura',
			'h1'      => 'Cambio de cerraduras y bombines antibumping en Majadahonda',
			'seo'     => 'Cambio de Cerraduras en Majadahonda · 912 908 972',
			'desc'    => 'Sustitución de cerraduras y bombines antibumping de alta seguridad en Majadahonda. Instalación inmediata en viviendas y negocios: 912 908 972.',
			'image'   => 'servicio-cambio',
			'alt'     => 'El cordero cerrajero mostrando un bombín de seguridad de latón y un juego de llaves',
			'service' => 'Cambio de cerraduras y bombines antibumping',
			'short'   => 'Bombines de seguridad antibumping, antiganzúa y antirrotura, escudos protectores y cerraduras multipunto.',
		),
		'instalacion-de-cerrojo' => array(
			'title'   => 'Instalación de Cerrojo',
			'crumb'   => 'Instalación de Cerrojo',
			'h1'      => 'Instalación de cerrojos de seguridad FAC y Lince en Majadahonda',
			'seo'     => 'Instalación de Cerrojos en Majadahonda · 912 908 972',
			'desc'    => 'Refuerza la seguridad de tu vivienda con cerrojos FAC y Lince en Majadahonda. Instalación limpia y garantizada 24h: 912 908 972.',
			'image'   => 'servicio-cerrojo',
			'alt'     => 'El cordero cerrajero atornillando un cerrojo de seguridad en una puerta',
			'service' => 'Instalación de cerrojos de seguridad',
			'short'   => 'Cerrojos FAC y Lince como segundo punto de cierre: especialmente útiles en chalés, adosados y bajos.',
		),
		'cierres-metalicos'      => array(
			'title'   => 'Cierres Metálicos',
			'crumb'   => 'Cierres Metálicos',
			'h1'      => 'Reparación y apertura de cierres metálicos en Majadahonda',
			'seo'     => 'Cierres Metálicos en Majadahonda 24h · 912 908 972',
			'desc'    => 'Apertura y reparación de cierres metálicos, persianas de comercio y puertas de garaje en Gran Vía, Casco Antiguo y El Carralero: 912 908 972.',
			'image'   => 'servicio-cierres',
			'alt'     => 'El cordero cerrajero cerrando con candado la persiana metálica enrollable de un comercio',
			'service' => 'Reparación y apertura de cierres metálicos',
			'short'   => 'Persianas de comercio, cierres enrollables, candados de suelo y puertas de garaje en Gran Vía, Casco Antiguo y El Carralero.',
		),
		'quienes-somos'          => array(
			'title' => 'Quiénes Somos',
			'crumb' => 'Quiénes Somos',
			'h1'    => 'Quiénes somos: cerrajeros locales de Majadahonda',
			'seo'   => 'Quiénes Somos · Cerrajeros Majadahonda · 912 908 972',
			'desc'  => 'Conoce a nuestro equipo de maestros cerrajeros en Majadahonda. Trato directo, oficio local y asistencia rápida 24h: 912 908 972.',
			'image' => 'quienes-somos-taller',
			'alt'   => 'El cordero cerrajero en su banco de trabajo, ajustando un bombín con herramientas y llaves sobre la mesa',
		),
		'contacto'               => array(
			'title' => 'Contacto',
			'crumb' => 'Contacto',
			'h1'    => 'Contacto: cerrajeros en Majadahonda 24 horas',
			'seo'   => 'Contacto Cerrajeros Majadahonda 24 Horas · 912 908 972',
			'desc'  => 'Contacta con Cerrajeros Majadahonda las 24 horas, festivos incluidos. Llegada rápida en menos de 20 minutos: 912 908 972.',
			'image' => 'contacto-cordero-maletin',
			'alt'   => 'El cordero cerrajero caminando con su caja de herramientas y un candado',
		),
	);
}

/**
 * Slugs de los 4 servicios, en orden.
 */
function cmj_service_slugs() {
	return array( 'apertura-de-puertas', 'cambio-de-cerradura', 'instalacion-de-cerrojo', 'cierres-metalicos' );
}

/**
 * Slugs legales (noindex + fuera del sitemap si existen).
 */
function cmj_legal_slugs() {
	return array( 'aviso-legal', 'politica-de-privacidad', 'politica-de-cookies' );
}

/**
 * URL interna de una página del sitio por su slug ('' = portada).
 * Usa el permalink real si la página existe; si no, la ruta canónica.
 *
 * @param string $slug Slug de página.
 */
function cmj_url( $slug = '' ) {
	if ( '' === $slug ) {
		return home_url( '/' );
	}
	static $cache = array();
	if ( ! isset( $cache[ $slug ] ) ) {
		$page           = get_page_by_path( $slug );
		$cache[ $slug ] = ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
	}
	return $cache[ $slug ];
}

/**
 * Slug de la página actual dentro del mapa cmj_pages(), o null.
 */
function cmj_current_slug() {
	if ( is_front_page() ) {
		return '';
	}
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( cmj_pages()[ $slug ] ) ) {
			return $slug;
		}
	}
	return null;
}

/**
 * Preguntas frecuentes por contexto. Se pintan con el bloque cmj/faq
 * y alimentan el FAQPage del JSON-LD (mismo array = cero desajustes).
 *
 * @param string $set Conjunto de preguntas.
 */
function cmj_faqs( $set ) {
	$tel  = '912 908 972';
	$sets = array(
		'home'                   => array(
			array( '¿Cuánto tarda en llegar un cerrajero en Majadahonda?', 'Nuestro tiempo de llegada habitual es de unos 20 minutos a cualquier zona del municipio, del Casco Antiguo a Roza Martín o Gran Plaza 2. Puede variar con el tráfico y la hora; al llamar al ' . $tel . ' te indicamos una estimación para tu dirección.' ),
			array( '¿Trabajáis de noche, fines de semana y festivos?', 'Sí. Atendemos urgencias las 24 horas, todos los días del año, festivos incluidos, en los códigos postales 28220, 28221 y 28222.' ),
			array( '¿Podéis abrir la puerta sin romper la cerradura?', 'En la mayoría de casos —llaves olvidadas dentro o puerta cerrada de golpe— la apertura se hace con técnicas no destructivas. Si la puerta está cerrada con llave y el cilindro es de alta seguridad, puede ser necesario sustituir el bombín; en ese caso te lo explicamos antes de hacerlo.' ),
			array( '¿En qué zonas de Majadahonda dais servicio?', 'En todo el término municipal: las 15 zonas y urbanizaciones agrupadas en Centro y Eje Histórico, Eje Estación y Monte del Pilar, Norte y Urbanizaciones, y Sur y Eje Comercial, desde El Carralero hasta Pinar del Plantío o Valle del Arcipreste.' ),
			array( '¿Qué datos conviene dar al llamar?', 'La dirección exacta y la zona, el tipo de puerta (piso, chalet, portal, local o garaje), si la llave está puesta por dentro o se ha roto en el bombín, y si hay alguna urgencia añadida, como un fuego encendido o una persona dependiente dentro. Si hay riesgo para alguien, llama primero al 112.' ),
			array( '¿Qué es un bombín antibumping y por qué cambiarlo?', 'El bumping es una técnica de apertura que golpea una llave manipulada para alinear los pitones de cilindros convencionales. Un bombín antibumping incorpora elementos que impiden esa alineación, y suele combinarse con protección antiganzúa, antitaladro y antirrotura.' ),
		),
		'apertura-de-puertas'    => array(
			array( '¿Cuánto se tarda en abrir una puerta cerrada de golpe?', 'Depende de la puerta y la cerradura. Una puerta solo cerrada con el resbalón suele abrirse en pocos minutos con técnicas no destructivas; una puerta blindada cerrada con llave requiere más tiempo y un diagnóstico previo del cilindro.' ),
			array( '¿Abrís puertas blindadas y acorazadas en Majadahonda?', 'Sí. Trabajamos puertas blindadas y acorazadas de pisos, adosados y chalés de todo el municipio. Antes de empezar revisamos el tipo de cerradura y el escudo para elegir la técnica que menos afecte a la puerta.' ),
			array( '¿Qué pasa si la llave se ha roto dentro del bombín?', 'Primero se intenta extraer el fragmento sin dañar el cilindro. Si el bombín ha quedado dañado, se sustituye por uno nuevo y te entregamos sus llaves; si quieres, por un modelo antibumping.' ),
			array( '¿Necesito demostrar que vivo en la vivienda?', 'Sí. Por seguridad, antes o después de la apertura pedimos que se acredite la residencia o la autorización del propietario, por ejemplo con el DNI y un documento con la dirección.' ),
		),
		'cambio-de-cerradura'    => array(
			array( '¿Cuándo conviene cambiar la cerradura o el bombín?', 'Tras una mudanza, si has perdido llaves o te las han robado, después de un intento de robo, cuando la llave entra o gira con dificultad, o si tu bombín es antiguo y no tiene protección antibumping ni antirrotura.' ),
			array( '¿Es lo mismo cambiar la cerradura que el bombín?', 'No. El bombín o cilindro es la pieza donde entra la llave y en muchas puertas se cambia sin tocar la cerradura. La cerradura completa incluye el mecanismo interior y se sustituye cuando está averiada o se quiere subir de nivel de seguridad.' ),
			array( '¿El bombín nuevo vale para mi puerta blindada?', 'Medimos el cilindro para que el nuevo encaje en la cerradura existente y comprobamos que el escudo protector cubra bien el bombín, porque un cilindro que sobresale es más vulnerable a la rotura.' ),
		),
		'instalacion-de-cerrojo' => array(
			array( '¿Qué aporta un cerrojo de seguridad si ya tengo cerradura?', 'Añade un segundo punto de cierre independiente. Si alguien consigue manipular la cerradura principal, la puerta sigue retenida por el cerrojo, algo especialmente útil en chalés, adosados y bajos con acceso directo desde la calle.' ),
			array( '¿Qué cerrojos instaláis?', 'Trabajamos con cerrojos de las marcas FAC y Lince, con bombín de seguridad y llave por fuera y pomo o llave por dentro, según la puerta y lo que necesites.' ),
			array( '¿Se puede instalar un cerrojo en una puerta blindada?', 'En la mayoría de puertas blindadas sí. Revisamos el grosor de la hoja, el marco y el espacio disponible para que el cerrojo quede bien anclado y el cerradero reforzado.' ),
		),
		'cierres-metalicos'      => array(
			array( '¿Abrís un cierre metálico bloqueado de noche?', 'Sí. Atendemos urgencias de cierres de comercio las 24 horas en Majadahonda, para que puedas abrir el local a primera hora o dejarlo cerrado y seguro si se ha quedado a medio bajar.' ),
			array( '¿Qué averías de cierres metálicos son más habituales?', 'Candados de suelo bloqueados u oxidados, lamas dobladas que se enganchan en las guías, ejes o muelles descompensados que hacen que el cierre pese demasiado y cerraduras centrales que no giran.' ),
			array( '¿Trabajáis también puertas de garaje y carpintería metálica?', 'Sí. Además de persianas de comercio, revisamos y ajustamos puertas metálicas y de garaje, guías, bisagras y cerraduras para que cierren bien y sin rozamientos.' ),
		),
		'contacto'               => array(
			array( '¿Cuál es el teléfono de Cerrajeros Majadahonda?', 'El ' . $tel . '. Es nuestro único teléfono y está atendido las 24 horas, todos los días del año.' ),
			array( '¿Atendéis fuera de Majadahonda?', 'Nuestro servicio está centrado en Majadahonda (28220, 28221 y 28222) para poder llegar en unos 20 minutos a cualquier zona del municipio.' ),
		),
	);
	return isset( $sets[ $set ] ) ? $sets[ $set ] : array();
}

/**
 * Conjunto de FAQs que corresponde a la página actual (para el JSON-LD).
 */
function cmj_current_faq_set() {
	$slug = cmj_current_slug();
	if ( null === $slug ) {
		return null;
	}
	if ( '' === $slug ) {
		return 'home';
	}
	return cmj_faqs( $slug ) ? $slug : null;
}
