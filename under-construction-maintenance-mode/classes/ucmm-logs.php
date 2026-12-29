<?php

/**
 * Log file to know more about users website environment.
 * helps in debugging and providing support.
 *
 * @package    Under Construction Maintenance Mode
 * @since      1.0.5
 */

defined( 'ABSPATH' ) || exit;

class Uccm_Logs_Info {

	/**
	 * Append active/inactive plugin lists to sysinfo output.
	 *
	 * @param string $html           Existing HTML.
	 * @param array  $plugins        All plugins.
	 * @param array  $active_plugins Active plugin paths.
	 * @return string
	 * @since 3.1.0
	 */
	private static function ucmm_append_plugin_list( $html, $plugins, $active_plugins ) {
		$active_html   = '';
		$inactive_html = '';

		foreach ( $plugins as $plugin_path => $plugin ) {
			$line = $plugin['Name'] . ': ' . $plugin['Version'] . "\n";
			if ( in_array( $plugin_path, $active_plugins, true ) ) {
				$active_html .= $line;
			} else {
				$inactive_html .= $line;
			}
		}

		$html .= "\n" . '-- WordPress Active Plugins --' . "\n\n" . $active_html;
		$html .= "\n" . '-- WordPress Inactive Plugins --' . "\n\n" . $inactive_html;

		return $html;
	}

	/**
	 * Append network-active plugins for multisite installs.
	 *
	 * @param string $html Existing HTML.
	 * @return string
	 * @since 3.1.0
	 */
	private static function ucmm_append_network_plugins( $html ) {
		if ( ! is_multisite() ) {
			return $html;
		}

		$html .= "\n" . '-- Network Active Plugins --' . "\n\n";
		$plugins        = wp_get_active_network_plugins();
		$active_plugins = get_site_option( 'active_sitewide_plugins', array() );

		foreach ( $plugins as $plugin_path ) {
			$plugin_base = plugin_basename( $plugin_path );
			if ( array_key_exists( $plugin_base, $active_plugins ) ) {
				$plugin = get_plugin_data( $plugin_path );
				$html  .= $plugin['Name'] . ': ' . $plugin['Version'] . "\n";
			}
		}

		return $html;
	}

	/**
	 * Returns the plugin & system information.
	 *
	 * @access public
	 * @return string
	 * @since 1.0.5
	 * @version 3.1.0
	 */
	public static function get_sysinfo() {

		global $wpdb;

		$ucmm_setting_options      = get_option( 'ucmm_wpbrigade_setting' );
		$ucmm_customization_option = get_option( 'ucmm_wpbrigade_customization' );

		$active_theme = wp_get_theme();

		$html = '### Begin System Info ###' . "\n\n";

		$html .= '-- WordPress Configuration --' . "\n\n";
		$html .= 'Site URL:                 ' . site_url() . "\n";
		$html .= 'Home URL:                 ' . home_url() . "\n";
		$html .= 'Multisite:                ' . ( is_multisite() ? 'Yes' : 'No' ) . "\n";
		$html .= 'Version:                  ' . get_bloginfo( 'version' ) . "\n";
		$html .= 'Language:                 ' . get_locale() . "\n";
		$html .= 'Table Prefix:             ' . 'Length: ' . strlen( $wpdb->prefix ) . "\n";

		if ( defined( 'WP_DEBUG' ) ) {
			$wp_debug_status = WP_DEBUG ? 'Enabled' : 'Disabled';
		} else {
			$wp_debug_status = 'Not set';
		}
		$html .= 'WP_DEBUG:                 ' . $wp_debug_status . "\n";
		$html .= 'Memory Limit:             ' . WP_MEMORY_LIMIT . "\n";

		$html .= "\n" . '-- Under Construction & Maintenance Mode --' . "\n\n";
		$html .= 'Plugin Version:           ' . UCMM_WPBRIGADE_VERSION . "\n";
		$html .= 'Plugin Settings:          ' . print_r( $ucmm_setting_options, true ) . "\n";
		$html .= 'Customizer Settings       ' . print_r( $ucmm_customization_option, true ) . "\n";

		$html .= "\n" . '-- Server Configuration --' . "\n\n";
		$html .= 'Operating System:         ' . php_uname( 's' ) . "\n";
		$html .= 'PHP Version:              ' . PHP_VERSION . "\n";
		$html .= 'MySQL Version:            ' . $wpdb->db_version() . "\n";
		$html .= 'Server Software:          ' . ( isset( $_SERVER['SERVER_SOFTWARE'] ) ? $_SERVER['SERVER_SOFTWARE'] : 'Unknown' ) . "\n";

		$html .= "\n" . '-- PHP Configuration --' . "\n\n";
		$html .= 'Safe Mode:                ' . ( ini_get( 'safe_mode' ) ? 'Enabled' : 'Disabled' ) . "\n";
		$html .= 'Memory Limit:             ' . ini_get( 'memory_limit' ) . "\n";
		$html .= 'Post Max Size:            ' . ini_get( 'post_max_size' ) . "\n";
		$html .= 'Upload Max Filesize:      ' . ini_get( 'upload_max_filesize' ) . "\n";
		$html .= 'Time Limit:               ' . ini_get( 'max_execution_time' ) . "\n";
		$html .= 'Max Input Vars:           ' . ini_get( 'max_input_vars' ) . "\n";
		$html .= 'Display Errors:           ' . ( ini_get( 'display_errors' ) ? 'On (' . ini_get( 'display_errors' ) . ')' : 'N/A' ) . "\n";

		$html .= "\n" . '-- WordPress Active Theme --' . "\n\n";
		$html .= $active_theme->get( 'Name' ) . ' ' . $active_theme->get( 'Version' ) . ' by `' . $active_theme->get( 'Author' ) . "`\n";

		$plugins        = get_plugins();
		$active_plugins = get_option( 'active_plugins', array() );
		$html           = self::ucmm_append_plugin_list( $html, $plugins, $active_plugins );
		$html           = self::ucmm_append_network_plugins( $html );

		$html .= "\n" . '### End System Info ###';
		return $html;
	}
}
