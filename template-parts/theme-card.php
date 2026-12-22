<?php
/**
 * 主题卡片。
 *
 * @package Luomor
 */

$theme_post = isset( $args['post'] ) ? $args['post'] : get_post();
if ( ! $theme_post ) {
	return;
}
$post_id  = $theme_post->ID;
$taxonomy = 'lm_plugin' === $theme_post->post_type ? 'lm_plugin_category' : 'lm_theme_category';
?>
<article <?php post_class( 'lm-theme-card', $post_id ); ?>>
	<a class="lm-theme-card-image" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" aria-label="<?php echo esc_attr( sprintf( __( '查看 %s', 'luomor' ), get_the_title( $post_id ) ) ); ?>">
		<img src="<?php echo esc_url( lm_get_theme_image_url( $post_id, 'lm-theme-card' ) ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>" width="880" height="660" loading="lazy">
		<span class="lm-version-badge">v<?php echo esc_html( lm_get_theme_version( $post_id ) ); ?></span>
	</a>
	<div class="lm-theme-card-body">
		<div class="lm-theme-card-taxonomy"><?php echo get_the_term_list( $post_id, $taxonomy, '', ', ' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<h3><a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt( $theme_post ), 32 ) ); ?></p>
		<div class="lm-theme-card-footer">
			<?php echo wp_kses_post( lm_theme_price_html( $post_id ) ); ?>
			<a class="lm-card-action" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php esc_html_e( '查看详情', 'luomor' ); ?><?php echo lm_icon( 'arrow-right', 17 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</div>
	</div>
</article>
