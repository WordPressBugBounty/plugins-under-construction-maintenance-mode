<?php
/**
 * Plugin Name: Under Construction & Maintenance Mode
 * Plugin URI: https://wpbrigade.com/wordpress/plugins/under-construction-maintenance-mode/?utm_source=ucmm-org&utm_medium=plugin-url-link
 * Description: This plugin will Display an Under Construction, Maintenance Mode or Coming Soon landing Page that takes 5 seconds to setup, while you're doing maintenance work on your site.
 * Version: 3.2.1
 * Author: WPBrigade
 * Author URI: https://www.WPBrigade.com/?utm_source=ucmm-org&utm_medium=author-url-link
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * License: GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: ucmm-wpbrigade
 * Domain Path: /languages
 * GitHub Plugin URI: https://github.com/WPBrigade/under-construction-maintenance-mode
 *
 * @package ucmm-wpbrigade
 * @category Core
 * @author WPBrigade
 */

defined( 'ABSPATH' ) || exit;

/**
 * UnderConstruction main class.
 */

if ( ! function_exists( 'ucmm_wpb50659630' ) ) {
	/**
	 * Create a helper function for easy SDK access.
	 *
	 * @return mixed
	 */
	function ucmm_wpb50659630() {
		global $ucmm_wpb50659630;

		if ( ! isset( $ucmm_wpb50659630 ) || ! is_array( $ucmm_wpb50659630 ) ) {
			require_once __DIR__ . '/lib/wpb-sdk/start.php';

			/**
			 * Initialize WPB SDK.
			 *
			 * @phpstan-ignore-next-line
			 */
			$ucmm_wpb50659630 = wpb_sdk_dynamic_init(
				array(
					'id'              => '1',
					'slug'            => 'under-construction-maintenance-mode',
					'type'            => 'plugin',
					'plugin_file'     => __FILE__,
					'sdk_views_dir'   => __DIR__ . '/lib/wpb-sdk/views',
					'public_key'      => '1|4aOA8EuyIN4pi2miMvC23LLpnHbBZFNki9R9pVmwd673d3c8',
					'secret_key'      => 'sk_b36c525848fee035',
					'is_premium'      => false,
					'has_addons'      => false,
					'has_paid_plans'  => false,
					'optin_user_meta' => array(
						'token'          => '_ucmm_verification_token',
						'email_verified' => '_ucmm_email_verified',
					),
					'optin'           => array(
						'option_name'       => '_ucmm_optin',
						'settings_page'     => 'ucmm_settings',
						'optin_page'        => 'ucmm-optin',
						'verify_query_args' => array(
							'under-construction-maintenance-mode_optin_verify',
							'ucmm_optin_verify',
						),
						'ajax_prefix'       => 'ucmm',
						'product_name'      => 'Under Construction & Maintenance Mode',
					),
					'telemetry'       => array(
						'optout_submit_key' => 'ucmm-submit-optout',
					),
					'menu'            => array(
						'slug'    => 'under-construction-maintenance-mode',
						'account' => false,
						'support' => false,
					),
					'settings'        => array(
						'ucmm_wpbrigade_setting'       => '',
						'ucmm_wpbrigade_customization' => '',
						'_ucmm_optin'                  => '',
						'wpb_sdk_under-construction-maintenance-mode' => '',
						'wpb_sdk_under-construction-maintenance-mode_fallback_verify_token' => '',
						'wpb_sdk_under-construction-maintenance-mode_initial_log_sent' => '',
					),
				)
			);
		}

		return $ucmm_wpb50659630;
	}

	ucmm_wpb50659630();
	do_action( 'ucmm_wpb50659630_loaded' );
}


