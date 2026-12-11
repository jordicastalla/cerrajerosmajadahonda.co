<?php
/**
 * JSON-LD: grafo @graph unificado conectado por @id.
 *
 * Sin plugin SEO: Locksmith + City + Service×4 + WebSite + WebPage + ImageObject
 *                 + BreadcrumbList + FAQPage.
 * Con plugin SEO: solo los nodos locales (Locksmith, City, Service, FAQPage),
 *                 que Yoast/Rank Math/TSF no generan; el resto lo pone el plugin.
 *
 * Sin precios en ninguna parte (política del negocio).
 *
 * @package cerrajeros-majadahonda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Nodo Locksmith (+ City y Services) — el corazón del SEO local.
 */
function cmj_schema_business_nodes() {
	$b     = cmj_business();
	$home  = home_url( '/' );
	$lid   = $home . '#locksmith';
	$cid   = $home . '#majadahonda';
	$pages = cmj_pages();
	$hero  = cmj_img_data( 'hero-cordero-cerrajero', 'hero' );

	$city = array(
		'@type'            => 'City',
		'@id'              => $cid,
		'name'             => $b['locality'],
		'sameAs'           => $b['wikipedia'],
		'containedInPlace' => array(
			'@type' => 'AdministrativeArea',
			'name'  => $b['region'],
		),
	);

	$area = array( array( '@id' => $cid ) );
	foreach ( cmj_sectors() as $sector ) {
		foreach ( $sector['zones'] as $zone ) {
			$area[] = array(
				'@type'            => 'Place',
				'name'             => $zone[0] . ', Majadahonda',
				'description'      => $zone[1],
				'containedInPlace' => array( '@id' => $cid ),
			);
		}
	}
	foreach ( $b['postal_codes'] as $cp ) {
		$area[] = array(
			'@type'   => 'AdministrativeArea',
			'name'    => 'Código postal ' . $cp . ' (Majadahonda)',
			'address' => array(
				'@type'           => 'PostalAddress',
				'postalCode'      => $cp,
				'addressLocality' => $b['locality'],
				'addressRegion'   => $b['region'],
				'addressCountry'  => $b['country'],
			),
		);
	}

	$services = array();
	$offers   = array();
	foreach ( cmj_service_slugs() as $slug ) {
		$p   = $pages[ $slug ];
		$url = cmj_url( $slug );
		$img = cmj_img_data( $p['image'], 'hero' );
		$svc = array(
			'@type'       => 'Service',
			'@id'         => $url . '#service',
			'name'        => $p['service'] . ' en Majadahonda',
			'serviceType' => $p['service'],
			'url'         => $url,
			'description' => $p['desc'],
			'provider'    => array( '@id' => $lid ),
			'areaServed'  => array( '@id' => $cid ),
		);
		if ( $img ) {
			$svc['image'] = $img['src'];
		}
		$services[] = $svc;
		$offers[]   = array(
			'@type'       => 'Offer',
			'itemOffered' => array( '@id' => $url . '#service' ),
		);
	}

	$locksmith = array(
		'@type'                     => 'Locksmith',
		'@id'                       => $lid,
		'name'                      => $b['name'],
		'url'                       => $home,
		'telephone'                 => $b['phone_e164'],
		'logo'                      => array(
			'@type'      => 'ImageObject',
			'@id'        => $home . '#logo',
			'url'        => get_theme_file_uri( 'assets/img/logo-cerrajeros-majadahonda.png' ),
			'contentUrl' => get_theme_file_uri( 'assets/img/logo-cerrajeros-majadahonda.png' ),
			'width'      => 512,
			'height'     => 512,
			'caption'    => $b['name'],
		),
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => $b['locality'],
			'addressRegion'   => $b['region'],
			'addressCountry'  => $b['country'],
		),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
				'opens'     => '00:00',
				'closes'    => '23:59',
			),
		),
		'contactPoint'              => array(
			'@type'             => 'ContactPoint',
			'telephone'         => $b['phone_e164'],
			'contactType'       => 'emergency',
			'areaServed'        => array( '@id' => $cid ),
			'availableLanguage' => 'es',
		),
		'areaServed'                => $area,
		'knowsLanguage'             => 'es',
		'hasOfferCatalog'           => array(
			'@type'           => 'OfferCatalog',
			'name'            => 'Servicios de cerrajería en Majadahonda',
			'itemListElement' => $offers,
		),
	);
	if ( $hero ) {
		$locksmith['image'] = $hero['src'];
	}

	return array_merge( array( $locksmith, $city ), $services );
}

