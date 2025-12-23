<?php

Kirki::add_section(
	'gallery_mobilemenu',
	array(
		'title'       => esc_html__( 'Mobile Menu', 'gallery' ),
		'description' => esc_html__( 'Mobile Menu Settings', 'gallery' ),
		'panel'       => 'gallery',
	)
);
thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_mobilemenu',
		'settings' => 'mobile_menu_search',
		'label'    => esc_html__( 'Display Search?', 'gallery' ),
		'default'  => 1,
	)
);
thb_customizer_field(
	array(
		'type'     => 'editor',
		'section'  => 'gallery_mobilemenu',
		'settings' => 'mobile_menu_footer',
		'label'    => esc_html__( 'Mobile Menu Footer Content', 'gallery' ),
	)
);
