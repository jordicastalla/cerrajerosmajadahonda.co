<?php
/**
 * Title: Home · Franja de urgencia 24 h
 * Slug: cmj/home-urgencia
 * Categories: cmj
 * Description: Franja verde pino con la segunda ilustración del cordero, NAP y llamada.
 *
 * @package cerrajeros-majadahonda
 */

echo cmj_b_open( 'section', 'band band--urgent', 'urgencias' );
echo cmj_b_open( 'div', 'wrap band__grid' );
echo cmj_b_html( '<figure class="band__art">' . cmj_img( 'urgencia-cordero-puerta', 'El cordero cerrajero junto a una puerta de madera entreabierta mostrando un juego de ganzúas', array( 'preset' => 'half' ) ) . '</figure>' );
echo cmj_b_open( 'div', 'band__copy' );
echo cmj_b_p( 'Urgencias 24 horas', 'eyebrow' );
echo cmj_b_h( 'Cerrajero urgente en Majadahonda: de día, de noche y en festivos' );
echo cmj_b_p( 'Una llave rota dentro del bombín a las tres de la madrugada, la puerta del chalet que no cierra justo antes de irte de viaje o el cierre del comercio bloqueado a la hora de abrir. Son urgencias y así las tratamos: un teléfono, un cerrajero y llegada habitual en unos 20&nbsp;minutos.' );
echo '<!-- wp:pattern {"slug":"cmj/nap-contacto"} /-->' . "\n";
echo cmj_b_html( '<p class="band__cta">' . cmj_call_button( 'Llamar ahora al 912 908 972' ) . '</p>' );
echo cmj_b_close( 'div' );
echo cmj_b_close( 'div' );
echo cmj_b_close( 'section' );
