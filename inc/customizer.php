<?php
/**
 * savestory Theme Customizer
 *
 * @package savestory
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function savestory_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'savestory_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'savestory_customize_partial_blogdescription',
			)
		);
	}

	$wp_customize->add_section(
		'savestory_ads',
		array(
			'title'       => __( 'Google Ads', 'savestory' ),
			'description' => __( 'Paste AdSense (or other ad) HTML for the left and right side rails. These rails stay reserved on large screens so ads do not cover page content.', 'savestory' ),
			'priority'    => 160,
		)
	);

	$wp_customize->add_setting(
		'savestory_ad_left',
		array(
			'default'           => '',
			'sanitize_callback' => 'savestory_sanitize_ad_html',
		)
	);
	$wp_customize->add_control(
		'savestory_ad_left',
		array(
			'label'       => __( 'Left ad code', 'savestory' ),
			'description' => __( 'Recommended: 160×600 or 300×600.', 'savestory' ),
			'section'     => 'savestory_ads',
			'type'        => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'savestory_ad_right',
		array(
			'default'           => '',
			'sanitize_callback' => 'savestory_sanitize_ad_html',
		)
	);
	$wp_customize->add_control(
		'savestory_ad_right',
		array(
			'label'       => __( 'Right ad code', 'savestory' ),
			'description' => __( 'Recommended: 160×600 or 300×600.', 'savestory' ),
			'section'     => 'savestory_ads',
			'type'        => 'textarea',
		)
	);
}
add_action( 'customize_register', 'savestory_customize_register' );

/**
 * Allow admin-provided ad markup (AdSense uses ins + script).
 *
 * @param string $value Raw customizer value.
 * @return string
 */
function savestory_sanitize_ad_html( $value ) {
	return is_string( $value ) ? $value : '';
}

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function savestory_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function savestory_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function savestory_customize_preview_js() {
	wp_enqueue_script( 'savestory-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), _S_VERSION, true );
}
add_action( 'customize_preview_init', 'savestory_customize_preview_js' );
