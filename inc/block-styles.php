<?php
/**
 * Register block styles.
 *
 * @package Suede
 */

/**
 * Register block style variations.
 */
function suede_register_block_styles() {
	$block_styles = [
		'balanced' => [
			'label'  => __( 'Balanced', 'suede' ),
			'blocks' => [ 'core/heading', 'core/paragraph', 'core/post-excerpt', 'core/post-title' ],
		],
		'column-reverse' => [
			'label'  => __( 'Reverse', 'suede' ),
			'blocks' => [ 'core/columns' ],
		],
		'eyebrow' => [
			'label'  => __( 'Eyebrow', 'suede' ),
			'blocks' => [ 'core/heading', 'core/paragraph', 'core/site-title' ],
		],
		'fade-in' => [
			'label'  => __( 'Fade In', 'suede' ),
			'blocks' => [ 'core/group' ],
		],
		'fade-in-up' => [
			'label'  => __( 'Fade In Up', 'suede' ),
			'blocks' => [ 'core/group' ],
		],
		'no-style' => [
			'label'  => __( 'No Style', 'suede' ),
			'blocks' => [ 'core/list' ],
		],
		'outline' => [
			'label'  => __( 'Outline', 'suede' ),
			'blocks' => [ 'core/social-links' ],
		],
		'short' => [
			'label'  => __( 'Short', 'suede' ),
			'blocks' => [ 'core/separator' ],
		],
		'zoom' => [
			'label'  => __( 'Zoom', 'suede' ),
			'blocks' => [ 'core/cover', 'core/image', 'core/post-featured-image' ],
		],
	];

	foreach ( $block_styles as $name => $style ) {
		register_block_style(
			$style['blocks'],
			[
				'name'  => $name,
				'label' => $style['label'],
			]
		);
	}
}
add_action( 'init', 'suede_register_block_styles' );
