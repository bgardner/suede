<?php
/**
 * Initialize the theme.
 *
 * @package Suede
 * @author  Brian Gardner
 * @license GNU General Public License v3
 * @link    https://briangardner.com/suede/
 */

/**
 * Get the current theme version.
 */
function suede_version() {
	static $version;

	if ( ! $version ) {
		$version = wp_get_theme( get_template() )->get( 'Version' );
	}

	return $version;
}

/**
 * Initialize theme setup.
 */
function suede_setup() {
	add_editor_style( 'style.css' );

	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'suede_setup' );

/**
 * Enqueue theme style sheet.
 */
function suede_enqueue_style_sheet() {
	wp_enqueue_style(
		'suede',
		get_template_directory_uri() . '/style.css',
		[],
		suede_version()
	);
}
add_action( 'wp_enqueue_scripts', 'suede_enqueue_style_sheet' );
