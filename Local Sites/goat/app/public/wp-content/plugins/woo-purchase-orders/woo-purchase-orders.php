<?php
/**
 * Plugin Name: Woocommerce Purchase Orders
 * Description: The plugin for adding purchase orders to Woocommerce.
 * Version:     1.0.0
 * Author:      Onyxer Digital
 * Author URI:  https://onyxerdigital.com
 * License:     GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: woo-purchase-orders
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) or die( 'No script kiddies please!' );

define( 'wpo_version', '1.0.0' );
define( 'wpo_plugin_dir', plugin_dir_path( __FILE__ ) );
define( 'wpo_assets_url', plugins_url( 'assets/', __FILE__ ) );

/**
 * Including of Classes
 */
include_once wpo_plugin_dir . 'includes/classes/class-cpt.php';

/**
 * Check if WooCommerce is active
 */
function wpo_check_woocommerce_dependency() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        add_action( 'admin_notices', 'wpo_woocommerce_missing_notice' );
        return false;
    }
    return true;
}

/**
 * Show admin notice if WooCommerce is not active
 */
function wpo_woocommerce_missing_notice() {
    echo '<div class="error"><p><strong>Woocommerce Purchase Orders</strong> requires WooCommerce to be installed and active.</p></div>';
}

/**
 * Function to flush rewrite rules on plugin activation
 */
function wpo_activate_plugin() {
    if ( wpo_check_woocommerce_dependency() ) {
        $wpo_orders = new Purchase_Orders();
        flush_rewrite_rules();
    }
}

/**
 * Function to flush rewrite rules on plugin deactivation
 */
function wpo_deactivate_plugin() {
    flush_rewrite_rules();
}

/**
 * Initialize plugin
 */
function wpo_init_plugin() {
    if ( wpo_check_woocommerce_dependency() ) {
        $wpo_orders = new Purchase_Orders();
    }
}
add_action( 'plugins_loaded', 'wpo_init_plugin' );

/**
 * Register activation and deactivation hooks
 */
register_activation_hook( __FILE__, 'wpo_activate_plugin' );
register_deactivation_hook( __FILE__, 'wpo_deactivate_plugin' );
