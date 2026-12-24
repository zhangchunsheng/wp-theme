<?php
/**
 * 烙馍主题入口。
 *
 * @package Luomor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LUOMOR_VERSION', '1.3.0' );
define( 'LUOMOR_DIR', get_template_directory() );
define( 'LUOMOR_URI', get_template_directory_uri() );

require_once LUOMOR_DIR . '/inc/setup.php';
require_once LUOMOR_DIR . '/inc/icons.php';
require_once LUOMOR_DIR . '/inc/template-tags.php';
require_once LUOMOR_DIR . '/inc/content-types.php';
require_once LUOMOR_DIR . '/inc/customizer.php';
require_once LUOMOR_DIR . '/inc/edd.php';
require_once LUOMOR_DIR . '/inc/seed.php';
