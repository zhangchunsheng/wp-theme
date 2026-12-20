<?php
/**
 * Template Name: 账户中心
 *
 * @package Luomor
 */
get_header();
?>
<main class="lm-account-main">
	<header class="lm-simple-hero"><div class="lm-container"><p class="lm-section-index"><?php esc_html_e( 'ACCOUNT', 'luomor' ); ?></p><h1><?php esc_html_e( '我的账户', 'luomor' ); ?></h1><p><?php esc_html_e( '管理账户资料，查看已购内容与下载记录。', 'luomor' ); ?></p></div></header>
	<div class="lm-container lm-account-container">
	<?php if ( ! is_user_logged_in() ) : ?>
		<section class="lm-account-login"><span><?php echo lm_icon( 'lock', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><h2><?php esc_html_e( '请先登录', 'luomor' ); ?></h2><p><?php esc_html_e( '登录后即可查看账户资料与购买记录。', 'luomor' ); ?></p><?php wp_login_form( array( 'redirect' => get_permalink(), 'form_id' => 'lm-account-login', 'id_username' => 'lm-account-user-login', 'id_password' => 'lm-account-user-pass', 'id_remember' => 'lm-account-remember', 'id_submit' => 'lm-account-submit', 'label_username' => __( '用户名或邮箱', 'luomor' ), 'label_password' => __( '密码', 'luomor' ), 'label_log_in' => __( '登录', 'luomor' ) ) ); ?><div class="lm-login-links"><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( '忘记密码？', 'luomor' ); ?></a><?php if ( get_option( 'users_can_register' ) ) : ?><a href="<?php echo esc_url( wp_registration_url() ); ?>"><?php esc_html_e( '注册账户', 'luomor' ); ?></a><?php endif; ?></div></section>
	<?php else : $user = wp_get_current_user(); ?>
		<div class="lm-account-summary"><?php echo get_avatar( $user->ID, 72 ); ?><div><h2><?php echo esc_html( $user->display_name ); ?></h2><p><?php echo esc_html( $user->user_email ); ?></p></div><a class="lm-button lm-button-outline" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( '退出登录', 'luomor' ); ?></a></div>
		<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) : ?><div class="lm-entry-content"><?php the_content(); ?></div><?php endif; endwhile; ?>
		<?php if ( lm_edd_active() ) : ?>
			<section class="lm-account-section"><h2><?php esc_html_e( '购买记录', 'luomor' ); ?></h2><?php echo do_shortcode( '[edd_purchase_history]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></section>
			<section class="lm-account-section"><h2><?php esc_html_e( '账户资料', 'luomor' ); ?></h2><?php echo do_shortcode( '[edd_profile_editor]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></section>
		<?php else : ?>
			<section class="lm-account-section"><h2><?php esc_html_e( '账户资料', 'luomor' ); ?></h2><p><?php esc_html_e( '当前网站未启用数字商品交易。你仍可以管理 WordPress 账户资料。', 'luomor' ); ?></p><a class="lm-button lm-button-primary" href="<?php echo esc_url( admin_url( 'profile.php' ) ); ?>"><?php esc_html_e( '编辑账户资料', 'luomor' ); ?></a></section>
		<?php endif; ?>
	<?php endif; ?>
	</div>
</main>
<?php get_footer();
