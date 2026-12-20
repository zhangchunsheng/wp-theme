<?php
/**
 * 文档中心。
 *
 * @package Luomor
 */
get_header();
$doc_is_taxonomy = is_tax( 'lm_doc_category' );
$doc_title       = $doc_is_taxonomy ? single_term_title( '', false ) : __( '文档中心', 'luomor' );
$doc_description = $doc_is_taxonomy ? term_description() : '';
?>
<main class="lm-docs-main">
	<header class="lm-docs-hero"><div class="lm-container"><p class="lm-section-index"><?php esc_html_e( 'DOCUMENTATION', 'luomor' ); ?></p><h1><?php echo esc_html( $doc_title ); ?></h1><?php if ( $doc_description ) : echo wp_kses_post( $doc_description ); else : ?><p><?php esc_html_e( '从安装到日常使用，找到清楚、可执行的操作步骤。', 'luomor' ); ?></p><?php endif; ?><form class="lm-docs-search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get"><label class="screen-reader-text" for="lm-doc-query"><?php esc_html_e( '搜索文档', 'luomor' ); ?></label><?php echo lm_icon( 'search', 21 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><input id="lm-doc-query" type="search" name="s" placeholder="<?php esc_attr_e( '搜索文档', 'luomor' ); ?>" required><input type="hidden" name="post_type" value="lm_doc"><button type="submit" class="lm-button lm-button-primary"><?php esc_html_e( '搜索', 'luomor' ); ?></button></form></div></header>
	<div class="lm-container lm-docs-archive-grid">
		<aside class="lm-docs-categories"><h2><?php esc_html_e( '文档分类', 'luomor' ); ?></h2><ul><li><a href="<?php echo esc_url( get_post_type_archive_link( 'lm_doc' ) ); ?>"><?php esc_html_e( '全部文档', 'luomor' ); ?></a></li><?php wp_list_categories( array( 'taxonomy' => 'lm_doc_category', 'title_li' => '', 'show_count' => true ) ); ?></ul></aside>
		<section class="lm-doc-list"><div class="lm-section-heading"><h2><?php echo esc_html( $doc_is_taxonomy ? $doc_title : __( '全部文档', 'luomor' ) ); ?></h2><span><?php echo esc_html( $wp_query->found_posts ); ?> <?php esc_html_e( '篇', 'luomor' ); ?></span></div>
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?><article <?php post_class( 'lm-doc-card' ); ?>><span class="lm-doc-card-icon"><?php echo lm_icon( 'file', 23 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><div><div class="lm-doc-card-meta"><?php echo get_the_term_list( get_the_ID(), 'lm_doc_category', '', ', ' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( get_the_excerpt() ); ?></p><a class="lm-text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( '阅读文档', 'luomor' ); ?></a></div></article><?php endwhile; lm_pagination(); else : get_template_part( 'template-parts/content-none' ); endif; ?></section>
	</div>
</main>
<?php get_footer();
