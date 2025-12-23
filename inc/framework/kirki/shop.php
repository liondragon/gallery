<?php

Kirki::add_section(
	'gallery_shop',
	array(
		'title'       => esc_html__( 'Shop', 'gallery' ),
		'description' => esc_html__( 'Shop Settings', 'gallery' ),
		'panel'       => 'gallery',
	)
);
thb_customizer_field(
	array(
		'type'        => 'switch',
		'section'     => 'gallery_shop',
		'settings'    => 'shop_product_hover',
		'label'       => esc_html__( 'Show Hover Image?', 'gallery' ),
		'description' => esc_html__( 'When enabled, products will show a second image on hover. Does not work on Gutenberg elements.', 'gallery' ),
		'default'     => 1,
	)
);
thb_customizer_field(
	array(
		'type'              => 'textarea',
		'section'           => 'gallery_shop',
		'settings'          => 'shop_description',
		'label'             => esc_html__( 'Shop Description', 'gallery' ),
		'description'       => esc_html__( 'Displays on main shop page, similar to product category descriptions.', 'gallery' ),
		'sanitize_callback' => 'wp_kses_post',
	)
);

thb_customizer_field(
	array(
		'type'        => 'switch',
		'section'     => 'gallery_shop',
		'settings'    => 'single_product_ajax',
		'label'       => esc_html__( 'Single Product Ajax', 'gallery' ),
		'description' => esc_html__( 'When enabled, add to cart functionality will use AJAX on single product pages.', 'gallery' ),
		'default'     => 1,
	)
);
