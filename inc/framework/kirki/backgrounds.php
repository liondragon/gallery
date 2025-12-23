<?php

Kirki::add_section(
	'gallery_background',
	array(
		'title'       => esc_html__( 'Backgrounds', 'gallery' ),
		'description' => esc_html__( 'Background settings', 'gallery' ),
		'panel'       => 'gallery',
	)
);
thb_customizer_field(
	array(
		'type'      => 'background',
		'section'   => 'gallery_background',
		'settings'  => 'subheader_background',
		'label'     => esc_html__( 'Sub-Header Background', 'gallery' ),
		'transport' => 'auto',
		'output'    => array(
			array(
				'element' => '.subheader',
			),
		),
	)
);
thb_customizer_field(
	array(
		'type'      => 'background',
		'section'   => 'gallery_background',
		'settings'  => 'header_background',
		'label'     => esc_html__( 'Header Background', 'gallery' ),
		'transport' => 'auto',
		'output'    => array(
			array(
				'element' => '.header .header-logo-row',
			),
		),
	)
);
thb_customizer_field(
	array(
		'type'      => 'background',
		'section'   => 'gallery_background',
		'settings'  => 'footer_background',
		'label'     => esc_html__( 'Footer Background', 'gallery' ),
		'transport' => 'auto',
		'output'    => array(
			array(
				'element' => '#footer',
			),
		),
	)
);
thb_customizer_field(
	array(
		'type'      => 'background',
		'section'   => 'gallery_background',
		'settings'  => 'subfooter_background',
		'label'     => esc_html__( 'Sub-Footer Background', 'gallery' ),
		'transport' => 'auto',
		'output'    => array(
			array(
				'element' => '.subfooter',
			),
		),
	)
);
