<?php
/**
 * 首次启用时创建 Wayu 主题、基础文档和导航。所有操作均可重复执行。
 *
 * @package Luomor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function lm_seed_attachment( $post_id, $source, $title ) {
	if ( ! file_exists( $source ) || has_post_thumbnail( $post_id ) ) {
		return;
	}
	$upload = wp_upload_dir();
	if ( ! empty( $upload['error'] ) ) {
		return;
	}
	$filename = wp_unique_filename( $upload['path'], basename( $source ) );
	$target   = trailingslashit( $upload['path'] ) . $filename;
	if ( ! copy( $source, $target ) ) {
		return;
	}
	$filetype = wp_check_filetype( $filename, null );
	$attach_id = wp_insert_attachment(
		array(
			'post_mime_type' => $filetype['type'],
			'post_title'     => sanitize_text_field( $title ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		),
		$target,
		$post_id
	);
	if ( ! is_wp_error( $attach_id ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$metadata = wp_generate_attachment_metadata( $attach_id, $target );
		wp_update_attachment_metadata( $attach_id, $metadata );
		set_post_thumbnail( $post_id, $attach_id );
	}
}

function lm_seed_content() {
	if ( get_option( 'lm_content_seeded' ) ) {
		return;
	}

	$theme = get_page_by_path( 'wayu', OBJECT, 'lm_theme' );
	if ( ! $theme ) {
		$content = '<p>Wayu（蛙鱼）是一款自适应多风格 WordPress 主题，在博客、CMS 与企业网站之间提供统一的浏览体验。</p>'
			. '<h2>让内容保持清晰</h2><p>三种布局适配不同的网站形态，响应式侧边栏与移动端样式让文章、页面和导航在各种屏幕上保持可读。</p>'
			. '<h2>浏览更连贯</h2><p>支持白天、暗黑与跟随系统模式，全局无刷新加载、首页加载更多、评论 Ajax 加载与图片懒加载，减少不必要的等待。</p>'
			. '<h2>从写作到运营</h2><p>内置前台用户中心、SEO、阅读统计、文章多级目录、代码复制、点赞、打赏、海报分享，以及页面模板、短代码、小工具、广告位、友情链接和公告。</p>'
			. '<h2>按需要扩展</h2><p>支持第三方登录、验证码、SMTP、DPlayer、Twemoji 和 Gutenberg 提示框区块。AI、Live2D、音乐与页面动效均可按需启用，不使用的功能不必进入你的日常流程。</p>';
		$theme_id = wp_insert_post(
			array(
				'post_type'    => 'lm_theme',
				'post_status'  => 'publish',
				'post_name'    => 'wayu',
				'post_title'   => 'Wayu（蛙鱼）',
				'post_excerpt' => '一款支持白天与黑夜模式、无刷新加载和多种布局的高颜值自适应 WordPress 主题。',
				'post_content' => $content,
			)
		);
		if ( ! is_wp_error( $theme_id ) ) {
			$theme = get_post( $theme_id );
		}
	}

	if ( $theme && ! is_wp_error( $theme ) ) {
		$meta = array(
			'version'        => '0.0.22',
			'price'          => '0',
			'demo_url'       => 'https://wayu.luomor.com/',
			'download_url'   => 'https://github.com/zhangchunsheng/wordpress-theme-wayu/releases',
			'repository_url' => 'https://github.com/zhangchunsheng/wordpress-theme-wayu',
			'docs_url'       => 'https://github.com/zhangchunsheng/wordpress-theme-wayu#readme',
			'wp_requires'    => '6.0+',
			'php_requires'   => '7.4+',
			'license'        => 'GPL-3.0',
			'features'       => "三种网站布局|博客、CMS 与企业首页自由切换，适配不同内容形态。|layout\n白天与黑夜|支持浅色、暗黑及跟随系统模式，配色可独立设置。|moon\n连贯浏览体验|全局无刷新加载、首页加载更多与评论 Ajax 加载。|zap\n前台用户中心|提供登录、注册、找回密码和多种第三方登录方式。|users\n内容互动与分享|点赞、打赏、海报生成、邮件通知与分享工具。|heart\n丰富的扩展能力|SEO、目录、短代码、小工具、广告位与自定义页面模板。|code",
			'changelog'      => '0.0.22||当前收录版本。完整版本说明请查看 GitHub Releases。',
		);
		foreach ( $meta as $key => $value ) {
			if ( ! metadata_exists( 'post', $theme->ID, '_lm_' . $key ) ) {
				update_post_meta( $theme->ID, '_lm_' . $key, $value );
			}
		}
		$term = term_exists( '博客主题', 'lm_theme_category' );
		if ( ! $term ) {
			$term = wp_insert_term( '博客主题', 'lm_theme_category', array( 'slug' => 'blog' ) );
		}
		if ( ! is_wp_error( $term ) ) {
			$existing_terms = wp_get_post_terms( $theme->ID, 'lm_theme_category', array( 'fields' => 'ids' ) );
			if ( ! is_wp_error( $existing_terms ) && empty( $existing_terms ) ) {
				wp_set_post_terms( $theme->ID, array( (int) $term['term_id'] ), 'lm_theme_category', true );
			}
		}
		lm_seed_attachment( $theme->ID, LUOMOR_DIR . '/assets/images/wayu-preview.png', 'Wayu 主题预览' );
	}

	$doc = get_page_by_path( 'wayu-installation', OBJECT, 'lm_doc' );
	if ( ! $doc ) {
		$doc_id = wp_insert_post(
			array(
				'post_type'    => 'lm_doc',
				'post_status'  => 'publish',
				'post_name'    => 'wayu-installation',
				'post_title'   => 'Wayu 安装与使用指南',
				'post_excerpt' => '下载安装包、启用主题、检查运行环境，并找到后续更新与问题反馈入口。',
				'post_content' => '<h2>环境要求</h2><p>WordPress 6.0 或更高版本，PHP 7.4 或更高版本。Node.js 仅在开发构建时需要。</p><h2>安装步骤</h2><ol><li>从项目的 Releases 页面下载对应版本的 Wayu 安装包。</li><li>进入 WordPress 后台的“外观 → 主题 → 添加 → 上传主题”。</li><li>上传 ZIP 安装包，安装并启用 Wayu。</li></ol><p>GitHub 自动生成的 Source code 压缩包是源码快照，不是主题安装包。安装前请备份网站和数据库。</p><h2>更多配置</h2><p>白天/黑夜、布局、用户中心、SEO、页面效果和其他扩展均可在主题设置中按需配置。完整功能说明以 Wayu 项目的 README 与使用文档为准。</p><h2>更新与反馈</h2><p>更新前备份文件和数据库。遇到问题请在 GitHub Issues 中提供环境版本和复现步骤，不要提交敏感信息。</p>',
			)
		);
		if ( ! is_wp_error( $doc_id ) ) {
			$term = term_exists( 'Wayu 文档', 'lm_doc_category' );
			if ( ! $term ) {
				$term = wp_insert_term( 'Wayu 文档', 'lm_doc_category', array( 'slug' => 'wayu' ) );
			}
			if ( ! is_wp_error( $term ) ) {
				wp_set_post_terms( $doc_id, array( (int) $term['term_id'] ), 'lm_doc_category' );
			}
		}
	}

	$account = get_page_by_path( 'account', OBJECT, 'page' );
	if ( ! $account ) {
		$account_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'account', 'post_title' => '我的账户', 'post_content' => '' ) );
		if ( ! is_wp_error( $account_id ) ) {
			update_post_meta( $account_id, '_wp_page_template', 'page-templates/template-account.php' );
			$account = get_post( $account_id );
		}
	}
	$current_account = (int) get_theme_mod( 'lm_account_page', 0 );
	if ( $account && 'publish' === $account->post_status && ( ! $current_account || 'publish' !== get_post_status( $current_account ) ) ) {
		set_theme_mod( 'lm_account_page', $account->ID );
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$menu = wp_get_nav_menu_object( '烙馍主导航' );
		$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( '烙馍主导航' );
		if ( ! is_wp_error( $menu_id ) && ! $menu ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => '首页', 'menu-item-url' => home_url( '/' ), 'menu-item-status' => 'publish' ) );
			$themes_id = wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'WordPress 主题', 'menu-item-url' => get_post_type_archive_link( 'lm_theme' ), 'menu-item-status' => 'publish' ) );
			if ( $theme && $themes_id && ! is_wp_error( $themes_id ) ) {
				wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => 'Wayu（蛙鱼）', 'menu-item-url' => get_permalink( $theme ), 'menu-item-parent-id' => $themes_id, 'menu-item-status' => 'publish' ) );
			}
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => '文档中心', 'menu-item-url' => get_post_type_archive_link( 'lm_doc' ), 'menu-item-status' => 'publish' ) );
		}
		if ( ! is_wp_error( $menu_id ) ) {
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	update_option( 'lm_content_seeded', LUOMOR_VERSION );
}
add_action( 'after_switch_theme', 'lm_seed_content', 20 );
