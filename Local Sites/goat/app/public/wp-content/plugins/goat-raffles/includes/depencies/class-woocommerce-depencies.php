<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_WooDependencies') ) :
    class Goat_WooDependencies {
        public function __construct() {
            add_action( 'admin_init', array( $this, 'goat_check_woocommerce_installed' ) );
        }

        // is woocommerce installed
        public function goat_check_woocommerce_installed() {
            if (!class_exists('WooCommerce' ) ) {
                add_action('admin_notices', array( $this, 'goat_woocommerce_not_installed_notice' ) );
            }
        }

        public function goat_woocommerce_not_installed_notice() {
            echo '<div class="notice notice-warning is-dismissible"><p>' . 
                sprintf( 
                    __( '%1$s requires WooCommerce to be installed and active. Please <a href="%2$s">install and activate WooCommerce</a>.', 'goat_raffles' ),
                    '<strong>"Goat Raffles"</strong>',
                    admin_url( 'plugin-install.php?s=WooCommerce&tab=search&type=term' )
                ) . '</p></div>';
        }
    }
endif;

$Goat_WooDependencies = new Goat_WooDependencies();