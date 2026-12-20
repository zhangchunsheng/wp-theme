<?php
/**
 * 主题支持与资源加载。
 *
 * @package Luomo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function luomo_setup() {
	load_theme_textdomain( 'luomo', LUOMO_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( '主导航', 'luomo' ),
			'footer'  => __( '页脚导航', 'luomo' ),
		)
	);

	add_image_size( 'lm-theme-card', 880, 660, true );
	add_image_size( 'lm-theme-hero', 1440, 1080, true );
}
add_action( 'after_setup_theme', 'luomo_setup' );

function luomo_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'luomo_content_width', 820 );
}
add_action( 'after_setup_theme', 'luomo_content_width', 0 );

function luomo_enqueue_assets() {
	wp_enqueue_style( 'luomo-main', LUOMO_URI . '/assets/css/main.css', array(), LUOMO_VERSION );
	wp_enqueue_script( 'luomo-main', LUOMO_URI . '/assets/js/main.js', array(), LUOMO_VERSION, true );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	$accent = get_theme_mod( 'lm_accent_color', '#b47716' );
	if ( sanitize_hex_color( $accent ) ) {
		wp_add_inline_style( 'luomo-main', ':root{--accent:' . sanitize_hex_color( $accent ) . '}' );
	}
}
add_action( 'wp_enqueue_scripts', 'luomo_enqueue_assets' );

function luomo_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( '文章侧边栏', 'luomo' ),
			'id'            => 'sidebar-blog',
			'description'   => __( '显示在文章列表与文章详情页。', 'luomo' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => __( '页脚小工具', 'luomo' ),
			'id'            => 'sidebar-footer',
			'description'   => __( '显示在页脚品牌介绍下方。', 'luomo' ),
			'before_widget' => '<section id="%1$s" class="footer-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'luomo_widgets_init' );

function luomo_excerpt_length( $length ) {
	return is_admin() ? $length : 28;
}
add_filter( 'excerpt_length', 'luomo_excerpt_length' );

function luomo_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'luomo_excerpt_more' );

function luomo_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_post_type_archive( 'lm_theme' ) || $query->is_tax( 'lm_theme_category' ) ) {
		$query->set( 'posts_per_page', 12 );
		$sort = isset( $_GET['lm_sort'] ) ? sanitize_key( wp_unslash( $_GET['lm_sort'] ) ) : 'latest';
		if ( 'title' === $sort ) {
			$query->set( 'orderby', 'title' );
			$query->set( 'order', 'ASC' );
		} elseif ( 'oldest' === $sort ) {
			$query->set( 'orderby', 'date' );
			$query->set( 'order', 'ASC' );
		}
	}

	if ( $query->is_post_type_archive( 'lm_doc' ) || $query->is_tax( 'lm_doc_category' ) ) {
		$query->set( 'posts_per_page', 30 );
		$query->set( 'orderby', 'menu_order title' );
		$query->set( 'order', 'ASC' );
	}

	if ( $query->is_search() && empty( $_GET['post_type'] ) ) {
		$query->set( 'post_type', array( 'post', 'page', 'lm_theme', 'lm_doc' ) );
	}
}
add_action( 'pre_get_posts', 'luomo_archive_query' );

function luomo_body_classes( $classes ) {
	if ( is_singular( 'lm_theme' ) ) {
		$classes[] = 'lm-single-product';
	}
	if ( ! is_active_sidebar( 'sidebar-blog' ) ) {
		$classes[] = 'lm-no-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'luomo_body_classes' );

function luomo_editor_assets() {
	add_editor_style( 'assets/css/main.css' );
}
add_action( 'after_setup_theme', 'luomo_editor_assets' );
