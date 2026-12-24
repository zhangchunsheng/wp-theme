<?php
/**
 * 不依赖 WordPress 的静态交付检查。
 */
$root = dirname( __DIR__ );
$required = array(
	'style.css', 'functions.php', 'index.php', 'front-page.php', 'header.php', 'footer.php',
	'archive-lm_theme.php', 'single-lm_theme.php', 'archive-lm_plugin.php', 'single-lm_plugin.php',
	'taxonomy-lm_plugin_category.php', 'archive-lm_doc.php', 'single-lm_doc.php',
	'assets/css/main.css', 'assets/js/main.js', 'assets/images/wayu-preview.png',
	'assets/images/hanwang-preview.jpg', 'assets/images/navhub-preview.jpg', 'assets/images/huoshao-preview.png', 'assets/images/hancode-preview.png',
	'assets/images/theme-placeholder.svg', 'screenshot.png',
);
$errors = array();
foreach ( $required as $file ) {
	if ( ! is_file( $root . '/' . $file ) ) {
		$errors[] = '缺少文件：' . $file;
	}
}
$header = file_get_contents( $root . '/style.css' );
foreach ( array( 'Theme Name:', 'Version:', 'Requires at least:', 'Requires PHP:', 'Text Domain:' ) as $label ) {
	if ( false === strpos( $header, $label ) ) {
		$errors[] = 'style.css 缺少主题头：' . $label;
	}
}
$functions = array();
foreach ( glob( $root . '/{,inc/,template-parts/,page-templates/}*.php', GLOB_BRACE ) as $file ) {
	$tokens = token_get_all( file_get_contents( $file ) );
	foreach ( $tokens as $index => $token ) {
		if ( ! is_array( $token ) || T_FUNCTION !== $token[0] ) {
			continue;
		}
		for ( $i = $index + 1, $count = count( $tokens ); $i < $count; $i++ ) {
			if ( is_array( $tokens[ $i ] ) && T_STRING === $tokens[ $i ][0] ) {
				$name = $tokens[ $i ][1];
				if ( isset( $functions[ $name ] ) ) {
					$errors[] = sprintf( '函数 %s 在 %s 与 %s 重复定义', $name, $functions[ $name ], $file );
				} else {
					$functions[ $name ] = $file;
				}
				break;
			}
		}
	}
}
if ( $errors ) {
	fwrite( STDERR, "\n" . implode( "\n", $errors ) . "\n" );
	exit( 1 );
}
echo '静态检查通过：' . count( $required ) . ' 个必要文件，' . count( $functions ) . " 个唯一函数。\n";
