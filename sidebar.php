<?php
/**
 * 文章侧边栏。
 *
 * @package Luomo
 */
if ( ! is_active_sidebar( 'sidebar-blog' ) ) {
	return;
}
?>
<aside class="lm-blog-sidebar" aria-label="<?php esc_attr_e( '文章侧边栏', 'luomo' ); ?>"><?php dynamic_sidebar( 'sidebar-blog' ); ?></aside>
