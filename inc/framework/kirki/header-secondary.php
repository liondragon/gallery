<?php
Kirki::add_section(
	'gallery_headersecondary',
	array(
		'title'       => esc_html__( 'Header - Secondary Area', 'gallery' ),
		'description' => esc_html__( 'Header - Secondary Area Settings', 'gallery' ),
		'panel'       => 'gallery',
	)
);

thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_headersecondary',
		'settings' => 'header_search',
		'label'    => esc_html__( 'Display Search?', 'gallery' ),
		'default'  => 1,
	)
);

thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_headersecondary',
		'settings' => 'header_menu',
		'label'    => esc_html__( 'Display Secondary Menu?', 'gallery' ),
		'default'  => 1,
	)
);
thb_customizer_field(
	array(
		'type'        => 'editor',
		'section'     => 'gallery_headersecondary',
		'settings'    => 'header_cart_after_text',
		'label'       => esc_html__( 'After Cart Text', 'gallery' ),
		'description' => esc_html__( 'This content appears at the bottom of the cart. You can use your shortcodes here.', 'gallery' ),
	)
);
