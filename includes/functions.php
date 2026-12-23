<?php
/**
 * Settings access, sanitisation helpers and script loading.
 *
 * @package BookingsXP
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default plugin settings.
 *
 * @return array<string, mixed>
 */
function bookingsxp_default_settings() {
	return array(
		'widget_id'       => '',
		'booking_url'     => '',
		'base_url'        => BOOKINGSXP_DEFAULT_BASE_URL,
		'load_everywhere' => 0,
		'floating_text'   => '',
		'consent_mode'    => 0,
		'upgrade_iframes' => 0,
		'upgrade_links'   => 0,
	);
}

/**
 * Saved settings merged over the defaults.
 *
 * @return array<string, mixed>
 */
function bookingsxp_get_settings() {
	$saved = get_option( BOOKINGSXP_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return array_merge( bookingsxp_default_settings(), $saved );
}

/**
 * Widget ids look like "w_8fk2m1qz".
 *
 * @param mixed $value Raw value.
 * @return string
 */
function bookingsxp_sanitize_widget_id( $value ) {
	return substr( (string) preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $value ), 0, 64 );
}

/**
 * A Microsoft Bookings public page URL (https only).
 *
 * @param mixed $value Raw value.
 * @return string
 */
function bookingsxp_sanitize_booking_url( $value ) {
	$url = esc_url_raw( trim( (string) $value ), array( 'https' ) );
	return 0 === strpos( $url, 'https://' ) ? $url : '';
}

/**
 * Base URL serving /embed/v1.js (for self-hosting). Origin plus optional path, no trailing slash.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function bookingsxp_sanitize_base_url( $value ) {
	$url = esc_url_raw( trim( (string) $value ), array( 'https', 'http' ) );
	if ( '' === $url ) {
		return BOOKINGSXP_DEFAULT_BASE_URL;
	}
	return untrailingslashit( $url );
}

/**
 * Redirect URL after booking; keeps the {booking_id}, {service} and {start} placeholders.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function bookingsxp_sanitize_redirect_url( $value ) {
	$placeholders = array(
		'{booking_id}' => 'BXPPHBOOKINGID',
		'{service}'    => 'BXPPHSERVICE',
		'{start}'      => 'BXPPHSTART',
	);
	$raw = str_replace( array_keys( $placeholders ), array_values( $placeholders ), trim( (string) $value ) );
	$url = esc_url_raw( $raw, array( 'https', 'http' ) );
	return str_replace( array_values( $placeholders ), array_keys( $placeholders ), $url );
}

/**
 * URL of the BookingsXP loader.
 *
 * @return string
 */
function bookingsxp_script_url() {
	$settings = bookingsxp_get_settings();
	return bookingsxp_sanitize_base_url( $settings['base_url'] ) . '/embed/v1.js';
}

/**
 * Register (not enqueue) the loader. It is enqueued only where a widget is rendered.
 */
function bookingsxp_register_script() {
	wp_register_script(
		BOOKINGSXP_SCRIPT_HANDLE,
		bookingsxp_script_url(),
		array(),
		BOOKINGSXP_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'async',
		)
	);

	$settings = bookingsxp_get_settings();
	if ( ! empty( $settings['consent_mode'] ) ) {
		wp_add_inline_script( BOOKINGSXP_SCRIPT_HANDLE, bookingsxp_consent_script(), 'before' );
	}
}
add_action( 'wp_enqueue_scripts', 'bookingsxp_register_script', 5 );

/**
 * Enqueue the loader up front on posts that contain a widget. Page builders that cache rendered
 * output (Elementor's Element Caching, full-page caches) can serve the widget markup without
 * running the shortcode again, so the shortcode alone can't be relied on to add the script.
 */
function bookingsxp_enqueue_for_content() {
	if ( is_admin() || ! is_singular() ) {
		return;
	}
	$post = get_post();
	if ( ! $post ) {
		return;
	}
	$found = has_shortcode( $post->post_content, 'bookingsxp' ) || has_block( 'bookingsxp/widget', $post );
	if ( ! $found ) {
		// Elementor stores its layout as JSON in post meta, not in post_content.
		$elementor = get_post_meta( $post->ID, '_elementor_data', true );
		$found     = is_string( $elementor ) && false !== strpos( $elementor, 'bookingsxp' );
	}
	if ( $found ) {
		bookingsxp_enqueue_script();
	}
}
add_action( 'wp_enqueue_scripts', 'bookingsxp_enqueue_for_content', 20 );

/**
 * "Wait for consent" mode: until the visitor consents, the loader shares only the page address and the
 * referring site and stores nothing (window.bxpConsent = false, see the embed contract). Consent comes
 * from the WP Consent API ("marketing" category) when it is installed, or from any consent tool that
 * sets window.bxpConsent = true.
 *
 * @return string JavaScript added before the loader with wp_add_inline_script().
 */
function bookingsxp_consent_script() {
	return 'window.bxpConsent=window.bxpConsent===true||(typeof window.wp_has_consent==="function"&&window.wp_has_consent("marketing"));'
		. 'document.addEventListener("wp_listen_for_consent_change",function(e){var d=e&&e.detail;if(d&&d.marketing){window.bxpConsent=d.marketing==="allow";}});';
}

/**
 * Tell the WP Consent API that this plugin follows its consent categories.
 */
add_filter( 'wp_consent_api_registered_' . plugin_basename( BOOKINGSXP_FILE ), '__return_true' );

/**
 * Enqueue the loader once (safe to call many times).
 */
function bookingsxp_enqueue_script() {
	if ( ! wp_script_is( BOOKINGSXP_SCRIPT_HANDLE, 'registered' ) ) {
		bookingsxp_register_script();
	}
	wp_enqueue_script( BOOKINGSXP_SCRIPT_HANDLE );
}

/**
 * WordPress < 6.3 ignores the "strategy" argument: add async ourselves.
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @return string
 */
function bookingsxp_async_script_tag( $tag, $handle ) {
	if ( BOOKINGSXP_SCRIPT_HANDLE !== $handle || false !== strpos( $tag, ' async' ) ) {
		return $tag;
	}
	return str_replace( ' src=', ' async src=', $tag );
}
add_filter( 'script_loader_tag', 'bookingsxp_async_script_tag', 10, 2 );

/**
 * "Load on every page": enqueue site-wide and add the floating button when a default is configured.
 */
function bookingsxp_site_wide() {
	if ( is_admin() ) {
		return;
	}
	$settings = bookingsxp_get_settings();
	if ( empty( $settings['load_everywhere'] ) ) {
		return;
	}
	bookingsxp_enqueue_script();
	if ( '' === $settings['widget_id'] && '' === $settings['booking_url'] ) {
		return;
	}
	// Output is escaped attribute by attribute in bookingsxp_render_widget().
	echo bookingsxp_render_widget( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		array(
			'mode'        => 'floating',
			'button_text' => $settings['floating_text'],
		)
	);
}
add_action( 'wp_footer', 'bookingsxp_site_wide', 5 );
