<?php
/**
 * 普通页面。
 *
 * @package Luomor
 */
get_header();
while ( have_posts() ) : the_post();
?>
<main class="lm-page-main"><div class="lm-container"><?php lm_breadcrumbs(); ?></div><article <?php post_class( 'lm-container lm-page-article' ); ?>><header><h1><?php the_title(); ?></h1></header><?php if ( has_post_thumbnail() ) : ?><figure class="lm-single-thumbnail"><?php the_post_thumbnail( 'large' ); ?></figure><?php endif; ?><div class="lm-entry-content"><?php the_content(); wp_link_pages(); ?></div><?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?></article></main>
<?php endwhile; get_footer();
