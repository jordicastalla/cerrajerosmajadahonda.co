<?php
/**
 * Title: Home · Hero editorial split 55/45
 * Slug: cmj/home-hero
 * Categories: cmj
 * Description: Antetítulo local, titular de apoyo (h2), llamada terracota, métricas y la ilustración del cordero maestro cerrajero.
 *
 * @package cerrajeros-majadahonda
 */

$cmj_p = cmj_pages()[''];

echo cmj_b_open( 'section', 'hero hero--home' );
echo cmj_b_open( 'div', 'wrap hero__grid' );
echo cmj_b_open( 'div', 'hero__copy' );
echo cmj_b_p( 'Majadahonda · 28220 – 28222', 'eyebrow' );
echo cmj_b_h( 'Tu cerrajero en Majadahonda, a cualquier hora del día o de la noche' );
echo cmj_b_p( 'Abrimos puertas sin daños, cambiamos cerraduras y bombines antibumping, instalamos cerrojos de seguridad y reparamos cierres metálicos en todo el municipio. Llamas, te atiende directamente el cerrajero y en unos 20&nbsp;minutos estamos en tu puerta.', 'lead' );
echo cmj_b_html(
	'<div class="hero__cta">' . cmj_call_button() . '<span class="hero__note">Urgencias 24 h · festivos incluidos</span></div>'
	. '<ul class="metrics"><li><strong>~20 min</strong><span>de llegada</span></li><li><strong>15 zonas</strong><span>todo Majadahonda</span></li><li><strong>Sin daños</strong><span>en aperturas</span></li></ul>'
);
echo cmj_b_close( 'div' );
echo cmj_b_html( '<figure class="hero__art">' . cmj_img( $cmj_p['image'], $cmj_p['alt'], array( 'eager' => true, 'preset' => 'hero' ) ) . '</figure>' );
echo cmj_b_close( 'div' );
echo cmj_b_close( 'section' );
