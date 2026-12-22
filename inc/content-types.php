<?php
/**
 * 主题、插件与文档内容类型、后台字段。
 *
 * @package Luomor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function luomor_register_content_types() {
	register_post_type(
		'lm_theme',
		array(
			'labels' => array(
				'name'          => __( '主题', 'luomor' ),
				'singular_name' => __( '主题', 'luomor' ),
				'add_new_item'  => __( '添加主题', 'luomor' ),
				'edit_item'     => __( '编辑主题', 'luomor' ),
				'all_items'     => __( '全部主题', 'luomor' ),
			),
			'public'        => true,
			'has_archive'   => 'themes',
			'menu_icon'     => 'dashicons-admin-appearance',
			'menu_position' => 20,
			'rewrite'       => array( 'slug' => 'themes', 'with_front' => false ),
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);
	register_taxonomy(
		'lm_theme_category',
		'lm_theme',
		array(
			'labels'            => array( 'name' => __( '主题分类', 'luomor' ), 'singular_name' => __( '主题分类', 'luomor' ) ),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'theme-category', 'with_front' => false ),
		)
	);
	register_post_type(
		'lm_plugin',
		array(
			'labels' => array(
				'name'          => __( '插件', 'luomor' ),
				'singular_name' => __( '插件', 'luomor' ),
				'add_new_item'  => __( '添加插件', 'luomor' ),
				'edit_item'     => __( '编辑插件', 'luomor' ),
				'all_items'     => __( '全部插件', 'luomor' ),
			),
			'public'        => true,
			'has_archive'   => 'plugins',
			'menu_icon'     => 'dashicons-admin-plugins',
			'menu_position' => 21,
			'rewrite'       => array( 'slug' => 'plugins', 'with_front' => false ),
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);
	register_taxonomy(
		'lm_plugin_category',
		'lm_plugin',
		array(
			'labels'            => array( 'name' => __( '插件分类', 'luomor' ), 'singular_name' => __( '插件分类', 'luomor' ) ),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'plugin-category', 'with_front' => false ),
		)
	);
	register_post_type(
		'lm_doc',
		array(
			'labels' => array(
				'name'          => __( '文档', 'luomor' ),
				'singular_name' => __( '文档', 'luomor' ),
				'add_new_item'  => __( '添加文档', 'luomor' ),
				'edit_item'     => __( '编辑文档', 'luomor' ),
				'all_items'     => __( '全部文档', 'luomor' ),
			),
			'public'        => true,
			'has_archive'   => 'docs',
			'menu_icon'     => 'dashicons-book-alt',
			'menu_position' => 21,
			'rewrite'       => array( 'slug' => 'docs', 'with_front' => false ),
			'supports'      => array( 'title', 'editor', 'excerpt', 'revisions', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);
	register_taxonomy(
		'lm_doc_category',
		'lm_doc',
		array(
			'labels'            => array( 'name' => __( '文档分类', 'luomor' ), 'singular_name' => __( '文档分类', 'luomor' ) ),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'doc-category', 'with_front' => false ),
		)
	);
}
add_action( 'init', 'luomor_register_content_types' );

function luomor_product_meta_box( $post ) {
	$is_plugin = isset( $post->post_type ) && 'lm_plugin' === $post->post_type;
	add_meta_box( 'lm-theme-settings', $is_plugin ? __( '插件发布信息', 'luomor' ) : __( '主题发布信息', 'luomor' ), 'luomor_render_theme_meta_box', $is_plugin ? 'lm_plugin' : 'lm_theme', 'normal', 'high' );
}
add_action( 'add_meta_boxes_lm_theme', 'luomor_product_meta_box' );
add_action( 'add_meta_boxes_lm_plugin', 'luomor_product_meta_box' );

function luomor_render_theme_meta_box( $post ) {
	wp_nonce_field( 'lm_save_theme_meta', 'lm_theme_meta_nonce' );
	$fields = array(
		'version'         => array( '当前版本', 'text', '例如：0.0.22' ),
		'price'           => array( '价格（免费填 0）', 'number', '0' ),
		'edd_download_id' => array( 'EDD 下载商品 ID（可选）', 'number', '安装 EDD 后填写对应商品 ID' ),
		'demo_url'        => array( '演示地址', 'url', 'https://' ),
		'download_url'    => array( '下载地址', 'url', 'https://github.com/…/releases' ),
		'repository_url'  => array( '项目地址', 'url', 'https://github.com/…' ),
		'docs_url'        => array( '外部文档地址（可选）', 'url', 'https://' ),
		'wp_requires'     => array( 'WordPress 要求', 'text', '6.0+' ),
		'php_requires'    => array( 'PHP 要求', 'text', '7.4+' ),
		'license'         => array( '许可证', 'text', 'GPL-3.0' ),
	);
	echo '<div class="lm-admin-fields">';
	foreach ( $fields as $key => $field ) {
		$value = lm_get_theme_meta( $post->ID, $key );
		echo '<p><label for="lm_' . esc_attr( $key ) . '"><strong>' . esc_html( $field[0] ) . '</strong></label><br>';
		echo '<input class="widefat" id="lm_' . esc_attr( $key ) . '" name="lm_' . esc_attr( $key ) . '" type="' . esc_attr( $field[1] ) . '" value="' . esc_attr( $value ) . '" placeholder="' . esc_attr( $field[2] ) . '"';
		if ( 'number' === $field[1] ) {
			echo ' min="0"' . ( 'price' === $key ? ' step="0.01"' : ' step="1"' );
		}
		echo '></p>';
	}
	$features = lm_get_theme_meta( $post->ID, 'features' );
	echo '<p><label for="lm_features"><strong>' . esc_html__( '功能特性（每行一条）', 'luomor' ) . '</strong></label><br>';
	echo '<textarea class="widefat" rows="8" id="lm_features" name="lm_features" placeholder="标题|功能说明|图标名称">' . esc_textarea( $features ) . '</textarea><br><small>' . esc_html__( '图标可用：layout、moon、zap、users、heart、code、palette、smartphone、shield、book。', 'luomor' ) . '</small></p>';
	$changelog = lm_get_theme_meta( $post->ID, 'changelog' );
	echo '<p><label for="lm_changelog"><strong>' . esc_html__( '更新记录（每行一条）', 'luomor' ) . '</strong></label><br>';
	echo '<textarea class="widefat" rows="6" id="lm_changelog" name="lm_changelog" placeholder="版本|日期|更新说明">' . esc_textarea( $changelog ) . '</textarea></p></div>';
}

function luomor_save_theme_meta( $post_id ) {
	if ( ! isset( $_POST['lm_theme_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['lm_theme_meta_nonce'] ) ), 'lm_save_theme_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array( 'version', 'wp_requires', 'php_requires', 'license', 'features', 'changelog' );
	foreach ( $text_fields as $key ) {
		if ( isset( $_POST[ 'lm_' . $key ] ) ) {
			$value = in_array( $key, array( 'features', 'changelog' ), true )
				? sanitize_textarea_field( wp_unslash( $_POST[ 'lm_' . $key ] ) )
				: sanitize_text_field( wp_unslash( $_POST[ 'lm_' . $key ] ) );
			update_post_meta( $post_id, '_lm_' . $key, $value );
		}
	}
	foreach ( array( 'demo_url', 'download_url', 'repository_url', 'docs_url' ) as $key ) {
		if ( isset( $_POST[ 'lm_' . $key ] ) ) {
			update_post_meta( $post_id, '_lm_' . $key, esc_url_raw( wp_unslash( $_POST[ 'lm_' . $key ] ) ) );
		}
	}
	if ( isset( $_POST['lm_price'] ) ) {
		update_post_meta( $post_id, '_lm_price', (string) max( 0, (float) wp_unslash( $_POST['lm_price'] ) ) );
	}
	if ( isset( $_POST['lm_edd_download_id'] ) ) {
		update_post_meta( $post_id, '_lm_edd_download_id', absint( wp_unslash( $_POST['lm_edd_download_id'] ) ) );
	}
}
add_action( 'save_post_lm_theme', 'luomor_save_theme_meta' );
add_action( 'save_post_lm_plugin', 'luomor_save_theme_meta' );

function luomor_theme_admin_columns( $columns ) {
	$columns['lm_version'] = __( '版本', 'luomor' );
	$columns['lm_price']   = __( '价格', 'luomor' );
	return $columns;
}
add_filter( 'manage_lm_theme_posts_columns', 'luomor_theme_admin_columns' );
add_filter( 'manage_lm_plugin_posts_columns', 'luomor_theme_admin_columns' );

function luomor_theme_admin_column_values( $column, $post_id ) {
	if ( 'lm_version' === $column ) {
		echo esc_html( lm_get_theme_version( $post_id ) );
	}
	if ( 'lm_price' === $column ) {
		echo wp_kses_post( lm_theme_price_html( $post_id ) );
	}
}
add_action( 'manage_lm_theme_posts_custom_column', 'luomor_theme_admin_column_values', 10, 2 );
add_action( 'manage_lm_plugin_posts_custom_column', 'luomor_theme_admin_column_values', 10, 2 );
