<?php
/**
 * Title: NAP · Datos de contacto (sincronizado)
 * Slug: cmj/nap-contacto
 * Categories: cmj
 * Description: Nombre, teléfono, disponibilidad 24 h y cobertura (28220, 28221, 28222). Se inserta por referencia (bloque Patrón) en Contacto, pie y franjas de urgencia: un único origen = NAP idéntico en todo el sitio.
 *
 * @package cerrajeros-majadahonda
 */

$cmj_b = cmj_business();
echo cmj_b_html(
	'<address class="nap">'
	. '<span class="nap__name">' . esc_html( $cmj_b['name'] ) . '</span>'
	. cmj_tel( esc_html( $cmj_b['phone'] ), 'nap__tel' )
	. '<span class="nap__hours">' . esc_html( $cmj_b['hours_label'] ) . '</span>'
	. '<span class="nap__area">Todo ' . esc_html( $cmj_b['locality'] ) . ': ' . esc_html( implode( ', ', array_slice( $cmj_b['postal_codes'], 0, -1 ) ) ) . ' y ' . esc_html( end( $cmj_b['postal_codes'] ) ) . '</span>'
	. '</address>'
);
