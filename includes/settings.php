<?php
/**
 * Settings → BookingsXP.
 *
 * @package BookingsXP
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the option, section and fields.
 */
function bookingsxp_register_settings() {
	register_setting(
		'bookingsxp',
		BOOKINGSXP_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'bookingsxp_sanitize_settings',
			'default'           => bookingsxp_default_settings(),
		)
	);

	add_settings_section(
		'bookingsxp_defaults',
		__( 'Defaults', 'bookingsxp' ),
		'bookingsxp_render_section_intro',
		'bookingsxp'
	);

	$fields = array(
		'widget_id'       => __( 'Default widget ID', 'bookingsxp' ),
		'booking_url'     => __( 'Default Microsoft Bookings URL', 'bookingsxp' ),
		'load_everywhere' => __( 'Load on every page', 'bookingsxp' ),
		'floating_text'   => __( 'Floating button text', 'bookingsxp' ),
		'consent_mode'    => __( 'Wait for consent', 'bookingsxp' ),
		'base_url'        => __( 'Script base URL', 'bookingsxp' ),
	);
	foreach ( $fields as $key => $label ) {
		add_settings_field(
			'bookingsxp_' . $key,
			$label,
			'bookingsxp_render_field',
			'bookingsxp',
			'bookingsxp_defaults',
			array(
				'key'       => $key,
				'label_for' => 'bookingsxp_' . $key,
			)
		);
	}

	add_settings_section(
		'bookingsxp_upgrade',
		__( 'Existing Microsoft Bookings embeds', 'bookingsxp' ),
		'bookingsxp_render_upgrade_intro',
		'bookingsxp'
	);
	$upgrade_fields = array(
		'upgrade_iframes' => __( 'Upgrade iframes', 'bookingsxp' ),
		'upgrade_links'   => __( 'Open links in a popup', 'bookingsxp' ),
	);
	foreach ( $upgrade_fields as $key => $label ) {
		add_settings_field(
			'bookingsxp_' . $key,
			$label,
			'bookingsxp_render_field',
			'bookingsxp',
			'bookingsxp_upgrade',
			array(
				'key'       => $key,
				'label_for' => 'bookingsxp_' . $key,
			)
		);
	}
}
add_action( 'admin_init', 'bookingsxp_register_settings' );

/**
 * Sanitise the settings array.
 *
 * @param mixed $input Submitted values.
 * @return array<string, mixed>
 */
function bookingsxp_sanitize_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	return array(
		'widget_id'       => bookingsxp_sanitize_widget_id( isset( $input['widget_id'] ) ? $input['widget_id'] : '' ),
		'booking_url'     => bookingsxp_sanitize_booking_url( isset( $input['booking_url'] ) ? $input['booking_url'] : '' ),
		'base_url'        => bookingsxp_sanitize_base_url( isset( $input['base_url'] ) ? $input['base_url'] : '' ),
		'load_everywhere' => empty( $input['load_everywhere'] ) ? 0 : 1,
		'floating_text'   => sanitize_text_field( isset( $input['floating_text'] ) ? $input['floating_text'] : '' ),
		'consent_mode'    => empty( $input['consent_mode'] ) ? 0 : 1,
		'upgrade_iframes' => empty( $input['upgrade_iframes'] ) ? 0 : 1,
		'upgrade_links'   => empty( $input['upgrade_links'] ) ? 0 : 1,
	);
}

/**
 * Section intro.
 */
function bookingsxp_render_section_intro() {
	echo '<p>' . esc_html__( 'Used by [bookingsxp] shortcodes and blocks that do not set their own widget ID or booking URL.', 'bookingsxp' ) . '</p>';
}

/**
 * Intro for the "Existing Microsoft Bookings embeds" section, with the posts that contain one.
 */
