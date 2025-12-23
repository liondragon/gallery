<?php

Kirki::add_section(
	'gallery_blog',
	array(
		'title'       => esc_html__( 'Blog', 'gallery' ),
		'description' => esc_html__( 'Blog Settings', 'gallery' ),
		'panel'       => 'gallery',
	)
);

thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_blog',
		'settings' => 'post_meta_date',
		'label'    => esc_html__( 'Post Date', 'gallery' ),
		'default'  => 1,
	)
);


thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_blog',
		'settings' => 'post_meta_excerpt',
		'label'    => esc_html__( 'Post Excerpt', 'gallery' ),
		'default'  => 1,
	)
);

thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_blog',
		'settings' => 'post_meta_cat',
		'label'    => esc_html__( 'Post Category', 'gallery' ),
		'default'  => 1,
	)
);
