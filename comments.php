<?php
/**
 * 评论模板。
 *
 * @package Luomor
 */
if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="lm-comments">
	<?php if ( have_comments() ) : ?>
		<h2><?php echo esc_html( sprintf( _n( '%s 条评论', '%s 条评论', get_comments_number(), 'luomor' ), number_format_i18n( get_comments_number() ) ) ); ?></h2>
		<ol class="lm-comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 48 ) ); ?></ol>
		<?php the_comments_pagination( array( 'prev_text' => __( '上一页', 'luomor' ), 'next_text' => __( '下一页', 'luomor' ) ) ); ?>
	<?php endif; ?>
	<?php if ( ! comments_open() && get_comments_number() ) : ?><p><?php esc_html_e( '评论已关闭。', 'luomor' ); ?></p><?php endif; ?>
	<?php comment_form( array( 'title_reply' => __( '留下评论', 'luomor' ), 'class_submit' => 'lm-button lm-button-primary', 'comment_notes_before' => '<p class="comment-notes">' . esc_html__( '请围绕本文内容交流，邮箱地址不会公开。', 'luomor' ) . '</p>' ) ); ?>
</section>
