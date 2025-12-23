<?php
Kirki::add_section(
	'gallery_typography',
	array(
		'title'       => esc_html__( 'Typography', 'gallery' ),
		'description' => esc_html__( 'Typography Settings', 'gallery' ),
		'panel'       => 'gallery',
	)
);

thb_customizer_field(
	array(
		'type'        => 'typography',
		'section'     => 'gallery_typography',
		'settings'    => 'primary_typography',
		'label'       => esc_html__( 'Primary Font', 'gallery' ),
		'description' => esc_html__( 'Changes primarily heading tags', 'gallery' ),
		'default'     => array(
			'font-family' => 'Archivo',
			'variant'     => '500',
		),
		'transport'   => 'auto',
		'output'      => array(
			array(
				'element' => 'h1,h2,h3,h4,h5,h6',
			),
			array(
				'context' => array( 'editor' ),
			),
		),
	)
);
thb_customizer_field(
	array(
		'type'        => 'typography',
		'section'     => 'gallery_typography',
		'settings'    => 'secondary_typography',
		'label'       => esc_html__( 'Secondary Font', 'gallery' ),
		'description' => esc_html__( 'Changes primarily body text', 'gallery' ),
		'default'     => array(
			'font-family' => 'Archivo',
			'variant'     => 'regular',
		),
		'transport'   => 'auto',
		'output'      => array(
			array(
				'element' => 'body',
			),
			array(
				'context' => array( 'editor' ),
			),
		),
	)
);
