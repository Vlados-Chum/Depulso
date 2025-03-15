<?php
/**
 * Main theme functions file
 *
 * @package base
 */

define( 'goat_assets_path', esc_url( get_template_directory_uri() . '/assets/' ) );
define( 'goat_fs_path',         __DIR__ );

// OPTIMIZATION
include( goat_fs_path . '/inc/functions_optimization.php' );
// Disable actions in core
include( goat_fs_path . '/inc/functions_disables.php' );
// Default settings
include( goat_fs_path . '/inc/default.php' );
// Custom Post Types
include( goat_fs_path . '/inc/cpt.php' );
// Theme functions
include( goat_fs_path . '/inc/functions_theme.php' );
// Theme thumbnails
include( goat_fs_path . '/inc/thumbnails.php' );
// Theme menus
include( goat_fs_path . '/inc/menus.php' );
// Theme css & js
include( goat_fs_path . '/inc/scripts.php' );
// Theme AJAX
include( goat_fs_path . '/inc/ajax.php' );
// G-Cash connection
include( goat_fs_path . '/inc/goat-g-cash-sync.php' );


// Add menu classes by link
add_filter( 'nav_menu_link_attributes', 'filter_nav_menu_link_attributes', 10, 4 );
function filter_nav_menu_link_attributes( $atts, $item, $args, $depth ) {

	if ( $item->current ) {
		$class = 'menu-link--active';
		$atts['class'] = isset( $atts['class'] ) ? "{$atts['class']} $class" : $class;
	}

	return $atts;
}


// function test_twilio_sms() {
//     if (!class_exists('Goat_Sms')) {
//         // 🔹 Manually require the plugin file if needed
//         $plugin_file = WP_PLUGIN_DIR . '/goat-raffles/includes/emails/class-goat-sms.php';
//         if (file_exists($plugin_file)) {
//             require_once $plugin_file;
//             error_log("✅ Goat_Sms class loaded manually from: " . $plugin_file);
//         } else {
//             error_log("❌ Plugin file not found at: " . $plugin_file);
//             return;
//         }
//     }

//     if (class_exists('Goat_Sms')) {
//         $sms = new Goat_Sms();
//         $sms_type = 'test'; // Sample type
//         $to = '+18777804236'; // 🔹 Replace with your test number
//         $data = ['name' => 'John Doe']; // Sample placeholder data

//         $response = $sms->send_message($sms_type, $to, $data);

//         error_log("📲 Twilio Test Response: " . print_r($response, true));
//     } else {
//         error_log("❌ Goat_Sms class still not found after loading plugin file!");
//     }
// }
// add_action('init', 'test_twilio_sms');