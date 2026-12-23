<?php
/**
 * Plugin Name:       BookingsXP – Booking Widget for Microsoft Bookings
 * Plugin URI:        https://bookingsxp.com/integrations/wordpress
 * Description:       Show your Microsoft Bookings page as a responsive booking widget, popup or floating button, with conversion tracking for GA4, Google Ads, Meta and LinkedIn. Independent product, not affiliated with Microsoft.
 * Version:           1.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            BookingsXP
 * Author URI:        https://bookingsxp.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bookingsxp
 *
 * @package BookingsXP
 */

defined( 'ABSPATH' ) || exit;

define( 'BOOKINGSXP_VERSION', '1.1.0' );
define( 'BOOKINGSXP_FILE', __FILE__ );
define( 'BOOKINGSXP_DIR', plugin_dir_path( __FILE__ ) );
define( 'BOOKINGSXP_OPTION', 'bookingsxp_settings' );
define( 'BOOKINGSXP_DEFAULT_BASE_URL', 'https://bookingsxp.com' );
define( 'BOOKINGSXP_SCRIPT_HANDLE', 'bookingsxp-embed' );

require_once BOOKINGSXP_DIR . 'includes/functions.php';
require_once BOOKINGSXP_DIR . 'includes/shortcode.php';
require_once BOOKINGSXP_DIR . 'includes/block.php';
require_once BOOKINGSXP_DIR . 'includes/upgrade.php';

if ( is_admin() ) {
	require_once BOOKINGSXP_DIR . 'includes/settings.php';
}
