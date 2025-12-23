<?php
Kirki::add_section(
	'gallery_header',
	array(
		'title'       => esc_html__( 'Header', 'gallery' ),
		'description' => esc_html__( 'Header Section Settings', 'gallery' ),
		'panel'       => 'gallery',
	)
);
thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_header',
		'settings' => 'header_fullwidth',
		'label'    => esc_html__( 'Full Width Header?', 'gallery' ),
		'default'  => 0,
	)
);
thb_customizer_field(
	array(
		'type'     => 'dimension',
		'section'  => 'gallery_header',
		'settings' => 'logo_height',
		'label'    => esc_html__( 'Logo Height', 'gallery' ),
		'default'  => '16px',
	)
);

thb_customizer_field(
	array(
		'type'     => 'dimension',
		'section'  => 'gallery_header',
		'settings' => 'logo_height_mobile',
		'label'    => esc_html__( 'Logo Height - Mobile', 'gallery' ),
		'default'  => '16px',
	)
);

thb_customizer_field(
	array(
		'type'     => 'select',
		'section'  => 'gallery_header',
		'settings' => 'fixed_header_shadow',
		'label'    => esc_html__( 'Fixed Header - Shadow', 'gallery' ),
		'default'  => 'thb-fixed-shadow-style1',
		'multiple' => 0,
		'choices'  => array(
			'thb-fixed-noshadow'      => 'None',
			'thb-fixed-shadow-style1' => 'Small',
			'thb-fixed-shadow-style2' => 'Medium',
			'thb-fixed-shadow-style3' => 'Large',
		),
	)
);
