<?php
/**
 * 空内容状态。
 *
 * @package Luomor
 */
?>
<section class="lm-no-results">
	<span><?php echo lm_icon( 'search', 34 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
	<h2><?php esc_html_e( '暂时没有找到内容', 'luomor' ); ?></h2>
	<p><?php esc_html_e( '换一个关键词，或回到主题目录继续浏览。', 'luomor' ); ?></p>
	<a class="lm-button lm-button-primary" href="<?php echo esc_url( get_post_type_archive_link( 'lm_theme' ) ); ?>"><?php esc_html_e( '浏览主题', 'luomor' ); ?></a>
</section>
