<?php
/**
 * Title: CTA · Urgencias Majadahonda (páginas interiores)
 * Slug: cmj/cta-urgencia
 * Categories: cmj
 * Description: Franja de llamada reutilizable con el NAP sincronizado. Sin encabezados (contenido repetido entre páginas).
 *
 * @package cerrajeros-majadahonda
 */

echo cmj_b_open( 'aside', 'band band--cta' );
echo cmj_b_open( 'div', 'wrap band__row' );
echo cmj_b_html( '<div class="band__msg"><p class="band__title">¿Necesitas un cerrajero ahora en Majadahonda?</p><p>Te atiende directamente el cerrajero, a cualquier hora y en cualquier zona del municipio.</p></div>' );
echo '<!-- wp:pattern {"slug":"cmj/nap-contacto"} /-->' . "\n";
echo cmj_b_html( '<p class="band__cta">' . cmj_call_button() . '</p>' );
echo cmj_b_close( 'div' );
echo cmj_b_close( 'aside' );
