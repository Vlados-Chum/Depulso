<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_clear_database') ) :
    class Goat_clear_database {
        public function __construct() {
            add_action('init', [$this, 'user']);
        }

        public function user() {
            $user = wp_get_current_user();
            // print_r(get_user_meta($user->ID));
            update_user_meta($user->ID, '_stripe_customer_id', '');
            update_user_meta($user->ID, '_stripe_payment_method', '');
            update_user_meta($user->ID, '_raffles_entries', 0);
            update_user_meta($user->ID, '_raffles_interval', 0);
            update_user_meta($user->ID, '_applied_double_package', '');
            update_user_meta($user->ID, '_paid_double_package', '');
            update_user_meta($user->ID, '_tier_id', '');
            update_user_meta($user->ID, '_applied_free_trial', '');
            update_user_meta($user->ID, '_points', '');

            // print_r('Current entries:' . get_user_meta($user->ID, '_raffles_entries', true));
            $args = [
                'post_type' => 'goat_raffles',
                'posts_per_page' => -1
            ];
            $rafflesArr = [];
            $query = new WP_Query($args);
            if($query -> have_posts()) {
                while($query -> have_posts()) {
                    $query -> the_post();

                        update_post_meta(get_the_ID(), '_goat_raffle_users', []);
                    }
            }
            wp_reset_postdata();
        }
    }
endif;
$Goat_clear_database = new Goat_clear_database();