if ( ! class_exists( 'UCMM_WPBrigade' ) ) :

	class UCMM_WPBrigade {

		/**
		 * @var string
		 */
		public $version = '3.2.1';

		/**
		 * @var array
		 * @since 1.0.5
		 */
		public $ucmm_settings;

		/**
		 * @var array
		 * @since 1.0.6
		 */
		public $ucmm_customize_settings;

		public function __construct() {

			$this->define_constants();
			$this->_hooks();
			$this->includes();
		}

		public function define_constants() {

			$this->define( 'UCMM_WPBRIGADE_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
			$this->define( 'UCMM_WPBRIGADE_DIR_PATH', plugin_dir_path( __FILE__ ) );
			$this->define( 'UCMM_WPBRIGADE_DIR_URL', plugin_dir_url( __FILE__ ) );
			$this->define( 'UCMM_WPBRIGADE_ROOT_PATH', __DIR__ . '/' );
			$this->define( 'UCMM_WPBRIGADE_VERSION', $this->version );
			$this->define( 'UCMM_WPBRIGADE_FEEDBACK_SERVER', 'https://wpbrigade.com/' );
			$this->define( 'UCMM_WPBRIGADE_MAIN_FILE', 'under-construction-maintenance-mode.php' );
			// Picker ID for the site's front page, which may be the latest posts and have no page ID.
			$this->define( 'UCMM_WPBRIGADE_FRONT_PAGE_ID', -1 );
		}

		/**
		 * Define all the hooks.
		 *
		 * @since 1.0.0
		 * @version 1.4.0
		 */
		public function _hooks() {

			register_activation_hook( __FILE__, array( $this, 'ucmm_activation' ) );
			register_deactivation_hook( __FILE__, array( $this, 'ucmm_deactivation' ) );

			add_action( 'init', array( $this, 'ucmm_redirect_customizer' ) );
			add_action( 'init', array( $this, 'ucmm_set_setting' ) );
			add_action( 'admin_enqueue_scripts', array( $this, 'ucmm_admin_scripts' ) );
			add_action( 'wp', array( $this, 'ucmm_parse_request' ), 10, 1 );
			add_filter( 'rest_pre_dispatch', array( $this, 'ucmm_rest_maintenance_gate' ), 10, 3 );
			add_action( 'rest_api_init', array( $this, 'ucmm_register_rest_post_type_query_filters' ) );
			add_filter( 'rest_post_search_query', array( $this, 'ucmm_rest_hide_specific_pages' ) );
			add_filter( 'rest_comment_query', array( $this, 'ucmm_rest_hide_specific_pages_comments' ) );
			add_filter( 'rest_attachment_query', array( $this, 'ucmm_rest_hide_specific_pages_media' ) );
			add_filter( 'oembed_request_post_id', array( $this, 'ucmm_rest_hide_specific_page_oembed' ) );

			add_action( 'customize_controls_enqueue_scripts', array( $this, 'ucmm_customizer_js' ) );
			add_action( 'admin_bar_menu', array( $this, 'ucmm_admin_top_menu' ), 100 );
			add_action( 'admin_footer', array( $this, 'ucmm_admin_css' ), 11 );

			add_action( 'admin_init', array( $this, 'redirect_optin' ) );
			// After UCMM_WPBrigade_Setting registers ucmm_settings (includes() runs after _hooks()).
			add_action( 'admin_menu', array( $this, 'register_ucmm_optin_page' ), 20 );
			add_action( 'wp_wpb_sdk_after_uninstall', array( $this, 'plugin_uninstallation' ) );
		}

		/**
		 * Summary of register_ucmm_optin_page
		 *
		 * @since 1.5.4
		 */
		public function register_ucmm_optin_page() {
			add_submenu_page(
				'ucmm_settings',
				__( 'Activate', 'ucmm-wpbrigade' ),
				' ',
				'manage_options',
				'ucmm-optin',
				array( $this, 'ucmm_render_optin_page' )
			);

			// Hide the blank menu item; the page stays reachable by URL for the opt-in redirect.
			// Not removed on the page itself, so WordPress can still read its admin title there; CSS hides it instead.
			$current_page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only menu check.
			if ( 'ucmm-optin' !== $current_page ) {
				remove_submenu_page( 'ucmm_settings', 'ucmm-optin' );
			} else {
				add_action( 'admin_head', array( $this, 'ucmm_hide_optin_menu_item' ) );
			}
		}

		/**
		 * Hides the blank opt-in menu item while the opt-in page is open.
		 *
		 * @since 3.2.0
		 */
		public function ucmm_hide_optin_menu_item() {
			echo '<style>#adminmenu a[href="admin.php?page=ucmm-optin"]{display:none}#adminmenu li:has(> a[href="admin.php?page=ucmm-optin"]){display:none}</style>';
		}

		/**
		 * Summary of ucmm_render_optin_page
		 *
		 * @since 1.5.4
		 */
		public function ucmm_render_optin_page() {
			if ( function_exists( 'wpb_sdk_render_optin_form' ) ) {
				wpb_sdk_render_optin_form( 'under-construction-maintenance-mode' );
			}
		}

		/**
		 * This function is triggered when the plugin is uninstalled.
		 *
		 * @since 2.1.0
		 */
		public function plugin_uninstallation( $slug = '' ) {
			if ( 'under-construction-maintenance-mode' !== $slug ) {
				return;
			}
			include_once UCMM_WPBRIGADE_DIR_PATH . 'includes/uninstall.php';
		}

		/**
		 * Summary of redirect_optin
		 *
		 * @since 1.5.4
		 */
		public function redirect_optin() {
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			$page     = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['page'] ) ) : '';
			$decision = function_exists( 'wpb_sdk_get_optin_decision' )
				? wpb_sdk_get_optin_decision( 'under-construction-maintenance-mode' )
				: (string) get_option( '_ucmm_optin', '' );

			if (
				$page
				&& in_array( $page, array( 'ucmm_settings', 'under-construction-maintenance-mode' ), true )
				&& '' === $decision
			) {
				$page_redirect = 'ucmm_settings' === $page ? 'ucmm_settings' : 'under-construction-maintenance-mode';
				wp_safe_redirect(
					admin_url( 'admin.php?page=ucmm-optin&redirect-page=' . rawurlencode( $page_redirect ) )
				);
				exit;
			}

			if (
				(
					function_exists( 'wpb_sdk_should_redirect_from_optin_page' )
						? wpb_sdk_should_redirect_from_optin_page( 'under-construction-maintenance-mode' )
						: ( 'yes' === $decision )
				)
				&& 'ucmm-optin' === $page
			) {
				wp_safe_redirect( admin_url( 'admin.php?page=ucmm_settings' ) );
				exit;
			}
		}

		/**
		 * Includes all the necessary PHP files
		 *
		 * @version 3.1.0
		 */
		public function includes() {

			include_once UCMM_WPBRIGADE_DIR_PATH . 'classes/customizer.php';
			$GLOBALS['ucmm_wpbrigade_entities'] = new UCMM_WPBrigade_Entities();
			include_once UCMM_WPBRIGADE_DIR_PATH . 'classes/ucmm-wpbrigade-setup.php';
			$GLOBALS['ucmm_wpbrigade_setting'] = new UCMM_WPBrigade_Setting();
			include_once UCMM_WPBRIGADE_DIR_PATH . 'classes/plugin-meta.php';
			include_once UCMM_WPBRIGADE_DIR_PATH . 'classes/ucmm-rest-api.php';
		}

		public function ucmm_activation() {

			/*Activation Plugin*/
			$this::ucmm_remove_cache();
		}

		public function ucmm_deactivation() {

			/*Deactivation Plugin*/
			$this::ucmm_remove_cache();
		}

		public static function ucmm_remove_cache() {

			global $file_prefix;
			if ( function_exists( 'w3tc_pgcache_flush' ) ) {
				w3tc_pgcache_flush();
			}
			if ( function_exists( 'wp_cache_clean_cache' ) ) {
				wp_cache_clean_cache( $file_prefix, true );
			}
		}

		public function ucmm_redirect_customizer() {

			if ( ! empty( $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$page = sanitize_text_field( wp_unslash( $_GET['page'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				if ( 'under-construction-maintenance-mode' === $page ) {
					wp_safe_redirect( ucmm_wpbrigade_get_customizer_url() );
					exit;
				}
			}

			$plugin_dir = dirname( plugin_basename( __FILE__ ) );
			load_plugin_textdomain( 'ucmm-wpbrigade', false, $plugin_dir . '/languages/' );
		}

		/**
		 * Time Remaining.
		 *
		 * @since 1.0.6
		 */
		public function is_ucmm_time() {
			$ucmm_now            = time();
			$schedule_start      = isset( $this->ucmm_customize_settings['ucmm_schedule_start'] ) ? $this->ucmm_customize_settings['ucmm_schedule_start'] : null;
			$ucmm_schedule_start = ucmm_wpbrigade_schedule_to_timestamp( $schedule_start );
			$schedule_end        = isset( $this->ucmm_customize_settings['ucmm_schedule_end'] ) ? $this->ucmm_customize_settings['ucmm_schedule_end'] : null;
			$ucmm_schedule_end   = ucmm_wpbrigade_schedule_to_timestamp( $schedule_end );

			if ( false === $ucmm_schedule_start || false === $ucmm_schedule_end ) {
				return false;
			}

			if ( $ucmm_now > $ucmm_schedule_start && $ucmm_now <= $ucmm_schedule_end ) {
				return true;
			}

			return false;
		}

		/**
		 * Check manual function to check if user has manually turned on ucmm mode or not
		 *
		 * @return bool
		 * @since 1.1.0
		 * @version 3.1.0
		 */
		private function ucmm_check_manual() {
			$ucmm_settings = get_option( 'ucmm_wpbrigade_setting' );

			return isset( $ucmm_settings['ucmm-status'] ) && 'on' === $ucmm_settings['ucmm-status'];
		}

		/**
		 * Check schedule function to check if user has scheduled mode turned on or not
		 *
		 * @return bool
		 * @since 1.1.0
		 * @version 3.1.0
		 */
		private function ucmm_check_schedule() {
			$ucmm_customizer_settings = get_option( 'ucmm_wpbrigade_customization' );
			$is_schedule_checked      = isset( $ucmm_customizer_settings['ucmm_schedule_show_end_time'] )
				? $ucmm_customizer_settings['ucmm_schedule_show_end_time']
				: false;

			if ( $is_schedule_checked ) {
				return true;
			}

			return false;
		}

		/**
		 * Whether the current user role is subject to maintenance mode.
		 *
		 * @param array       $ucmm_settings     Plugin settings.
		 * @param string|bool $current_user_role Current role slug.
		 * @return bool
		 * @since 3.1.0
		 */
		private function ucmm_is_visitor_subject_to_maintenance( $ucmm_settings, $current_user_role ) {
			return ! isset( $ucmm_settings['ucmm-enable'][ 'ucmm-wpbrigade_role_' . $current_user_role ] );
		}

		/**
		 * Whether the request is the UCMM customizer preview frame.
		 *
		 * @return bool
		 * @since 3.1.0
		 */
		private function ucmm_is_customizer_preview_request() {
			global $wp_customize;

			return isset( $wp_customize ) && isset( $_GET['watch'] ) && 'ucmm-customizer' === $_GET['watch'];
		}

		/**
		 * Evaluate manual/schedule rules and render maintenance when matched.
		 *
		 * @return void
		 * @since 3.1.0
		 */
		private function ucmm_maybe_render_scheduled_maintenance() {
			if ( $this->ucmm_is_maintenance_active() ) {
				$this->ucmm_render_maintenance_page();
			}
		}

		/**
		 * Whether maintenance is currently armed (manual switch or active schedule window).
		 *
		 * @return bool
		 * @since 3.2.0
		 */
		private function ucmm_is_maintenance_active() {
			if ( $this->ucmm_check_manual() && false === $this->ucmm_check_schedule() ) {
				return true;
			}

			return $this->ucmm_check_schedule() && $this->is_ucmm_time();
		}

		/**
		 * Whether the current REST user must be blocked while maintenance is active.
		 *
		 * Logged-out visitors and non-exempt roles (e.g. subscriber, customer) are
		 * blocked, using the same role check as the HTML gate. Roles ticked under
		 * "Disable Mode For:" pass through.
		 *
		 * Users who can `edit_posts` always pass, even when their role is not ticked.
		 * The block editor, media library and settings screens need many REST reads
		 * (/users/me, /types, /settings, /posts?context=edit, /media…), so gating them
		 * would break wp-admin for Contributors and above. These users can already
		 * see the content in wp-admin, so REST access leaks nothing new.
		 *
		 * @return bool
		 * @since 3.2.0
		 */
		private function ucmm_is_rest_user_subject_to_maintenance() {
			if ( ! is_user_logged_in() ) {
				return true;
			}

			if ( current_user_can( 'edit_posts' ) ) {
				return false;
			}

			$current_user_role = current( wp_get_current_user()->roles );

			// Same normalized settings as the HTML gate (default and migrated role keys).
			return $this->ucmm_is_visitor_subject_to_maintenance( $this->ucmm_settings, $current_user_role );
		}

		/**
		 * Whether the current HTTP REST request must be gated by maintenance mode.
		 *
		 * Internal rest_do_request() calls during page renders are not gated.
		 *
		 * @return bool
		 * @since 3.2.0
		 */
		private function ucmm_is_rest_request_subject_to_maintenance() {
			return defined( 'REST_REQUEST' ) && REST_REQUEST
				&& $this->ucmm_is_rest_user_subject_to_maintenance()
				&& $this->ucmm_is_maintenance_active();
		}

		/**
		 * Page IDs selected in "Specific Pages" mode.
		 *
		 * @return int[]|null Selected page IDs, or null when "Enable On" is not "Specific Pages".
		 * @since 3.2.0
		 */
		private function ucmm_get_specific_page_ids() {
			$ucmm_settings = get_option( 'ucmm_wpbrigade_setting' );

			if ( ! isset( $ucmm_settings['ucmm-enable-on'] ) || 'specific-page' !== $ucmm_settings['ucmm-enable-on'] ) {
				return null;
			}

			return $this->ucmm_normalize_page_id_list( $ucmm_settings['ucmm-specific-pages'] ?? array() );
		}

		/**
		 * Post IDs to hide from the REST API in "Specific Pages" mode.
		 *
		 * The front page entry (UCMM_WPBRIGADE_FRONT_PAGE_ID) is not a post ID: it becomes the
		 * static front page's ID, or is dropped when the front page shows the latest posts.
		 * Passed on as -1, WP_Query's absint() would turn it into post ID 1.
		 *
		 * @return int[]|null Post IDs, or null when "Enable On" is not "Specific Pages".
		 * @since 3.2.1
		 */
		private function ucmm_get_rest_specific_page_ids() {
			$page_ids = $this->ucmm_get_specific_page_ids();

			if ( null === $page_ids || ! in_array( UCMM_WPBRIGADE_FRONT_PAGE_ID, $page_ids, true ) ) {
				return $page_ids;
			}

			$page_ids      = array_diff( $page_ids, array( UCMM_WPBRIGADE_FRONT_PAGE_ID ) );
			$front_page_id = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;

			if ( $front_page_id > 0 ) {
				$page_ids[] = $front_page_id;
			}

			return array_values( array_unique( $page_ids ) );
		}

		/**
		 * Block REST API requests from visitors subject to maintenance while it is active.
		 *
		 * REST requests are served on `parse_request` and exit before the `wp` hook,
		 * so the front-end gate never sees them. Without this, published posts, pages
		 * and the author list stay readable at /wp-json/ while the site is hidden.
		 *
		 * Who is gated: see ucmm_is_rest_user_subject_to_maintenance().
		 * In "Whole Site" mode all REST routes are gated except the allowed namespaces.
		 * In "Specific Pages" mode only the single-item routes (/wp/v2/pages/<id>, /wp/v2/posts/<id>,
		 * /wp/v2/<cpt>/<id>) of the selected items, plus /wp/v2/comments/<id> and /wp/v2/media/<id>
		 * routes that belong to them, are blocked here. Collections, search and oEmbed
		 * hide them via ucmm_rest_hide_specific_pages(), ucmm_rest_hide_specific_pages_comments(),
		 * ucmm_rest_hide_specific_pages_media() and ucmm_rest_hide_specific_page_oembed().
		 *
		 * @param mixed           $result  Response to replace the requested version with.
		 * @param WP_REST_Server  $server  Server instance.
		 * @param WP_REST_Request $request Request used to generate the response.
		 * @return mixed
		 * @since 3.2.0
		 */
		public function ucmm_rest_maintenance_gate( $result, $server, $request ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- WP hook signature.
			if ( null !== $result || ! $this->ucmm_is_rest_request_subject_to_maintenance() ) {
				return $result;
			}

			$route          = untrailingslashit( (string) $request->get_route() );
			$specific_pages = $this->ucmm_get_rest_specific_page_ids();

			if ( null !== $specific_pages ) {
				// rest_pre_dispatch runs before route matching, so the ID is read from the route itself.
				// Case-insensitive, like WordPress route matching. Covers /wp/v2/pages/<id>,
				// /wp/v2/posts/<id> and the single-item route of every selectable post type.
				foreach ( $this->ucmm_get_rest_post_type_bases() as $rest_base ) {
					if ( preg_match( '#^/' . preg_quote( $rest_base, '#' ) . '/(\d+)(?:/|$)#i', $route, $matches ) && in_array( (int) $matches[1], $specific_pages, true ) ) {
						return $this->ucmm_get_rest_maintenance_response();
					}
				}

				// Comments and media belong to a post: block them when that post is selected.
				if ( preg_match( '#^/wp/v2/comments/(\d+)(?:/|$)#i', $route, $matches ) ) {
					$comment = get_comment( (int) $matches[1] );
					if ( $comment && in_array( (int) $comment->comment_post_ID, $specific_pages, true ) ) {
						return $this->ucmm_get_rest_maintenance_response();
					}
				} elseif ( preg_match( '#^/wp/v2/media/(\d+)(?:/|$)#i', $route, $matches ) ) {
					$attachment = get_post( (int) $matches[1] );
					if ( $attachment && 'attachment' === $attachment->post_type && in_array( (int) $attachment->post_parent, $specific_pages, true ) ) {
						return $this->ucmm_get_rest_maintenance_response();
					}
				}

				return $result;
			}

			/**
			 * REST namespaces that stay reachable in "Whole Site" mode for visitors
			 * subject to maintenance.
			 *
			 * Add a namespace (e.g. 'contact-form-7/v1') when an excluded page needs it.
			 *
			 * @param string[] $namespaces Allowed namespaces without slashes at the ends.
			 * @since 3.2.0
			 */
			$allowed_namespaces = (array) apply_filters( 'ucmm_rest_allowed_namespaces', array( 'ucmm/v1' ) );

			foreach ( $allowed_namespaces as $namespace ) {
				$namespace = '/' . trim( (string) $namespace, '/' );
				if ( '/' !== $namespace && ( $route === $namespace || 0 === strpos( $route, $namespace . '/' ) ) ) {
					return $result;
				}
			}

			return $this->ucmm_get_rest_maintenance_response();
		}

		/**
		 * Post types whose REST endpoints hide the "Specific Pages" selection.
		 *
		 * Pages, posts and the types of the saved "Specific Pages" items are always
		 * included, so saved selections stay hidden even when the
		 * ucmm_selectable_post_types filter removes their type from the picker.
		 *
		 * @return string[] Post type names.
		 * @since 3.2.0
		 */
		private function ucmm_get_rest_hidden_post_types() {
			$saved_types = array();

			foreach ( (array) $this->ucmm_get_rest_specific_page_ids() as $page_id ) {
				$post_type = get_post_type( $page_id );
				if ( $post_type && 'attachment' !== $post_type ) {
					$saved_types[] = $post_type;
				}
			}

			$post_types = array_merge( array( 'post', 'page' ), array_keys( ucmm_wpbrigade_get_selectable_post_types() ), $saved_types );

			return array_values( array_unique( $post_types ) );
		}

		/**
		 * REST routes ("namespace/rest_base") of the post types in ucmm_get_rest_hidden_post_types().
		 *
		 * @return string[] e.g. 'wp/v2/pages', 'wp/v2/product'.
		 * @since 3.2.0
		 */
		private function ucmm_get_rest_post_type_bases() {
			$bases = array();

			foreach ( $this->ucmm_get_rest_hidden_post_types() as $post_type ) {
				$post_type_object = get_post_type_object( $post_type );

				if ( ! $post_type_object || empty( $post_type_object->show_in_rest ) ) {
					continue;
				}

				$namespace = ! empty( $post_type_object->rest_namespace ) ? $post_type_object->rest_namespace : 'wp/v2';
				$rest_base = ! empty( $post_type_object->rest_base ) ? $post_type_object->rest_base : $post_type;
				$bases[]   = trim( $namespace, '/' ) . '/' . trim( $rest_base, '/' );
			}

			return array_unique( $bases );
		}

		/**
		 * Hook ucmm_rest_hide_specific_pages() into the REST collection query of each post type.
		 *
		 * Runs on rest_api_init, after custom post types are registered on init.
		 *
		 * @since 3.2.0
		 */
		public function ucmm_register_rest_post_type_query_filters() {
			foreach ( $this->ucmm_get_rest_hidden_post_types() as $post_type ) {
				add_filter( "rest_{$post_type}_query", array( $this, 'ucmm_rest_hide_specific_pages' ) );
			}
		}

		/**
		 * Hide the "Specific Pages" selection from REST post type collections and search.
		 *
		 * Covers /wp/v2/pages, /wp/v2/posts, custom post type collections such as
		 * /wp/v2/product (including ?slug= and ?include=) and /wp/v2/search, so items
		 * under maintenance are not readable through list endpoints.
		 *
		 * @param array $args WP_Query arguments built for the REST request.
		 * @return array
		 * @since 3.2.0
		 */
		public function ucmm_rest_hide_specific_pages( $args ) {
			$specific_pages = $this->ucmm_get_rest_specific_page_ids();

			if ( empty( $specific_pages ) || ! $this->ucmm_is_rest_request_subject_to_maintenance() ) {
				return $args;
			}

			// WP_Query ignores post__not_in when post__in is set (?include=), so strip the IDs there too.
			if ( ! empty( $args['post__in'] ) ) {
				$post_in          = array_diff( array_map( 'intval', (array) $args['post__in'] ), $specific_pages );
				$args['post__in'] = empty( $post_in ) ? array( 0 ) : array_values( $post_in );
			}

			$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), $specific_pages );

			return $args;
		}

		/**
		 * Hide comments of the "Specific Pages" selection from /wp/v2/comments.
		 *
		 * @param array $args WP_Comment_Query arguments built for the REST request.
		 * @return array
		 * @since 3.2.0
		 */
		public function ucmm_rest_hide_specific_pages_comments( $args ) {
			$specific_pages = $this->ucmm_get_rest_specific_page_ids();

			if ( empty( $specific_pages ) || ! $this->ucmm_is_rest_request_subject_to_maintenance() ) {
				return $args;
			}

			// ?post= fills post__in: remove the selected IDs so only allowed posts' comments match.
			if ( ! empty( $args['post__in'] ) ) {
				$post_in          = array_diff( array_map( 'intval', (array) $args['post__in'] ), $specific_pages );
				$args['post__in'] = empty( $post_in ) ? array( 0 ) : array_values( $post_in );
			}

			$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), $specific_pages );

			return $args;
		}

		/**
		 * Hide media attached to the "Specific Pages" selection from /wp/v2/media.
		 *
		 * @param array $args WP_Query arguments built for the REST request.
		 * @return array
		 * @since 3.2.0
		 */
		public function ucmm_rest_hide_specific_pages_media( $args ) {
			$specific_pages = $this->ucmm_get_rest_specific_page_ids();

			if ( empty( $specific_pages ) || ! $this->ucmm_is_rest_request_subject_to_maintenance() ) {
				return $args;
			}

			// ?parent= fills post_parent__in. WP_Query ignores post_parent__not_in when
			// post_parent__in is set, so remove the selected IDs from it directly.
			if ( ! empty( $args['post_parent__in'] ) ) {
				$parents = array_values( array_diff( array_map( 'intval', (array) $args['post_parent__in'] ), $specific_pages ) );

				if ( empty( $parents ) ) {
					// Every requested parent is under maintenance: force an empty result.
					// Not -1 (absint() turns it into 1) and not 0 (matches unattached media).
					$args['post__in'] = array( 0 );

					return $args;
				}

				$args['post_parent__in'] = $parents;
			}

			$args['post_parent__not_in'] = array_merge( (array) ( $args['post_parent__not_in'] ?? array() ), $specific_pages );

			return $args;
		}

		/**
		 * Hide the "Specific Pages" selection from the oEmbed REST endpoint.
		 *
		 * Returning 0 makes /oembed/1.0/embed answer 404 instead of exposing the
		 * title, author and embed HTML of a page or post under maintenance.
		 *
		 * @param int $post_id Post ID resolved from the requested URL.
		 * @return int
		 * @since 3.2.0
		 */
		public function ucmm_rest_hide_specific_page_oembed( $post_id ) {
			$specific_pages = $this->ucmm_get_rest_specific_page_ids();

			if ( empty( $specific_pages ) || ! in_array( (int) $post_id, $specific_pages, true ) || ! $this->ucmm_is_rest_request_subject_to_maintenance() ) {
				return $post_id;
			}

			return 0;
		}

		/**
		 * Build the 503 REST response sent while maintenance is active.
		 *
		 * @return WP_REST_Response
		 * @since 3.2.0
		 */
		private function ucmm_get_rest_maintenance_response() {
			$response = new WP_REST_Response(
				array(
					'code'    => 'ucmm_maintenance_mode',
					'message' => __( 'This site is currently under maintenance. Please try again later.', 'ucmm-wpbrigade' ),
					'data'    => array( 'status' => 503 ),
				),
				503
			);

			$response->header( 'Retry-After', (string) $this->ucmm_get_maintenance_retry_after_seconds() );
			foreach ( wp_get_nocache_headers() as $name => $value ) {
				if ( ! empty( $value ) ) {
					$response->header( $name, $value );
				}
			}

			return $response;
		}

		/**
		 * parse_request Fires once all query variables for the current request have been parsed.
		 *
		 * @param WP $wp Current WordPress environment instance (passed by reference).
		 * @since 1.0.0
		 * @version 3.1.0
		 */
		public function ucmm_parse_request( $wp ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found -- WP hook signature.

			global $current_user;
			$ucmm_settings     = $this->ucmm_settings;
			$current_user_role = current( $current_user->roles );
			$screen            = function_exists( 'get_current_screen' ) ? get_current_screen() : '';

			if ( ! empty( $screen ) && 'edit-post' === $screen->id ) {
				return;
			}

			if ( $this->ucmm_exclude_post() && ! $this->ucmm_is_customizer_preview_request() ) {
				return;
			}

			if ( $this->ucmm_is_visitor_subject_to_maintenance( $ucmm_settings, $current_user_role ) ) {
				$this->ucmm_maybe_render_scheduled_maintenance();
			}

			if ( $this->ucmm_is_customizer_preview_request() ) {
				$this->ucmm_render_maintenance_page();
			}
		}

		/**
		 * Bootstrap admin bar and render the maintenance template.
		 *
		 * Exits during the `wp` hook, before `template_redirect`, so core admin
		 * bar initialization must run manually for logged-in users.
		 *
		 * @since 3.0.0
		 * @version 3.1.0
		 * @return void
		 */
		private function ucmm_render_maintenance_page() {
			$is_ucmm_customizer_preview = is_customize_preview()
				|| $this->ucmm_is_customizer_preview_request();

			if ( ! $is_ucmm_customizer_preview ) {
				status_header( 503, 'Service Unavailable' );
				nocache_headers();
				header( 'Retry-After: ' . $this->ucmm_get_maintenance_retry_after_seconds() );
			}

			if ( $is_ucmm_customizer_preview ) {
				show_admin_bar( false );
			} elseif ( is_user_logged_in() ) {
				show_admin_bar( true );

				global $wp_admin_bar;

				if ( function_exists( '_wp_admin_bar_init' ) && ! is_object( $wp_admin_bar ) ) {
					_wp_admin_bar_init();
				}
			}

			include_once UCMM_WPBRIGADE_DIR_PATH . 'ucmm-customize.php';
			exit();
		}

		/**
		 * Seconds until crawlers should retry after a 503 maintenance response.
		 *
		 * Uses scheduled maintenance end time when scheduling is enabled and the
		 * window is still active; otherwise defaults to 24 hours.
		 *
		 * @return int Positive delay in seconds.
		 * @since 3.1.0
		 */
		private function ucmm_get_maintenance_retry_after_seconds() {
			$default_retry_after = DAY_IN_SECONDS;

			if ( ! $this->ucmm_check_schedule() ) {
				return $default_retry_after;
			}

			$schedule_start = isset( $this->ucmm_customize_settings['ucmm_schedule_start'] )
				? $this->ucmm_customize_settings['ucmm_schedule_start']
				: '';
			$schedule_end   = isset( $this->ucmm_customize_settings['ucmm_schedule_end'] )
				? $this->ucmm_customize_settings['ucmm_schedule_end']
				: '';

			if ( 'countdown' !== ucmm_wpbrigade_get_schedule_countdown_state( $schedule_start, $schedule_end ) ) {
				return $default_retry_after;
			}

			$end_ts = ucmm_wpbrigade_schedule_to_timestamp( $schedule_end );
			if ( false === $end_ts ) {
				return $default_retry_after;
			}

			$remaining = $end_ts - time();
			if ( $remaining <= 0 ) {
				return $default_retry_after;
			}

			return (int) $remaining;
		}

		/**
		 * Resolve the current front-end post ID used by maintenance exclusions.
		 *
		 * @return int
		 * @since 3.1.0
		 */
		private function ucmm_get_maintenance_context_post_id() {
			if ( is_singular() ) {
				return (int) get_queried_object_id();
			}

			// The WooCommerce Shop page is shown as the product archive, so map it back to the page ID.
			if ( function_exists( 'is_shop' ) && function_exists( 'wc_get_page_id' ) && is_shop() ) {
				$shop_page_id = (int) wc_get_page_id( 'shop' );
				if ( $shop_page_id > 0 ) {
					return $shop_page_id;
				}
			}

			if ( is_home() && get_option( 'page_for_posts' ) ) {
				return (int) get_option( 'page_for_posts' );
			}

			if ( is_front_page() && get_option( 'page_on_front' ) ) {
				return (int) get_option( 'page_on_front' );
			}

			return 0;
		}

		/**
		 * Normalize a stored page ID list from settings.
		 *
		 * @param mixed $page_ids Raw page IDs.
		 * @return int[]
		 * @since 3.1.0
		 */
		private function ucmm_normalize_page_id_list( $page_ids ) {
			if ( ! is_array( $page_ids ) ) {
				return array();
			}

			$page_ids = array_map( 'intval', $page_ids );

			return array_values( array_filter( $page_ids ) );
		}

		/**
		 * Whether the current request matches a picker list.
		 *
		 * Matches the current post ID, or the front page when the list has the
		 * front page entry (UCMM_WPBRIGADE_FRONT_PAGE_ID).
		 *
		 * @param int   $current_post_id Post ID from ucmm_get_maintenance_context_post_id().
		 * @param int[] $page_ids        Normalized picker IDs.
		 * @return bool
		 * @since 3.2.1
		 */
		private function ucmm_current_request_in_page_list( $current_post_id, $page_ids ) {
			if ( $current_post_id > 0 && in_array( $current_post_id, $page_ids, true ) ) {
				return true;
			}

			return is_front_page() && in_array( UCMM_WPBRIGADE_FRONT_PAGE_ID, $page_ids, true );
		}

		/**
		 * Check if current page should be excluded from maintenance mode based on new settings.
		 *
		 * @since 3.0.0
		 * @version 3.1.0
		 * @return bool true if maintenance should be disabled for current page
		 */
		public function ucmm_should_exclude_current_page() {

			$ucmm_settings   = get_option( 'ucmm_wpbrigade_setting' );
			$current_post_id = $this->ucmm_get_maintenance_context_post_id();
			$specific_pages  = $this->ucmm_get_specific_page_ids();

			if ( null !== $specific_pages ) {
				if ( empty( $specific_pages ) ) {
					return true;
				}

				return ! $this->ucmm_current_request_in_page_list( $current_post_id, $specific_pages );
			}

			$exclude_pages_enabled = isset( $ucmm_settings['ucmm-exclude-pages'] ) && 'on' === $ucmm_settings['ucmm-exclude-pages'];
			if ( ! $exclude_pages_enabled ) {
				return false;
			}

			$excluded_pages = $this->ucmm_normalize_page_id_list( $ucmm_settings['ucmm-excluded-pages'] ?? array() );

			return $this->ucmm_current_request_in_page_list( $current_post_id, $excluded_pages );
		}

		/**
		 * Check whether the current queried post matches a filter exclusion list.
		 *
		 * @param array|string $exclude_ids Post IDs or slugs from the ucmm_exclude_post filter.
		 * @return bool
		 * @since 3.1.0
		 */
		private function ucmm_is_post_excluded_by_filter( $exclude_ids ) {
			global $wp_query;

			$post_obj  = $wp_query->get_queried_object();
			$post_id   = isset( $post_obj->ID ) ? $post_obj->ID : '';
			$post_slug = isset( $post_obj->post_name ) ? $post_obj->post_name : '';

			if ( '' === $post_slug ) {
				return false;
			}

			$exclude_list = is_array( $exclude_ids ) ? $exclude_ids : array( $exclude_ids );

			foreach ( $exclude_list as $value ) {
				if ( $post_slug == $value || $post_id == $value ) {
					return true;
				}
			}

			return false;
		}

		/**
		 * Disable the UCMM functionality for specific page/s or post/s.
		 *
		 * @since 3.0.0
		 * @version 3.1.0
		 * @return bool true if a pages/posts is excluded | false if pages/posts are not excluded.
		 */
		public function ucmm_exclude_post() {

			// Check new Enable On settings first
			if ( $this->ucmm_should_exclude_current_page() ) {
				return true;
			}

			/**
			 * Disable the UCMM functionality for specific page/s or post/s.
			 *
			 * @param array|string The post ID or Post Slug which you want to remove from UCMM functionality.
			 * @since 1.4.0
			 */
			$exclude_ids = apply_filters( 'ucmm_exclude_post', false );

			if ( ! $exclude_ids ) {
				return false;
			}

			return $this->ucmm_is_post_excluded_by_filter( $exclude_ids );
		}

		/**
		 * Enqueue jQuery and use wp_localize_script.
		 *
		 * @since 1.0.4
		 * @version 3.0.0
		 */
		public function ucmm_customizer_js() {

			wp_enqueue_script( 'jquery' );
			wp_enqueue_script(
				'ucmm-customize-control',
				plugins_url( 'assets/js/customize-controls.js', __FILE__ ),
				array( 'jquery', 'jquery-ui-sortable', 'customize-controls' ),
				UCMM_WPBRIGADE_VERSION,
				true
			);

			if ( isset( $_GET['autofocus'] ) && 'ucmm_wpbrigade_panel' === sanitize_text_field( wp_unslash( $_GET['autofocus'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$ucmm_auto_focus = true;
			} else {
				$ucmm_auto_focus = false;
			}

			wp_localize_script(
				'ucmm-customize-control',
				'UCMM',
				array(
					'url_path'                      => plugin_dir_url( __FILE__ ),
					'autoFocusPanel'                => $ucmm_auto_focus,
					'header_text_default'           => __( 'COMING SOON', 'ucmm-wpbrigade' ),
					'footer_text_default'           => __( "We're not quite ready yet, Something is coming very soon", 'ucmm-wpbrigade' ),
					'customizer_strings'            => array(
						_x( 'Powered by: ', 'String for the "Show Some Love" footer text', 'ucmm-wpbrigade' ),
						_x( 'WPBrigade', 'String for the "Show Some Love" footer text', 'ucmm-wpbrigade' ),
					),
					'scheduleUtcOffset'             => (int) ucmm_wpbrigade_schedule_utc_offset(),
					'scheduleInvalidMessage'        => __( 'End time must be later than the start time.', 'ucmm-wpbrigade' ),
					'scheduleInvalidPreviewMessage' => __( 'End time must be later than the start time. This schedule cannot run until corrected.', 'ucmm-wpbrigade' ),
					'schedulePendingPreviewMessage' => __( 'Maintenance has not started yet. The countdown timer will begin at the scheduled start time.', 'ucmm-wpbrigade' ),
					'scheduleExpiredPreviewMessage' => __( 'Maintenance schedule has been expired. Please update the time or turn it off.', 'ucmm-wpbrigade' ),
					'scheduleExpiredLiveMessage'    => __( 'Website is now LIVE! will be redirected to homepage shortly. If not, please refresh the page.', 'ucmm-wpbrigade' ),
					'socialDomains'                 => UCMM_WPBrigade_Entities::ucmm_social_domains(),
					/* translators: 1: social network name, 2: example domain */
					'socialInvalidMessage'          => __( 'Please enter a valid URL for %1$s (e.g. https://%2$s/your-profile).', 'ucmm-wpbrigade' ),
				)
			);
		}
		/**
		 * Define constant if not already set
		 *
		 * @param  string      $name
		 * @param  string|bool $value
		 * @since 1.0.0
		 */
		private function define( $name, $value ) {
			if ( ! defined( $name ) ) {
				define( $name, $value );
			}
		}

		/**
		 * Admin styles/scripts for review notice (global) and Help page log download.
		 *
		 * @param string $hook_suffix Current admin screen hook.
		 * @return void
		 */
		public function ucmm_admin_scripts( $hook_suffix ) {
			wp_enqueue_style(
				'ucmm-review-notice',
				plugins_url( 'assets/css/review-notice.css', __FILE__ ),
				array(),
				UCMM_WPBRIGADE_VERSION
			);

			// WordPress shows image menu icons at 60% opacity; show the plugin logo fully opaque.
			wp_add_inline_style(
				'ucmm-review-notice',
				'#adminmenu #toplevel_page_ucmm_settings .wp-menu-image img{opacity:1}'
				. '#adminmenu #toplevel_page_ucmm_settings .ucmm-mcp-new-tag{position:relative;display:inline-block;margin-inline-start:4px;padding:3px 4px;border-radius:2px;background:#E33B3B;color:#fff;font-size:10px;font-weight:600;line-height:9px;text-align:center;vertical-align:middle;overflow:hidden}#adminmenu #toplevel_page_ucmm_settings .ucmm-mcp-new-tag::before{content:"";position:absolute;top:0;left:-100%;width:100%;height:100%;background:linear-gradient(120deg,rgba(255,255,255,.4),rgba(255,255,255,0));transform:skewX(-25deg);animation:ucmm-mcp-shine 1.5s infinite}@keyframes ucmm-mcp-shine{0%{left:-100%}50%{left:50%}100%{left:100%}}@media (prefers-reduced-motion:reduce){#adminmenu #toplevel_page_ucmm_settings .ucmm-mcp-new-tag::before{animation:none}}'
			);

			// The Analytify MCP submenu links off-site: open it in a new tab.
			if ( current_user_can( 'manage_options' ) ) {
				wp_add_inline_script(
					'common',
					'document.addEventListener("DOMContentLoaded",function(){document.querySelectorAll(\'#toplevel_page_ucmm_settings a[href^="https://analytify.io/mcp/"]\').forEach(function(a){a.target="_blank";a.rel="noopener noreferrer";});});'
				);
			}

			if ( false === strpos( $hook_suffix, 'ucmm-help' ) ) {
				return;
			}

			$asset_file = UCMM_WPBRIGADE_DIR_PATH . 'build/index.asset.php';
			$asset_data = file_exists( $asset_file ) ? require_once $asset_file : array(
				'version' => UCMM_WPBRIGADE_VERSION,
			);

			wp_enqueue_style(
				'ucmm-inter-font',
				UCMM_WPBRIGADE_DIR_URL . 'assets/css/inter.css',
				array(),
				UCMM_WPBRIGADE_VERSION
			);

			wp_enqueue_style(
				'ucmm-react-settings',
				UCMM_WPBRIGADE_DIR_URL . 'build/index.css',
				array( 'ucmm-inter-font' ),
				$asset_data['version']
			);

			wp_enqueue_style(
				'ucmm-help-page',
				plugins_url( 'assets/css/help-page.css', __FILE__ ),
				array( 'ucmm-react-settings' ),
				UCMM_WPBRIGADE_VERSION
			);

			wp_enqueue_script( 'ucmm-js', plugins_url( 'assets/js/main.js', __FILE__ ), array( 'jquery' ), UCMM_WPBRIGADE_VERSION, true );

			wp_localize_script(
				'ucmm-js',
				'mc_api',
				array(
					'ajaxurl'       => admin_url( 'admin-ajax.php' ),
					'loader'        => admin_url( '/images/spinner.gif' ),
					'help_nonce'    => wp_create_nonce( 'ucmm_help_nonce' ),
					'security'      => wp_create_nonce( 'security_under-construction-maintenance-mode' ),
					'copyLabel'     => __( 'Copy', 'ucmm-wpbrigade' ),
					'copiedLabel'   => __( 'Copied!', 'ucmm-wpbrigade' ),
					'copyAriaLabel' => __( 'Copy system info', 'ucmm-wpbrigade' ),
				)
			);
		}

		/**
		 * @since 1.0.5
		 */
		public function ucmm_admin_top_menu() {
			global $wp_admin_bar;
			$value = $this->ucmm_get_options( 'ucmm-status', 'off' );
			if ( 'on' === $value ) {
				$icon       = sprintf(
					'<img src="%s" alt="" class="ucmm-admin-bar-icon" width="20" height="20" />',
					esc_url( UCMM_WPBRIGADE_DIR_URL . 'img/ucm-logo-menu-icons.svg' )
				);
				$argsParent = array(
					'id'    => 'ucmm_top_menu',
					'title' => $icon . __( 'Under Construction mode Enabled', 'ucmm-wpbrigade' ),
					'href'  => admin_url( '?page=ucmm_settings' ),
					'meta'  => array( 'class' => 'ucmm_top_menu' ),
				);
				$wp_admin_bar->add_menu( $argsParent );
			}
		}

		/**
		 * custom css for admin.
		 *
		 * @since 1.0.5
		 */
		public function ucmm_admin_css() {
			echo '<style>
     #wp-admin-bar-ucmm_top_menu a{
      background: #9522ce;
     }
      #wp-admin-bar-ucmm_top_menu a:hover{
      background: #731f9c !important;
      color:#fff!important;
     }
      #wp-admin-bar-ucmm_top_menu .ucmm-admin-bar-icon{
      display: inline-block;
      vertical-align: middle;
      margin-inline-end: 4px;
      width: 20px;
      height: 20px;
	  margin-block-start: -3px;
     }

      </style>';
		}
		/**
		 * Get setting option uccm options
		 *
		 * @since 1.0.5
		 * @param string $ucmm_key option key in options.
		 * @param mixed  $default_value default value of the option.
		 *
		 * @return mixed  any type will me return.
		 */
		public function ucmm_get_options( $ucmm_key, $default_value = false ) {

			$ucmm_wpbrigade_array = $this->ucmm_settings;
			if ( array_key_exists( $ucmm_key, $ucmm_wpbrigade_array ) ) {
				return $ucmm_wpbrigade_array[ $ucmm_key ];
			} else {
				return $default_value;
			}
		}

		/**
		 * set setting of ucmm.
		 *
		 * @since 1.0.5
		 */
		public function ucmm_set_setting() {
			$this->ucmm_settings           = (array) get_option( 'ucmm_wpbrigade_setting' );
			$this->ucmm_customize_settings = (array) get_option( 'ucmm_wpbrigade_customization' );

			if ( ! array_key_exists( 'ucmm-enable', $this->ucmm_settings ) ) {
				$this->ucmm_settings['ucmm-enable'] = ucmm_wpbrigade_default_role_exemptions();
			} else {
				$this->ucmm_settings['ucmm-enable'] = ucmm_wpbrigade_migrate_role_exemption_keys(
					$this->ucmm_settings['ucmm-enable']
				);
			}
		}
	}

