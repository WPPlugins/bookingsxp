<?php
/**
 * Remove BookingsXP options when the plugin is deleted.
 *
 * @package BookingsXP
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( is_multisite() ) {
	$bookingsxp_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $bookingsxp_site_ids as $bookingsxp_site_id ) {
		switch_to_blog( $bookingsxp_site_id );
		delete_option( 'bookingsxp_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'bookingsxp_settings' );
}
