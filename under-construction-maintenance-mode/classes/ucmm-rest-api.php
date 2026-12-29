<?php
/**
 * UCMM REST API.
 *
 * @since 3.0.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'UCMM_REST_API' ) ) {

/**
 * REST API exception for UCMM settings endpoints.
 */
class UCMM_REST_Exception extends Exception {}

class UCMM_REST_API {

    /**
     * The namespace for our REST API.
     *
     * @var string
     * @since 3.0.0
     */
    private $namespace = 'ucmm/v1';

    /**
     * Constructor.
     */
    public function __construct() {
        add_action( 'rest_api_init', array( $this, 'ucmm_register_routes' ) );
    }

    /**
     * Register REST API routes.
     *
     * @since 3.0.0
     */
    public function ucmm_register_routes() {
        // Settings endpoint
        register_rest_route( $this->namespace, '/settings', array(
            'methods' => 'GET',
            'callback' => array( $this, 'ucmm_get_settings' ),
            'permission_callback' => array( $this, 'check_permissions' ),
        ) );

        register_rest_route( $this->namespace, '/settings', array(
            'methods' => 'POST',
            'callback' => array( $this, 'ucmm_update_settings' ),
            'permission_callback' => array( $this, 'check_permissions' ),
            'args' => array(
                'settings' => array(
                    'required' => true,
                    'type' => 'object',
                    'sanitize_callback' => array( $this, 'sanitize_settings' ),
                ),
            ),
        ) );

        // User roles endpoint
        register_rest_route( $this->namespace, '/user-roles', array(
            'methods' => 'GET',
            'callback' => array( $this, 'ucmm_get_user_roles' ),
            'permission_callback' => array( $this, 'check_permissions' ),
        ) );

        // Pages, posts and custom post type items for the page pickers.
        register_rest_route( $this->namespace, '/pages-posts', array(
            'methods' => 'GET',
            'callback' => array( $this, 'get_pages_and_posts' ),
            'permission_callback' => array( $this, 'check_permissions' ),
            'args' => array(
                'search' => array(
                    'type' => 'string',
                    'default' => '',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'include' => array(
                    'type' => 'array',
                    'items' => array( 'type' => 'integer' ),
                    'default' => array(),
                    // Not wp_parse_id_list(): its absint() would turn the front page entry (-1) into 1.
                    'sanitize_callback' => array( $this, 'ucmm_sanitize_include_ids' ),
                ),
                'per_page' => array(
                    'type' => 'integer',
                    'default' => 20,
                    'minimum' => 1,
                    'maximum' => 100,
                ),
            ),
        ) );
    }

    /**
     * Check if the current user has permission to access the API.
     *
     * @return bool
     *
     * @since 3.0.0
     */
    public function check_permissions() {
        return current_user_can( 'manage_options' );
    }

    /**
     * Build a successful REST response.
     *
     * @param string $message Success message.
     * @param mixed  $data    Response payload.
     * @return WP_REST_Response
     */
    private function ucmm_success_response( $message, $data ) {
        return new WP_REST_Response(
            array(
                'success' => true,
                'message' => $message,
                'data'    => $data,
            ),
            200
        );
    }

    /**
     * Get UCMM settings.
     *
     * @param WP_REST_Request $request
     * @return WP_REST_Response
     *
     * @since 3.0.0
     */
    public function ucmm_get_settings( $request ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found
        try {
            $raw_settings             = get_option( 'ucmm_wpbrigade_setting', array() );
            $settings                 = $raw_settings;
            $ucmm_customizer_settings = get_option( 'ucmm_wpbrigade_customization', array() );

            // Check if customizer scheduling is enabled (same logic as PHP)
            $ucmm_customizer_enable = isset( $ucmm_customizer_settings['ucmm_schedule_show_end_time'] ) ? $ucmm_customizer_settings['ucmm_schedule_show_end_time'] : false;

            // Ensure we have default values
            $default_settings = array(
                'ucmm-status' => false,
                'ucmm-enable-on' => 'whole-site',
                'ucmm-exclude-pages' => false,
                'ucmm-excluded-pages' => array(),
                'ucmm-specific-pages' => array(),
                'ucmm-enable' => array(),
                'ucmm-uninstall' => false
            );

            $settings = wp_parse_args( $settings, $default_settings );

            // Add customizer schedule status to settings
            $settings['ucmm-schedule-enabled'] = $ucmm_customizer_enable;

            // Convert 'on'/'off' to boolean for checkboxes
            $settings['ucmm-status'] = ( isset( $settings['ucmm-status'] ) && $settings['ucmm-status'] === 'on' );
            $settings['ucmm-exclude-pages'] = ( isset( $settings['ucmm-exclude-pages'] ) && $settings['ucmm-exclude-pages'] === 'on' );
            $settings['ucmm-uninstall'] = ( isset( $settings['ucmm-uninstall'] ) && $settings['ucmm-uninstall'] === 'on' );

            // Ensure arrays are properly set
            if ( ! is_array( $settings['ucmm-enable'] ) ) {
                $settings['ucmm-enable'] = array();
            }

            if ( ! is_array( $raw_settings ) || ! array_key_exists( 'ucmm-enable', $raw_settings ) ) {
                $settings['ucmm-enable'] = ucmm_wpbrigade_default_role_exemptions();
            } else {
                $settings['ucmm-enable'] = ucmm_wpbrigade_migrate_role_exemption_keys( $settings['ucmm-enable'] );
            }
            if ( !is_array( $settings['ucmm-excluded-pages'] ) ) {
                $settings['ucmm-excluded-pages'] = array();
            }
            if ( !is_array( $settings['ucmm-specific-pages'] ) ) {
                $settings['ucmm-specific-pages'] = array();
            }

            return new WP_REST_Response( array(
                'success' => true,
                'data' => $settings
            ), 200 );

        } catch ( Exception $e ) {
            return new WP_REST_Response( array(
                'success' => false,
                'message' => $e->getMessage()
            ), 500 );
        }
    }

    /**
     * Update UCMM settings.
     *
     * @param WP_REST_Request $request
     * @return WP_REST_Response
     *
     * @since 3.0.0
     * @version 3.1.0
     */
    public function ucmm_update_settings( $request ) {
        try {
            $new_settings = $request->get_param( 'settings' );

            if ( empty( $new_settings ) || !is_array( $new_settings ) ) {
                throw new UCMM_REST_Exception( __( 'Invalid settings data provided.', 'ucmm-wpbrigade' ) );
            }

            $settings_to_save = $this->ucmm_prepare_settings_for_save( $new_settings );

            // Save the settings
            $updated = update_option( 'ucmm_wpbrigade_setting', $settings_to_save );

            $message = $updated
                ? __( 'Settings updated successfully.', 'ucmm-wpbrigade' )
                : __( 'Settings saved.', 'ucmm-wpbrigade' );

            return $this->ucmm_success_response( $message, $settings_to_save );

        } catch ( UCMM_REST_Exception $e ) {
            return new WP_REST_Response( array(
                'success' => false,
                'message' => $e->getMessage()
            ), 400 );
        } catch ( Exception $e ) {
            return new WP_REST_Response(
                array(
                    'success' => false,
                    'message' => sprintf( __( 'Error saving settings: %s', 'ucmm-wpbrigade' ), $e->getMessage() )
                ),
                500
            );
        }
    }

    /**
     * Get WordPress user roles.
     *
     * @param WP_REST_Request $request
     * @return WP_REST_Response
     *
     * @since 3.0.0
     */
    public function ucmm_get_user_roles( $request ) {
        try {
            global $wp_roles;

            if ( ! isset( $wp_roles ) ) {
                $wp_roles = wp_roles();
            }

            $roles = array();
            foreach ( $wp_roles->roles as $role => $details ) {
                $roles[ $role ] = $details['name'];
            }

            return new WP_REST_Response( array(
                'success' => true,
                'data' => $roles
            ), 200 );

        } catch ( Exception $e ) {
            return new WP_REST_Response( array(
                'success' => false,
                'message' => $e->getMessage()
            ), 500 );
        }
    }

    /**
     * Sanitize settings data.
     *
     * @param array $settings
     * @return array
     *
     * @since 3.0.0
     * @version 3.1.0
     */
    public function sanitize_settings( $settings ) {
        if ( ! is_array( $settings ) ) {
            return array();
        }

        return $this->ucmm_sanitize_settings_fields( $settings );
    }

    /**
     * Convert REST boolean settings to on/off option values.
     *
     * @param mixed $value Raw setting value.
     * @return string
     * @since 3.1.0
     */
    private function ucmm_map_on_off_setting( $value ) {
        return ( isset( $value ) && $value ) ? 'on' : 'off';
    }

    /**
     * Sanitize an array of page IDs from REST input.
     *
     * @param mixed $value Raw page ID list.
     * @return array
     * @since 3.1.0
     */
    private function ucmm_sanitize_page_id_list( $value ) {
        if ( ! isset( $value ) || ! is_array( $value ) ) {
            return array();
        }

        return array_map( 'intval', $value );
    }

    /**
     * Build the settings array stored in ucmm_wpbrigade_setting.
     *
     * @param array $new_settings REST settings payload.
     * @return array
     * @since 3.1.0
     */
    private function ucmm_prepare_settings_for_save( $new_settings ) {
        $enable_on = sanitize_key( $new_settings['ucmm-enable-on'] ?? 'whole-site' );

        $settings_to_save = array(
            'ucmm-status'         => $this->ucmm_map_on_off_setting( $new_settings['ucmm-status'] ?? null ),
            'ucmm-enable-on'      => in_array( $enable_on, array( 'whole-site', 'specific-page' ), true ) ? $enable_on : 'whole-site',
            'ucmm-exclude-pages'  => $this->ucmm_map_on_off_setting( $new_settings['ucmm-exclude-pages'] ?? null ),
            'ucmm-excluded-pages' => $this->ucmm_sanitize_page_id_list( $new_settings['ucmm-excluded-pages'] ?? null ),
            'ucmm-specific-pages' => $this->ucmm_sanitize_page_id_list( $new_settings['ucmm-specific-pages'] ?? null ),
            'ucmm-uninstall'      => $this->ucmm_map_on_off_setting( $new_settings['ucmm-uninstall'] ?? null ),
            'ucmm-enable'         => array(),
        );

        if ( isset( $new_settings['ucmm-enable'] ) && is_array( $new_settings['ucmm-enable'] ) ) {
            $settings_to_save['ucmm-enable'] = $new_settings['ucmm-enable'];
        }

        return $settings_to_save;
    }

    /**
     * Sanitize incoming REST settings fields.
     *
     * @param array $settings Raw settings.
     * @return array
     * @since 3.1.0
     */
    private function ucmm_sanitize_settings_fields( $settings ) {
        $sanitized = array();

        if ( isset( $settings['ucmm-status'] ) ) {
            $sanitized['ucmm-status'] = (bool) $settings['ucmm-status'];
        }

        if ( isset( $settings['ucmm-enable-on'] ) ) {
            $enable_on = sanitize_key( $settings['ucmm-enable-on'] );
            $sanitized['ucmm-enable-on'] = in_array( $enable_on, array( 'whole-site', 'specific-page' ), true )
                ? $enable_on
                : 'whole-site';
        }

        if ( isset( $settings['ucmm-exclude-pages'] ) ) {
            $sanitized['ucmm-exclude-pages'] = (bool) $settings['ucmm-exclude-pages'];
        }

        if ( isset( $settings['ucmm-excluded-pages'] ) && is_array( $settings['ucmm-excluded-pages'] ) ) {
            $sanitized['ucmm-excluded-pages'] = array_map( 'intval', $settings['ucmm-excluded-pages'] );
        }

        if ( isset( $settings['ucmm-specific-pages'] ) && is_array( $settings['ucmm-specific-pages'] ) ) {
            $sanitized['ucmm-specific-pages'] = array_map( 'intval', $settings['ucmm-specific-pages'] );
        }

        if ( isset( $settings['ucmm-uninstall'] ) ) {
            $sanitized['ucmm-uninstall'] = (bool) $settings['ucmm-uninstall'];
        }

        if ( isset( $settings['ucmm-enable'] ) && is_array( $settings['ucmm-enable'] ) ) {
            $sanitized['ucmm-enable'] = $this->ucmm_sanitize_role_enable_map( $settings['ucmm-enable'] );
        }

        return $sanitized;
    }

    /**
     * Sanitize role exemption map from REST input.
     *
     * @param array $enable Raw role enable values.
     * @return array
     * @since 3.1.0
     */
    private function ucmm_sanitize_role_enable_map( $enable ) {
        $sanitized = array();

        foreach ( $enable as $key => $value ) {
            $sanitized_key   = sanitize_key( $key );
            $sanitized_value = sanitize_text_field( $value );
            if ( ! empty( $sanitized_key ) && ! empty( $sanitized_value ) ) {
                $sanitized[ $sanitized_key ] = $sanitized_value;
            }
        }

        return $sanitized;
    }

    /**
     * Singular label of a post type for picker rows and chips.
     *
     * When two selectable post types share a singular label (e.g. "Course" from
     * two LMS plugins), the post type key is added so the rows can be told apart.
     *
     * @param string $post_type Post type name.
     * @return string e.g. "Product" or "Course · sfwd-courses".
     *
     * @since 3.2.0
     */
    private function ucmm_get_post_type_label( $post_type ) {
        static $label_counts = null;

        $post_type_object = get_post_type_object( $post_type );
        if ( ! $post_type_object ) {
            return $post_type;
        }

        if ( null === $label_counts ) {
            $label_counts = array();
            foreach ( ucmm_wpbrigade_get_selectable_post_types() as $selectable_type ) {
                if ( ! $selectable_type instanceof WP_Post_Type ) {
                    continue;
                }
                $label                 = $selectable_type->labels->singular_name;
                $label_counts[ $label ] = isset( $label_counts[ $label ] ) ? $label_counts[ $label ] + 1 : 1;
            }
        }

        $label = $post_type_object->labels->singular_name;

        if ( isset( $label_counts[ $label ] ) && $label_counts[ $label ] > 1 ) {
            /* translators: 1: post type singular label, 2: post type key */
            return sprintf( __( '%1$s · %2$s', 'ucmm-wpbrigade' ), $label, $post_type );
        }

        return $label;
    }

    /**
     * Sanitize the `include` ID list of the pages-posts route.
     *
     * Keeps positive post IDs and the front page entry (UCMM_WPBRIGADE_FRONT_PAGE_ID).
     *
     * @param mixed $value Comma-separated string or array of IDs.
     * @return int[]
     *
     * @since 3.2.1
     */
    public function ucmm_sanitize_include_ids( $value ) {
        $ids = is_array( $value ) ? $value : preg_split( '/[\s,]+/', (string) $value );
        $ids = array_map( 'intval', $ids );

        return array_values( array_unique( array_filter( $ids, function ( $id ) {
            return $id > 0 || UCMM_WPBRIGADE_FRONT_PAGE_ID === $id;
        } ) ) );
    }

    /**
     * Picker entry for the site's front page.
     *
     * Lets the front page be picked even when it shows the latest posts and has no page ID.
     *
     * @return array Picker item.
     *
     * @since 3.2.1
     */
    private function ucmm_get_front_page_item() {
        return array(
            'id' => UCMM_WPBRIGADE_FRONT_PAGE_ID,
            'title' => __( 'Home page', 'ucmm-wpbrigade' ),
            'type' => 'front_page',
            'type_label' => __( 'Front page', 'ucmm-wpbrigade' ),
            'status' => 'publish',
            'status_label' => '',
        );
    }

    /**
     * Search pages, posts and custom post type items for the page pickers.
     *
     * Without `include`, returns up to `per_page` published items of the selectable
     * post types, matching `search` by title. With `include`, returns those IDs
     * (any type and status) so the settings screen can label saved selections.
     *
     * @param WP_REST_Request $request
     * @return WP_REST_Response
     *
     * @since 3.0.0
     * @version 3.2.0
     */
    public function get_pages_and_posts( $request ) {
        try {
            $include  = array_filter( (array) $request->get_param( 'include' ) );
            $search   = (string) $request->get_param( 'search' );
            $per_page = (int) $request->get_param( 'per_page' );
            $items    = array();

            // The front page entry is not a post: answer it here and query only real IDs.
            $front_page_item = $this->ucmm_get_front_page_item();
            if ( ! empty( $include ) ) {
                if ( in_array( UCMM_WPBRIGADE_FRONT_PAGE_ID, $include, true ) ) {
                    $items[] = $front_page_item;
                }
                $include = array_values( array_diff( $include, array( UCMM_WPBRIGADE_FRONT_PAGE_ID ) ) );

                if ( empty( $include ) ) {
                    return new WP_REST_Response( array(
                        'success' => true,
                        'data' => $items,
                        'has_more' => false,
                    ), 200 );
                }
            } elseif ( '' === $search
                || false !== stripos( $front_page_item['title'], $search )
                || false !== stripos( $front_page_item['type_label'], $search ) ) {
                // Listed first, and found by searching "home" or "front".
                $items[] = $front_page_item;
            }

            if ( ! empty( $include ) ) {
                $query_args = array(
                    // Not 'any': it skips post types registered with exclude_from_search.
                    'post_type' => array_values( array_diff( get_post_types(), array( 'attachment' ) ) ),
                    // Every status, including trash, so trashed selections still show (and can be removed).
                    'post_status' => array_keys( get_post_stati() ),
                    'post__in' => $include,
                    'orderby' => 'post__in',
                    'posts_per_page' => count( $include ),
                );
            } else {
                $post_types = array_keys( ucmm_wpbrigade_get_selectable_post_types() );

                if ( empty( $post_types ) ) {
                    return $this->ucmm_success_response( '', $items );
                }

                $query_args = array(
                    'post_type' => $post_types,
                    'post_status' => 'publish',
                    'posts_per_page' => $per_page,
                    'orderby' => 'title',
                    'order' => 'ASC',
                );

                if ( '' !== $search ) {
                    $query_args['s'] = $search;
                    // Title-only search (WordPress 6.2+; older versions also search content).
                    $query_args['search_columns'] = array( 'post_title' );
                }
            }

            $query_args['ignore_sticky_posts']    = true;
            $query_args['no_found_rows']          = ! empty( $include );
            $query_args['update_post_meta_cache'] = false;
            $query_args['update_post_term_cache'] = false;
            // Saved-item lookup skips language filters (WPML/Polylang) so items in every language resolve; search keeps them.
            $query_args['suppress_filters']       = ! empty( $include );

            $query = new WP_Query( $query_args );

            foreach ( $query->posts as $post ) {
                $status_object = get_post_status_object( $post->post_status );

                $items[] = array(
                    'id' => $post->ID,
                    'title' => '' !== $post->post_title ? $post->post_title : __( '(no title)', 'ucmm-wpbrigade' ),
                    'type' => $post->post_type,
                    'type_label' => $this->ucmm_get_post_type_label( $post->post_type ),
                    'status' => $post->post_status,
                    'status_label' => $status_object ? $status_object->label : $post->post_status,
                );
            }

            return new WP_REST_Response( array(
                'success' => true,
                'data' => $items,
                'has_more' => empty( $include ) && (int) $query->found_posts > count( $query->posts ),
            ), 200 );

        } catch ( Exception $e ) {
            return new WP_REST_Response( array(
                'success' => false,
                'message' => $e->getMessage()
            ), 500 );
        }
    }
}

}

// Initialize the REST API
$GLOBALS['ucmm_rest_api'] = new UCMM_REST_API();
