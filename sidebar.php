<?php
/**
 * 文章侧边栏。
 *
 * @package Luomor
 */
if ( ! is_active_sidebar( 'sidebar-blog' ) ) {
	return;
}
?>
<aside class="lm-blog-sidebar" aria-label="<?php esc_attr_e( '文章侧边栏', 'luomor' ); ?>"><?php dynamic_sidebar( 'sidebar-blog' ); ?></aside>
