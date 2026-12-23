<?php
/**
 * The BookingsXP block (server-rendered through the shortcode renderer).
 *
 * @package BookingsXP
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the block from block.json.
 */
function bookingsxp_register_block() {
	register_block_type(
		BOOKINGSXP_DIR . 'blocks/widget',
		array(
			'render_callback' => 'bookingsxp_render_block',
		)
	);
}
add_action( 'init', 'bookingsxp_register_block' );

/**
 * Block render callback.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string
 */
function bookingsxp_render_block( $attributes ) {
	$html = bookingsxp_render_widget(
		array(
			'widget'      => isset( $attributes['widget'] ) ? $attributes['widget'] : '',
			'url'         => isset( $attributes['url'] ) ? $attributes['url'] : '',
			'mode'        => isset( $attributes['mode'] ) ? $attributes['mode'] : 'inline',
			'button_text' => isset( $attributes['buttonText'] ) ? $attributes['buttonText'] : '',
			'locale'      => isset( $attributes['locale'] ) ? $attributes['locale'] : '',
		)
	);
	if ( '' === $html ) {
		return '';
	}
	// get_block_wrapper_attributes() returns escaped attributes; $html is escaped by the renderer.
	return '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>';
}
