<?php
/**
 * 站点头部。
 *
 * @package Luomor
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>(function(){try{var t=localStorage.getItem('lm-color-mode');if(!t){t=window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}document.documentElement.setAttribute('data-theme',t);}catch(e){}})();</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="lm-skip-link" href="#content"><?php esc_html_e( '跳到正文', 'luomor' ); ?></a>
<header class="lm-site-header" data-header>
	<div class="lm-container lm-header-inner">
		<div class="lm-brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="lm-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<svg class="lm-brand-mark" viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="21" fill="currentColor"/><circle cx="24" cy="24" r="15" fill="none" stroke="var(--paper)" stroke-width="1.5" stroke-dasharray="2 3"/><path d="M13 27c5-1 7-7 10-14 4 5 8 10 12 12-4 7-16 11-22 2Z" fill="var(--paper)"/><circle cx="18" cy="29" r="1" fill="currentColor"/><circle cx="25" cy="27" r="1" fill="currentColor"/><circle cx="30" cy="24" r="1" fill="currentColor"/></svg>
					<span><strong><?php bloginfo( 'name' ); ?></strong><small>LUOMOR THEME</small></span>
				</a>
			<?php endif; ?>
		</div>
		<button class="lm-icon-button lm-mobile-toggle" type="button" aria-expanded="false" aria-controls="lm-primary-nav" data-menu-toggle>
			<?php echo lm_icon( 'menu', 23 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="screen-reader-text"><?php esc_html_e( '打开导航', 'luomor' ); ?></span>
		</button>
		<nav class="lm-primary-nav" id="lm-primary-nav" aria-label="<?php esc_attr_e( '主导航', 'luomor' ); ?>" data-mobile-nav>
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'lm-menu', 'fallback_cb' => 'lm_primary_menu_fallback', 'depth' => 2 ) ); ?>
			<button class="lm-mobile-theme-toggle" type="button" data-theme-toggle aria-label="<?php esc_attr_e( '切换明暗模式', 'luomor' ); ?>"><span class="lm-theme-light-icon"><?php echo lm_icon( 'moon', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span class="lm-theme-dark-icon"><?php echo lm_icon( 'sun', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><span><?php esc_html_e( '切换明暗模式', 'luomor' ); ?></span></button>
		</nav>
		<div class="lm-header-actions">
			<button class="lm-icon-button" type="button" data-theme-toggle aria-label="<?php esc_attr_e( '切换明暗模式', 'luomor' ); ?>">
				<span class="lm-theme-light-icon"><?php echo lm_icon( 'moon', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="lm-theme-dark-icon"><?php echo lm_icon( 'sun', 19 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</button>
			<button class="lm-icon-button" type="button" data-dialog-open="lm-search-dialog" aria-label="<?php esc_attr_e( '搜索', 'luomor' ); ?>"><?php echo lm_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<?php if ( lm_edd_active() ) : ?>
				<details class="lm-header-popover lm-cart-popover">
					<summary class="lm-icon-button" aria-label="<?php esc_attr_e( '购物车', 'luomor' ); ?>"><?php echo lm_icon( 'cart', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="lm-cart-count" aria-live="polite"><?php echo esc_html( lm_edd_cart_count() ); ?></span></summary>
					<div class="lm-popover-panel lm-cart-panel">
						<h2><?php esc_html_e( '购物车', 'luomor' ); ?></h2>
						<?php $cart = edd_get_cart_contents(); ?>
						<?php if ( $cart ) : ?>
							<ul class="lm-mini-cart-list">
							<?php foreach ( $cart as $key => $item ) : ?>
								<li><a href="<?php echo esc_url( get_permalink( $item['id'] ) ); ?>"><?php echo esc_html( get_the_title( $item['id'] ) ); ?></a><span>× <?php echo esc_html( $item['quantity'] ); ?></span><a class="lm-cart-remove" href="<?php echo esc_url( edd_remove_item_url( $key ) ); ?>"><?php esc_html_e( '移除', 'luomor' ); ?></a></li>
							<?php endforeach; ?>
							</ul>
							<a class="lm-button lm-button-primary lm-button-full" href="<?php echo esc_url( lm_edd_checkout_url() ); ?>"><?php esc_html_e( '去结算', 'luomor' ); ?></a>
						<?php else : ?>
							<p class="lm-empty-note"><?php esc_html_e( '购物车还是空的，先去挑一款主题吧。', 'luomor' ); ?></p>
							<a class="lm-text-link" href="<?php echo esc_url( get_post_type_archive_link( 'lm_theme' ) ); ?>"><?php esc_html_e( '浏览主题', 'luomor' ); ?></a>
						<?php endif; ?>
					</div>
				</details>
			<?php endif; ?>
			<?php if ( is_user_logged_in() ) : $current_user = wp_get_current_user(); ?>
				<details class="lm-header-popover lm-account-popover">
					<summary class="lm-account-button"><?php echo lm_icon( 'user', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $current_user->display_name ); ?></span><?php echo lm_icon( 'chevron-down', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
					<div class="lm-popover-panel">
						<a href="<?php echo esc_url( lm_account_url() ); ?>"><?php echo lm_icon( 'user', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '我的账户', 'luomor' ); ?></a>
						<?php if ( current_user_can( 'edit_posts' ) ) : ?><a href="<?php echo esc_url( admin_url() ); ?>"><?php echo lm_icon( 'layout', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '网站后台', 'luomor' ); ?></a><?php endif; ?>
						<a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php echo lm_icon( 'logout', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '退出登录', 'luomor' ); ?></a>
					</div>
				</details>
			<?php else : ?>
				<button class="lm-account-button" type="button" data-dialog-open="lm-login-dialog"><?php echo lm_icon( 'user', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( '登录', 'luomor' ); ?></span></button>
			<?php endif; ?>
		</div>
	</div>
	<button class="lm-nav-overlay" type="button" aria-label="<?php esc_attr_e( '关闭导航', 'luomor' ); ?>" data-menu-close></button>
</header>

<dialog class="lm-dialog lm-search-dialog" id="lm-search-dialog" aria-labelledby="lm-search-title">
	<button class="lm-dialog-close lm-icon-button" type="button" data-dialog-close aria-label="<?php esc_attr_e( '关闭搜索', 'luomor' ); ?>"><?php echo lm_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	<div class="lm-dialog-inner">
		<p class="lm-dialog-kicker"><?php esc_html_e( '寻找需要的内容', 'luomor' ); ?></p>
		<h2 id="lm-search-title"><?php esc_html_e( '搜索烙馍主题', 'luomor' ); ?></h2>
		<?php get_search_form(); ?>
		<?php $latest = lm_get_latest_theme(); if ( $latest ) : ?>
			<div class="lm-search-suggestion"><span><?php esc_html_e( '当前推荐', 'luomor' ); ?></span><a href="<?php echo esc_url( get_permalink( $latest ) ); ?>"><?php echo esc_html( get_the_title( $latest ) ); ?><?php echo lm_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></div>
		<?php endif; ?>
	</div>
</dialog>

<?php if ( ! is_user_logged_in() ) : ?>
<dialog class="lm-dialog lm-login-dialog" id="lm-login-dialog" aria-labelledby="lm-login-title">
	<button class="lm-dialog-close lm-icon-button" type="button" data-dialog-close aria-label="<?php esc_attr_e( '关闭登录', 'luomor' ); ?>"><?php echo lm_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	<div class="lm-dialog-inner">
		<h2 id="lm-login-title"><?php esc_html_e( '欢迎回来', 'luomor' ); ?></h2>
		<p><?php esc_html_e( '登录后查看账户资料与购买记录。', 'luomor' ); ?></p>
		<?php wp_login_form( array( 'redirect' => lm_login_redirect_url(), 'form_id' => 'lm-header-login', 'id_username' => 'lm-header-user-login', 'id_password' => 'lm-header-user-pass', 'id_remember' => 'lm-header-remember', 'id_submit' => 'lm-header-submit', 'label_username' => __( '用户名或邮箱', 'luomor' ), 'label_password' => __( '密码', 'luomor' ), 'label_log_in' => __( '登录', 'luomor' ) ) ); ?>
		<div class="lm-login-links"><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( '忘记密码？', 'luomor' ); ?></a><?php if ( get_option( 'users_can_register' ) ) : ?><a href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e( '注册账户', 'luomor' ); ?></a><?php endif; ?></div>
	</div>
</dialog>
<?php endif; ?>
<div id="content" class="lm-site-content">
