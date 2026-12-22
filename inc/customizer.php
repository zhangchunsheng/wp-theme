<?php
/**
 * 外观自定义设置。
 *
 * @package Luomor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function lm_sanitize_checkbox( $value ) {
	return (bool) $value;
}

function luomor_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'lm_panel',
		array(
			'title'       => __( '烙馍主题设置', 'luomor' ),
			'description' => __( '配置首页、联系方式和页脚信息。', 'luomor' ),
			'priority'    => 30,
		)
	);
	$wp_customize->add_section( 'lm_home', array( 'title' => __( '首页', 'luomor' ), 'panel' => 'lm_panel' ) );

	$home_fields = array(
		'lm_hero_title' => array( '首屏标题', '好网站，从一张好底子开始。', 'text' ),
		'lm_hero_desc'  => array( '首屏介绍', '烙馍主题专注于发现与分享好用的 WordPress 主题与插件。从设计、功能到文档，让每一次建站都有清晰的起点。', 'textarea' ),
		'lm_footer_about' => array( '页脚品牌介绍', '独立开发，开放分享。这里收录持续维护、文档清晰的 WordPress 主题与插件。', 'textarea' ),
	);
	foreach ( $home_fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array( 'default' => $field[1], 'sanitize_callback' => 'textarea' === $field[2] ? 'sanitize_textarea_field' : 'sanitize_text_field' )
		);
		$wp_customize->add_control( $id, array( 'label' => $field[0], 'section' => 'lm_home', 'type' => $field[2] ) );
	}

	foreach ( array( 'lm_show_featured' => '显示首页主题特性', 'lm_show_about' => '显示 WordPress 介绍', 'lm_show_services' => '显示服务模块' ) as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => 'lm_show_services' !== $id, 'sanitize_callback' => 'lm_sanitize_checkbox' ) );
		$wp_customize->add_control( $id, array( 'label' => $label, 'section' => 'lm_home', 'type' => 'checkbox' ) );
	}
	$wp_customize->add_setting( 'lm_accent_color', array( 'default' => '#b47716', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'lm_accent_color', array( 'label' => __( '品牌强调色', 'luomor' ), 'section' => 'lm_home' ) ) );

	for ( $i = 1; $i <= 3; $i++ ) {
		foreach ( array( 'title' => '标题', 'desc' => '介绍', 'url' => '链接' ) as $key => $label ) {
			$id = "lm_service_{$i}_{$key}";
			$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => 'url' === $key ? 'esc_url_raw' : ( 'desc' === $key ? 'sanitize_textarea_field' : 'sanitize_text_field' ) ) );
			$wp_customize->add_control( $id, array( 'label' => sprintf( __( '服务 %1$d · %2$s', 'luomor' ), $i, $label ), 'section' => 'lm_home', 'type' => 'url' === $key ? 'url' : ( 'desc' === $key ? 'textarea' : 'text' ) ) );
		}
	}

	$wp_customize->add_section( 'lm_contact', array( 'title' => __( '联系与账户', 'luomor' ), 'panel' => 'lm_panel' ) );
	$contact_fields = array(
		'lm_contact_email' => array( '联系邮箱', '', 'sanitize_email', 'email' ),
		'lm_contact_qq'    => array( '联系 QQ', '', 'sanitize_text_field', 'text' ),
		'lm_service_hours' => array( '服务时间', '', 'sanitize_text_field', 'text' ),
		'lm_github_url'    => array( 'GitHub 地址', 'https://github.com/zhangchunsheng', 'esc_url_raw', 'url' ),
	);
	foreach ( $contact_fields as $id => $field ) {
		$wp_customize->add_setting( $id, array( 'default' => $field[1], 'sanitize_callback' => $field[2] ) );
		$wp_customize->add_control( $id, array( 'label' => $field[0], 'section' => 'lm_contact', 'type' => $field[3] ) );
	}
	$wp_customize->add_setting( 'lm_wechat_qr', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'lm_wechat_qr', array( 'label' => __( '微信二维码', 'luomor' ), 'section' => 'lm_contact', 'mime_type' => 'image' ) ) );
	$wp_customize->add_setting( 'lm_account_page', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'lm_account_page', array( 'label' => __( '账户页面', 'luomor' ), 'section' => 'lm_contact', 'type' => 'dropdown-pages' ) );

	$wp_customize->add_section( 'lm_legal', array( 'title' => __( '页脚与备案', 'luomor' ), 'panel' => 'lm_panel' ) );
	$legal_fields = array(
		'lm_icp'       => array( 'ICP 备案号', '', 'sanitize_text_field', 'text' ),
		'lm_icp_url'   => array( 'ICP 备案链接', 'https://beian.miit.gov.cn/', 'esc_url_raw', 'url' ),
		'lm_police'    => array( '公安备案号', '', 'sanitize_text_field', 'text' ),
		'lm_police_url'=> array( '公安备案链接', '', 'esc_url_raw', 'url' ),
		'lm_agreement_page' => array( '用户协议页面', 0, 'absint', 'dropdown-pages' ),
		'lm_refund_page'    => array( '退款政策页面', 0, 'absint', 'dropdown-pages' ),
		'lm_affiliate_page' => array( '推广计划页面', 0, 'absint', 'dropdown-pages' ),
		'lm_business_license' => array( '其他经营许可信息', '', 'sanitize_text_field', 'text' ),
	);
	foreach ( $legal_fields as $id => $field ) {
		$wp_customize->add_setting( $id, array( 'default' => $field[1], 'sanitize_callback' => $field[2] ) );
		$wp_customize->add_control( $id, array( 'label' => $field[0], 'section' => 'lm_legal', 'type' => $field[3] ) );
	}
}
add_action( 'customize_register', 'luomor_customize_register' );
