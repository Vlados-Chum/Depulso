<?php
    if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

    if( ! class_exists('Goat_Impersonate') ) :
        class Goat_Impersonate {
            // Constructor to hook into WordPress actions
            public function __construct() {
                add_action('admin_post_impersonate_user', [$this, 'handle_impersonation_request']);
                add_action('wp_logout', [$this, 'clear_php_session_on_logout']);
                add_action('init',[$this, 'session_start']);
            }

            public function handle_impersonation_request() {
                if (!current_user_can('manage_options')) {
                    wp_die('Unauthorized access');
                }

                $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
                if (!$user_id || !check_admin_referer('impersonate_user')) {
                    wp_die('Invalid request');
                }

                $user = get_user_by('ID', $user_id);
                if (!$user) {
                    wp_die('User not found');
                }

                // Store the original admin ID in a session/transient
                if (!session_id()) {
                    session_start();
                }
                $_SESSION['original_admin_id'] = get_current_user_id();

                // Set the current user to the target user
                wp_clear_auth_cookie();
                wp_set_current_user($user_id);
                wp_set_auth_cookie($user_id);

                // Redirect to the homepage or a specific page
                wp_redirect(home_url());
                exit;
            }

            public function session_start() {
                if (!session_id()) {
                    session_start();
                }
            }

            public function clear_php_session_on_logout() {
                // Check if a session exists
                if (session_status() === PHP_SESSION_ACTIVE) {
                    // Clear session data
                    session_unset();
                    // Destroy the session
                    session_destroy();
                }
            }
    }
endif;

// Initialize the class
new Goat_Impersonate();
