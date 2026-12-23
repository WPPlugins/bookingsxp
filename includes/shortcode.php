<?php
/**
 * [bookingsxp] shortcode and the shared renderer used by the block and the floating button.
 *
 * @package BookingsXP
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render <bookingsxp-widget> from shortcode-style arguments. Every value is sanitised, then escaped.
 *
 * @param array<string, mixed> $args widget, url, mode, button_text, template, theme, accent, service, redirect_url, height, locale.
 * @return string HTML.
 */
function bookingsxp_render_widget( $args ) {
	$args = wp_parse_args(
		(array) $args,
		array(
			'widget'       => '',
			'url'          => '',
			'mode'         => 'inline',
			'button_text'  => '',
			'template'     => '',
			'theme'        => '',
			'accent'       => '',
			'service'      => '',
			'redirect_url' => '',
			'height'       => '',
			'locale'       => '',
		)
	);

	$widget = bookingsxp_sanitize_widget_id( $args['widget'] );
	$url    = bookingsxp_sanitize_booking_url( $args['url'] );

	// Fall back to the defaults from Settings → BookingsXP.
	if ( '' === $widget && '' === $url ) {
		$settings = bookingsxp_get_settings();
		$widget   = bookingsxp_sanitize_widget_id( $settings['widget_id'] );
		$url      = bookingsxp_sanitize_booking_url( $settings['booking_url'] );
	}

	if ( '' === $widget && '' === $url ) {
		if ( current_user_can( 'edit_posts' ) ) {
			return '<p class="bookingsxp-notice"><em>' . esc_html__( 'BookingsXP: add a widget id or a Microsoft Bookings URL to show the booking widget.', 'bookingsxp' ) . '</em></p>';
		}
		return '';
	}

	$modes     = array( 'inline', 'popup', 'floating' );
	$templates = array( 'classic', 'compact', 'minimal', 'profile', 'split', 'week', 'stepper', 'cards' );
	$themes    = array( 'light', 'dark', 'auto' );

	$attrs = array();
	if ( '' !== $widget ) {
		$attrs['widget'] = $widget;
	} else {
		$attrs['booking-url'] = $url;
	}

	$mode = in_array( $args['mode'], $modes, true ) ? $args['mode'] : 'inline';
	if ( 'inline' !== $mode ) {
		$attrs['mode'] = $mode;
		$button_text   = sanitize_text_field( (string) $args['button_text'] );
		if ( '' !== $button_text ) {
			$attrs['button-text'] = $button_text;
		}
	}
	if ( in_array( $args['template'], $templates, true ) ) {
		$attrs['template'] = $args['template'];
	}
	if ( in_array( $args['theme'], $themes, true ) ) {
		$attrs['theme'] = $args['theme'];
	}
	$accent = sanitize_hex_color( (string) $args['accent'] );
	if ( ! empty( $accent ) ) {
		$attrs['accent'] = $accent;
	}
	$service = substr( (string) preg_replace( '/[^A-Za-z0-9_.@-]/', '', (string) $args['service'] ), 0, 128 );
	if ( '' !== $service ) {
		$attrs['service'] = $service;
	}
	$redirect = bookingsxp_sanitize_redirect_url( $args['redirect_url'] );
	if ( '' !== $redirect ) {
		$attrs['redirect-url'] = $redirect;
	}
	// Widget language as a BCP-47 tag ("de", "de-DE"). Empty follows the visitor's browser.
	$locale = (string) $args['locale'];
	if ( 1 === preg_match( '/^[A-Za-z]{2,3}(-[A-Za-z0-9]{2,8})*$/', $locale ) && strlen( $locale ) <= 35 ) {
		$attrs['locale'] = $locale;
	}
	$height = absint( $args['height'] );
	if ( $height > 0 ) {
		$attrs['min-height'] = (string) min( max( $height, 200 ), 4000 );
	}

	bookingsxp_enqueue_script();

	$html = '<bookingsxp-widget';
	foreach ( $attrs as $name => $value ) {
		$html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
	}
	$html .= '>' . bookingsxp_noscript_fallback( $widget, $url ) . '</bookingsxp-widget>';

	return $html;
}

/**
 * Without JavaScript: a plain iframe for saved widgets, a link for link-only mode.
 *
 * @param string $widget Sanitised widget id.
 * @param string $url    Sanitised booking URL.
 * @return string
 */
function bookingsxp_noscript_fallback( $widget, $url ) {
	$label = __( 'Book an appointment', 'bookingsxp' );
	if ( '' !== $widget ) {
		$settings = bookingsxp_get_settings();
		$src      = bookingsxp_sanitize_base_url( $settings['base_url'] ) . '/embed/' . rawurlencode( $widget );
		return '<noscript><iframe src="' . esc_url( $src ) . '" title="' . esc_attr( $label ) . '" style="width:100%;height:760px;border:0" loading="lazy"></iframe></noscript>';
	}
	return '<noscript><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></noscript>';
}

/**
 * [bookingsxp widget="w_…" url="…" mode="inline|popup|floating" button_text="" template="" theme="" accent="" service="" redirect_url="" height="" locale=""]
 *
 * @param array<string, string>|string $atts Shortcode attributes.
 * @return string
 */
function bookingsxp_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'widget'       => '',
			'url'          => '',
			'mode'         => 'inline',
			'button_text'  => '',
			'template'     => '',
			'theme'        => '',
			'accent'       => '',
			'service'      => '',
			'redirect_url' => '',
			'height'       => '',
			'locale'       => '',
		),
		$atts,
		'bookingsxp'
	);
	return bookingsxp_render_widget( $atts );
}
add_shortcode( 'bookingsxp', 'bookingsxp_shortcode' );