endif;

if ( ! function_exists( 'ucmm_wpbrigade_default_role_exemptions' ) ) {
	/**
	 * Roles exempt from maintenance when ucmm-enable has never been saved.
	 *
	 * @return array<string, string>
	 */
	function ucmm_wpbrigade_default_role_exemptions() {
		return array(
			'ucmm-wpbrigade_role_administrator' => 'ucmm-wpbrigade_role_administrator',
		);
	}

	/**
	 * Migrate legacy underscore role keys to hyphenated keys.
	 *
	 * @param array $exemptions Saved ucmm-enable value.
	 * @return array<string, string>
	 */
	function ucmm_wpbrigade_migrate_role_exemption_keys( $exemptions ) {
		if ( ! is_array( $exemptions ) ) {
			return array();
		}

		if ( isset( $exemptions['ucmm_wpbrigade_role_administrator'] ) ) {
			$exemptions['ucmm-wpbrigade_role_administrator'] = 'ucmm-wpbrigade_role_administrator';
			unset( $exemptions['ucmm_wpbrigade_role_administrator'] );
		}

		return $exemptions;
	}
}

if ( ! function_exists( 'ucmm_wpbrigade_get_timezone_label' ) ) {
	/**
	 * Human-readable WordPress site timezone (city or UTC offset).
	 *
	 * @return string
	 */
	function ucmm_wpbrigade_get_timezone_label() {
		if ( function_exists( 'wp_timezone_string' ) ) {
			$tz_string = wp_timezone_string();
			if ( is_string( $tz_string ) && '' !== $tz_string ) {
				return $tz_string;
			}
		}

		$offset = (float) get_option( 'gmt_offset', 0 );
		if ( 0.0 === $offset ) {
			return 'UTC';
		}

		$sign  = $offset >= 0 ? '+' : '-';
		$hours = (int) floor( abs( $offset ) );
		$mins  = (int) round( ( abs( $offset ) - $hours ) * 60 );

		if ( 0 === $mins ) {
			return 'UTC' . $sign . $hours;
		}

		return sprintf( 'UTC%s%d:%02d', $sign, $hours, $mins );
	}
}

