<?php
/**
 * 404 页面。
 *
 * @package Luomor
 */
get_header();
?>
<main class="lm-error-main"><div class="lm-container"><div class="lm-error-mark" aria-hidden="true">404<span></span></div><p class="lm-section-index"><?php esc_html_e( '页面走丢了', 'luomor' ); ?></p><h1><?php esc_html_e( '这里没有你要找的内容', 'luomor' ); ?></h1><p><?php esc_html_e( '链接可能已经变更。你可以搜索内容，或者回到主题目录重新开始。', 'luomor' ); ?></p><div class="lm-error-actions"><a class="lm-button lm-button-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '返回首页', 'luomor' ); ?></a><a class="lm-button lm-button-outline" href="<?php echo esc_url( get_post_type_archive_link( 'lm_theme' ) ); ?>"><?php esc_html_e( '浏览主题', 'luomor' ); ?></a></div><div class="lm-error-search"><?php get_search_form(); ?></div></div></main>
<?php get_footer();
