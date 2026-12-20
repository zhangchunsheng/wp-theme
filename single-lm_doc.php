<?php
/**
 * 单篇文档。
 *
 * @package Luomor
 */
get_header();
while ( have_posts() ) : the_post();
$docs = get_posts( array( 'post_type' => 'lm_doc', 'posts_per_page' => 50, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
?>
<main class="lm-doc-single-main">
	<div class="lm-container"><?php lm_breadcrumbs(); ?></div>
	<div class="lm-container lm-doc-single-grid">
		<aside class="lm-doc-sidebar"><a class="lm-doc-sidebar-home" href="<?php echo esc_url( get_post_type_archive_link( 'lm_doc' ) ); ?>"><?php echo lm_icon( 'book', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '文档中心', 'luomor' ); ?></a><nav aria-label="<?php esc_attr_e( '文档目录', 'luomor' ); ?>"><h2><?php esc_html_e( '全部文档', 'luomor' ); ?></h2><ul><?php foreach ( $docs as $doc ) : ?><li><a class="<?php echo get_the_ID() === $doc->ID ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_permalink( $doc ) ); ?>" <?php echo get_the_ID() === $doc->ID ? 'aria-current="page"' : ''; ?>><?php echo esc_html( get_the_title( $doc ) ); ?></a></li><?php endforeach; ?></ul></nav></aside>
		<article <?php post_class( 'lm-doc-article' ); ?>><header><div class="lm-doc-card-meta"><?php echo get_the_term_list( get_the_ID(), 'lm_doc_category', '', ', ' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div><h1><?php the_title(); ?></h1><p><?php echo esc_html( get_the_excerpt() ); ?></p><div class="lm-article-meta"><span><?php echo lm_icon( 'clock', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( sprintf( __( '约 %d 分钟', 'luomor' ), lm_reading_time() ) ); ?></span><span><?php echo lm_icon( 'refresh', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( sprintf( __( '更新于 %s', 'luomor' ), get_the_modified_date() ) ); ?></span></div></header><div class="lm-entry-content"><?php the_content(); wp_link_pages(); ?></div><footer class="lm-doc-feedback"><h2><?php esc_html_e( '这篇文档解决了你的问题吗？', 'luomor' ); ?></h2><p><?php esc_html_e( '如果步骤有误或缺少说明，请通过项目 Issues 提供具体建议。', 'luomor' ); ?></p><a class="lm-button lm-button-outline" href="https://github.com/zhangchunsheng/wordpress-theme-wayu/issues" target="_blank" rel="noopener nofollow"><?php echo lm_icon( 'github', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( '反馈文档问题', 'luomor' ); ?></a></footer></article>
	</div>
</main>
<?php endwhile; get_footer();
