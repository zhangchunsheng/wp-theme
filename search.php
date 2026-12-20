<?php
/**
 * 搜索结果。
 *
 * @package Luomor
 */
get_header();
?>
<main class="lm-search-main"><header class="lm-simple-hero"><div class="lm-container"><?php lm_breadcrumbs(); ?><p class="lm-section-index"><?php esc_html_e( 'SEARCH RESULTS', 'luomor' ); ?></p><h1><?php echo esc_html( sprintf( __( '“%s”的搜索结果', 'luomor' ), get_search_query() ) ); ?></h1><p><?php echo esc_html( sprintf( _n( '找到 %s 条内容', '找到 %s 条内容', $wp_query->found_posts, 'luomor' ), number_format_i18n( $wp_query->found_posts ) ) ); ?></p><div class="lm-search-page-form"><?php get_search_form(); ?></div></div></header><div class="lm-container lm-content-with-sidebar"><section class="lm-post-list"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content' ); endwhile; lm_pagination(); else : get_template_part( 'template-parts/content-none' ); endif; ?></section><?php get_sidebar(); ?></div></main>
<?php get_footer();