if ( ! function_exists( 'ucmm_wpbrigade_schedule_to_timestamp' ) ) {
	/**
	 * Parse a datetime-local schedule value in the WordPress site timezone.
	 *
	 * @param string $datetime_local Value from datetime-local input (e.g. 2026-06-05T15:40).
	 * @return int|false Unix timestamp, or false on failure.
	 */
	function ucmm_wpbrigade_schedule_to_timestamp( $datetime_local ) {
		if ( ! is_string( $datetime_local ) || '' === trim( $datetime_local ) ) {
			return false;
		}

		$datetime_local = trim( $datetime_local );
		$timezone       = function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'UTC' );
		$formats        = array( 'Y-m-d\TH:i:s', 'Y-m-d\TH:i', 'Y-m-d H:i:s', 'Y-m-d H:i' );

		foreach ( $formats as $format ) {
			$dt = DateTimeImmutable::createFromFormat( $format, $datetime_local, $timezone );
			if ( false !== $dt ) {
				return $dt->getTimestamp();
			}
		}

		try {
			$dt = new DateTimeImmutable( $datetime_local, $timezone );
			return $dt->getTimestamp();
		} catch ( Exception $e ) {
			return false;
		}
	}
}

if ( ! function_exists( 'ucmm_wpbrigade_schedule_utc_offset' ) ) {
	/**
	 * WordPress site timezone offset in seconds (for JS datetime-local parsing).
	 *
	 * @return int
	 */
	function ucmm_wpbrigade_schedule_utc_offset() {
		if ( ! function_exists( 'wp_timezone' ) ) {
			return 0;
		}

		$timezone = wp_timezone();
		$now      = new DateTimeImmutable( 'now', $timezone );

		return (int) $timezone->getOffset( $now );
	}
}

