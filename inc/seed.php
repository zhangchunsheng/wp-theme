<?php
/**
 * 创建内置产品、基础文档和导航。所有内容按 slug 检查，可重复执行。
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

function lm_seed_product( $post_type, $slug, $args ) {
	$product = get_page_by_path( $slug, OBJECT, $post_type );
	if ( ! $product ) {
		$product_id = wp_insert_post(
			array(
				'post_type'    => $post_type,
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $args['title'],
				'post_excerpt' => $args['excerpt'],
				'post_content' => $args['content'],
			)
		);
		if ( ! is_wp_error( $product_id ) ) {
			$product = get_post( $product_id );
		}
	}
	if ( ! $product || is_wp_error( $product ) ) {
		return null;
	}

	foreach ( $args['meta'] as $key => $value ) {
		if ( ! metadata_exists( 'post', $product->ID, '_lm_' . $key ) ) {
			update_post_meta( $product->ID, '_lm_' . $key, $value );
		}
	}

	$taxonomy = 'lm_plugin' === $post_type ? 'lm_plugin_category' : 'lm_theme_category';
	$term     = term_exists( $args['category'], $taxonomy );
	if ( ! $term ) {
		$term = wp_insert_term( $args['category'], $taxonomy, array( 'slug' => $args['category_slug'] ) );
	}
	if ( ! is_wp_error( $term ) ) {
		$existing_terms = wp_get_post_terms( $product->ID, $taxonomy, array( 'fields' => 'ids' ) );
		if ( ! is_wp_error( $existing_terms ) && empty( $existing_terms ) ) {
			wp_set_post_terms( $product->ID, array( (int) $term['term_id'] ), $taxonomy, true );
		}
	}
	lm_seed_attachment( $product->ID, LUOMOR_DIR . '/assets/images/' . $args['image'], $args['title'] . ' 预览' );
	return $product;
}

function lm_seed_content() {
	if ( LUOMOR_VERSION === get_option( 'lm_content_seeded' ) ) {
		return;
	}

	$theme = lm_seed_product(
		'lm_theme',
		'wayu',
		array(
			'title'         => 'Wayu（蛙鱼）',
			'excerpt'       => '一款支持白天与黑夜模式、无刷新加载和多种布局的高颜值自适应 WordPress 主题。',
			'content'       => '<p>Wayu（蛙鱼）是一款自适应多风格 WordPress 主题，在博客、CMS 与企业网站之间提供统一的浏览体验。</p><h2>让内容保持清晰</h2><p>三种布局适配不同的网站形态，响应式侧边栏与移动端样式让文章、页面和导航在各种屏幕上保持可读。</p><h2>浏览更连贯</h2><p>支持白天、暗黑与跟随系统模式，全局无刷新加载、首页加载更多、评论 Ajax 加载与图片懒加载，减少不必要的等待。</p><h2>从写作到运营</h2><p>内置前台用户中心、SEO、阅读统计、文章多级目录、代码复制、点赞、打赏、海报分享，以及页面模板、短代码、小工具、广告位、友情链接和公告。</p><h2>按需要扩展</h2><p>支持第三方登录、验证码、SMTP、DPlayer、Twemoji 和 Gutenberg 提示框区块。AI、Live2D、音乐与页面动效均可按需启用，不使用的功能不必进入你的日常流程。</p>',
			'meta'          => array(
				'version'        => '0.0.22', 'price' => '0', 'demo_url' => 'https://wayu.luomor.com/',
				'download_url'   => 'https://github.com/zhangchunsheng/wordpress-theme-wayu/releases',
				'repository_url' => 'https://github.com/zhangchunsheng/wordpress-theme-wayu',
				'docs_url'       => 'https://github.com/zhangchunsheng/wordpress-theme-wayu#readme',
				'wp_requires'    => '6.0+', 'php_requires' => '7.4+', 'license' => 'GPL-3.0',
				'features'       => "三种网站布局|博客、CMS 与企业首页自由切换，适配不同内容形态。|layout\n白天与黑夜|支持浅色、暗黑及跟随系统模式，配色可独立设置。|moon\n连贯浏览体验|全局无刷新加载、首页加载更多与评论 Ajax 加载。|zap\n前台用户中心|提供登录、注册、找回密码和多种第三方登录方式。|users\n内容互动与分享|点赞、打赏、海报生成、邮件通知与分享工具。|heart\n丰富的扩展能力|SEO、目录、短代码、小工具、广告位与自定义页面模板。|code",
				'changelog'      => '0.0.22||当前收录版本。完整版本说明请查看 GitHub Releases。',
			),
			'category'      => '博客主题', 'category_slug' => 'blog', 'image' => 'wayu-preview.png',
		)
	);

	lm_seed_product(
		'lm_theme',
		'hanwang',
		array(
			'title'         => 'Hanwang（汉王）',
			'excerpt'       => '适用于个人博客和新闻杂志网站的 WordPress 主题，包含完整前台模板、用户中心与后台设置。',
			'content'       => '<p>Hanwang（汉王）面向个人博客与新闻杂志网站，由 Peter Zhang 开发，以完整的内容展示、阅读互动和站点运营工具覆盖日常建站流程。</p><h2>围绕阅读组织内容</h2><p>支持首页置顶文章轮播、分类模块、网格与博客列表，以及多种分页方式。文章页包含标签、分享、二维码、图片灯箱和上下篇导航。</p><h2>完整的前台与用户功能</h2><p>提供评论回复、点赞、社交分享、登录注册、验证码、找回密码、头像与资料管理，以及前台投稿和文章管理。</p><h2>灵活的外观与运营设置</h2><p>支持固定导航、暗黑模式、自定义配色、网页特效、社交工具、悬浮客服、友情链接、备案号与广告位设置。</p><h2>运行依赖</h2><p>Hanwang 依赖 Huoshao（火烧）插件，需要 WordPress 6.8 或更高版本、PHP 7.4 或更高版本，以及支持 session_start() 的 PHP 环境。启用前请先安装并激活 Huoshao。</p>',
			'meta'          => array(
				'version'        => '1.0.0', 'price' => '0',
				'download_url'   => 'https://github.com/zhangchunsheng/wordpress-theme-hanwang/releases',
				'repository_url' => 'https://github.com/zhangchunsheng/wordpress-theme-hanwang',
				'docs_url'       => 'https://github.com/zhangchunsheng/wordpress-theme-hanwang#readme',
				'wp_requires'    => '6.8+', 'php_requires' => '7.4+', 'license' => '见项目仓库',
				'features'       => "响应式阅读布局|移动导航、全站搜索、网格/博客列表与多种分页方式。|smartphone\n首页内容模块|置顶文章轮播、分类模块与可配置的文章展示。|layout\n文章阅读工具|阅读量、评论、点赞、分享、二维码、灯箱和上下篇导航。|book\n丰富页面模板|页面、标签汇总、点赞文章、全宽页面和评论页面模板。|file\n前台用户中心|登录注册、验证码、资料管理、投稿与文章管理。|users\n外观与运营设置|暗黑模式、自定义配色、社交工具、客服、广告与备案设置。|palette",
				'changelog'      => '1.0.0||当前收录版本。完整版本说明请查看 GitHub Releases。',
			),
			'category'      => '博客与杂志', 'category_slug' => 'blog-magazine', 'image' => 'hanwang-preview.jpg',
		)
	);

	lm_seed_product(
		'lm_theme',
		'navhub',
		array(
			'title'         => 'NavHub',
			'excerpt'       => 'WordPress 网址导航主题，支持网址内容管理、两级分类、自动 favicon、图标配置与现代化首页。',
			'content'       => '<p>NavHub 是一款 WordPress 网址导航主题，通过“网址”内容类型组织站点，以分类导航和搜索帮助访客找到常用网站。</p><h2>网址与分类管理</h2><p>在 WordPress 后台的“网址”文章类型下添加内容。分类最多使用两级，父级分类用于组织子分类，不建议直接在父级中添加网址。</p><h2>站点图标与菜单样式</h2><p>网址图片不是必填项，未上传图片时主题可自动获取目标站点的 favicon。导航菜单标题前的图标可在分类图像描述中按 Font Awesome 样式配置。</p><h2>现代化首页</h2><p>主题首页使用 Vue、Vite 和 Tailwind CSS，项目提供在线演示站，可在安装前查看实际导航与搜索体验。</p><h2>安装与固定链接</h2><p>安装前确认 WordPress 伪静态环境，并按服务器类型配置 Nginx 或 Apache 规则。启用主题后，如自定义链接返回 404，请在“设置 → 固定链接”中重新保存一次。</p>',
			'meta'          => array(
				'version'        => '0.0.1', 'price' => '0', 'demo_url' => 'https://nav.luomor.com/',
				'download_url'   => 'https://github.com/zhangchunsheng/NavHub/releases',
				'repository_url' => 'https://github.com/zhangchunsheng/NavHub',
				'docs_url'       => 'https://github.com/zhangchunsheng/NavHub#readme',
				'wp_requires'    => '6.0+', 'php_requires' => '5.6+', 'license' => '见项目声明',
				'features'       => "网址导航内容|通过“网址”文章类型发布与管理导航站点。|grid\n两级分类结构|支持最多两级分类，父级分类用于组织内容。|layout\n自动站点图标|未上传网址图片时可自动获取目标站点 favicon。|external\n分类图标设置|可在分类图像描述中配置 Font Awesome 图标。|palette\n现代化首页构建|首页使用 Vue、Vite 与 Tailwind CSS。|code\n伪静态配置说明|提供 Nginx、Apache 与固定链接设置指南。|refresh",
				'changelog'      => '0.0.1||当前收录版本。完整更新记录请查看 GitHub Releases。',
			),
			'category'      => '网址导航', 'category_slug' => 'navigation', 'image' => 'navhub-preview.jpg',
		)
	);

	lm_seed_product(
		'lm_plugin',
		'huoshao',
		array(
			'title'         => 'Huoshao（火烧）',
			'excerpt'       => 'WordPress 优化与二次开发基础插件，提供开发框架、后台组件、优化工具及可按需启用的扩展。',
			'content'       => '<p>Huoshao（火烧）是一款 WordPress 优化与二次开发基础插件，将常用函数、数据模型、字段组件、后台框架、路由接口和优化组件放在统一的命名体系下。</p><h2>开发与后台组件</h2><p>提供数据模型、字段渲染、选项与 Meta 管理，以及后台菜单、Tab、List Table、表单、弹窗、AJAX、REST 路由、定时作业和远程请求封装。</p><h2>优化与云服务</h2><p>后台包含优化设置、功能增强、文章与缩略图设置、CDN 加速、样式定制、Cron 管理和系统信息。CDN 组件包含多种云存储与远程图片处理适配代码。</p><h2>按需启用扩展</h2><p>扩展覆盖文章目录、相关文章、用户角色、SEO、SMTP、简码、阅读量、文章复制、类型转换、移动主题、链接跳转与推测加载等场景。</p><h2>使用注意</h2><p>建议先在测试站点验证，再部署到生产环境。不要与其他基于同一源码的插件同时激活；启用文章浏览等扩展时，也应避免功能重复。旧命名体系的配置不会自动迁移，升级前请备份数据库。</p>',
			'meta'          => array(
				'version'        => '0.0.1', 'price' => '0',
				'download_url'   => 'https://github.com/zhangchunsheng/wordpress-plugin-huoshao/releases',
				'repository_url' => 'https://github.com/zhangchunsheng/wordpress-plugin-huoshao',
				'docs_url'       => 'https://github.com/zhangchunsheng/wordpress-plugin-huoshao#readme',
				'wp_requires'    => '6.8+', 'php_requires' => '7.4+', 'license' => 'GPLv2 or later',
				'features'       => "统一开发基础|常用函数、数据模型、字段组件与选项/Meta 管理。|code\n后台管理框架|菜单、Tab、List Table、表单、弹窗和系统信息组件。|layout\n路由与任务接口|封装 AJAX、REST 路由、Cron 定时作业和远程请求。|refresh\n优化与 CDN|对象缓存、静态资源 CDN、云存储和远程图片处理适配。|zap\n按需功能扩展|SEO、SMTP、目录、相关文章、用户角色、跳转等扩展可选启用。|grid\n编辑器与翻译|支持古腾堡侧边栏、弹窗组件及中文翻译域。|book",
				'changelog'      => '0.0.1||当前收录版本。完整历史更新记录请查看项目 readme.txt 与 Releases。',
			),
			'category'      => '优化与开发', 'category_slug' => 'optimization', 'image' => 'huoshao-preview.png',
		)
	);

	lm_seed_product(
		'lm_plugin',
		'hancode',
		array(
			'title'         => 'Hancode（彭城汉码）',
			'excerpt'       => 'WordPress 代码管理插件，支持多类型代码片段、条件逻辑、错误防护、短代码、代码库与生成器。',
			'content'       => '<p>Hancode（彭城汉码）是一款 WordPress 代码管理插件，基于 Hancode 0.0.1 / Pengcheng 开发，用于集中管理全站脚本与可复用代码片段。</p><h2>多类型代码与插入位置</h2><p>支持 PHP、HTML、JavaScript、CSS、文本和通用代码片段，可插入全站页眉、正文开始位置和页脚，并设置执行位置、优先级和条件逻辑。</p><h2>安全的代码管理</h2><p>提供语法高亮、PHP 错误防护、安全模式和错误日志。短代码、分类标签、状态管理、导入导出及管理员工具栏信息帮助维护代码片段。</p><h2>代码库与生成工具</h2><p>内置代码片段库、代码生成器和 CSS 实时预览。前端源码位于 src/，使用 esbuild 构建，构建产物保持未压缩格式。</p><h2>迁移与兼容性</h2><p>迁移前请备份数据库并从原插件导出 JSON。停用原插件后导入代码片段，检查脚本、条件逻辑和设置，并将原通用短代码调整为 [hancode]。针对原插件编写的扩展或数据库脚本需要同步更新类名、hooks 和数据键。</p>',
			'meta'          => array(
				'version'        => '0.0.1', 'price' => '0',
				'download_url'   => 'https://github.com/zhangchunsheng/wordpress-plugin-hancode/releases',
				'repository_url' => 'https://github.com/zhangchunsheng/wordpress-plugin-hancode',
				'docs_url'       => 'https://github.com/zhangchunsheng/wordpress-plugin-hancode#readme',
				'wp_requires'    => '5.0+', 'php_requires' => '7.0+', 'license' => 'GPLv2 or later',
				'features'       => "页眉与页脚脚本|管理全站页眉、正文开始位置和页脚输出。|layout\n多类型代码片段|支持 PHP、HTML、JavaScript、CSS、文本和通用代码。|code\n安全执行与错误防护|语法高亮、PHP 错误防护、安全模式及错误日志。|shield\n条件与执行顺序|配置自动插入位置、执行优先级和条件逻辑。|grid\n短代码与状态管理|提供短代码、分类标签、状态及导入导出工具。|tag\n代码库与生成器|内置代码片段库、代码生成器和 CSS 实时预览。|zap",
				'changelog'      => '0.0.1||当前收录版本。完整版本说明请查看 GitHub Releases。',
			),
			'category'      => '代码管理', 'category_slug' => 'code-snippets', 'image' => 'hancode-preview.png',
		)
	);

	$doc = get_page_by_path( 'wayu-installation', OBJECT, 'lm_doc' );
	if ( ! $doc ) {
		$doc_id = wp_insert_post(
			array(
				'post_type'    => 'lm_doc', 'post_status' => 'publish', 'post_name' => 'wayu-installation',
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
		$menu    = wp_get_nav_menu_object( '烙馍主导航' );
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

	$primary_menu = isset( $locations['primary'] ) ? (int) $locations['primary'] : 0;
	if ( $primary_menu ) {
		$plugin_url   = get_post_type_archive_link( 'lm_plugin' );
		$menu_items   = wp_get_nav_menu_items( $primary_menu );
		$plugin_added = false;
		if ( is_array( $menu_items ) ) {
			foreach ( $menu_items as $item ) {
				if ( untrailingslashit( $item->url ) === untrailingslashit( $plugin_url ) ) {
					$plugin_added = true;
					break;
				}
			}
		}
		if ( ! $plugin_added ) {
			wp_update_nav_menu_item( $primary_menu, 0, array( 'menu-item-title' => 'WordPress 插件', 'menu-item-url' => $plugin_url, 'menu-item-position' => 3, 'menu-item-status' => 'publish' ) );
		}
	}

	update_option( 'lm_content_seeded', LUOMOR_VERSION );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'lm_seed_content', 20 );

function lm_maybe_seed_content() {
	if ( LUOMOR_VERSION !== get_option( 'lm_content_seeded' ) ) {
		lm_seed_content();
	}
}
add_action( 'admin_init', 'lm_maybe_seed_content', 20 );
