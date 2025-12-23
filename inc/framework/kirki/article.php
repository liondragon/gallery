<?php

Kirki::add_section(
	'gallery_article',
	array(
		'title'       => esc_html__( 'Article', 'gallery' ),
		'description' => esc_html__( 'Article Settings', 'gallery' ),
		'panel'       => 'gallery',
	)
);

thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_article',
		'settings' => 'article_author_name',
		'label'    => esc_html__( 'Author Name', 'gallery' ),
		'default'  => 1,
	)
);


thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_article',
		'settings' => 'article_date',
		'label'    => esc_html__( 'Article Date', 'gallery' ),
		'default'  => 1,
	)
);

thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_article',
		'settings' => 'article_cat',
		'label'    => esc_html__( 'Article Category', 'gallery' ),
		'default'  => 1,
	)
);

thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_article',
		'settings' => 'article_nav',
		'label'    => esc_html__( 'Article Navigation', 'gallery' ),
		'default'  => 1,
	)
);

thb_customizer_field(
	array(
		'type'     => 'switch',
		'section'  => 'gallery_article',
		'settings' => 'article_tags',
		'label'    => esc_html__( 'Article Tags', 'gallery' ),
		'default'  => 1,
	)
);
