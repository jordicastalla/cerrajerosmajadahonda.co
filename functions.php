<?php
/**
 * Cerrajeros Majadahonda — tema FSE a medida (UltraSEO local + WPO).
 *
 * Sin jQuery, sin page builders y sin JS de terceros en el front.
 *
 * @package cerrajeros-majadahonda
 */

defined( 'ABSPATH' ) || exit;

define( 'CMJ_VERSION', '1.0.0' );
define( 'CMJ_DIR', get_template_directory() );

require_once CMJ_DIR . '/inc/data.php';
require_once CMJ_DIR . '/inc/setup.php';
require_once CMJ_DIR . '/inc/components.php';
require_once CMJ_DIR . '/inc/blocks.php';
require_once CMJ_DIR . '/inc/meta.php';
require_once CMJ_DIR . '/inc/seo.php';
require_once CMJ_DIR . '/inc/schema.php';
require_once CMJ_DIR . '/inc/activation.php';
