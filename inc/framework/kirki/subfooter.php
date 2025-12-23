<?php

Kirki::add_section(
	'gallery_subfooter',
	array(
		'title'       => esc_html__( 'Sub-Footer', 'gallery' ),
		'description' => esc_html__( 'Sub-Footer Settings', 'gallery' ),
		'panel'       => 'gallery',
	)
);
thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_subfooter',
		'settings' => 'subfooter',
		'label'    => esc_html__( 'Display Sub-Footer?', 'gallery' ),
		'default'  => 1,
	)
);
thb_customizer_field(
	array(
		'type'              => 'text',
		'section'           => 'gallery_subfooter',
		'settings'          => 'copyright_text',
		'label'             => esc_html__( 'Copyright Text', 'gallery' ),
		'default'           => wp_kses_post( '© 2020 <a href="https://fuelthemes.net" target="_blank" title="Premium WordPress Themes">Premium WordPress Themes</a>' ),
		'sanitize_callback' => 'wp_kses_post',
	)
);
thb_customizer_field(
	array(
		'type'         => 'repeater',
		'section'      => 'gallery_subfooter',
		'label'        => esc_html__( 'Payment Icons', 'gallery' ),
		'row_label'    => array(
			'type'  => 'text',
			'value' => esc_html__( 'Payment Icon', 'gallery' ),
		),
		'button_label' => esc_html__( 'Add New Payment Icon', 'gallery' ),
		'settings'     => 'payment_type',
		'fields'       => array(
			'link_icon' => array(
				'type'        => 'select',
				'label'       => esc_html__( 'Payment Icon', 'gallery' ),
				'default'     => '',
				'placeholder' => esc_html__( 'Select an option...', 'gallery' ),
				'priority'    => 10,
				'choices'     => thb_payment_icons_array(),
			),
		),
		'default'      => array(),
	)
);
