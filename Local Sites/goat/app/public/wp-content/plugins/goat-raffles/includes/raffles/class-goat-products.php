<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_products') ) :
    class Goat_products {
        public function __construct() {
            add_shortcode('goat_products_shortcode', array($this, 'goat_products_shortcode'));
            // add_shortcode('goat_upgrade_downgrade', array($this, 'goat_upgrade_shortcode'));
            
            add_action('wp_enqueue_scripts', array($this, 'goat_products_scripts'));
            add_action('admin_enqueue_scripts', array($this, 'goat_admin_scripts'));

            add_action('wp_ajax_clear_add_checkout', array($this, 'clear_add_checkout'));
            add_action('wp_ajax_nopriv_clear_add_checkout', array($this, 'clear_add_checkout'));

            add_action('wp_footer', array($this, 'display_products_modal'));
        }

        public function display_products_modal() {
            echo '<div class="goat-products-modal"><div class="goat-products-modal__inner"></div></div>';
            echo '<div class="goat-gtm-modal"><div class="goat-gtm-modal__inner"></div></div>';
        }

        public function goat_products_shortcode($atts) {
            $custom_atts = shortcode_atts( array(
                'mode' => '',
                'class' => '',
                'monthly_id' => '',
                'yearly_id' => ''
            ), $atts ); 

            ob_start();
            extract(['atts' => $custom_atts]);
            include realpath(dirname(__FILE__) . '/../../templates/shortcodes/goat-products.php');
            return ob_get_clean();
        }

        // public function goat_upgrade_shortcode($atts) {
        //     ob_start(); 
        //     include realpath(dirname(__FILE__) . '/../../templates/shortcodes/goat-upgrade-downgrade.php');
        //     return ob_get_clean();
        // }

        public function goat_products_scripts(){
            wp_enqueue_style('goat-products-style', goat_raffles_url . 'assets/css/goat-products.css');

            if (class_exists('WC_Payment_Gateway')) {
                require_once realpath(dirname(__FILE__) . '/../checkout/class-goat-payments.php');
                $Goat_Stripe_Gateway = new Goat_Stripe_Gateway();
            }

            if(empty($Goat_Stripe_Gateway->public_key)){
                goat_raffles_log_error("Couldn't retreive stripe credentials");
            }

            wp_enqueue_script('goat-products-script', goat_raffles_url . 'assets/js/goat-products.js', [], goat_raffles_version, true);
            
            if($_GET['nsl_bypass_cache']) {
                $product_id = 0;
                foreach( WC()->cart->get_cart() as $cart_item ){
                    $product_id = $cart_item['product_id'];
                    break;
                }
                
                wp_localize_script('goat-products-script', 'goatInfo', [
                    'ajax_url' => admin_url('admin-ajax.php'),
                    'public_key' => $Goat_Stripe_Gateway->public_key,
                    'user_id' => get_current_user_id(),
                    'raffle_id' => (is_singular('goat_raffles') ? get_the_ID() : ''),
                    'redirect_url' => get_home_url() . '/checkout?auto-submit=true',
                    'login_url' => get_home_url() . '/my-account',
                    'sso_product' => $product_id,
                ]);
            } else {
                wp_localize_script('goat-products-script', 'goatInfo', [
                    'ajax_url' => admin_url('admin-ajax.php'),
                    'public_key' => $Goat_Stripe_Gateway->public_key,
                    'user_id' => get_current_user_id(),
                    'raffle_id' => (is_singular('goat_raffles') ? get_the_ID() : ''),
                    'redirect_url' => get_home_url() . '/checkout?auto-submit=true',
                    'login_url' => get_home_url() . '/my-account',
                ]);
            }
            
            
         

            wp_enqueue_script('goat-stripe-scripts', 'https://js.stripe.com/v3/', [], '1.0', true);
            wp_enqueue_script('goat-countdown-script', goat_raffles_url . 'assets/js/goat-countdown.js', ['goat-stripe-scripts'], goat_raffles_version, false);
            wp_localize_script('goat-countdown-script', 'countdown_info', [
                'item_selector' => '.raffle-card',
                // 'button_selector' => '.raffle-card__button',
                // 'status_selector' => '.raffle-card__button',
                'open_status' => 'Win me',
                'card_statuses' => true,
                'not_started_status' => "Haven't started",
                'closed_status' => 'Draw closed',
                'deny_accessing_button' => true
            ]);
        }
        public function goat_admin_scripts(){
            wp_enqueue_script('goat-countdown-admin-script', goat_raffles_url . 'assets/js/goat-countdown.js', [], goat_raffles_version, false);
            wp_localize_script('goat-countdown-admin-script', 'countdown_info', [
                'item_selector' => '.database-raffle-item',
                'button_selector' => '.database-raffle-button',
                'status_selector' => '.database-raffle-status',
                'open_status' => 'Started',
                'not_started_status' => "Haven't started",
                'closed_status' => 'Draw closed',
                'deny_accessing_button' => false
            ]);
        }

         public function clear_add_checkout() {
            if (!isset($_POST['product_id'])) {
                wp_send_json_error(array('message' => 'Product ID is missing.'));
            }

            $product_id = intval($_POST['product_id']);

            // Clear the cart
            WC()->cart->empty_cart();

            // Add the product to the cart
            $added = WC()->cart->add_to_cart($product_id);

            if (!$added) {
                wp_send_json_error(array('message' => 'Failed to add the product to the cart.'));
            }

            $current_user = wp_get_current_user();
            $tierId = get_user_meta($current_user->ID, '_tier_id', true);
            $product = wc_get_product($product_id);

            // Get checkout HTML
            ob_start();

            if (empty($tierId) || $product->is_type('simple') || $_POST['is-upgrade']) {
                echo do_shortcode('[woocommerce_checkout]');
            } else {
                $message = _('You have already applied this tier. To upgrade or downgrade this tier, please visit your account <a href="' . get_home_url('my-account/orders/') . '">dashboard.</a>');
            
                extract(['message' => $message]);
                include realpath(dirname(__FILE__) . '/../../templates/checkout/checkout-message.php');
            }
            
            $checkout_html = ob_get_clean();
             wp_send_json_success([
                             'checkout_html' => $checkout_html,
                             'product_info' => [
                                 'content_type' => 'product',
                                 'content_id' => $product->get_id(),
                                 'num_items' => 1,
                                 'content_name' => $product->get_name(),
                                 'content_category' => ($product->get_type() === 'simple' ? 'One Time ' . $product->get_name() : 'VIP Member'),
                                 'value' => $product->get_price(),
                                 'currency' => 'AUD'
                             ],
                         ]);
        }
    }
endif;
$Goat_products = new Goat_products();
