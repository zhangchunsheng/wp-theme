<?php
/**
 * 模板辅助函数。
 *
 * @package Luomor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function lm_get_theme_meta( $post_id, $key, $fallback = '' ) {
	$value = get_post_meta( $post_id, '_lm_' . $key, true );
	return '' !== $value ? $value : $fallback;
}

function lm_get_latest_theme() {
	$posts = get_posts(
		array(
			'post_type'      => 'lm_theme',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);
	return $posts ? $posts[0] : null;
}

function lm_get_theme_image_url( $post_id, $size = 'lm-theme-card' ) {
	$image = get_the_post_thumbnail_url( $post_id, $size );
	if ( $image ) {
		return $image;
	}
	$post = get_post( $post_id );
	if ( $post && 'wayu' === $post->post_name && file_exists( LUOMOR_DIR . '/assets/images/wayu-preview.png' ) ) {
		return LUOMOR_URI . '/assets/images/wayu-preview.png';
	}
	return LUOMOR_URI . '/assets/images/theme-placeholder.svg';
}

function lm_get_theme_version( $post_id ) {
	return lm_get_theme_meta( $post_id, 'version', '1.0.0' );
}

function lm_get_download_url( $post_id ) {
	$download = lm_get_theme_meta( $post_id, 'download_url' );
	return $download ? $download : lm_get_theme_meta( $post_id, 'repository_url' );
}

function lm_get_theme_price( $post_id ) {
	$edd_id = absint( lm_get_theme_meta( $post_id, 'edd_download_id' ) );
	if ( lm_edd_active() && $edd_id ) {
		return (float) edd_get_download_price( $edd_id );
	}
	return (float) lm_get_theme_meta( $post_id, 'price', '0' );
}

function lm_theme_requires_purchase( $post_id ) {
	$edd_id = absint( lm_get_theme_meta( $post_id, 'edd_download_id' ) );
	return lm_get_theme_price( $post_id ) > 0 || ( $edd_id && ! lm_edd_active() );
}

function lm_theme_price_html( $post_id ) {
	$edd_id = absint( lm_get_theme_meta( $post_id, 'edd_download_id' ) );
	$price  = lm_get_theme_price( $post_id );
	if ( lm_edd_active() && $edd_id ) {
		return '<span class="lm-price">' . esc_html( edd_currency_filter( edd_format_amount( $price ) ) ) . '</span>';
	}
	if ( $edd_id && $price <= 0 ) {
		return '<span class="lm-price lm-price-free">' . esc_html__( '暂未开放', 'luomor' ) . '</span>';
	}
	if ( $price <= 0 ) {
		return '<span class="lm-price lm-price-free">' . esc_html__( '免费开源', 'luomor' ) . '</span>';
	}

	return '<span class="lm-price">' . esc_html( '¥ ' . number_format_i18n( $price, 2 ) ) . '</span>';
}

function lm_get_theme_features( $post_id ) {
	$raw      = lm_get_theme_meta( $post_id, 'features' );
	$features = array();
	foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $raw ) ) ) as $line ) {
		$parts      = array_map( 'trim', explode( '|', $line ) );
		$features[] = array(
			'title'       => isset( $parts[0] ) ? $parts[0] : '',
			'description' => isset( $parts[1] ) ? $parts[1] : '',
			'icon'        => isset( $parts[2] ) && $parts[2] ? $parts[2] : 'grid',
		);
	}
	return $features;
}

function lm_get_changelog( $post_id ) {
	$raw     = lm_get_theme_meta( $post_id, 'changelog' );
	$entries = array();
	foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $raw ) ) ) as $line ) {
		$parts     = array_map( 'trim', explode( '|', $line, 3 ) );
		$entries[] = array(
			'version' => isset( $parts[0] ) ? $parts[0] : '',
			'date'    => isset( $parts[1] ) ? $parts[1] : '',
			'notes'   => isset( $parts[2] ) ? $parts[2] : '',
		);
	}
	return $entries;
}

function lm_primary_menu_fallback() {
	$items = array(
		home_url( '/' )                     => __( '首页', 'luomor' ),
		get_post_type_archive_link( 'lm_theme' ) => __( 'WordPress 主题', 'luomor' ),
		get_post_type_archive_link( 'lm_doc' )   => __( '文档中心', 'luomor' ),
	);
	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page ) {
		$items[ get_permalink( $posts_page ) ] = __( '文章资讯', 'luomor' );
	}
	echo '<ul class="lm-menu">';
	foreach ( $items as $url => $label ) {
		if ( $url ) {
			echo '<li class="menu-item"><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		}
	}
	echo '</ul>';
}

function lm_footer_menu_fallback() {
	echo '<ul class="lm-footer-links">';
	echo '<li><a href="' . esc_url( get_post_type_archive_link( 'lm_theme' ) ) . '">' . esc_html__( '全部主题', 'luomor' ) . '</a></li>';
	echo '<li><a href="' . esc_url( get_post_type_archive_link( 'lm_doc' ) ) . '">' . esc_html__( '使用文档', 'luomor' ) . '</a></li>';
	if ( get_option( 'page_for_posts' ) ) {
		echo '<li><a href="' . esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ) . '">' . esc_html__( '文章资讯', 'luomor' ) . '</a></li>';
	}
	echo '</ul>';
}

function lm_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	echo '<nav class="lm-breadcrumbs" aria-label="' . esc_attr__( '面包屑导航', 'luomor' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( '首页', 'luomor' ) . '</a>';
	if ( is_singular( 'lm_theme' ) || is_post_type_archive( 'lm_theme' ) || is_tax( 'lm_theme_category' ) ) {
		$url = get_post_type_archive_link( 'lm_theme' );
		echo '<span aria-hidden="true">/</span><a href="' . esc_url( $url ) . '">' . esc_html__( '主题', 'luomor' ) . '</a>';
	} elseif ( is_singular( 'lm_doc' ) || is_post_type_archive( 'lm_doc' ) ) {
		echo '<span aria-hidden="true">/</span><a href="' . esc_url( get_post_type_archive_link( 'lm_doc' ) ) . '">' . esc_html__( '文档', 'luomor' ) . '</a>';
	}
	if ( is_singular() ) {
		echo '<span aria-hidden="true">/</span><span>' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_archive() ) {
		echo '<span aria-hidden="true">/</span><span>' . esc_html( wp_strip_all_tags( get_the_archive_title() ) ) . '</span>';
	} elseif ( is_search() ) {
		echo '<span aria-hidden="true">/</span><span>' . esc_html__( '搜索结果', 'luomor' ) . '</span>';
	}
	echo '</nav>';
}

function lm_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => __( '上一页', 'luomor' ),
			'next_text'          => __( '下一页', 'luomor' ),
			'screen_reader_text' => __( '分页导航', 'luomor' ),
		)
	);
}

function lm_reading_time( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$text    = wp_strip_all_tags( get_post_field( 'post_content', $post_id ) );
	$words   = function_exists( 'mb_strlen' ) ? mb_strlen( $text, 'UTF-8' ) : strlen( $text );
	return max( 1, (int) ceil( $words / 450 ) );
}

function lm_login_redirect_url() {
	$page_id = (int) get_theme_mod( 'lm_account_page', 0 );
	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		return get_permalink( $page_id );
	}
	return admin_url( 'profile.php' );
}

function lm_account_url() {
	$page_id = (int) get_theme_mod( 'lm_account_page', 0 );
	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		return get_permalink( $page_id );
	}
	return is_user_logged_in() ? admin_url( 'profile.php' ) : wp_login_url();
}

function lm_default_faqs() {
	return array(
		array( 'q' => __( '如何获取主题安装包？', 'luomor' ), 'a' => __( '打开主题详情页，使用“免费下载”前往对应项目的 Releases 页面。请下载标注为主题安装包的 ZIP 文件，而不是 GitHub 的 Source code 源码快照。', 'luomor' ) ),
		array( 'q' => __( '运行环境有什么要求？', 'luomor' ), 'a' => __( 'Wayu 需要 WordPress 6.0 或更高版本、PHP 7.4 或更高版本。升级前请备份网站文件和数据库，并先在测试环境验证。', 'luomor' ) ),
		array( 'q' => __( '手机和平板可以使用吗？', 'luomor' ), 'a' => __( '可以。Wayu 与烙馍主题都采用响应式布局，可适应桌面、平板和手机屏幕。', 'luomor' ) ),
		array( 'q' => __( '安装后在哪里配置？', 'luomor' ), 'a' => __( '在 WordPress 后台启用主题后，根据对应主题的设置入口完成导航、布局和功能配置。具体步骤见文档中心。', 'luomor' ) ),
		array( 'q' => __( '如何更新到最新版本？', 'luomor' ), 'a' => __( '下载新版安装包前请备份站点。更新方式与注意事项以项目 Releases 中的版本说明为准，不建议直接覆盖正在修改的主题文件。', 'luomor' ) ),
		array( 'q' => __( '遇到问题如何反馈？', 'luomor' ), 'a' => __( '请通过主题详情页的项目地址提交 Issue，并附上 WordPress、PHP、主题版本和可复现的操作步骤。不要提交密码、密钥等敏感信息。', 'luomor' ) ),
	);
}

function lm_theme_structured_data() {
	if ( ! is_singular( 'lm_theme' ) ) {
		return;
	}
	$post_id = get_the_ID();
	$data    = array(
		'@context'            => 'https://schema.org',
		'@type'               => 'SoftwareApplication',
		'name'                => get_the_title(),
		'description'         => get_the_excerpt(),
		'url'                 => get_permalink(),
		'softwareVersion'     => lm_get_theme_version( $post_id ),
		'applicationCategory' => 'WordPress Theme',
		'operatingSystem'     => 'WordPress',
		'image'               => lm_get_theme_image_url( $post_id, 'full' ),
		'offers'              => array(
			'@type'         => 'Offer',
			'price'         => lm_get_theme_price( $post_id ),
			'priceCurrency' => 'CNY',
			'url'           => lm_get_download_url( $post_id ),
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . '</script>';
}
add_action( 'wp_head', 'lm_theme_structured_data', 30 );
