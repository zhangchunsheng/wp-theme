<?php
/**
 * Easy Digital Downloads 集成。EDD 未启用时不影响免费主题展示。
 *
 * @package Luomor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function lm_edd_active() {
	return function_exists( 'edd_get_cart_contents' );
}

function lm_edd_cart_count() {
	return lm_edd_active() ? (int) edd_get_cart_quantity() : 0;
}

function lm_edd_checkout_url() {
	if ( lm_edd_active() && function_exists( 'edd_get_checkout_uri' ) ) {
		return edd_get_checkout_uri();
	}
	return lm_account_url();
}

function lm_edd_purchase_link( $post_id ) {
	$download_id = absint( lm_get_theme_meta( $post_id, 'edd_download_id' ) );
	if ( ! lm_edd_active() || ! $download_id ) {
		return '';
	}
	return edd_get_purchase_link(
		array(
			'download_id' => $download_id,
			'price'       => false,
			'direct'      => false,
			'text'        => __( '加入购物车', 'luomor' ),
			'style'       => 'button',
			'class'       => 'lm-button lm-button-primary lm-button-full',
		)
	);
}