if ( ! function_exists( 'ucmm_wpbrigade_get_schedule_countdown_state' ) ) {
	/**
	 * Countdown UI state for maintenance schedule times.
	 *
	 * @param string $start_raw datetime-local start value.
	 * @param string $end_raw   datetime-local end value.
	 * @return string invalid|expired|countdown
	 */
	function ucmm_wpbrigade_get_schedule_countdown_state( $start_raw, $end_raw ) {
		$start_ts = ucmm_wpbrigade_schedule_to_timestamp( $start_raw );
		$end_ts   = ucmm_wpbrigade_schedule_to_timestamp( $end_raw );

		if ( false === $start_ts || false === $end_ts || $end_ts <= $start_ts ) {
			return 'invalid';
		}

		if ( time() > $end_ts ) {
			return 'expired';
		}

		return 'countdown';
	}
}

if ( ! function_exists( 'ucmm_wpbrigade_get_customizer_url' ) ) {
	/**
	 * Admin URL to open the UCMM customizer panel.
	 *
	 * @return string
	 */
	function ucmm_wpbrigade_get_customizer_url() {
		$preview_url = add_query_arg(
			array(
				'watch'     => 'ucmm-customizer',
				'customize' => 'ucmm',
			),
			home_url( '/ucmm-customize.php/' )
		);

		return get_admin_url() . 'customize.php?url=' . rawurlencode( $preview_url ) . '&autofocus=ucmm_wpbrigade_panel';
	}
}

