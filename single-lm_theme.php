<?php
/**
 * 主题与插件详情。
 *
 * @package Luomor
 */

get_header();
while ( have_posts() ) :
	the_post();
	$post_id     = get_the_ID();
	$is_plugin   = 'lm_plugin' === get_post_type( $post_id );
	$taxonomy    = $is_plugin ? 'lm_plugin_category' : 'lm_theme_category';
	$type_label  = $is_plugin ? __( '插件', 'luomor' ) : __( '主题', 'luomor' );
	$features    = lm_get_theme_features( $post_id );
	$changelog   = lm_get_changelog( $post_id );
	$demo_url    = lm_get_theme_meta( $post_id, 'demo_url' );
	$download    = lm_get_download_url( $post_id );
	$repository  = lm_get_theme_meta( $post_id, 'repository_url' );
	$docs_url    = lm_get_theme_meta( $post_id, 'docs_url' );
	$requires_purchase = lm_theme_requires_purchase( $post_id );
	$purchase          = lm_edd_purchase_link( $post_id );
	$preview_url = lm_get_theme_image_url( $post_id, 'full' );
	?>
<main <?php post_class( 'lm-product-main' ); ?>>
	<header class="lm-product-hero">
		<div class="lm-container">
			<?php lm_breadcrumbs(); ?>
			<div class="lm-product-hero-grid">
				<div class="lm-product-intro">
					<div class="lm-product-labels"><?php echo get_the_term_list( $post_id, $taxonomy, '<span class="lm-category-pill">', '</span><span class="lm-category-pill">', '</span>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="lm-status-pill"><i></i><?php esc_html_e( '持续维护', 'luomor' ); ?></span></div>
					<h1><?php the_title(); ?></h1>
					<p class="lm-product-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<div class="lm-product-quick-meta"><span><?php echo lm_icon( 'refresh', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>v<?php echo esc_html( lm_get_theme_version( $post_id ) ); ?></span><span><?php echo lm_icon( 'layout', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>WordPress <?php echo esc_html( lm_get_theme_meta( $post_id, 'wp_requires', '6.0+' ) ); ?></span><span><?php echo lm_icon( 'code', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>PHP <?php echo esc_html( lm_get_theme_meta( $post_id, 'php_requires', '7.4+' ) ); ?></span></div>
					<div class="lm-product-hero-actions">
						<?php if ( $demo_url ) : ?><a class="lm-button lm-button-primary" href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'eye', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '查看演示站', 'luomor' ); ?></a><?php endif; ?>
						<a class="lm-button lm-button-ghost" href="#lm-product-download"><?php echo lm_icon( 'download', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $requires_purchase ? esc_html( sprintf( __( '获取%s', 'luomor' ), $type_label ) ) : esc_html__( '免费下载', 'luomor' ); ?></a>
					</div>
				</div>
				<button class="lm-product-preview" type="button" data-lightbox="<?php echo esc_url( $preview_url ); ?>" data-lightbox-alt="<?php echo esc_attr( get_the_title() ); ?>">
					<span class="lm-browser-bar" aria-hidden="true"><i></i><i></i><i></i><small><?php echo esc_html( wp_parse_url( $demo_url ? $demo_url : home_url(), PHP_URL_HOST ) ); ?></small></span>
					<img src="<?php echo esc_url( $preview_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" width="1200" height="900">
					<span class="lm-preview-expand"><?php echo lm_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '放大预览', 'luomor' ); ?></span>
				</button>
			</div>
		</div>
	</header>

	<div class="lm-container lm-product-layout">
		<div class="lm-product-content">
			<nav class="lm-product-anchor-nav" aria-label="<?php esc_attr_e( '本页导航', 'luomor' ); ?>"><a href="#lm-overview"><?php echo esc_html( sprintf( __( '%s介绍', 'luomor' ), $type_label ) ); ?></a><a href="#lm-features"><?php esc_html_e( '功能特性', 'luomor' ); ?></a><a href="#lm-faq"><?php esc_html_e( '常见问题', 'luomor' ); ?></a><a href="#lm-changelog"><?php esc_html_e( '更新记录', 'luomor' ); ?></a></nav>
			<section id="lm-overview" class="lm-product-section lm-entry-content">
				<h2><?php echo esc_html( sprintf( __( '%s介绍', 'luomor' ), $type_label ) ); ?></h2>
				<?php the_content(); ?>
			</section>
			<?php if ( $features ) : ?>
			<section id="lm-features" class="lm-product-section">
				<div class="lm-section-heading"><p class="lm-section-index"><?php esc_html_e( '完整能力', 'luomor' ); ?></p><h2><?php esc_html_e( '功能特性', 'luomor' ); ?></h2></div>
				<div class="lm-feature-grid">
					<?php foreach ( $features as $feature ) : ?><article><span><?php echo lm_icon( $feature['icon'], 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><h3><?php echo esc_html( $feature['title'] ); ?></h3><p><?php echo esc_html( $feature['description'] ); ?></p></article><?php endforeach; ?>
				</div>
			</section>
			<?php endif; ?>
			<section class="lm-requirements"><div><span><?php esc_html_e( '运行环境', 'luomor' ); ?></span><strong>WordPress <?php echo esc_html( lm_get_theme_meta( $post_id, 'wp_requires', '6.0+' ) ); ?> / PHP <?php echo esc_html( lm_get_theme_meta( $post_id, 'php_requires', '7.4+' ) ); ?></strong></div><div><span><?php esc_html_e( '许可证', 'luomor' ); ?></span><strong><?php echo esc_html( lm_get_theme_meta( $post_id, 'license', '未注明' ) ); ?></strong></div></section>
			<div id="lm-faq"><?php get_template_part( 'template-parts/faq' ); ?></div>
			<section id="lm-changelog" class="lm-product-section lm-changelog-section">
				<div class="lm-section-heading"><p class="lm-section-index"><?php esc_html_e( '版本历史', 'luomor' ); ?></p><h2><?php esc_html_e( '更新记录', 'luomor' ); ?></h2></div>
				<?php if ( $changelog ) : ?><ol class="lm-changelog-list"><?php foreach ( $changelog as $entry ) : ?><li><div><strong>v<?php echo esc_html( $entry['version'] ); ?></strong><?php if ( $entry['date'] ) : ?><time><?php echo esc_html( $entry['date'] ); ?></time><?php endif; ?></div><p><?php echo esc_html( $entry['notes'] ); ?></p></li><?php endforeach; ?></ol><?php else : ?><p><?php esc_html_e( '暂无更新记录。', 'luomor' ); ?></p><?php endif; ?>
				<?php if ( $download ) : ?><a class="lm-text-link lm-link-with-icon" href="<?php echo esc_url( $download ); ?>" target="_blank" rel="noopener nofollow"><?php esc_html_e( '查看 Releases 与下载文件', 'luomor' ); ?><?php echo lm_icon( 'external', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a><?php endif; ?>
			</section>
			<section class="lm-support-panel">
				<div class="lm-section-heading"><p class="lm-section-index"><?php esc_html_e( '支持与资源', 'luomor' ); ?></p><h2><?php esc_html_e( '从安装到持续使用', 'luomor' ); ?></h2></div>
				<div class="lm-support-grid">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'lm_doc' ) ); ?>"><?php echo lm_icon( 'book', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><strong><?php esc_html_e( '安装与使用文档', 'luomor' ); ?></strong><span><?php esc_html_e( '查看环境要求和操作步骤', 'luomor' ); ?></span></a>
					<?php if ( $download ) : ?><a href="<?php echo esc_url( $download ); ?>" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'refresh', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><strong><?php esc_html_e( '版本更新', 'luomor' ); ?></strong><span><?php esc_html_e( '从 Releases 获取版本说明', 'luomor' ); ?></span></a><?php endif; ?>
					<?php if ( $repository ) : ?><a href="<?php echo esc_url( $repository ); ?>" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'code', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><strong><?php esc_html_e( '项目源码', 'luomor' ); ?></strong><span><?php esc_html_e( '检查实现或参与项目开发', 'luomor' ); ?></span></a><a href="<?php echo esc_url( trailingslashit( untrailingslashit( $repository ) ) . 'issues' ); ?>" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'message', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><strong><?php esc_html_e( '问题反馈', 'luomor' ); ?></strong><span><?php esc_html_e( '提交环境信息与复现步骤', 'luomor' ); ?></span></a><?php endif; ?>
				</div>
			</section>
		</div>
		<aside class="lm-product-sidebar" id="lm-product-download">
			<div class="lm-purchase-card">
				<p class="lm-purchase-label"><?php echo esc_html( sprintf( __( '%s获取', 'luomor' ), $type_label ) ); ?></p>
				<?php echo wp_kses_post( lm_theme_price_html( $post_id ) ); ?>
				<?php if ( $requires_purchase && $purchase ) : echo $purchase; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php elseif ( $requires_purchase ) : ?><span class="lm-button lm-button-primary lm-button-full lm-button-disabled" aria-disabled="true"><?php echo lm_icon( 'lock', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '暂未开放购买', 'luomor' ); ?></span>
				<?php elseif ( $download ) : ?><a class="lm-button lm-button-primary lm-button-full" href="<?php echo esc_url( $download ); ?>" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'download', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '前往下载', 'luomor' ); ?></a><?php endif; ?>
				<?php if ( $demo_url ) : ?><a class="lm-button lm-button-outline lm-button-full" href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'eye', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '先在线体验', 'luomor' ); ?></a><?php endif; ?>
				<p class="lm-purchase-note"><?php if ( $requires_purchase && $purchase ) : esc_html_e( '购买、支付与订单由 Easy Digital Downloads 处理。', 'luomor' ); elseif ( $requires_purchase ) : esc_html_e( '购买通道尚未配置，请稍后再试或通过站点联系方式咨询。', 'luomor' ); else : echo esc_html( sprintf( __( '请在 Releases 页面选择%s安装包，安装前备份站点。', 'luomor' ), $type_label ) ); endif; ?></p>
				<dl class="lm-purchase-specs"><div><dt><?php esc_html_e( '当前版本', 'luomor' ); ?></dt><dd>v<?php echo esc_html( lm_get_theme_version( $post_id ) ); ?></dd></div><div><dt><?php esc_html_e( '运行环境', 'luomor' ); ?></dt><dd>WP <?php echo esc_html( lm_get_theme_meta( $post_id, 'wp_requires', '6.0+' ) ); ?></dd></div><div><dt><?php esc_html_e( '许可证', 'luomor' ); ?></dt><dd><?php echo esc_html( lm_get_theme_meta( $post_id, 'license', '未注明' ) ); ?></dd></div></dl>
				<div class="lm-purchase-links">
					<?php if ( $repository ) : ?><a href="<?php echo esc_url( $repository ); ?>" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'github', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '项目源码', 'luomor' ); ?></a><?php endif; ?>
					<?php if ( $docs_url ) : ?><a href="<?php echo esc_url( $docs_url ); ?>" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'book', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '完整文档', 'luomor' ); ?></a><?php endif; ?>
					<?php if ( $repository ) : ?><a href="<?php echo esc_url( trailingslashit( untrailingslashit( $repository ) ) . 'issues' ); ?>" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'message', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '问题反馈', 'luomor' ); ?></a><?php endif; ?>
				</div>
			</div>
		</aside>
	</div>
	<?php $related = get_posts( array( 'post_type' => get_post_type( $post_id ), 'post_status' => 'publish', 'posts_per_page' => 3, 'post__not_in' => array( $post_id ) ) ); ?>
	<?php if ( $related ) : ?><section class="lm-section lm-related-section"><div class="lm-container"><div class="lm-section-heading"><p class="lm-section-index"><?php esc_html_e( '继续探索', 'luomor' ); ?></p><h2><?php echo esc_html( sprintf( __( '其他%s推荐', 'luomor' ), $type_label ) ); ?></h2></div><div class="lm-theme-grid"><?php foreach ( $related as $related_post ) : get_template_part( 'template-parts/theme-card', null, array( 'post' => $related_post ) ); endforeach; ?></div></div></section><?php endif; ?>
</main>
<dialog class="lm-lightbox" data-lightbox-dialog aria-label="<?php echo esc_attr( sprintf( __( '%s预览大图', 'luomor' ), $type_label ) ); ?>"><button type="button" class="lm-icon-button" data-dialog-close aria-label="<?php esc_attr_e( '关闭预览', 'luomor' ); ?>"><?php echo lm_icon( 'close', 25 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><img src="" alt=""></dialog>
<?php endwhile; get_footer();
