<?php
/**
 * Upgrade existing Microsoft Bookings embeds: iframes become the responsive widget, and links can open the
 * widget in a popup instead of leaving the site. Both are off until switched on in Settings → BookingsXP.
 *
 * @package BookingsXP
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a URL is a public Microsoft Bookings page the widget can show (packages/bookings/src/url.ts).
 * Personal "Bookings with me" pages are left alone: Microsoft asks those visitors for an email code.
 *
 * @param string $url URL, possibly HTML-encoded.
 * @return bool
 */
function bookingsxp_is_bookings_url( $url ) {
	$parts = wp_parse_url( html_entity_decode( trim( (string) $url ), ENT_QUOTES ) );
	if ( ! is_array( $parts ) || empty( $parts['scheme'] ) || empty( $parts['host'] ) || empty( $parts['path'] ) ) {
		return false;
	}
	if ( 'https' !== strtolower( $parts['scheme'] ) ) {
		return false;
	}
	$host = strtolower( $parts['host'] );
	$path = strtolower( $parts['path'] );
	// "/book/{mailbox}/pbp/" is the shell of a personal page, like /bookwithme/.
	$book = 0 === strpos( $path, '/book/' ) && 1 !== preg_match( '#^/book/[^/]+/pbp(/|$)#', $path );
	if ( 'bookings.cloud.microsoft' === $host ) {
		return $book;
	}
	if ( 'outlook.office.com' === $host || 'outlook.office365.com' === $host ) {
		return $book || 1 === preg_match( '#^/owa/calendar/[^/]+/bookings(/|$)#', $path );
	}
	return false;
}

/**
 * Replace Microsoft Bookings iframes in rendered HTML with the BookingsXP widget (link-only mode).
 *
 * @param string $html Rendered content.
 * @return string
 */
function bookingsxp_upgrade_iframes( $html ) {
	// Feed readers can't run the widget script: keep the original iframe there.
	if ( ! is_string( $html ) || false === stripos( $html, '<iframe' ) || is_feed() ) {
		return $html;
	}
	$settings = bookingsxp_get_settings();
	if ( empty( $settings['upgrade_iframes'] ) ) {
		return $html;
	}
	$upgraded = preg_replace_callback( '#<iframe\b[^>]*>.*?</iframe>#is', 'bookingsxp_upgrade_iframe_match', $html );
	return null === $upgraded ? $html : $upgraded;
}
add_filter( 'the_content', 'bookingsxp_upgrade_iframes', 20 );
add_filter( 'widget_text_content', 'bookingsxp_upgrade_iframes', 20 );
add_filter( 'widget_block_content', 'bookingsxp_upgrade_iframes', 20 );

/**
 * One iframe: keep it unless its src is a Microsoft Bookings page.
 *
 * @param string[] $match Full iframe element at index 0.
 * @return string
 */
function bookingsxp_upgrade_iframe_match( $match ) {
	if ( ! preg_match( '#\ssrc\s*=\s*(["\'])(.*?)\1#is', $match[0], $src ) ) {
		return $match[0];
	}
	$url = html_entity_decode( $src[2], ENT_QUOTES );
	if ( ! bookingsxp_is_bookings_url( $url ) || '' === bookingsxp_sanitize_booking_url( $url ) ) {
		return $match[0];
	}
	return bookingsxp_render_widget( array( 'url' => $url ) );
}

/**
 * "Open Microsoft Bookings links in a popup": load the widget script on every page (menus and footers are
 * outside post content) and open links to a Bookings page in the BookingsXP popup. Modified clicks
 * (new tab, new window) and clicks before the script has loaded follow the link as before.
 */
function bookingsxp_enqueue_link_upgrade() {
	if ( is_admin() ) {
		return;
	}
	$settings = bookingsxp_get_settings();
	if ( empty( $settings['upgrade_links'] ) ) {
		return;
	}
	bookingsxp_enqueue_script();
	// A separate handle: an inline "after" script on the loader itself would make WordPress load it synchronously.
	wp_register_script( 'bookingsxp-links', false, array(), BOOKINGSXP_VERSION, array( 'in_footer' => true ) );
	wp_add_inline_script( 'bookingsxp-links', bookingsxp_link_upgrade_script() );
	wp_enqueue_script( 'bookingsxp-links' );
}
add_action( 'wp_enqueue_scripts', 'bookingsxp_enqueue_link_upgrade', 20 );

/**
 * Click handler for links to Microsoft Bookings pages. Mirrors bookingsxp_is_bookings_url().
 *
 * @return string JavaScript.
 */