function bookingsxp_render_upgrade_intro() {
	echo '<p>' . esc_html__( 'Already pasted Microsoft\'s Bookings iframe or a link to your Bookings page? BookingsXP can upgrade them without editing your pages: iframes become the responsive widget with conversion tracking, and links open the widget in a popup so visitors stay on your site. Personal “Bookings with me” pages are left as they are.', 'bookingsxp' ) . '</p>';

	$found = bookingsxp_find_bookings_embeds();
	if ( empty( $found ) ) {
		echo '<p class="description">' . esc_html__( 'No Microsoft Bookings iframes or links were found in your posts and pages. Menu and widget links are not scanned.', 'bookingsxp' ) . '</p>';
		return;
	}
	echo '<p>' . esc_html(
		sprintf(
			/* translators: %d: number of posts and pages */
			_n( 'Found on %d post or page:', 'Found on %d posts and pages:', count( $found ), 'bookingsxp' ),
			count( $found )
		)
	) . '</p><ul style="list-style:disc;margin-left:1.5em">';
	foreach ( $found as $item ) {
		$parts = array();
		if ( $item['iframes'] > 0 ) {
			/* translators: %d: number of iframes */
			$parts[] = sprintf( _n( '%d iframe', '%d iframes', $item['iframes'], 'bookingsxp' ), $item['iframes'] );
		}
		if ( $item['links'] > 0 ) {
			/* translators: %d: number of links */
			$parts[] = sprintf( _n( '%d link', '%d links', $item['links'], 'bookingsxp' ), $item['links'] );
		}
		$title = '' !== $item['title'] ? $item['title'] : __( '(no title)', 'bookingsxp' );
		$view  = get_permalink( $item['id'] );
		$edit  = get_edit_post_link( $item['id'] );
		echo '<li>' . esc_html( $title ) . ' — ' . esc_html( implode( ', ', $parts ) );
		if ( $view ) {
			echo ' · <a href="' . esc_url( $view ) . '">' . esc_html__( 'View', 'bookingsxp' ) . '</a>';
		}
		if ( $edit ) {
			echo ' · <a href="' . esc_url( $edit ) . '">' . esc_html__( 'Edit', 'bookingsxp' ) . '</a>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Render one field.
 *
 * @param array<string, string> $args Field args.
 */
function bookingsxp_render_field( $args ) {
	$settings = bookingsxp_get_settings();
	$key      = $args['key'];
	$id       = 'bookingsxp_' . $key;
	$name     = BOOKINGSXP_OPTION . '[' . $key . ']';

	switch ( $key ) {
		case 'load_everywhere':
			printf(
				'<label><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s /> %4$s</label><p class="description">%5$s</p>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( ! empty( $settings['load_everywhere'] ), true, false ),
				esc_html__( 'Load the BookingsXP script site-wide and show a floating “Book” button on every page', 'bookingsxp' ),
				esc_html__( 'Uses the default widget ID (or booking URL) above. Leave off to load the script only on pages with a widget.', 'bookingsxp' )
			);
			break;
		case 'consent_mode':
			printf(
				'<label><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s /> %4$s</label><p class="description">%5$s</p>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( ! empty( $settings['consent_mode'] ), true, false ),
				esc_html__( 'Share campaign attribution only after the visitor consents to marketing cookies', 'bookingsxp' ),
				esc_html__( 'Until then the widget receives only the page address and the referring site, and nothing is stored in the browser. Works with consent plugins that support the WP Consent API, or set window.bxpConsent = true from your consent tool.', 'bookingsxp' )
			);
			break;
		case 'upgrade_iframes':
			printf(
				'<label><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s /> %4$s</label><p class="description">%5$s</p>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( ! empty( $settings['upgrade_iframes'] ), true, false ),
				esc_html__( 'Show Microsoft Bookings iframes in posts, pages and widgets as the BookingsXP widget', 'bookingsxp' ),
				esc_html__( 'Fits the page on every screen size and sends booking events to your analytics. Uses the free templates and the booking page from each iframe; your pages are not changed, so switching this off restores the original iframes.', 'bookingsxp' )
			);
			break;
		case 'upgrade_links':
			printf(
				'<label><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s /> %4$s</label><p class="description">%5$s</p>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( ! empty( $settings['upgrade_links'] ), true, false ),
				esc_html__( 'Open links to your Microsoft Bookings page in a BookingsXP popup', 'bookingsxp' ),
				esc_html__( 'Covers links and buttons anywhere on the site, including menus, so the BookingsXP script loads on every page. Links opened in a new tab still go to Microsoft\'s page.', 'bookingsxp' )
			);
			break;
		case 'widget_id':
			printf(
				'<input type="text" class="regular-text code" id="%1$s" name="%2$s" value="%3$s" placeholder="w_8fk2m1qz" /><p class="description">%4$s</p>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $settings['widget_id'] ),
				esc_html__( 'From your free BookingsXP account (templates, tracking IDs and analytics are managed there).', 'bookingsxp' )
			);
			break;
		case 'booking_url':
			printf(
				'<input type="url" class="regular-text code" id="%1$s" name="%2$s" value="%3$s" placeholder="%5$s" /><p class="description">%4$s</p>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $settings['booking_url'] ),
				esc_html__( 'No account needed: your public Microsoft Bookings page link. Ignored when a widget ID is set.', 'bookingsxp' ),
				esc_attr__( 'Your public Microsoft Bookings page link', 'bookingsxp' )
			);
			break;
		case 'floating_text':
			printf(
				'<input type="text" class="regular-text" id="%1$s" name="%2$s" value="%3$s" placeholder="%4$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $settings['floating_text'] ),
				esc_attr__( 'Book a time', 'bookingsxp' )
			);
			break;
		case 'base_url':
			printf(
				'<input type="url" class="regular-text code" id="%1$s" name="%2$s" value="%3$s" /><p class="description">%4$s</p>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $settings['base_url'] ),
				/* translators: %s: default base URL */
				esc_html( sprintf( __( 'Leave as %s unless you self-host BookingsXP. The script is loaded from <base>/embed/v1.js.', 'bookingsxp' ), BOOKINGSXP_DEFAULT_BASE_URL ) )
			);
			break;
	}
}

/**
 * Suggested text for the site's privacy policy (Settings → Privacy → Policy guide).
 */
function bookingsxp_add_privacy_policy_content() {
	if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
		return;
	}
	$content  = '<p>' . esc_html__( 'Our booking form is provided by BookingsXP (https://bookingsxp.com) and books appointments in Microsoft Bookings. When you open the booking form, your browser loads it from bookingsxp.com. The name, email address, phone number, notes and appointment time you enter are sent to BookingsXP and to our Microsoft Bookings calendar to create your appointment.', 'bookingsxp' ) . '</p>';
	$content .= '<p>' . esc_html__( 'To tell us which campaign brought you to our site, the booking form also receives the address of the page you are on, the site that referred you, campaign parameters (such as utm_source) and ad click IDs from the page address, and the values of the _ga, _fbp and _fbc cookies if they are set. The first campaign of your visit is kept in your browser\'s local storage (bxp_attr) for up to 90 days. If your browser sends Global Privacy Control, or you have not given consent where we ask for it, only the page address and the referring site are shared and nothing is stored.', 'bookingsxp' ) . '</p>';
	$content .= '<p>' . esc_html__( 'BookingsXP privacy policy: https://bookingsxp.com/legal/privacy', 'bookingsxp' ) . '</p>';
	wp_add_privacy_policy_content( __( 'BookingsXP', 'bookingsxp' ), wp_kses_post( $content ) );
}
add_action( 'admin_init', 'bookingsxp_add_privacy_policy_content' );

/**
 * Add the settings page.
 */
function bookingsxp_add_settings_page() {
	add_options_page(
		__( 'BookingsXP', 'bookingsxp' ),
		__( 'BookingsXP', 'bookingsxp' ),
		'manage_options',
		'bookingsxp',
		'bookingsxp_render_settings_page'
	);
}
add_action( 'admin_menu', 'bookingsxp_add_settings_page' );

/**
 * Render the settings page.
 */
function bookingsxp_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'BookingsXP', 'bookingsxp' ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'bookingsxp' );
			do_settings_sections( 'bookingsxp' );
			submit_button();
			?>
		</form>

		<h2><?php esc_html_e( 'How to add a booking widget', 'bookingsxp' ); ?></h2>
		<p><?php esc_html_e( 'Add the “BookingsXP booking widget” block in the editor, or use a shortcode:', 'bookingsxp' ); ?></p>
		<p><code>[bookingsxp widget="w_8fk2m1qz"]</code></p>
		<p><code>[bookingsxp url="<?php esc_html_e( 'your public Microsoft Bookings page link', 'bookingsxp' ); ?>"]</code></p>
		<p><code>[bookingsxp widget="w_8fk2m1qz" mode="popup" button_text="Book a call"]</code></p>
		<p><?php esc_html_e( 'Shortcode options: widget, url, mode (inline, popup, floating), button_text, template, theme (light, dark, auto), accent (#hex), service, redirect_url (supports {booking_id}, {service}, {start}), height.', 'bookingsxp' ); ?></p>
		<p class="description"><?php esc_html_e( 'BookingsXP is an independent product and is not affiliated with, endorsed or sponsored by Microsoft.', 'bookingsxp' ); ?></p>
	</div>
	<?php
}

/**
 * "Settings" link on the Plugins screen.
 *
 * @param string[] $links Action links.
 * @return string[]
 */
function bookingsxp_plugin_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=bookingsxp' );
	array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'bookingsxp' ) . '</a>' );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( BOOKINGSXP_FILE ), 'bookingsxp_plugin_action_links' );
