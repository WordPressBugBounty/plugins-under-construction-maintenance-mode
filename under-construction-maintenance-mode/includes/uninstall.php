<?php

/**
 * Uninstall Under Construction Maintenance Mode
 *
 * @author WPBrigade
 * @since 2.1.0
 */

defined( 'ABSPATH' ) || exit;

// Analytify MCP notice dismissals. User meta is shared by every site, so delete it once,
// before the uninstall setting check: that setting is read from the main site only.
delete_metadata( 'user', 0, 'ucmm_mcp_notice_dismissed', '', true );

$ucmm_settings = get_option( 'ucmm_wpbrigade_setting' );
if ( ! isset( $ucmm_settings['ucmm-uninstall'] ) || 'on' !== $ucmm_settings['ucmm-uninstall'] ) {
	return;
}

// Array of Plugin's Option.
$ucmm_unintstall_option = array(
	'ucmm_wpbrigade_setting',
	'ucmm_wpbrigade_customization',
);

if ( ! is_multisite() ) {
	// Delete all plugin Options.
	foreach ( $ucmm_unintstall_option as $option ) {
		if ( get_option( $option ) ) {
			delete_option( $option );
		}
	}
} else {

	global $wpdb;
	$ucmm_blog_ids = $wpdb->get_col( "SELECT blog_id FROM $wpdb->blogs" );

	foreach ( $ucmm_blog_ids as $blog_id ) {

		switch_to_blog( $blog_id );


		// Delete all plugin Options.
		foreach ( $ucmm_unintstall_option as $option ) {
			if ( get_option( $option ) ) {
				delete_option( $option );
			}
		}

		restore_current_blog();
	}
}

// Review notice state. Site options: on multisite they are network-wide, so one call removes each.
delete_site_option( 'ucmm_active_time' );
delete_site_option( 'ucmm_review_dismiss' );
