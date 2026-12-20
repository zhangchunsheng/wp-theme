<?php
/**
 * 烙馍主题入口。
 *
 * @package Luomo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LUOMO_VERSION', '1.0.0' );
define( 'LUOMO_DIR', get_template_directory() );
define( 'LUOMO_URI', get_template_directory_uri() );

require_once LUOMO_DIR . '/inc/setup.php';
require_once LUOMO_DIR . '/inc/icons.php';
require_once LUOMO_DIR . '/inc/template-tags.php';
require_once LUOMO_DIR . '/inc/content-types.php';
require_once LUOMO_DIR . '/inc/customizer.php';
require_once LUOMO_DIR . '/inc/edd.php';
require_once LUOMO_DIR . '/inc/seed.php';
