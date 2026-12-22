<?php
/**
 * 站点页脚。
 *
 * @package Luomor
 */
?>
</div><!-- #content -->
<footer class="lm-site-footer">
	<div class="lm-container">
		<div class="lm-footer-grid">
			<div class="lm-footer-brand">
				<a class="lm-footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?><span>烙馍主题</span></a>
				<p><?php echo esc_html( get_theme_mod( 'lm_footer_about', '独立开发，开放分享。这里收录持续维护、文档清晰的 WordPress 主题与插件。' ) ); ?></p>
				<?php if ( is_active_sidebar( 'sidebar-footer' ) ) : dynamic_sidebar( 'sidebar-footer' ); endif; ?>
			</div>
			<div class="lm-footer-column">
				<h2><?php esc_html_e( '快速访问', 'luomor' ); ?></h2>
				<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'lm-footer-links', 'fallback_cb' => 'lm_footer_menu_fallback', 'depth' => 1 ) ); ?>
			</div>
			<div class="lm-footer-column">
				<h2><?php esc_html_e( '支持与条款', 'luomor' ); ?></h2>
				<ul class="lm-footer-links">
					<?php if ( get_privacy_policy_url() ) : ?><li><a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( '隐私政策', 'luomor' ); ?></a></li><?php endif; ?>
					<?php foreach ( array( 'lm_agreement_page' => '用户协议', 'lm_refund_page' => '退款政策', 'lm_affiliate_page' => '推广计划' ) as $setting => $label ) : $page_id = (int) get_theme_mod( $setting ); ?>
						<?php if ( $page_id && 'publish' === get_post_status( $page_id ) ) : ?><li><a href="<?php echo esc_url( get_permalink( $page_id ) ); ?>"><?php echo esc_html( $label ); ?></a></li><?php endif; ?>
					<?php endforeach; ?>
					<?php if ( get_theme_mod( 'lm_contact_email' ) ) : ?><li><a href="mailto:<?php echo esc_attr( antispambot( get_theme_mod( 'lm_contact_email' ) ) ); ?>"><?php esc_html_e( '联系支持', 'luomor' ); ?></a></li><?php endif; ?>
					<?php if ( get_theme_mod( 'lm_github_url' ) ) : ?><li><a href="<?php echo esc_url( get_theme_mod( 'lm_github_url' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'GitHub', 'luomor' ); ?></a></li><?php endif; ?>
				</ul>
			</div>
		</div>
		<?php $bookmarks = get_bookmarks( array( 'limit' => 12 ) ); if ( $bookmarks ) : ?>
			<div class="lm-footer-bookmarks"><h2><?php esc_html_e( '友情链接', 'luomor' ); ?></h2><ul><?php foreach ( $bookmarks as $bookmark ) : ?><li><a href="<?php echo esc_url( $bookmark->link_url ); ?>" target="<?php echo esc_attr( $bookmark->link_target ? $bookmark->link_target : '_blank' ); ?>" rel="noopener nofollow"><?php echo esc_html( $bookmark->link_name ); ?></a></li><?php endforeach; ?></ul></div>
		<?php endif; ?>
		<div class="lm-footer-bottom">
			<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( '基于 WordPress 构建', 'luomor' ); ?></p>
			<div class="lm-legal-links">
				<?php if ( get_theme_mod( 'lm_icp' ) ) : ?><a href="<?php echo esc_url( get_theme_mod( 'lm_icp_url', 'https://beian.miit.gov.cn/' ) ); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html( get_theme_mod( 'lm_icp' ) ); ?></a><?php endif; ?>
				<?php if ( get_theme_mod( 'lm_police' ) ) : ?><a href="<?php echo esc_url( get_theme_mod( 'lm_police_url' ) ); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html( get_theme_mod( 'lm_police' ) ); ?></a><?php endif; ?>
				<?php if ( get_theme_mod( 'lm_business_license' ) ) : ?><span><?php echo esc_html( get_theme_mod( 'lm_business_license' ) ); ?></span><?php endif; ?>
			</div>
		</div>
	</div>
</footer>

<?php $qr_id = (int) get_theme_mod( 'lm_wechat_qr' ); $email = get_theme_mod( 'lm_contact_email' ); $qq = get_theme_mod( 'lm_contact_qq' ); ?>
<?php if ( $qr_id || $email || $qq ) : ?>
<details class="lm-contact-fab">
	<summary aria-label="<?php esc_attr_e( '联系支持', 'luomor' ); ?>"><?php echo lm_icon( 'message', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( '联系支持', 'luomor' ); ?></span></summary>
	<div class="lm-contact-panel">
		<h2><?php esc_html_e( '需要帮助？', 'luomor' ); ?></h2>
		<p><?php esc_html_e( '通过以下方式联系，并说明正在使用的主题与版本。', 'luomor' ); ?></p>
		<?php if ( $qr_id ) : echo wp_get_attachment_image( $qr_id, 'medium', false, array( 'class' => 'lm-contact-qr', 'alt' => __( '联系二维码', 'luomor' ) ) ); endif; ?>
		<?php if ( $qq ) : ?><p><strong>QQ</strong><br><?php echo esc_html( $qq ); ?></p><?php endif; ?>
		<?php if ( $email ) : ?><p><strong><?php esc_html_e( '邮箱', 'luomor' ); ?></strong><br><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></p><?php endif; ?>
		<?php if ( get_theme_mod( 'lm_service_hours' ) ) : ?><small><?php echo esc_html( get_theme_mod( 'lm_service_hours' ) ); ?></small><?php endif; ?>
	</div>
</details>
<?php endif; ?>
<button class="lm-back-top" type="button" data-back-top aria-label="<?php esc_attr_e( '返回顶部', 'luomor' ); ?>"><?php echo lm_icon( 'arrow-up', 21 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
<?php wp_footer(); ?>
</body>
</html>
