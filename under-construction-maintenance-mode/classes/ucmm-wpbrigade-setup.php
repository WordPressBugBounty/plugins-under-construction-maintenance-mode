<?php

/**
 * UCMM WPBrigade Settings
 *
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/wpbrigade-analytify-mcp-coordinator.php';

// Analytify MCP notice: one plugin shows it (see wpbrigade-analytify-mcp-coordinator.php).
add_filter(
	'wpbrigade_analytify_mcp_notice_candidates',
	function ( $candidates ) {
		$candidates['under-construction-maintenance-mode'] = array(
			'priority'     => 60,
			'dismiss_meta' => 'ucmm_mcp_notice_dismissed',
		);
		return $candidates;
	}
);

if ( ! class_exists( 'UCMM_WPBrigade_Setting' ) ) {

class UCMM_WPBrigade_Setting {

	public function __construct() {

      add_action( 'admin_menu', array( $this, 'ucmm_wpbrigade_setting_menu' ) );
      add_action( 'wp_ajax_ucmm_help', array( $this, 'download_help' ) );
      add_action( 'admin_init', array( $this, 'ucmm_mcp_notice_dismissal' ), 5 );
      add_action( 'wp_ajax_ucmm_mcp_notice_dismiss', array( $this, 'ucmm_mcp_notice_ajax_dismiss' ) );
      add_action( 'current_screen', array( $this, 'ucmm_mcp_maybe_show_everywhere' ) );
    }

    /**
     * Registers the settings page and its sub-pages in the WordPress admin menu.
     *
     * @version 3.0.0
     * @return void
     */
	public function ucmm_wpbrigade_setting_menu() {

      $menu_icon = UCMM_WPBRIGADE_DIR_URL . 'img/ucm-logo-menu-icons.svg';

      add_menu_page(
        __( 'Under Construction', 'ucmm-wpbrigade' ),
        __( 'Under Construction', 'ucmm-wpbrigade' ),
        'manage_options',
        'ucmm_settings',
        '__return_null',
        $menu_icon,
        50
      );

      $settings_page = add_submenu_page( 'ucmm_settings', __( 'Settings', 'ucmm-wpbrigade' ), __( 'Settings', 'ucmm-wpbrigade' ), 'manage_options', "ucmm_settings", array( $this, 'plugin_page' ) );

      // External link to the Analytify MCP landing page; opened in a new tab by ucmm_admin_scripts().
      add_submenu_page(
        'ucmm_settings',
        __( 'Analytify MCP', 'ucmm-wpbrigade' ),
        esc_html__( 'Analytify MCP', 'ucmm-wpbrigade' ) . '<sup class="ucmm-mcp-new-tag">' . esc_html__( 'New', 'ucmm-wpbrigade' ) . '</sup>',
        'manage_options',
        ucmm_get_analytify_mcp_url( 'submenu' )
      );

      add_submenu_page( 'ucmm_settings', __( 'Customizer', 'ucmm-wpbrigade' ), __( 'Customizer', 'ucmm-wpbrigade' ), 'manage_options', "under-construction-maintenance-mode", '__return_null' );
      $help_page = add_submenu_page( 'ucmm_settings', __( 'Help', 'ucmm-wpbrigade' ), __( 'Help', 'ucmm-wpbrigade' ), 'manage_options', 'ucmm-help', array( $this, 'ucmm_help_page' ) );

      // Enqueue React assets only on our settings page
      add_action( 'load-' . $settings_page, array( $this, 'ucmm_enqueue_react_assets' ) );
      add_action( 'load-' . $help_page, array( $this, 'ucmm_enqueue_help_page_assets' ) );

    }



    /**
     * Displays the settings page. React root is displayed here.
     *
     * @version 3.0.0
     * @return void
     */
    public function plugin_page() {

      echo '<div class="ucmm-settings-notices">';
      /**
       * Notices for the UCMM settings screen (after the banner).
       *
       * @since 3.0.0
       */
      do_action( 'ucmm_after_settings_banner' );
      echo '</div>';

      echo '<div id="ucmm-settings-root"></div>';

    }

    /**
     * Output the settings header banner before all other admin notices.
     *
     * Hooked with PHP_INT_MIN: at the same priority, a notice of a plugin loaded earlier would come first.
     * WordPress moves the standard notices below .wp-header-end.
     *
     * @return void
     */
    public function ucmm_render_settings_banner() {
      static $ucmm_banner_rendered = false;

      if ( $ucmm_banner_rendered ) {
        return;
      }

      $ucmm_banner_rendered = true;

      echo '<div class="ucmm-settings-banner-wrap">';
      include_once UCMM_WPBRIGADE_DIR_PATH . 'includes/settings-banner.php';
      echo '</div><hr class="wp-header-end">';
    }

    /**
     * Fallback for the `react-jsx-runtime` script on WordPress older than 6.6.
     *
     * Defines window.ReactJSXRuntime (jsx, jsxs, Fragment) on top of
     * React.createElement, which is what the build expects from that script.
     *
     * @since 3.2.0
     * @return string JavaScript.
     */
    private function ucmm_get_jsx_runtime_fallback() {
      return 'window.ReactJSXRuntime = window.ReactJSXRuntime || ( function ( React ) {
	function create( type, config, maybeKey, isStatic ) {
		var props = {}, name, children = config ? config.children : undefined;
		for ( name in config ) {
			if ( Object.prototype.hasOwnProperty.call( config, name ) && "children" !== name ) {
				props[ name ] = config[ name ];
			}
		}
		if ( undefined !== maybeKey ) {
			props.key = maybeKey;
		}
		if ( undefined === children ) {
			return React.createElement( type, props );
		}
		if ( isStatic && Array.isArray( children ) ) {
			return React.createElement.apply( null, [ type, props ].concat( children ) );
		}
		return React.createElement( type, props, children );
	}
	return {
		Fragment: React.Fragment,
		jsx: function ( type, config, key ) { return create( type, config, key, false ); },
		jsxs: function ( type, config, key ) { return create( type, config, key, true ); }
	};
} )( window.React );';
    }

    /**
     * Enqueue React assets for the settings page
     *
     * @version 3.2.0
     * @return void
     */
    public function ucmm_enqueue_react_assets() {

      add_filter( 'admin_body_class', array( $this, 'ucmm_admin_body_class' ) );
      add_action( 'admin_notices', array( $this, 'ucmm_render_settings_banner' ), PHP_INT_MIN );

      $build_js = UCMM_WPBRIGADE_DIR_PATH . 'build/index.js';

      if ( ! file_exists( $build_js ) ) {
        add_action( 'ucmm_after_settings_banner', array( $this, 'ucmm_missing_build_notice' ) );
        return;
      }

      // Enqueue React build assets
      $asset_file = UCMM_WPBRIGADE_DIR_PATH . 'build/index.asset.php';
      $asset_data = file_exists( $asset_file ) ? require_once $asset_file : array( 'dependencies' => array(), 'version' => UCMM_WPBRIGADE_VERSION );

      // WordPress registers react-jsx-runtime from 6.6 only. Without it the bundle is
      // never printed and the settings screen is blank, so load a small fallback instead.
      $jsx_runtime_index = array_search( 'react-jsx-runtime', $asset_data['dependencies'], true );
      if ( false !== $jsx_runtime_index && ! wp_script_is( 'react-jsx-runtime', 'registered' ) ) {
        wp_register_script( 'ucmm-react-jsx-runtime', false, array( 'react' ), UCMM_WPBRIGADE_VERSION, true );
        wp_add_inline_script( 'ucmm-react-jsx-runtime', $this->ucmm_get_jsx_runtime_fallback() );
        $asset_data['dependencies'][ $jsx_runtime_index ] = 'ucmm-react-jsx-runtime';
      }

      wp_enqueue_script(
        'ucmm-react-settings',
        UCMM_WPBRIGADE_DIR_URL . 'build/index.js',
        $asset_data['dependencies'],
        $asset_data['version'],
        true
      );

      wp_enqueue_style(
        'ucmm-inter-font',
        UCMM_WPBRIGADE_DIR_URL . 'assets/css/inter.css',
        array(),
        UCMM_WPBRIGADE_VERSION
      );

      // Oswald is bundled locally; the sidebar uses it for headings.
      wp_enqueue_style(
        'ucmm-oswald-font',
        UCMM_WPBRIGADE_DIR_URL . 'assets/css/oswald.css',
        array(),
        UCMM_WPBRIGADE_VERSION
      );

      wp_enqueue_style(
        'ucmm-react-settings',
        UCMM_WPBRIGADE_DIR_URL . 'build/index.css',
        array( 'ucmm-inter-font', 'ucmm-oswald-font' ),
        $asset_data['version']
      );

      // The React app prints the Analytify MCP notice; its styles have their own file, loaded only when it shows.
      if ( self::ucmm_mcp_show_notice() ) {
        self::ucmm_enqueue_mcp_notice_assets( false );
      }

      // Localize script with admin data
      wp_localize_script(
        'ucmm-react-settings',
        'ucmmAdmin',
        array(
          'apiUrl' => rest_url(),
          'nonce'  => wp_create_nonce( 'wp_rest' ),
          'customizerUrl' => ucmm_wpbrigade_get_customizer_url(),
          'pluginUrl' => UCMM_WPBRIGADE_DIR_URL,
          'sidebar' => $this->ucmm_get_sidebar_data(),
          'mcp' => $this->ucmm_get_mcp_data(),
        )
      );

      wp_set_script_translations( 'ucmm-react-settings', 'ucmm-wpbrigade', UCMM_WPBRIGADE_DIR_PATH . 'languages' );
    }

    /**
     * Data the settings sidebar needs from PHP. Everything is checked on this site; nothing is sent anywhere.
     *
     * @since 3.2.0
     * @return array {
     *     @type bool  $show          Whether to render the sidebar. Filterable with `ucmm_show_sidebar`.
     *     @type array $activePlugins Product id => whether that plugin is already active, so it is not promoted.
     *     @type array $freeActive    Paid product id => whether its free plugin is active (card then links to Pro).
     * }
     */
    public function ucmm_get_sidebar_data() {

      if ( ! function_exists( 'is_plugin_active' ) ) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
      }

      // Product id (as used in src/sidebar/sidebarData.jsx) => plugin file.
      // Pro products are hidden only once their Pro plugin is active, so free users still see the upgrade.
      $products = array(
        'analytify'  => 'wp-analytify-pro/wp-analytify-pro.php',
        'loginpress' => 'loginpress-pro/loginpress-pro.php',
        'ssb'        => 'simple-social-buttons-pro/simple-social-buttons-pro.php',
        'rpt'        => 'related-posts-thumbnails/related-posts-thumbnails.php',
      );

      $active = array();
      foreach ( $products as $id => $file ) {
        $active[ $id ] = is_plugin_active( $file );
      }

      // Free plugins of the paid products: until one is active its card links to the free plugin, then to Pro.
      $free_products = array(
        'analytify'  => 'wp-analytify/wp-analytify.php',
        'loginpress' => 'loginpress/loginpress.php',
        'ssb'        => 'simple-social-buttons/simple-social-buttons.php',
      );

      $free_active = array();
      foreach ( $free_products as $id => $file ) {
        $free_active[ $id ] = (bool) is_plugin_active( $file );
      }

      return array(
        /**
         * Filters whether the promotional sidebar shows on the Under Construction settings page.
         *
         * @since 3.2.0
         * @param bool $show Default true.
         */
        'show'          => (bool) apply_filters( 'ucmm_show_sidebar', true ),
        'activePlugins' => $active,
        'freeActive'    => $free_active,
      );
    }

    /**
     * Analytify MCP promotion data for the settings screen (sidebar card and notice).
     *
     * @return array {
     *     @type string $sidebarUrl Analytify MCP landing page URL for the sidebar card.
     *     @type string $imagesUrl  Base URL of the MCP logo and AI app icons.
     *     @type array  $notice     show (bool), url and dismissUrl for the settings notice.
     * }
     */
    public function ucmm_get_mcp_data() {

      $show_notice = self::ucmm_mcp_show_notice();

      // Same URL as wp_nonce_url(), without its HTML-encoded "&amp;" (React sets the href as plain text).
      $dismiss_url = add_query_arg(
        array(
          'ucmm_mcp_notice_dismiss' => '1',
          '_wpnonce'                => wp_create_nonce( 'ucmm-mcp-notice' ),
        ),
        admin_url( 'admin.php?page=ucmm_settings' )
      );

      return array(
        'sidebarUrl' => esc_url_raw( ucmm_get_analytify_mcp_url( 'sidebar' ) ),
        'imagesUrl'  => esc_url_raw( UCMM_WPBRIGADE_DIR_URL . 'img/mcp/' ),
        'notice'     => array(
          'show'       => $show_notice,
          'url'        => esc_url_raw( ucmm_get_analytify_mcp_url( 'notice' ) ),
          'dismissUrl' => $show_notice ? esc_url_raw( $dismiss_url ) : '',
        ),
      );
    }

    /**
     * Dismiss the Analytify MCP settings notice for the current user.
     *
     * @return void
     */
    public function ucmm_mcp_notice_dismissal() {

      if ( ! isset( $_GET['ucmm_mcp_notice_dismiss'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce checked below.
        return;
      }

      check_admin_referer( 'ucmm-mcp-notice' );

      if ( ! current_user_can( 'manage_options' ) ) {
        return;
      }

      update_user_meta( get_current_user_id(), 'ucmm_mcp_notice_dismissed', time() );

      wp_safe_redirect( remove_query_arg( array( 'ucmm_mcp_notice_dismiss', '_wpnonce' ) ) );
      exit;
    }

    /**
     * Whether the Analytify MCP notice should be displayed to the current user.
     *
     * @return bool
     */
    public static function ucmm_mcp_show_notice() {
      return current_user_can( 'manage_options' )
        && ! get_user_meta( get_current_user_id(), 'ucmm_mcp_notice_dismissed', true )
        && 'under-construction-maintenance-mode' === wpbrigade_analytify_mcp_notice_owner();
    }

    /**
     * Dismiss the Analytify MCP notice for the current user (Ajax, from the × of the notice).
     *
     * @return void
     */
    public function ucmm_mcp_notice_ajax_dismiss() {

      check_ajax_referer( 'ucmm-mcp-notice' );

      if ( ! current_user_can( 'manage_options' ) ) {
        wp_send_json_error( null, 403 );
      }

      update_user_meta( get_current_user_id(), 'ucmm_mcp_notice_dismissed', time() );

      wp_send_json_success();
    }

    /**
     * Show the Analytify MCP notice at the top of every other admin page as well.
     *
     * Runs once per admin page, before anything is enqueued or printed. Nothing more is
     * hooked, enqueued or printed unless UCMM is the plugin that shows the notice
     * (see wpbrigade-analytify-mcp-coordinator.php) and the user has not dismissed it.
     *
     * @param WP_Screen $screen Current admin screen.
     * @return void
     */
    public function ucmm_mcp_maybe_show_everywhere( $screen ) {

      if ( ! $screen instanceof WP_Screen || is_network_admin() || is_user_admin() || ( defined( 'IFRAME_REQUEST' ) && IFRAME_REQUEST ) ) {
        return;
      }

      // The settings screen prints its own (React) copy; the block editor has no room for it.
      if ( 'toplevel_page_ucmm_settings' === $screen->id || $screen->is_block_editor() || ( function_exists( 'wpbrigade_analytify_mcp_notice_skip_page' ) && wpbrigade_analytify_mcp_notice_skip_page() ) || ! self::ucmm_mcp_show_notice() ) {
        return;
      }

      // First among the admin notices, below Screen Options. Screens that strip admin_notices
      // (SSB, for one) still get it: the last in_admin_header callback prints it there instead.
      add_action( 'admin_notices', array( __CLASS__, 'ucmm_render_mcp_global_notice' ), 1 );
      add_action(
        'in_admin_header',
        static function () {
          if ( ! has_action( 'admin_notices', array( __CLASS__, 'ucmm_render_mcp_global_notice' ) ) ) {
            call_user_func( array( __CLASS__, 'ucmm_render_mcp_global_notice' ) );
          }
        },
        PHP_INT_MAX
      );
      add_action(
        'admin_enqueue_scripts',
        static function () {
          self::ucmm_enqueue_mcp_notice_assets( true );
        }
      );
    }

    /**
     * Analytify MCP notice styles (with the plugin's local fonts), and the script of the PHP copy:
     * the React copy on the settings screen animates itself.
     *
     * @param bool $with_script Whether to enqueue the typing and dismissal script.
     * @return void
     */
    public static function ucmm_enqueue_mcp_notice_assets( $with_script ) {

      wp_enqueue_style( 'ucmm-inter-font', UCMM_WPBRIGADE_DIR_URL . 'assets/css/inter.css', array(), UCMM_WPBRIGADE_VERSION );
      wp_enqueue_style( 'ucmm-oswald-font', UCMM_WPBRIGADE_DIR_URL . 'assets/css/oswald.css', array(), UCMM_WPBRIGADE_VERSION );
      wp_enqueue_style( 'ucmm-mcp-notice', UCMM_WPBRIGADE_DIR_URL . 'assets/css/analytify-mcp-notice.css', array( 'ucmm-inter-font', 'ucmm-oswald-font' ), UCMM_WPBRIGADE_VERSION );

      if ( $with_script ) {
        wp_enqueue_script( 'ucmm-mcp-notice', UCMM_WPBRIGADE_DIR_URL . 'assets/js/analytify-mcp-notice.js', array(), UCMM_WPBRIGADE_VERSION, true );
      }
    }

    /**
     * Analytify MCP notice at the top of every other admin page, below the admin bar.
     *
     * Same markup as the React copy (src/McpNotice.jsx); assets/js/analytify-mcp-notice.js types the questions.
     *
     * @return void
     */
    public static function ucmm_render_mcp_global_notice() {

      $images_url  = UCMM_WPBRIGADE_DIR_URL . 'img/mcp/';
      $questions   = array(
        __( 'Which pages lost traffic this week?', 'ucmm-wpbrigade' ),
        __( 'Where do my buyers come from?', 'ucmm-wpbrigade' ),
        __( 'Which posts gained the most views?', 'ucmm-wpbrigade' ),
        __( 'How did my site do in the last 7 days?', 'ucmm-wpbrigade' ),
      );
      $dismiss_url = wp_nonce_url( add_query_arg( 'ucmm_mcp_notice_dismiss', '1' ), 'ucmm-mcp-notice' );
      $arrow_path  = 'M5.38423 0.417969L7.75308 2.77566C8.49996 3.52254 8.86782 3.89041 8.86782 4.35303C8.86782 4.81565 8.49996 5.18909 7.75308 5.9304L5.38981 8.29924M0.41803 4.3586H8.68946';
      $arrow       = static function ( $class_name = '' ) use ( $arrow_path ) {
        ?>
        <svg<?php echo $class_name ? ' class="' . esc_attr( $class_name ) . '"' : ''; ?> width="14" height="13.1" viewBox="0 0 9.3 8.72" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="<?php echo esc_attr( $arrow_path ); ?>" stroke="currentColor" stroke-width="0.836061" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <?php
      };
      ?>
      <div class="ucmm-mcp-notice-global" data-mcp-notice-box="ucmm">
        <div class="ucmm-mcp-notice">
          <section class="ucmm-mcp-notice__bar" aria-label="<?php esc_attr_e( 'Analytify MCP announcement', 'ucmm-wpbrigade' ); ?>" data-ucmm-mcp-notice data-mcp-dismiss-action="ucmm_mcp_notice_dismiss">
            <span class="ucmm-mcp-notice__logo">
              <img src="<?php echo esc_url( $images_url . 'analytify-icon.svg' ); ?>" alt="<?php esc_attr_e( 'Analytify', 'ucmm-wpbrigade' ); ?>" width="34" height="34">
              <span class="ucmm-mcp-logo-badge" aria-hidden="true">MCP</span>
            </span>
            <?php
            // No whitespace between the parts of the line: the React copy has none.
            echo '<p class="ucmm-mcp-notice__intro">'
              . '<span class="ucmm-mcp-notice__pill">' . esc_html__( 'NEW', 'ucmm-wpbrigade' ) . '</span>'
              . '<strong class="ucmm-mcp-notice__title">' . esc_html__( 'Analytify MCP', 'ucmm-wpbrigade' ) . '</strong>'
              . '<span class="ucmm-mcp-notice__divider" aria-hidden="true"></span>'
              . '<span class="ucmm-mcp-notice__tagline">' . esc_html__( 'Just Ask Your Google Analytics:', 'ucmm-wpbrigade' ) . '</span>'
              . '</p>';
            ?>
            <div class="ucmm-mcp-notice__field" aria-hidden="true">
              <?php
              echo '<span class="ucmm-mcp-notice__typed"><span data-mcp-typed>' . esc_html( $questions[0] ) . '</span>'
                . '<span class="ucmm-mcp-notice__caret" data-mcp-caret>&#9613;</span></span>';
              ?>
              <?php foreach ( $questions as $question ) : ?>
                <span class="ucmm-mcp-notice__prompt" data-mcp-prompt><?php echo esc_html( $question ); ?></span>
              <?php endforeach; ?>
              <span class="ucmm-mcp-notice__send"><?php $arrow( 'ucmm-mcp-notice__send-arrow' ); ?></span>
            </div>
            <span class="screen-reader-text"><?php esc_html_e( 'Example question: Which pages lost traffic this week?', 'ucmm-wpbrigade' ); ?></span>
            <span class="ucmm-mcp-notice__apps">
              <span class="ucmm-mcp-apps" role="img" aria-label="<?php esc_attr_e( 'Works with Claude, ChatGPT and other AI apps', 'ucmm-wpbrigade' ); ?>">
                <img src="<?php echo esc_url( $images_url . 'mcp-ai-models.png' ); ?>" alt="" width="61" height="25" decoding="async">
              </span>
              <span class="ucmm-mcp-notice__apps-text"><?php esc_html_e( 'In Your AI App', 'ucmm-wpbrigade' ); ?></span>
            </span>
            <a class="ucmm-mcp-notice__link" href="<?php echo esc_url( ucmm_get_analytify_mcp_url( 'notice' ) ); ?>" target="_blank" rel="noopener noreferrer">
              <?php esc_html_e( 'See How It Works', 'ucmm-wpbrigade' ); ?>
              <span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'ucmm-wpbrigade' ); ?></span>
              <?php $arrow(); ?>
            </a>
            <a class="ucmm-mcp-notice__dismiss" href="<?php echo esc_url( $dismiss_url ); ?>" aria-label="<?php esc_attr_e( 'Dismiss Analytify MCP notice', 'ucmm-wpbrigade' ); ?>">
              <span aria-hidden="true">&times;</span>
            </a>
          </section>
        </div>
      </div>
      <?php
    }

    /**
     * Register shared admin assets for the Help page.
     *
     * @return void
     * @since 3.1.0
     */
    public function ucmm_enqueue_help_page_assets() {
      add_filter( 'admin_body_class', array( $this, 'ucmm_admin_body_class' ) );
      add_action( 'admin_notices', array( $this, 'ucmm_render_settings_banner' ), PHP_INT_MIN );
    }

    /**
     * Shared body class for UCMM admin screens (Settings, Help).
     *
     * @param string $classes Space-separated admin body classes.
     * @return string
     * @since 3.1.0
     */
    public function ucmm_admin_body_class( $classes ) {
      return $classes . ' ucmm-admin-page';
    }

    /**
     * Warn when the React settings build is missing.
     *
     * @return void
     */
    public function ucmm_missing_build_notice() {
      echo '<div class="notice notice-error"><p>';
      echo esc_html__(
        'Under Construction settings UI could not load because build/index.js is missing.
        Run npm install && npm run build in the plugin directory.',
        'ucmm-wpbrigade'
      );
      echo '</p></div>';
    }




    /**
     * get info
     * @since 1.0.5
     * @version 3.1.0
     */
    public function ucmm_help_page() {

		include_once UCMM_WPBRIGADE_DIR_PATH . 'classes/ucmm-logs.php';

		$support_text = sprintf(
			/* translators: 1: opening anchor tag, 2: closing anchor tag */
			__( 'Free support is available on the %1$splugin support forums%2$s.', 'ucmm-wpbrigade' ),
			'<a href="https://wordpress.org/support/plugin/under-construction-maintenance-mode/" target="_blank" rel="noopener noreferrer">',
			'</a>'
		);

		$bug_report_text = sprintf(
			/* translators: %s: link to contact page */
			__( 'Found a bug or have a feature request? Please submit an issue %s!', 'ucmm-wpbrigade' ),
			'<a href="https://wpbrigade.com/contact/" target="_blank" rel="noopener noreferrer">' . esc_html__( 'here', 'ucmm-wpbrigade' ) . '</a>'
		);

		$description = wp_kses_post( $support_text . '<br>' . $bug_report_text );
		?>
		<div class="wrap ucmm-wpbrigade">
			<div class="wpbr-tabs-wrapper">
				<div id="ucmm_wpbrigade_setting" class="ucmm-wpbrigade-help-page">
					<div class="ucmm-settings-card">
						<div class="ucmm-settings-card-header">
							<div class="ucmm-settings-title-row">
								<h3><?php esc_html_e( 'Help & Troubleshooting', 'ucmm-wpbrigade' ); ?></h3>
							</div>
							<p class="ucmm-settings-card-description">
								<?php echo $description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses_post above. ?>
							</p>
						</div>
						<div class="ucmm-help-sysinfo">
							<div class="ucmm-help-sysinfo__box">
								<button
									type="button"
									class="ucmm-help-sysinfo-copy"
									aria-label="<?php esc_attr_e( 'Copy system info', 'ucmm-wpbrigade' ); ?>"
									aria-describedby="ucmm-help-sysinfo-copy-tooltip"
								>
									<span
										id="ucmm-help-sysinfo-copy-tooltip"
										class="ucmm-help-sysinfo-copy__tooltip"
										role="tooltip"
									><?php esc_html_e( 'Copy', 'ucmm-wpbrigade' ); ?></span>
									<span class="ucmm-help-sysinfo-copy__icon" aria-hidden="true">
										<svg width="20" height="20" viewBox="0 0 20 20" fill="none">
											<path fill="#646970" d="M12.668 10.667c0-.71 0-1.204-.031-1.588a2.4 2.4 0 0 0-.113-.615l-.055-.13a1.84 1.84 0 0 0-.676-.731l-.127-.072c-.158-.08-.37-.137-.745-.168-.384-.031-.877-.031-1.588-.031H6.5c-.711 0-1.204 0-1.588.031a2.4 2.4 0 0 0-.615.113l-.13.055a1.84 1.84 0 0 0-.731.676l-.07.127c-.081.158-.138.37-.169.745-.031.384-.032.877-.032 1.588V13.5c0 .711 0 1.204.032 1.588.031.376.088.587.168.745l.07.126c.177.288.43.522.732.676l.13.056c.144.052.333.089.615.112.384.031.877.032 1.588.032h2.833c.71 0 1.204 0 1.588-.032.376-.031.587-.088.745-.168l.127-.07c.287-.177.522-.43.676-.732l.055-.13c.052-.144.09-.333.113-.615.031-.384.031-.877.031-1.588zm1.33 1.998c.455-.002.803-.005 1.09-.028.376-.031.587-.088.745-.168l.126-.071c.288-.177.522-.43.676-.732l.056-.13a2.4 2.4 0 0 0 .112-.615c.031-.384.032-.877.032-1.588V6.5c0-.711 0-1.204-.032-1.588a2.4 2.4 0 0 0-.112-.615l-.056-.13a1.84 1.84 0 0 0-.676-.731l-.126-.07c-.158-.081-.37-.138-.745-.169-.384-.031-.877-.032-1.588-.032h-2.833c-.71 0-1.204.001-1.588.032-.282.023-.471.06-.615.112l-.13.056a1.84 1.84 0 0 0-.731.676l-.072.126c-.08.158-.137.37-.168.745-.023.287-.027.635-.029 1.09h1.999c.689 0 1.246 0 1.696.036.458.038.865.117 1.242.309l.217.122c.496.304.9.74 1.165 1.26l.067.143c.144.337.21.698.242 1.099.037.45.036 1.007.036 1.696zm4.167-3.332c0 .689 0 1.246-.036 1.696-.033.401-.098.762-.242 1.099l-.067.143c-.265.52-.67.956-1.165 1.26l-.219.122c-.376.192-.782.271-1.24.309-.337.027-.734.031-1.2.033-.003.467-.007.864-.034 1.201-.033.401-.098.762-.242 1.098l-.067.142c-.265.522-.669.958-1.165 1.262l-.217.122c-.377.192-.784.271-1.242.309-.45.037-1.007.036-1.696.036H6.5c-.69 0-1.246 0-1.696-.036-.4-.033-.762-.098-1.098-.242l-.143-.067a3.17 3.17 0 0 1-1.261-1.165l-.122-.219c-.192-.376-.271-.782-.309-1.24-.037-.45-.036-1.007-.036-1.696v-2.833c0-.689 0-1.246.036-1.696.038-.458.117-.865.309-1.242l.122-.217c.304-.496.74-.9 1.261-1.165l.143-.067c.336-.144.697-.21 1.098-.242.337-.027.733-.032 1.2-.034.002-.467.007-.863.034-1.2.037-.458.117-.864.309-1.24l.122-.22c.304-.495.74-.899 1.26-1.164l.143-.067c.337-.144.698-.21 1.099-.242.45-.037 1.007-.036 1.696-.036H13.5c.69 0 1.246 0 1.696.036.458.038.864.117 1.24.309l.22.122c.495.304.899.74 1.164 1.261l.067.143c.144.336.21.697.242 1.098.037.45.036 1.007.036 1.696z"/>
										</svg>
									</span>
								</button>
								<textarea class="ucmm-help-sysinfo__textarea" rows="25" readonly><?php echo esc_textarea( Uccm_Logs_Info::get_sysinfo() ); ?></textarea>
							</div>
						</div>
						<div class="ucmm-settings-actions">
							<input
								type="button"
								class="ucmm-button-primary ucmm-wpbrigade-log-file"
								value="<?php esc_attr_e( 'Download Log File', 'ucmm-wpbrigade' ); ?>"
							/>
							<span class="ucmm-log-file-sniper" aria-hidden="true">
								<img src="<?php echo esc_url( admin_url( 'images/wpspin_light.gif' ) ); ?>" alt="" />
							</span>
							<div
								class="ucmm-notice ucmm-notice--inline ucmm-notice-success ucmm-log-file-text"
								aria-live="polite"
								aria-hidden="true"
							>
								<p><?php esc_html_e( 'Under Construction Log File Downloaded Successfully!', 'ucmm-wpbrigade' ); ?></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
    }
    /**
     * call back function of download help ajax
     * @since 1.0.5
     * @version 3.1.0
     */
     public function download_help(){

       check_ajax_referer( 'ucmm_help_nonce', 'help_nonce' );

       if ( ! current_user_can( 'manage_options' ) ) {
         wp_die( 'error' );
       }

       include_once UCMM_WPBRIGADE_DIR_PATH . 'classes/ucmm-logs.php';
       echo Uccm_Logs_Info::get_sysinfo();
       wp_die();
     }
}



}
