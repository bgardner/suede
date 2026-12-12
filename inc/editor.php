<?php
/**
 * Register block styles and icons.
 *
 * @package Suede
 */

/**
 * Register block style variations.
 */
function suede_register_block_styles() {
	$block_styles = [
		'core/columns' => [
			'column-reverse' => __( 'Reverse', 'suede' ),
		],
		'core/cover' => [
			'zoom' => __( 'Zoom', 'suede' ),
		],
		'core/group' => [
			'fade-in'    => __( 'Fade In', 'suede' ),
			'fade-in-up' => __( 'Fade In Up', 'suede' ),
		],
		'core/heading' => [
			'balanced' => __( 'Balanced', 'suede' ),
			'eyebrow'  => __( 'Eyebrow', 'suede' ),
		],
		'core/image' => [
			'zoom' => __( 'Zoom', 'suede' ),
		],
		'core/list' => [
			'chevron'  => __( 'Chevron', 'suede' ),
			'no-style' => __( 'No Style', 'suede' ),
		],
		'core/paragraph' => [
			'balanced' => __( 'Balanced', 'suede' ),
			'eyebrow'  => __( 'Eyebrow', 'suede' ),
		],
		'core/post-excerpt' => [
			'balanced' => __( 'Balanced', 'suede' ),
		],
		'core/post-featured-image' => [
			'zoom' => __( 'Zoom', 'suede' ),
		],
		'core/post-title' => [
			'balanced' => __( 'Balanced', 'suede' ),
		],
		'core/separator' => [
			'extended' => __( 'Extended', 'suede' ),
			'short'    => __( 'Short', 'suede' ),
		],
		'core/site-title' => [
			'eyebrow' => __( 'Eyebrow', 'suede' ),
		],
		'core/social-links' => [
			'outline' => __( 'Outline', 'suede' ),
			'square'  => __( 'Square', 'suede' ),
		],
	];

	foreach ( $block_styles as $block => $styles ) {
		foreach ( $styles as $name => $label ) {
			register_block_style(
				$block,
				[
					'name'  => $name,
					'label' => $label,
				]
			);
		}
	}
}
add_action( 'init', 'suede_register_block_styles' );

/**
 * Register Suede icons.
 */
function suede_register_icons() {
	if ( ! function_exists( 'wp_register_icon_collection' ) || ! function_exists( 'wp_register_icon' ) ) {
		return;
	}

	wp_register_icon_collection(
		'suede-icons',
		[
			'label'       => __( 'Suede', 'suede' ),
			'description' => __( 'Icons provided by Suede.', 'suede' ),
		]
	);

	wp_register_icon(
		'suede-icons/suede-mark',
		[
			'label'     => __( 'Suede Mark', 'suede' ),
			'file_path' => get_theme_file_path( 'assets/icons/suede-mark.svg' ),
		]
	);
}
add_action( 'init', 'suede_register_icons' );
