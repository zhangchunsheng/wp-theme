<?php
/**
 * 文章列表，也作为默认首页回退。
 *
 * @package Luomor
 */
get_header();
?>
<main class="lm-blog-main">
	<header class="lm-simple-hero"><div class="lm-container"><p class="lm-section-index"><?php esc_html_e( 'NOTES & UPDATES', 'luomor' ); ?></p><h1><?php echo esc_html( get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( '文章资讯', 'luomor' ) ); ?></h1><p><?php esc_html_e( '记录 WordPress 使用经验、主题更新与开发笔记。', 'luomor' ); ?></p></div></header>
	<div class="lm-container lm-content-with-sidebar"><section class="lm-post-list" aria-label="<?php esc_attr_e( '文章列表', 'luomor' ); ?>"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content' ); endwhile; lm_pagination(); else : get_template_part( 'template-parts/content-none' ); endif; ?></section><?php get_sidebar(); ?></div>
</main>
<?php get_footer();
