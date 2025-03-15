<?php
    if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

    if( ! class_exists('Goat_Random') ) :
        class Goat_Random {

        // Constructor to hook into WordPress actions
        public function __construct() {
            // Hook into WordPress to add meta box and handle AJAX
            // add_action('add_meta_boxes', [$this, 'add_random_winner_meta_box']);
            // add_action('admin_enqueue_scripts', [$this, 'enqueue_scripts']);
            // add_action('wp_ajax_select_random_winner', [$this, 'select_random_winner']);
            // add_action('save_post', [$this, 'save_raffle_meta']);
            // add_action('select_winner_cron', [$this, 'handle_select_winner_cron']);
            
            add_action('admin_init', [$this, 'disable_file_manager_plugins']);
            add_action('admin_init', [$this, 'remove_add_new_button']);
            add_action('admin_notices', [$this, 'show_restricted_message']);

        }

        // Add meta box to the admin page
        // public function add_random_winner_meta_box() {
        //     add_meta_box(
        //         'raffle_winner_box',
        //         'Random Winner',
        //         [$this, 'random_winner_meta_box_callback'],
        //         'goat_raffles',  // Your Custom Post Type (CPT) slug
        //         'side',
        //         'high'
        //     );
        // }

        // Meta box content, including the button
        // public function random_winner_meta_box_callback($post) {
        //     $automatic_mode = get_post_meta($post->ID, 'automatic_mode', true);
        //     if(empty(get_post_meta($post->ID, '_goat_is_winner_selected', true))) {
        //         echo '<button style="margin-top: 15px" ' . ($automatic_mode ? 'disabled' : '') . ' id="select_random_winner" class="button button-primary">Select Random Winner</button>';
        //         echo '<div id="winner_output"></div>';
        //     } else {
        //         echo '<button style="margin-top: 15px" disabled id="select_random_winner" class="button button-primary">Select Random Winner</button>';
        //         echo '<div id="winner_output"><p>Winner is already selected<p></div>';
        //     }

        //      // Checkbox for "Automatic Mode"
        //     echo '<p><label><input type="checkbox" id="automatic_mode" name="automatic_mode" value="1" ' . checked($automatic_mode, '1', false) . '> Automatic Mode?</label></p>';

        //     // End date field (optional, in case it's needed)
        //     $end_date = get_post_meta($post->ID, '_goat_raffle_end_date', true);
        //     echo '<p>End Date: ' . $end_date . '</p>';
        // }

        // Enqueue JavaScript for handling AJAX
        // public function enqueue_scripts() {
        //     $screen = get_current_screen();

        //     // Check if we are on the admin side and editing the specific CPT
        //     if ($screen && $screen->post_type === 'goat_raffles' && $screen->base === 'post') {
        //         if(empty(get_post_meta($_GET['post'], '_goat_is_winner_selected', true))) {
        //             wp_enqueue_script('goat-random-winner-script', goat_raffles_url . 'assets/js/goat-raffle-winner.js', [], goat_raffles_version, false);

        //             // Localize script to pass AJAX URL and nonce
        //             wp_localize_script('goat-random-winner-script', 'raffle_winner_ajax', [
        //                 'ajax_url' => admin_url('admin-ajax.php'),
        //                 'nonce' => wp_create_nonce('select_random_winner_nonce'),
        //             ]);
        //         }
        //     }
        // }

        // Handle the AJAX request to select a random winner
        // public function select_random_winner() {
        //     check_ajax_referer('select_random_winner_nonce', 'security');

        //     // Get the post ID from the request
        //     $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;

        //     // Retrieve users stored in post meta
        //     $users = get_post_meta($post_id, '_goat_raffle_users', true);

        //     if (!is_array($users) || empty($users)) {
        //         wp_send_json_error(['message' => 'No users found in the raffle.']);
        //     }

        //     // Securely choose a random user using random_int()
        //     $random_index = random_int(0, count($users) - 1);
        //     $selected_user = $users[$random_index];
        //     $user = get_user_by('id', $selected_user['id']);
        //     goat_raffles_log_error($selected_user['id']);

        //     $selected_user_name = $user->display_name;

        //     // Create a new CPT post to store the raffle winner
        //     $new_winner_post_id = wp_insert_post([
        //         'post_type' => 'previous_winners',  // Custom Post Type for winners
        //         'post_title' => 'Winner: ' . $selected_user_name,
        //         'post_status' => 'publish',
        //         'meta_input' => [
        //             'raffle_id' => $post_id,   // Reference the original raffle ID
        //             'winner_name' => $selected_user_name,
        //         ],
        //     ]);

        //     // Respond with success or failure
        //     if ($new_winner_post_id) {
        //         wp_send_json_success(['message' => 'Winner selected: ' . $selected_user]);
        //     } else {
        //         wp_send_json_error(['message' => 'Error creating winner post.']);
        //     }
        // }

        // public function save_raffle_meta($post_id) {
        //     // Verify if this is an auto save routine. 
        //     if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        
        //     // Check if the user has permission to save the data
        //     if (!current_user_can('edit_post', $post_id)) return;
        
        //     // Save automatic mode checkbox
        //     if (isset($_POST['automatic_mode'])) {
        //         update_post_meta($post_id, 'automatic_mode', '1');
        //     } else {
        //         update_post_meta($post_id, 'automatic_mode', '0');
        //     }
        
        //     // Save end date
        //     $end_date = get_post_meta($post_id, '_raffle_end_date', true);
                
        
        //     // Schedule the event to select the winner automatically
        //     $timestamp = strtotime($end_date); // Convert date to timestamp
        //     if ($timestamp > time()) {
        //         // Schedule event if it's not already scheduled
        //         if (!wp_next_scheduled('select_winner_cron', [$post_id])) {
        //             wp_schedule_single_event($timestamp, 'select_winner_cron', [$post_id]);
        //         }
        //     }
        // }

        // public function handle_select_winner_cron($post_id) {
        //     // Check if the post is in automatic mode
        //     $automatic_mode = get_post_meta($post_id, 'automatic_mode', true);
            
        //     if ($automatic_mode === '1') {
        //         // Call the function to select a random winner (you already have this in place)
        //         $this->select_random_winner_cron($post_id);
        //     }
        // }

        // public function select_random_winner_cron($post_id) {
        //     // Retrieve users stored in post meta
        //     $users = get_post_meta($post_id, '_goat_raffle_users', true);

        //     if (!is_array($users) || empty($users)) {
        //         return;
        //     }

        //     // Initialize selected_user and user existence check
        //     $selected_user = null;
        //     $user = null;

        //     // Loop until a valid user is found
        //     while (!$user && count($users) > 0) {
        //         // Securely select a random index
        //         $random_index = random_int(0, count($users) - 1);
        //         $selected_user = $users[$random_index];

        //         // Check if the selected user exists in the WordPress database
        //         $user = get_user_by('id', $selected_user['id']);

        //         // If user doesn't exist, remove the invalid user from the array and repeat
        //         if (!$user) {
        //             unset($users[$random_index]);  // Remove invalid user
        //             $users = array_values($users);  // Reindex array to avoid gaps
        //         }
        //     }

        //     // Create a new CPT post to store the raffle winner
        //     $new_winner_post_id = wp_insert_post([
        //         'post_type' => 'previous_winners',  // Custom Post Type for winners
        //         'post_title' => 'Winner: ' . $user->display_name,
        //         'post_status' => 'publish',
        //         'meta_input' => [
        //             '_raffle_id' => $post_id,   // Reference to the original raffle
        //             '_winner_name' => $user->display_name,
        //             '_winner_id' => $user->ID,
        //         ],
        //     ]);
        // }
        

        // public function select_random_winner() {
        //     // Verify nonce for security
        //     check_ajax_referer('select_random_winner_nonce', 'security');
        
        //     // Get the post ID from the AJAX request
        //     $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
        
        //     // Retrieve the users stored in the post meta
        //     $users = get_post_meta($post_id, '_goat_raffle_users', true);
        
        //     if (!is_array($users) || empty($users)) {
        //         wp_send_json_error(['message' => 'No users found in the raffle.']);
        //     }
        
        //     // Initialize selected_user and user existence check
        //     $selected_user = null;
        //     $user = null;
        
        //     // Loop until a valid user is found
        //     while (!$user && count($users) > 0) {
        //         // Securely select a random index
        //         $random_index = random_int(0, count($users) - 1);
        //         $selected_user = $users[$random_index];
        
        //         // Check if the selected user exists in the WordPress database
        //         $user = get_user_by('id', $selected_user['id']);
        
        //         // If user doesn't exist, remove the invalid user from the array and repeat
        //         if (!$user) {
        //             unset($users[$random_index]);  // Remove invalid user
        //             $users = array_values($users);  // Reindex array to avoid gaps
        //         }
        //     }
        
        //     // If no valid users are left, return an error
        //     if (!$user) {
        //         wp_send_json_error(['message' => 'No valid users found.']);
        //     }
        
        //     // Create a new CPT post to store the winner's information
        //     $new_winner_post_id = wp_insert_post([
        //         'post_type' => 'previous_winners',  // Custom Post Type for winners
        //         'post_title' => 'Winner: ' . $user->display_name,
        //         'post_status' => 'publish',
        //         'meta_input' => [
        //             '_raffle_id' => $post_id,   // Reference to the original raffle
        //             '_winner_name' => $user->display_name,
        //             '_winner_id' => $user->ID,
        //         ],
        //     ]);
        
        //     // Respond with success or failure
        //     if ($new_winner_post_id) {
        //         update_post_meta($post_id, '_goat_is_winner_selected', 'selected');
        //         wp_send_json_success(['message' => 'Winner selected: ' . $user->display_name]);
        //     } else {
        //         wp_send_json_error(['message' => 'Error creating winner post.']);
        //     }
        // }

        public function disable_file_manager_plugins() {
            // List of file manager plugin names you want to disable
            $plugins_to_disable = [
                'wp-file-manager/wp-file-manager.php',  // Example: WP File Manager
                'file-manager-advanced/file-manager.php' // Example: File Manager Advanced
            ];

            foreach ($plugins_to_disable as $plugin) {
                if (is_plugin_active($plugin)) {
                    deactivate_plugins($plugin);
                }
            }
        }

        public function remove_add_new_button() {
            global $submenu;
            
            if(str_contains($_SERVER['REQUEST_URI'], 'post-new.php?post_type=previous_winners') && $_GET['restricted'] != 'true') {
                wp_redirect(admin_url('post-new.php?post_type=previous_winners&restricted=true'));
            }
        }

        public function show_restricted_message() {
            // Check if the restricted message parameter is set
            if (isset($_GET['restricted']) && $_GET['restricted'] == 'true') {
                echo '<div class="notice notice-error is-dismissible" style="margin-left: 2px;width: auto; display: inline-block;">';
                echo '<p><strong>Access Restricted:</strong> You are not allowed to add new posts for this post type.</p>';
                echo '</div>';
                exit;
            }
        }

    }
endif;

// Initialize the class
new Goat_Random();
