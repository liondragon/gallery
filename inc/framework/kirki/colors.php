<?php

Kirki::add_section(
	'gallery_colors',
	array(
		'title'       => esc_html__( 'Color', 'gallery' ),
		'description' => esc_html__( 'Color Settings', 'gallery' ),
		'panel'       => 'gallery',
	)
);

thb_customizer_field(
	array(
		'type'     => 'color',
		'section'  => 'gallery_colors',
		'settings' => 'accent_color',
		'label'    => esc_html__( 'Accent Color', 'gallery' ),
		'output'   => array(
			array(
				'element'  => '.thb-full-menu > .menu-item > a:hover, .thb-full-menu .menu-item.current-menu-item>a, .products .product .woocommerce-loop-product__title a:hover, .wc-block-grid__products .product .woocommerce-loop-product__title a:hover',
				'property' => 'color',
			),
		),
		'choices'  => array(
			'alpha' => true,
		),
	)
);

thb_customizer_field(
	array(
		'type'     => 'color',
		'section'  => 'gallery_colors',
		'settings' => 'accent_color2',
		'label'    => esc_html__( 'Accent Color - 2', 'gallery' ),
		'output'   => array(
			array(
				'element'  => 'a:hover, .star-rating, .star-rating:before, .star-rating>span:before, .comment-form-rating p.stars:hover a, .comment-form-rating p.stars.selected a',
				'property' => 'color',
			),
		),
		'choices'  => array(
			'alpha' => true,
		),
	)
);
