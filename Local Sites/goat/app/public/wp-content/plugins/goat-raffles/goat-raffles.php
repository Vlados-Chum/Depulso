<?php
/*
    Plugin Name: Goat raffles
    Description: Custom solution, specially developed for "The Goat club". 
    Author: Onyxer team
    Version: 1.0
    Author URI: https://www.onyxerdigital.com/
*/

// ============== global vars ===============
define('goat_raffles_version', 4.3);
define('goat_raffles_url', plugin_dir_url(__FILE__));
define('goat_raffles_url_main', __FILE__);
// ============== global vars ===============

// ================ error log ===============
include_once('includes/utils/goat-errors.php');
// ================ error log ===============

// ============ generate numbers ============
include_once('includes/utils/goat-numbers.php');
// ============ generate numbers ============

// ================ avatars ================= 
include_once('includes/utils/class-goat-avatars.php');
// ================ avatars =================

// ================ gtm ================= 
include_once('includes/utils/class-goat-gtm.php');
// ================ gtm =================


// ================== cpts ==================
include_once('includes/cpts/class-goat-cpts.php');
include_once('includes/cpts/class-goat-meta.php');
include_once('includes/cpts/class-goat-gallery.php');
include_once('includes/cpts/class-goat-shortcode.php');
include_once('includes/cpts/class-goat-winners.php');
// ================== cpts ==================

// ================= raffles ================
include_once('includes/raffles/class-goat-raffle.php');
include_once('includes/raffles/class-goat-raffles.php');
include_once('includes/raffles/class-goat-products.php');
include_once('includes/raffles/class-goat-verify.php');
// ================= raffles ================

// =================  store emails ================= 
include_once('includes/emails/class-goat-order-statuses.php');
include_once('includes/emails/class-goat-minor-notification.php');
// =================  store emails ================= 


// ================ database ================
include_once('includes/database/class-goat-database.php');
include_once('includes/database/class-goat-claimed.php');
include_once('includes/database/class-goat-random.php');
include_once('includes/database/class-goat-api.php');
include_once('includes/database/class-goat-impersonate.php');
// ================ database ================

// =============== depencies ================
include_once('includes/depencies/class-woocommerce-depencies.php');
include_once('includes/depencies/class-swiper-depencies.php');
// =============== depencies ================

// ================ checkout ================
include_once('includes/checkout/class-goat-products-type.php');
include_once('includes/checkout/class-goat-products-customize.php');
include_once('includes/checkout/class-goat-membership.php');

add_action('plugins_loaded', 'initialize_stripe_payment_gateway');
function initialize_stripe_payment_gateway() {
    if (class_exists('WC_Payment_Gateway')) {
    include_once('includes/checkout/class-goat-payments.php');
        add_filter('woocommerce_payment_gateways', 'add_stripe_gateway');
    }
}

function add_stripe_gateway($methods) {
 	$methods[] = 'Goat_Stripe_Gateway';
    return $methods;
}
add_filter('woocommerce_payment_gateways', 'add_stripe_gateway');
// ================ checkout ================

// ================= points =================
include_once('includes/points/class-goat-points.php');
// ================= points =================

// ======= !!!!!CLEAR DB!!!!! =======
// include_once('includes/utils/class-goat-clear-database.php');
// include_once('includes/utils/class-goat-migration-tool.php');
// ======= !!!!!CLEAR DB!!!!! =======

// ======== migration tool ========
include_once('includes/utils/class-goat-migration-tool.php');

// add_action('init', function() {
//     update_user_meta(wp_get_current_user()->ID, '_raffles_entries', 1000);
// });

// function create_random_users_with_meta() {
//     // Limit the number of users to avoid re-running
//     $users_to_create = 1000;

//     // Check if the users have already been created
//     if (get_option('random_users_created', false)) {
//         return; // Exit if already created
//     }

//     for ($i = 0; $i < $users_to_create; $i++) {
//         $random_username = 'user_' . wp_generate_uuid4();
//         $random_email = $random_username . '@example.com';
//         $random_password = wp_generate_password();

//         // Create the user
//         $user_id = wp_create_user($random_username, $random_password, $random_email);

//         if (!is_wp_error($user_id)) {
//             // Assign a role (e.g., 'subscriber')
//             wp_update_user([
//                 'ID' => $user_id,
//                 'role' => 'subscriber',
//             ]);

//             // Add custom meta data
//             update_user_meta($user_id, '_raffles_entries', 1000); // Number of raffle entries
//         }
//     }

//     // Mark as completed to avoid duplicates
//     update_option('random_users_created', true);
// }

// Hook to admin_init to ensure it's only run when accessing the admin panel
// add_action('admin_init', 'create_random_users_with_meta');

