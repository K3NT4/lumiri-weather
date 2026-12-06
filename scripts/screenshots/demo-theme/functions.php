<?php
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'editor.css' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'lumiri-weather-demo', get_stylesheet_uri(), [], filemtime( get_stylesheet_directory() . '/style.css' ) );
} );
