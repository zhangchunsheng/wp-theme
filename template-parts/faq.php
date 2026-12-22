<?php
/**
 * 常见问题手风琴。
 *
 * @package Luomor
 */

$faqs = lm_default_faqs( is_singular( array( 'lm_theme', 'lm_plugin' ) ) ? get_the_ID() : 0 );
if ( ! $faqs ) {
	return;
}
?>
<section class="lm-section lm-faq-section">
	<div class="lm-container lm-faq-grid">
		<div class="lm-faq-heading"><p class="lm-section-index"><?php esc_html_e( '使用前了解', 'luomor' ); ?></p><h2><?php esc_html_e( '常见问题', 'luomor' ); ?></h2><p><?php esc_html_e( '关于下载、安装、更新与问题反馈的简明说明。', 'luomor' ); ?></p><a class="lm-text-link lm-link-with-icon" href="<?php echo esc_url( get_post_type_archive_link( 'lm_doc' ) ); ?>"><?php esc_html_e( '前往文档中心', 'luomor' ); ?><?php echo lm_icon( 'arrow-right', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></div>
		<div class="lm-accordion lm-faq-list" data-accordion data-auto-close="false">
			<?php foreach ( $faqs as $index => $faq ) : $button_id = 'faq-' . $index . '-' . wp_unique_id(); $panel_id = $button_id . '-panel'; ?>
			<div class="lm-accordion-item">
				<button class="lm-accordion-trigger" id="<?php echo esc_attr( $button_id ); ?>" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>"><strong><?php echo esc_html( $faq['q'] ); ?></strong><span class="lm-accordion-plus" aria-hidden="true"></span></button>
				<div class="lm-accordion-panel" id="<?php echo esc_attr( $panel_id ); ?>" role="region" aria-labelledby="<?php echo esc_attr( $button_id ); ?>" hidden><p><?php echo esc_html( $faq['a'] ); ?></p></div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
