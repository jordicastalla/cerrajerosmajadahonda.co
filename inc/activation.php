<?php
/**
 * Puesta en marcha: crea las 7 páginas si faltan, rellena H1/Title/Description
 * vacíos con los valores optimizados, fija la portada estática y los enlaces
 * permanentes /%postname%/. Idempotente: nunca sobrescribe lo que ya existe.
 *
 * Se ejecuta al activar el tema y, si el tema se despliega por git ya activo,
 * en el primer admin_init tras un cambio de versión.
 *
 * @package cerrajeros-majadahonda
 */

defined( 'ABSPATH' ) || exit;

/**
 * Ejecuta la puesta en marcha.
 */
function cmj_run_setup() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$created = array();
	foreach ( cmj_pages() as $slug => $data ) {
		$path = '' === $slug ? 'inicio' : $slug;
		$page = get_page_by_path( $path );

		if ( ! $page && '' === $slug && (int) get_option( 'page_on_front' ) ) {
			$page = get_post( (int) get_option( 'page_on_front' ) );
		}

		if ( ! $page ) {
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $data['title'],
					'post_name'    => $path,
					'post_content' => '',
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				continue;
			}
			$created[] = $data['title'];
		} else {
			$id = $page->ID;
		}

		$defaults = array(
			'_cmj_custom_h1'       => $data['h1'],
			'_cmj_seo_title'       => $data['seo'],
			'_cmj_seo_description' => $data['desc'],
		);
		foreach ( $defaults as $key => $value ) {
			if ( '' === (string) get_post_meta( $id, $key, true ) ) {
				update_post_meta( $id, $key, $value );
			}
		}

		if ( '' === $slug && ( 'page' !== get_option( 'show_on_front' ) || ! (int) get_option( 'page_on_front' ) ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
	}

	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules( false );
	}

	update_option( 'cmj_setup_version', CMJ_VERSION, false );
	if ( $created ) {
		set_transient( 'cmj_setup_notice', $created, 120 );
	}
}
add_action( 'after_switch_theme', 'cmj_run_setup' );

/**
 * Despliegue por git con el tema ya activo: ejecuta la puesta en marcha una vez por versión.
 */
function cmj_maybe_setup() {
	if ( CMJ_VERSION !== get_option( 'cmj_setup_version' ) ) {
		cmj_run_setup();
	}
}
add_action( 'admin_init', 'cmj_maybe_setup' );

/**
 * Aviso con las páginas creadas.
 */
function cmj_setup_notice() {
	$created = get_transient( 'cmj_setup_notice' );
	if ( ! $created ) {
		return;
	}
	delete_transient( 'cmj_setup_notice' );
	printf(
		'<div class="notice notice-success is-dismissible"><p><strong>Cerrajeros Majadahonda:</strong> páginas creadas: %s. La portada estática y los enlaces permanentes ya están configurados.</p></div>',
		esc_html( implode( ', ', $created ) )
	);
}
add_action( 'admin_notices', 'cmj_setup_notice' );