if ( ! function_exists( 'ucmm_get_analytify_mcp_url' ) ) {
	/**
	 * Analytify MCP landing page URL with this plugin's UTM tags.
	 *
	 * Used by the settings sidebar card, the settings notice and the admin submenu.
	 *
	 * @param string $medium Placement: sidebar, notice or submenu.
	 * @return string Unescaped URL.
	 */
	function ucmm_get_analytify_mcp_url( $medium ) {
		return add_query_arg(
			array(
				'utm_source'   => 'under-construction-maintenance-mode',
				'utm_medium'   => sanitize_key( $medium ),
				'utm_campaign' => 'mcp-pro-upgrade',
			),
			'https://analytify.io/mcp/'
		);
	}
}

if ( ! function_exists( 'ucmm_wpbrigade_get_selectable_post_types' ) ) {
	/**
	 * Post types that can be picked in the "Exclude pages" and "Specific Pages Only" lists.
	 *
	 * Public post types with a front-end URL. Media, WordPress internal types
	 * (blocks, templates, navigation, fonts, etc.) and page builder template types
	 * (e.g. Elementor templates and Floating Buttons) are left out: those are parts
	 * shown inside other pages, so selecting one would only cover its preview URL.
	 *
	 * @return WP_Post_Type[] Post type objects keyed by name.
	 * @since 3.2.0
	 */
	function ucmm_wpbrigade_get_selectable_post_types() {
		$internal_types = array(
			'attachment',
			'revision',
			'nav_menu_item',
			'custom_css',
			'customize_changeset',
			'oembed_cache',
			'user_request',
			'wp_block',
			'wp_template',
			'wp_template_part',
			'wp_navigation',
			'wp_global_styles',
			'wp_font_family',
			'wp_font_face',
			// Page builder templates and site-wide elements.
			'elementor_library',    // Elementor templates (page, section, header, footer, popup...).
			'e-floating-buttons',   // Elementor Floating Buttons.
			'elementor_snippet',    // Elementor Pro custom code.
			'elementor_font',       // Elementor Pro custom fonts.
			'elementor_icons',      // Elementor Pro custom icons.
			'fl-builder-template',  // Beaver Builder templates.
			'et_pb_layout',         // Divi library.
			'ct_template',          // Oxygen templates.
			'brizy_template',       // Brizy templates.
			'kadence_element',      // Kadence elements.
			'astra-advanced-hook',  // Astra custom layouts.
		);

		$post_types = array();

		foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $name => $post_type ) {
			if ( in_array( $name, $internal_types, true ) || ! is_post_type_viewable( $post_type ) ) {
				continue;
			}

			$post_types[ $name ] = $post_type;
		}

		/**
		 * Filter the post types listed in the page pickers.
		 *
		 * @param WP_Post_Type[] $post_types Post type objects keyed by name.
		 * @since 3.2.0
		 */
		$post_types = apply_filters( 'ucmm_selectable_post_types', $post_types );

		return is_array( $post_types ) ? $post_types : array();
	}
}

$GLOBALS['ucmm_wpbrigade'] = new UCMM_WPBrigade();
