<?php
Kirki::add_section(
	'gallery_subheader',
	array(
		'title'       => esc_html__( 'Sub-Header', 'gallery' ),
		'description' => esc_html__( 'Sub-Header Settings', 'gallery' ),
		'panel'       => 'gallery',
	)
);

thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_subheader',
		'settings' => 'subheader',
		'label'    => esc_html__( 'Display Sub-Header?', 'gallery' ),
		'default'  => 1,
	)
);

thb_customizer_field(
	array(
		'type'              => 'text',
		'section'           => 'gallery_subheader',
		'settings'          => 'subheader_content',
		'label'             => esc_html__( 'Sub-Header Text', 'gallery' ),
		'default'           => wp_kses_post( 'Free Tracked Shipping Worldwide On Orders Over $30' ),
		'sanitize_callback' => 'wp_kses_post',
	)
);
