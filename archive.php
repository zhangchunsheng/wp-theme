<?php
/**
 * 通用归档。
 *
 * @package Luomor
 */
get_header();
?>
<main class="lm-blog-main"><header class="lm-simple-hero"><div class="lm-container"><?php lm_breadcrumbs(); ?><h1><?php the_archive_title(); ?></h1><?php the_archive_description( '<div class="lm-archive-description">', '</div>' ); ?></div></header><div class="lm-container lm-content-with-sidebar"><section class="lm-post-list"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content' ); endwhile; lm_pagination(); else : get_template_part( 'template-parts/content-none' ); endif; ?></section><?php get_sidebar(); ?></div></main>
<?php get_footer();
