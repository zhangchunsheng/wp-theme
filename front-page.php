<?php
/**
 * 首页。
 *
 * @package Luomor
 */

get_header();
$featured      = lm_get_latest_theme();
$featured_demo = $featured ? lm_get_theme_meta( $featured->ID, 'demo_url' ) : '';
$featured_host = $featured_demo ? wp_parse_url( $featured_demo, PHP_URL_HOST ) : '';
?>
<main class="lm-home">
	<section class="lm-home-hero">
		<div class="lm-container lm-hero-grid">
			<div class="lm-hero-copy">
				<?php if ( $featured ) : ?>
					<a class="lm-release-pill" href="<?php echo esc_url( get_permalink( $featured ) ); ?>"><span></span><?php echo esc_html( sprintf( __( '%1$s · v%2$s', 'luomor' ), get_the_title( $featured ), lm_get_theme_version( $featured->ID ) ) ); ?><?php echo lm_icon( 'arrow-right', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
				<h1><?php echo esc_html( get_theme_mod( 'lm_hero_title', '好网站，从一张好底子开始。' ) ); ?></h1>
				<p class="lm-hero-desc"><?php echo esc_html( get_theme_mod( 'lm_hero_desc', '烙馍主题专注于发现与分享好用的 WordPress 主题与插件。从设计、功能到文档，让每一次建站都有清晰的起点。' ) ); ?></p>
				<div class="lm-hero-actions">
					<a class="lm-button lm-button-primary" href="<?php echo esc_url( get_post_type_archive_link( 'lm_theme' ) ); ?>"><?php esc_html_e( '浏览全部主题', 'luomor' ); ?><?php echo lm_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
					<?php if ( $featured && $featured_demo ) : ?>
						<a class="lm-button lm-button-ghost" href="<?php echo esc_url( $featured_demo ); ?>" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'eye', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '在线体验主题', 'luomor' ); ?></a>
					<?php endif; ?>
				</div>
				<ul class="lm-hero-assurances">
					<li><?php echo lm_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '源码可查看', 'luomor' ); ?></li>
					<li><?php echo lm_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '桌面与移动端适配', 'luomor' ); ?></li>
					<li><?php echo lm_icon( 'check', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '文档与更新入口清晰', 'luomor' ); ?></li>
				</ul>
			</div>
			<?php if ( $featured ) : ?>
			<div class="lm-hero-showcase">
				<div class="lm-griddle-ring" aria-hidden="true"><span></span><span></span><span></span></div>
				<a class="lm-browser-preview" href="<?php echo esc_url( get_permalink( $featured ) ); ?>">
					<div class="lm-browser-bar"><span></span><span></span><span></span><small><?php echo esc_html( $featured_host ? $featured_host : get_the_title( $featured ) ); ?></small></div>
					<img src="<?php echo esc_url( lm_get_theme_image_url( $featured->ID, 'lm-theme-hero' ) ); ?>" alt="<?php echo esc_attr( get_the_title( $featured ) ); ?>" width="1200" height="900" fetchpriority="high">
				</a>
				<div class="lm-showcase-note"><span><?php esc_html_e( '本期收录', 'luomor' ); ?></span><strong><?php echo esc_html( get_the_title( $featured ) ); ?></strong><small>v<?php echo esc_html( lm_get_theme_version( $featured->ID ) ); ?> · WORDPRESS THEME</small></div>
			</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $featured && get_theme_mod( 'lm_show_featured', true ) ) : $features = lm_get_theme_features( $featured->ID ); ?>
	<section class="lm-section lm-featured-section">
		<div class="lm-container">
			<div class="lm-section-heading lm-heading-split">
				<div><p class="lm-section-index"><?php esc_html_e( '主题特写', 'luomor' ); ?></p><h2><?php esc_html_e( '一款主题，多种表达', 'luomor' ); ?></h2></div>
				<p><?php echo esc_html( get_the_excerpt( $featured ) ); ?></p>
			</div>
			<div class="lm-featured-grid">
				<div class="lm-featured-image"><img src="<?php echo esc_url( lm_get_theme_image_url( $featured->ID, 'lm-theme-hero' ) ); ?>" alt="<?php echo esc_attr( get_the_title( $featured ) ); ?>" width="1200" height="900" loading="lazy"><span><?php echo esc_html( get_the_title( $featured ) ); ?> / WORDPRESS THEME</span></div>
				<div class="lm-featured-content">
					<h3><?php echo esc_html( get_the_title( $featured ) ); ?></h3>
					<?php if ( $features ) : ?>
					<div class="lm-accordion" data-accordion data-auto-close="true">
						<?php foreach ( $features as $index => $feature ) : $button_id = 'home-feature-' . $index; $panel_id = 'home-feature-panel-' . $index; ?>
						<div class="lm-accordion-item<?php echo 0 === $index ? ' is-open' : ''; ?>">
							<button id="<?php echo esc_attr( $button_id ); ?>" class="lm-accordion-trigger" type="button" aria-expanded="<?php echo 0 === $index ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $panel_id ); ?>">
								<span class="lm-feature-icon"><?php echo lm_icon( $feature['icon'], 21 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><strong><?php echo esc_html( $feature['title'] ); ?></strong><span class="lm-accordion-plus" aria-hidden="true"></span>
							</button>
							<div id="<?php echo esc_attr( $panel_id ); ?>" class="lm-accordion-panel" role="region" aria-labelledby="<?php echo esc_attr( $button_id ); ?>" <?php echo 0 === $index ? '' : 'hidden'; ?>><p><?php echo esc_html( $feature['description'] ); ?></p></div>
						</div>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
					<a class="lm-button lm-button-dark" href="<?php echo esc_url( get_permalink( $featured ) ); ?>"><?php esc_html_e( '查看主题详情', 'luomor' ); ?><?php echo lm_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php
	$themes = get_posts( array( 'post_type' => 'lm_theme', 'post_status' => 'publish', 'posts_per_page' => 6 ) );
	if ( $themes ) :
	?>
	<section class="lm-section lm-themes-section">
		<div class="lm-container">
			<div class="lm-section-heading lm-heading-split">
				<div><p class="lm-section-index"><?php esc_html_e( '主题目录', 'luomor' ); ?></p><h2><?php esc_html_e( '找到适合你的那一款', 'luomor' ); ?></h2></div>
				<a class="lm-text-link lm-link-with-icon" href="<?php echo esc_url( get_post_type_archive_link( 'lm_theme' ) ); ?>"><?php esc_html_e( '查看完整目录', 'luomor' ); ?><?php echo lm_icon( 'arrow-right', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
			<div class="lm-theme-grid">
				<?php foreach ( $themes as $theme_post ) : get_template_part( 'template-parts/theme-card', null, array( 'post' => $theme_post ) ); endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php $plugins = get_posts( array( 'post_type' => 'lm_plugin', 'post_status' => 'publish', 'posts_per_page' => 3 ) ); ?>
	<?php if ( $plugins ) : ?>
	<section class="lm-section lm-plugins-section">
		<div class="lm-container">
			<div class="lm-section-heading lm-heading-split">
				<div><p class="lm-section-index"><?php esc_html_e( '插件扩展', 'luomor' ); ?></p><h2><?php esc_html_e( '为主题补齐更多能力', 'luomor' ); ?></h2></div>
				<a class="lm-text-link lm-link-with-icon" href="<?php echo esc_url( get_post_type_archive_link( 'lm_plugin' ) ); ?>"><?php esc_html_e( '查看全部插件', 'luomor' ); ?><?php echo lm_icon( 'arrow-right', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
			<div class="lm-theme-grid"><?php foreach ( $plugins as $plugin_post ) : get_template_part( 'template-parts/theme-card', null, array( 'post' => $plugin_post ) ); endforeach; ?></div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'lm_show_services', false ) ) : $services = array(); for ( $i = 1; $i <= 3; $i++ ) { if ( get_theme_mod( "lm_service_{$i}_title" ) ) { $services[] = array( 'title' => get_theme_mod( "lm_service_{$i}_title" ), 'desc' => get_theme_mod( "lm_service_{$i}_desc" ), 'url' => get_theme_mod( "lm_service_{$i}_url" ) ); } } ?>
		<?php if ( $services ) : ?><section class="lm-section lm-services-section"><div class="lm-container"><div class="lm-section-heading"><h2><?php esc_html_e( '建站服务', 'luomor' ); ?></h2></div><div class="lm-service-grid"><?php foreach ( $services as $index => $service ) : ?><article class="lm-service-item"><span><?php echo lm_icon( array( 'code', 'zap', 'shield' )[ $index ], 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><h3><?php echo esc_html( $service['title'] ); ?></h3><p><?php echo esc_html( $service['desc'] ); ?></p><?php if ( $service['url'] ) : ?><a class="lm-text-link" href="<?php echo esc_url( $service['url'] ); ?>"><?php esc_html_e( '了解详情', 'luomor' ); ?></a><?php endif; ?></article><?php endforeach; ?></div></div></section><?php endif; ?>
	<?php endif; ?>

	<?php if ( get_theme_mod( 'lm_show_about', true ) ) : ?>
	<section class="lm-section lm-wordpress-section">
		<div class="lm-container lm-wordpress-grid">
			<div class="lm-wordpress-art" aria-hidden="true"><div class="lm-wp-circle"><span>W</span><i></i><i></i><i></i></div><p>OPEN SOURCE<br>OPEN POSSIBILITIES</p></div>
			<div class="lm-wordpress-copy"><p class="lm-section-index"><?php esc_html_e( '关于建站', 'luomor' ); ?></p><h2><?php esc_html_e( '为什么选择 WordPress？', 'luomor' ); ?></h2><p><?php esc_html_e( 'WordPress 是自由开源的内容管理系统，可以用于博客、企业官网、文档站与数字内容商店。主题负责呈现，插件扩展功能，内容与数据始终由你掌握。', 'luomor' ); ?></p><div class="lm-wordpress-points"><span><?php echo lm_icon( 'code', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '开放生态', 'luomor' ); ?></span><span><?php echo lm_icon( 'layout', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '灵活扩展', 'luomor' ); ?></span><span><?php echo lm_icon( 'users', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '活跃社区', 'luomor' ); ?></span></div><a class="lm-button lm-button-outline" href="https://cn.wordpress.org/download/" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'download', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '获取 WordPress', 'luomor' ); ?></a></div>
		</div>
	</section>
	<?php endif; ?>
</main>
<?php get_footer();