// Add this to a custom plugin or functions.php file. Be cautious when using functions.php on live sites.
// function update_user_meta_for_all_users() {
//     // Get all users
//     $users = get_users();

//     // Check if there are users
//     if (empty($users)) {
//         return;
//     }

//     // Loop through each user
//     foreach ($users as $user) {
//         $user_id = $user->ID;

//         // Update the user meta
//         update_user_meta($user_id, '_raffles_entries', 100);
//     }
// }

// Trigger the function (use it once and remove or comment it after running to avoid unnecessary executions)
// add_action('init', 'update_user_meta_for_all_users');


// Run this during plugin or theme activation
function create_raffle_entries_table() {
    global $wpdb;
    
    // Connect to the separate database
    $separate_db = new wpdb(DB_ENTRIES_USER, DB_ENTRIES_PASSWORD, DB_ENTRIES_NAME, DB_ENTRIES_HOST);

    // Define table name
    $table_name = $separate_db->prefix . 'raffle_entries';

    // Define charset and collation
    $charset_collate = $separate_db->get_charset_collate();

    // SQL to create the table
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        user_id BIGINT(20) UNSIGNED NOT NULL,
        entries INT(11) NOT NULL,
        is_public TINYINT(1) NOT NULL,
        entry_code VARCHAR(255) NOT NULL,
        client_seed VARCHAR(255) NOT NULL,
        raffle_id BIGINT(20) UNSIGNED NOT NULL,
        PRIMARY KEY (id),
        KEY user_id_idx (user_id), -- Explicitly name the index
        KEY raffle_id_idx (raffle_id) -- Explicitly name the index
    ) $charset_collate;";

    // Execute the query
    $separate_db->query($sql);

    // Check for errors
    if (!empty($separate_db->last_error)) {
        wp_die('Error creating raffle entries table: ' . $separate_db->last_error);
    }
}

// Run the function during plugin activation
register_activation_hook(__FILE__, 'create_raffle_entries_table');

/**
 * Custom function to loop through posts of a specific CPT, update one meta field, 
 * and add another meta field for posts with duplicate titles.
 */
// function update_cpt_meta_fields() {
//     // Define the custom post type slug
//     $cpt_slug = 'goat_raffles'; // Replace with your CPT slug

//     // Query all posts of the CPT
//     $args = [
//         'post_type'      => $cpt_slug,
//         'posts_per_page' => -1,
//         'post_status'    => 'publish',
//     ];

//     $query = new WP_Query($args);

//     if ($query->have_posts()) {
//         // Array to track titles and their counts
//         $title_count = [];

//         while ($query->have_posts()) {
//             $query->the_post();
//             $post_id = get_the_ID();
//             $post_title = get_the_title();

//             // Update one meta field for all posts
//             update_post_meta($post_id, '_goat_type', 'major'); // Replace with your meta key/value

//             // Check and handle duplicate titles
//             if (!isset($title_count[$post_title])) {
//                 $title_count[$post_title] = 1;
//             } else {
//                 $title_count[$post_title]++;

//                 // Add a new meta field for posts with duplicate titles
//                 update_post_meta($post_id, 'is_few_prizes', 'true'); // Replace with your duplicate meta key/value
//             }
//         }

//         // Reset post data
//         wp_reset_postdata();
//     } else {
//         echo 'No posts found for the specified CPT.';
//     }
// }

// // Hook the function to an admin action or run it manually
// add_action('admin_init', 'update_cpt_meta_fields');

// add_action('init', function() {
//     print_r(get_user_meta('36'));
// });


// add_action('init', function () {
//     include realpath(dirname(__FILE__) . '/includes/emails/class-goat-emails.php');
//     $Goat_Email_Sender = new Goat_Email_Sender();
//     $Goat_Email_Sender->send_email('vip_created', 'vladarduino@gmail.com', [
//         'first_name' => 'Vlad',
//         'subject' => "VIP Club, You're In",
//     ]);
// });
// add_action('init', function () {
//     include realpath(dirname(__FILE__) . '/includes/emails/class-goat-sms.php');
//     $Goat_Sms = new Goat_Sms();
//     print_r($Goat_Sms->send_message('+18777804236', 'Testing twillio'));
// });

// add_action('init', function () {
//     update_post_meta(12797, '_raffle_id', 12979);
// });

// add_action('init', function(){
//     $args = [
//         'post_type' => 'product',
//         'posts_per_page' => -1
//     ];

//     $query = new WP_Query($args);
//     while($query->have_posts()) {
//         $query->the_post();

//         update_post_meta(get_the_ID(), '_stripe_api_product', '');
//     }
//     wp_reset_postdata();
// });