function bookingsxp_link_upgrade_script() {
	return '(function(){'
		. 'function isBookings(u){var h=u.hostname.toLowerCase(),p=u.pathname.toLowerCase();'
		. 'if(u.protocol!=="https:")return false;'
		. 'var b=p.indexOf("/book/")===0&&!/^\/book\/[^\/]+\/pbp(\/|$)/.test(p);'
		. 'if(h==="bookings.cloud.microsoft")return b;'
		. 'if(h==="outlook.office.com"||h==="outlook.office365.com")return b||/^\/owa\/calendar\/[^\/]+\/bookings(\/|$)/.test(p);'
		. 'return false;}'
		. 'document.addEventListener("click",function(e){'
		. 'if(e.defaultPrevented||e.button!==0||e.metaKey||e.ctrlKey||e.shiftKey||e.altKey)return;'
		. 'var a=e.target&&e.target.closest?e.target.closest("a[href]"):null;if(!a)return;'
		. 'var u;try{u=new URL(a.href,location.href);}catch(x){return;}'
		. 'if(!isBookings(u))return;'
		. 'var B=window.BookingsXP;if(!B||typeof B.open!=="function")return;'
		. 'e.preventDefault();B.open({bookingUrl:u.href});'
		. '});})();';
}

/**
 * Posts and pages that contain a Microsoft Bookings iframe or link, for the settings page.
 * Looks in post content and in Elementor's layout data. Read-only; runs only when the settings page opens.
 *
 * @param int $limit Maximum number of posts to return.
 * @return array<int, array{id:int, title:string, iframes:int, links:int}>
 */
function bookingsxp_find_bookings_embeds( $limit = 25 ) {
	$hosts = array( 'outlook.office365.com', 'outlook.office.com', 'bookings.cloud.microsoft' );
	$ids   = array();
	$base  = array(
		'post_type'              => 'any',
		'post_status'            => array( 'publish', 'private', 'draft', 'future', 'pending' ),
		'posts_per_page'         => 100,
		'fields'                 => 'ids',
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	);
	foreach ( $hosts as $host ) {
		$ids = array_merge( $ids, get_posts( array_merge( $base, array( 's' => $host ) ) ) );
		$ids = array_merge(
			$ids,
			get_posts(
				array_merge(
					$base,
					array(
						// Elementor keeps its layout as JSON in post meta. Admin-only, on demand.
						'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
							array(
								'key'     => '_elementor_data',
								'value'   => $host,
								'compare' => 'LIKE',
							),
						),
					)
				)
			)
		);
	}

	$found = array();
	foreach ( array_unique( array_map( 'intval', $ids ) ) as $id ) {
		$post = get_post( $id );
		if ( ! $post ) {
			continue;
		}
		$elementor = get_post_meta( $id, '_elementor_data', true );
		$html      = $post->post_content . ( is_string( $elementor ) ? str_replace( '\\/', '/', $elementor ) : '' );
		$counts    = bookingsxp_count_bookings_embeds( $html );
		if ( $counts['iframes'] + $counts['links'] > 0 ) {
			$found[] = array(
				'id'      => $id,
				'title'   => get_the_title( $post ),
				'iframes' => $counts['iframes'],
				'links'   => $counts['links'],
			);
		}
		if ( count( $found ) >= $limit ) {
			break;
		}
	}
	return $found;
}

/**
 * Count Microsoft Bookings iframes and links in HTML.
 *
 * @param string $html HTML or Elementor JSON with unescaped slashes.
 * @return array{iframes:int, links:int}
 */
function bookingsxp_count_bookings_embeds( $html ) {
	$counts = array(
		'iframes' => 0,
		'links'   => 0,
	);
	if ( preg_match_all( '#<(iframe|a)\b[^>]*?\s(?:src|href)\s*=\s*\\\\?(["\'])(https://[^"\'\\\\]+)#i', $html, $matches, PREG_SET_ORDER ) ) {
		foreach ( $matches as $m ) {
			if ( bookingsxp_is_bookings_url( $m[3] ) ) {
				++$counts[ 'iframe' === strtolower( $m[1] ) ? 'iframes' : 'links' ];
			}
		}
	}
	// Elementor buttons and links store their target as "url":"https://…" in the layout JSON.
	if ( preg_match_all( '#"url"\s*:\s*"(https://[^"\\\\]+)"#i', $html, $matches ) ) {
		foreach ( $matches[1] as $url ) {
			if ( bookingsxp_is_bookings_url( $url ) ) {
				++$counts['links'];
			}
		}
	}
	return $counts;
}
