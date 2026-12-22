<?php
/**
 * 主题与插件共用目录。
 *
 * @package Luomor
 */

$is_plugin     = is_post_type_archive( 'lm_plugin' ) || is_tax( 'lm_plugin_category' );
$product_type  = $is_plugin ? 'lm_plugin' : 'lm_theme';
$taxonomy      = $is_plugin ? 'lm_plugin_category' : 'lm_theme_category';
$archive_url   = get_post_type_archive_link( $product_type );
$current_sort  = isset( $_GET['lm_sort'] ) ? sanitize_key( wp_unslash( $_GET['lm_sort'] ) ) : 'latest';
$terms         = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => true ) );
$archive_title = $is_plugin ? __( 'WordPress 插件', 'luomor' ) : __( 'WordPress 主题', 'luomor' );
$archive_desc  = $is_plugin ? __( '从优化框架到功能扩展，查看插件的运行环境、核心能力与更新记录。', 'luomor' ) : __( '从内容展示到企业官网，查看每款主题的布局、运行环境、功能与更新记录。', 'luomor' );

get_header();
?>
<main class="lm-archive-main">
	<header class="lm-archive-hero">
		<div class="lm-container">
			<?php lm_breadcrumbs(); ?>
			<p class="lm-section-index"><?php echo $is_plugin ? 'PLUGIN COLLECTION' : 'THEME COLLECTION'; ?></p>
			<h1><?php echo is_tax() ? esc_html( single_term_title( '', false ) ) : esc_html( $archive_title ); ?></h1>
			<p><?php echo esc_html( $archive_desc ); ?></p>
		</div>
	</header>
	<div class="lm-container lm-catalog-wrap">
		<div class="lm-catalog-toolbar">
			<nav class="lm-category-filter" aria-label="<?php echo esc_attr( $is_plugin ? __( '插件分类', 'luomor' ) : __( '主题分类', 'luomor' ) ); ?>">
				<a class="<?php echo is_post_type_archive() ? 'is-active' : ''; ?>" href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( '全部', 'luomor' ); ?></a>
				<?php if ( ! is_wp_error( $terms ) ) : foreach ( $terms as $term ) : ?><a class="<?php echo is_tax( $taxonomy, $term->term_id ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?><span><?php echo esc_html( $term->count ); ?></span></a><?php endforeach; endif; ?>
			</nav>
			<form class="lm-sort-form" method="get">
				<label for="lm-sort"><?php esc_html_e( '排序', 'luomor' ); ?></label>
				<select id="lm-sort" name="lm_sort" data-auto-submit>
					<option value="latest" <?php selected( $current_sort, 'latest' ); ?>><?php esc_html_e( '最新发布', 'luomor' ); ?></option>
					<option value="oldest" <?php selected( $current_sort, 'oldest' ); ?>><?php esc_html_e( '最早发布', 'luomor' ); ?></option>
					<option value="title" <?php selected( $current_sort, 'title' ); ?>><?php esc_html_e( '名称排序', 'luomor' ); ?></option>
				</select>
			</form>
		</div>
		<?php if ( have_posts() ) : ?>
			<div class="lm-theme-grid">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/theme-card', null, array( 'post' => get_post() ) ); endwhile; ?>
			</div>
			<?php lm_pagination(); ?>
		<?php else : get_template_part( 'template-parts/content-none' ); endif; ?>
	</div>
	<?php get_template_part( 'template-parts/faq' ); ?>
</main>
<?php get_footer();
