<?php
/**
 * 文章与搜索结果卡片。
 *
 * @package Luomor
 */
$post_type = get_post_type();
$labels    = array( 'post' => __( '文章', 'luomor' ), 'page' => __( '页面', 'luomor' ), 'lm_theme' => __( '主题', 'luomor' ), 'lm_plugin' => __( '插件', 'luomor' ), 'lm_doc' => __( '文档', 'luomor' ) );
?>
<article <?php post_class( 'lm-post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?><a class="lm-post-card-image" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
	<div class="lm-post-card-body">
		<div class="lm-post-card-meta"><span><?php echo esc_html( isset( $labels[ $post_type ] ) ? $labels[ $post_type ] : get_post_type_object( $post_type )->labels->singular_name ); ?></span><?php if ( 'post' === $post_type ) : ?><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time><?php endif; ?></div>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 38 ) ); ?></p>
		<a class="lm-text-link lm-link-with-icon" href="<?php the_permalink(); ?>"><?php esc_html_e( '继续阅读', 'luomor' ); ?><?php echo lm_icon( 'arrow-right', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	</div>
</article>
