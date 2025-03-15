<?php
// Include the necessary files manually
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_gtm') ) :
    class Goat_gtm {
        public function __construct() {
          add_action('wp_enqueue_scripts', [$this, 'goat_gtm_scripts']);
        }

        public function getIP() {
            if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) { // Cloudflare support
                $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
            } elseif (isset($_SERVER['REMOTE_ADDR']) === true) {
                $ip = $_SERVER['REMOTE_ADDR'];
                if (preg_match('/^(?:127|10)\.0\.0\.[12]?\d{1,2}$/', $ip)) {
                    if (isset($_SERVER['HTTP_X_REAL_IP'])) {
                        $ip = $_SERVER['HTTP_X_REAL_IP'];
                    } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
                    }
                }
            } else {
                $ip = '127.0.0.1';
            }
            if (in_array($ip, ['::1', '0.0.0.0', 'localhost'], true)) {
                $ip = '127.0.0.1';
            }
            $filter = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4);
            if ($filter === false) {
                $ip = '127.0.0.1';
            }
        
            return $ip;
        }
        
        public function goat_gtm_scripts(){
                   $user_info = [];
                   $custom_data = [];
                   $custom_data['login_status'] = 'guest';
                   if (is_user_logged_in()) {
                       $custom_data['login_status'] = 'logged_in';
                       $current_user = wp_get_current_user();

                       // Retrieve user meta information
                       $user_id = $current_user->ID;

                       $email = $current_user->user_email;
                       $first_name = get_user_meta($user_id, 'first_name', true);
                       $last_name = get_user_meta($user_id, 'last_name', true);
                       $phone = get_user_meta($user_id, 'billing_phone', true);
                       $state = get_user_meta($user_id, 'billing_state', true);
                       $country = 'Australia';

                       function hash_data($data) {
                           return hash('sha256', $data);
                       }

                       // Hash user data
                       $user_info = [
                           'em' => $email,
                           'fn' => $first_name,
                           'ln' => $last_name,
                           'ph' => $phone,
                           'st' => $state,
                           'country' => $country,
                           'external_id' => $user_id,
                           'client_ip_address' => $this->getIP(),
                       ];

                       $user_segment = (get_user_meta($user_id, '_subscription_ever_cancelled', true) ? 'return' : 'new');
                       $custom_data['user_segment'] = $user_segment;

                       if(get_user_meta($user_id, '_tier_id', true)) {
                           $tier_id = get_user_meta($user_id, '_tier_id', true);
                           $tier_name = get_the_title($tier_id);
                           $tier_type = get_post_meta($tier_id, '_raffles_interval', true) . 'ly';
                           
                           $custom_data['member_tier'] = $tier_name;
                           $custom_data['subscription_type'] = $tier_type;
                           $custom_data['first_joined'] = $current_user->user_registered;
                           
                           $custom_data['subscription_id'] = get_user_meta($user_id, '_goat_subscription_active', true);
                       }
                   }

                   wp_enqueue_script('goat-gtm-script', goat_raffles_url . 'assets/js/goat-gtm.js', [], goat_raffles_version, true);
                   wp_localize_script('goat-gtm-script', 'goatInfo', [
                       'is_admin' => is_user_logged_in(),
                       'user_info' => $user_info,
                       'custom_data' => $custom_data,
                       'raffle_info' => (is_singular('goat_raffles') ? [
                           'content_type' => 'giveway',
                           'content_id' => get_the_ID(),
                           'num_items' => 1,
                           'content_name' => get_the_title(get_the_ID()),
                           'content_category' => get_post_meta(get_the_ID(), '_goat_type', true),
                           'value' => get_post_meta(get_the_ID(), '_goat_valued_at', true),
                           'currency' => 'AUD'
                       ] : []),
                       'is_sign_up' => is_page('673'),
                   ]);
               }
    }
endif;
$Goat_gtm = new Goat_gtm();
