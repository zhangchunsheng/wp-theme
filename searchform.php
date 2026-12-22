<?php
/**
 * 搜索表单。
 *
 * @package Luomor
 */

$lm_search_id = wp_unique_id( 'lm-search-' );
$lm_type      = isset( $_GET['post_type'] ) ? sanitize_key( wp_unslash( $_GET['post_type'] ) ) : '';
?>
<form role="search" method="get" class="lm-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $lm_search_id ); ?>"><?php esc_html_e( '搜索内容', 'luomor' ); ?></label>
	<div class="lm-search-input-wrap"><?php echo lm_icon( 'search', 21 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><input id="<?php echo esc_attr( $lm_search_id ); ?>" class="lm-search-field" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( '输入主题、插件、文档或文章关键词', 'luomor' ); ?>" required></div>
	<label class="screen-reader-text" for="<?php echo esc_attr( $lm_search_id ); ?>-type"><?php esc_html_e( '搜索范围', 'luomor' ); ?></label>
	<select class="lm-search-type" id="<?php echo esc_attr( $lm_search_id ); ?>-type" name="post_type">
		<option value="" <?php selected( $lm_type, '' ); ?>><?php esc_html_e( '全部内容', 'luomor' ); ?></option>
		<option value="lm_theme" <?php selected( $lm_type, 'lm_theme' ); ?>><?php esc_html_e( '主题', 'luomor' ); ?></option>
		<option value="lm_plugin" <?php selected( $lm_type, 'lm_plugin' ); ?>><?php esc_html_e( '插件', 'luomor' ); ?></option>
		<option value="lm_doc" <?php selected( $lm_type, 'lm_doc' ); ?>><?php esc_html_e( '文档', 'luomor' ); ?></option>
		<option value="post" <?php selected( $lm_type, 'post' ); ?>><?php esc_html_e( '文章', 'luomor' ); ?></option>
	</select>
	<button class="lm-button lm-button-primary" type="submit"><?php esc_html_e( '搜索', 'luomor' ); ?></button>
</form>
