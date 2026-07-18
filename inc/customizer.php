<?php
/**
 * Theme Customizer settings.
 *
 * @package EZWest_Photography
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register contact and social settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function ezwest_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'ezwest_business_details',
		array(
			'title'    => __( 'EZWest Business Details', 'ezwest-photography' ),
			'priority' => 35,
		)
	);

	$fields = array(
		'ezwest_phone' => array(
			'label'    => __( 'Phone Number', 'ezwest-photography' ),
			'default'  => '',
			'sanitize' => 'sanitize_text_field',
			'type'     => 'text',
		),
		'ezwest_email' => array(
			'label'    => __( 'Public Email Address', 'ezwest-photography' ),
			'default'  => get_option( 'admin_email' ),
			'sanitize' => 'sanitize_email',
			'type'     => 'email',
		),
		'ezwest_location' => array(
			'label'    => __( 'Service Area', 'ezwest-photography' ),
			'default'  => '',
			'sanitize' => 'sanitize_text_field',
			'type'     => 'text',
		),
		'ezwest_instagram' => array(
			'label'    => __( 'Instagram URL', 'ezwest-photography' ),
			'default'  => '',
			'sanitize' => 'esc_url_raw',
			'type'     => 'url',
		),
		'ezwest_facebook' => array(
			'label'    => __( 'Facebook URL', 'ezwest-photography' ),
			'default'  => '',
			'sanitize' => 'esc_url_raw',
			'type'     => 'url',
		),
		'ezwest_pinterest' => array(
			'label'    => __( 'Pinterest URL', 'ezwest-photography' ),
			'default'  => '',
			'sanitize' => 'esc_url_raw',
			'type'     => 'url',
		),
	);

	foreach ( $fields as $setting_id => $field ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => $field['sanitize'],
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $field['label'],
				'section' => 'ezwest_business_details',
				'type'    => $field['type'],
			)
		);
	}
}
add_action( 'customize_register', 'ezwest_customize_register' );

/**
 * Return configured public contact email.
 *
 * @return string
 */
function ezwest_get_public_email() {
	$email = get_theme_mod( 'ezwest_email', get_option( 'admin_email' ) );
	return is_email( $email ) ? $email : get_option( 'admin_email' );
}
