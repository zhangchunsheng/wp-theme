<?php
/**
 * 主题归档。
 *
 * @package Luomor
 */

get_header();
$current_sort = isset( $_GET['lm_sort'] ) ? sanitize_key( wp_unslash( $_GET['lm_sort'] ) ) : 'latest';
$terms        = get_terms( array( 'taxonomy' => 'lm_theme_category', 'hide_empty' => true ) );
?>
<main class="lm-archive-main">
	<header class="lm-archive-hero">
		<div class="lm-container">
			<?php lm_breadcrumbs(); ?>
			<p class="lm-section-index"><?php esc_html_e( 'THEME COLLECTION', 'luomor' ); ?></p>
			<h1><?php echo is_tax() ? esc_html( single_term_title( '', false ) ) : esc_html__( 'WordPress 主题', 'luomor' ); ?></h1>
			<p><?php esc_html_e( '从内容展示到企业官网，查看每款主题的布局、运行环境、功能与更新记录。', 'luomor' ); ?></p>
		</div>
	</header>
	<div class="lm-container lm-catalog-wrap">
		<div class="lm-catalog-toolbar">
			<nav class="lm-category-filter" aria-label="<?php esc_attr_e( '主题分类', 'luomor' ); ?>">
				<a class="<?php echo is_post_type_archive() ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_post_type_archive_link( 'lm_theme' ) ); ?>"><?php esc_html_e( '全部', 'luomor' ); ?></a>
				<?php if ( ! is_wp_error( $terms ) ) : foreach ( $terms as $term ) : ?><a class="<?php echo is_tax( 'lm_theme_category', $term->term_id ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?><span><?php echo esc_html( $term->count ); ?></span></a><?php endforeach; endif; ?>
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
