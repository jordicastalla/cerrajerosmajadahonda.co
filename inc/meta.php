<?php
/**
 * Metadatos de página editables desde WP Admin:
 * - _cmj_custom_h1        Encabezado H1 (Cinta Superior). Siempre activo.
 * - _cmj_seo_title        Title SEO (solo si no hay plugin SEO).
 * - _cmj_seo_description  Meta description (solo si no hay plugin SEO).
 *
 * Expuestos en la REST API (show_in_rest) para edición headless o por MCP.
 *
 * @package cerrajeros-majadahonda
 */

defined( 'ABSPATH' ) || exit;

/**
 * ¿Hay un plugin SEO que deba encargarse del <head>?
 */
function cmj_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_PRESENT' );
}

/**
 * Definición de los campos.
 */
function cmj_meta_fields() {
	return array(
		'_cmj_custom_h1'       => array(
			'label' => 'Encabezado H1 (Cinta Superior)',
			'help'  => 'Texto del único H1 de la página. Vacío = título de la página.',
			'max'   => 120,
			'seo'   => false,
		),
		'_cmj_seo_title'       => array(
			'label' => 'Title SEO',
			'help'  => 'Máximo recomendado: 60 caracteres. Vacío = valor por defecto del tema o título.',
			'max'   => 60,
			'seo'   => true,
		),
		'_cmj_seo_description' => array(
			'label' => 'Meta Description',
			'help'  => 'Máximo recomendado: 155 caracteres.',
			'max'   => 155,
			'seo'   => true,
		),
	);
}

/**
 * Registro de meta (REST incluido).
 */
function cmj_register_meta() {
	foreach ( cmj_meta_fields() as $key => $field ) {
		register_post_meta(
			'page',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => function () {
					return current_user_can( 'edit_pages' );
				},
			)
		);
	}
}
add_action( 'init', 'cmj_register_meta' );

/**
 * Metaboxes nativos en el editor de páginas.
 */
function cmj_add_metaboxes() {
	add_meta_box( 'cmj-h1', 'Encabezado H1 (Cinta Superior)', 'cmj_metabox_h1', 'page', 'normal', 'high' );
	add_meta_box( 'cmj-seo', 'SEO de la página (Cerrajeros Majadahonda)', 'cmj_metabox_seo', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'cmj_add_metaboxes' );

/**
 * Campo de texto con contador de caracteres.
 *
 * @param WP_Post $post  Página.
 * @param string  $key   Meta key.
 * @param array   $field Definición.
 */
function cmj_metabox_field( $post, $key, $field ) {
	$value = get_post_meta( $post->ID, $key, true );
	$tag   = ( '_cmj_seo_description' === $key ) ? 'textarea' : 'input';
	printf( '<p><label for="%1$s"><strong>%2$s</strong></label><br>', esc_attr( $key ), esc_html( $field['label'] ) );
	if ( 'textarea' === $tag ) {
		printf( '<textarea class="widefat cmj-count" rows="3" id="%1$s" name="%1$s" data-max="%2$d">%3$s</textarea>', esc_attr( $key ), (int) $field['max'], esc_textarea( $value ) );
	} else {
		printf( '<input type="text" class="widefat cmj-count" id="%1$s" name="%1$s" value="%3$s" data-max="%2$d">', esc_attr( $key ), (int) $field['max'], esc_attr( $value ) );
	}
	printf( '<span class="description">%1$s <span class="cmj-counter" aria-live="polite"></span></span></p>', esc_html( $field['help'] ) );
}

/**
 * Metabox del H1.
 *
 * @param WP_Post $post Página.
 */
function cmj_metabox_h1( $post ) {
	wp_nonce_field( 'cmj_meta_save', 'cmj_meta_nonce' );
	cmj_metabox_field( $post, '_cmj_custom_h1', cmj_meta_fields()['_cmj_custom_h1'] );
	echo '<p class="description">También disponible como bloque <code>H1 · Cinta superior</code> o shortcode <code>[cmj_page_h1]</code>.</p>';
	cmj_metabox_counter_js();
}

/**
 * Metabox SEO (title + description).
 *
 * @param WP_Post $post Página.
 */
function cmj_metabox_seo( $post ) {
	if ( cmj_seo_plugin_active() ) {
		echo '<p>Hay un plugin SEO activo (Yoast, Rank Math o The SEO Framework): el title, la meta description, el canonical, Open Graph y el Schema base los gestiona el plugin. El tema mantiene el H1 y el Schema local del negocio.</p>';
		return;
	}
	foreach ( cmj_meta_fields() as $key => $field ) {
		if ( $field['seo'] ) {
			cmj_metabox_field( $post, $key, $field );
		}
	}
	$slug = $post->post_name;
	if ( isset( cmj_pages()[ $slug ] ) || (int) get_option( 'page_on_front' ) === $post->ID ) {
		echo '<p class="description">Si dejas un campo vacío se usa el valor optimizado por defecto del tema para esta URL.</p>';
	}
}

/**
 * Contador de caracteres (admin, inline, una sola vez).
 */
function cmj_metabox_counter_js() {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;
	?>
	<script>
	(function(){function u(el){var c=el.parentNode.querySelector('.cmj-counter');if(!c)return;var n=el.value.length,m=+el.dataset.max;c.textContent='('+n+'/'+m+')';c.style.color=n>m?'#b32d2e':'';}
	document.querySelectorAll('.cmj-count').forEach(function(el){u(el);el.addEventListener('input',function(){u(el)});});})();
	</script>
	<?php
}

/**
 * Guardado seguro de los metaboxes.
 *
 * @param int $post_id ID de la página.
 */
function cmj_save_meta( $post_id ) {
	if ( ! isset( $_POST['cmj_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['cmj_meta_nonce'] ) ), 'cmj_meta_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	foreach ( cmj_meta_fields() as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$value = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_page', 'cmj_save_meta' );