/**
 * Preguntas pintadas en la página (bloque cmj/faq) → Question[].
 */
function cmj_schema_questions() {
	$sets = isset( $GLOBALS['cmj_faq_rendered'] ) ? array_keys( (array) $GLOBALS['cmj_faq_rendered'] ) : array();
	$out  = array();
	foreach ( $sets as $set ) {
		foreach ( cmj_faqs( $set ) as $faq ) {
			$out[] = array(
				'@type'          => 'Question',
				'name'           => $faq[0],
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $faq[1],
				),
			);
		}
	}
	return $out;
}

/**
 * Grafo completo de la vista actual.
 */
function cmj_schema_graph() {
	$plugin = cmj_seo_plugin_active();
	$graph  = cmj_schema_business_nodes();
	$faqs   = cmj_schema_questions();
	$home   = home_url( '/' );
	$url    = cmj_canonical_url();

	if ( $plugin ) {
		if ( $faqs && $url ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'url'        => $url,
				'mainEntity' => $faqs,
			);
		}
		return $graph;
	}

	$graph[] = array(
		'@type'      => 'WebSite',
		'@id'        => $home . '#website',
		'url'        => $home,
		'name'       => cmj_business()['name'],
		'inLanguage' => 'es-ES',
		'publisher'  => array( '@id' => $home . '#locksmith' ),
	);

	if ( ! $url || is_404() || is_search() ) {
		return $graph;
	}

	$slug  = cmj_current_slug();
	$id    = cmj_seo_object_id();
	$types = array( 'WebPage' );
	if ( 'quienes-somos' === $slug ) {
		$types = array( 'AboutPage' );
	} elseif ( 'contacto' === $slug ) {
		$types = array( 'ContactPage' );
	}
	if ( $faqs ) {
		$types[] = 'FAQPage';
	}

	$page = array(
		'@type'      => count( $types ) > 1 ? $types : $types[0],
		'@id'        => $url . '#webpage',
		'url'        => $url,
		'name'       => wp_get_document_title(),
		'isPartOf'   => array( '@id' => $home . '#website' ),
		'inLanguage' => 'es-ES',
	);
	$desc = cmj_seo_description();
	if ( $desc ) {
		$page['description'] = $desc;
	}
	if ( $id ) {
		$page['datePublished'] = get_post_time( 'c', true, $id );
		$page['dateModified']  = get_post_modified_time( 'c', true, $id );
	}
	$page['about'] = array( '@id' => ( $slug && in_array( $slug, cmj_service_slugs(), true ) ) ? cmj_url( $slug ) . '#service' : $home . '#locksmith' );

	if ( null !== $slug ) {
		$p   = cmj_pages()[ $slug ];
		$img = cmj_img_data( $p['image'], 'hero' );
		if ( $img ) {
			$graph[]                    = array(
				'@type'      => 'ImageObject',
				'@id'        => $url . '#primaryimage',
				'url'        => $img['src'],
				'contentUrl' => $img['src'],
				'width'      => $img['width'],
				'height'     => $img['height'],
				'caption'    => $p['alt'],
				'inLanguage' => 'es-ES',
			);
			$page['primaryImageOfPage'] = array( '@id' => $url . '#primaryimage' );
			$page['image']              = array( '@id' => $url . '#primaryimage' );
		}
	}

	$crumbs = cmj_breadcrumb_items();
	if ( count( $crumbs ) > 1 ) {
		$list = array();
		foreach ( $crumbs as $i => $c ) {
			$item = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $c[0],
			);
			if ( $c[1] ) {
				$item['item'] = $c[1];
			}
			$list[] = $item;
		}
		$graph[]            = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $url . '#breadcrumb',
			'itemListElement' => $list,
		);
		$page['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
	}

	if ( $faqs ) {
		$page['mainEntity'] = $faqs;
	}
	$graph[] = $page;

	return $graph;
}

/**
 * Imprime el JSON-LD.
 */
function cmj_print_schema() {
	if ( is_admin() || is_feed() ) {
		return;
	}
	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => cmj_schema_graph(),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n"; // phpcs:ignore
}
add_action( 'wp_head', 'cmj_print_schema', 30 );
