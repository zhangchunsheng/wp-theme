<?php
/**
 * 单篇文章。
 *
 * @package Luomor
 */
get_header();
while ( have_posts() ) : the_post();
?>
<main class="lm-single-main"><div class="lm-container"><?php lm_breadcrumbs(); ?></div><div class="lm-container lm-content-with-sidebar"><article <?php post_class( 'lm-single-article' ); ?>><header class="lm-single-article-header"><div class="lm-post-card-meta"><?php the_category( ', ' ); ?><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></div><h1><?php the_title(); ?></h1><p><?php echo esc_html( get_the_excerpt() ); ?></p><div class="lm-article-meta"><span><?php echo lm_icon( 'user', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php the_author(); ?></span><span><?php echo lm_icon( 'clock', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( sprintf( __( '约 %d 分钟', 'luomor' ), lm_reading_time() ) ); ?></span></div></header><?php if ( has_post_thumbnail() ) : ?><figure class="lm-single-thumbnail"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?><div class="lm-entry-content"><?php the_content(); wp_link_pages(); ?></div><footer class="lm-single-article-footer"><?php the_tags( '<div class="lm-post-tags">', '', '</div>' ); ?><nav class="lm-post-navigation" aria-label="<?php esc_attr_e( '相邻文章', 'luomor' ); ?>"><div><?php previous_post_link( '%link', '← %title' ); ?></div><div><?php next_post_link( '%link', '%title →' ); ?></div></nav></footer><?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?></article><?php get_sidebar(); ?></div></main>
<?php endwhile; get_footer();
