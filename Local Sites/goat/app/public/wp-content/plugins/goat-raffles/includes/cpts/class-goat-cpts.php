<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_cpts') ) :
    class Goat_cpts {
        public function __construct() {
            add_action('init', array($this, 'raffles_post_type'));
            add_action('init', array($this, 'feedback_post_type'));
            add_action('init', array($this, 'winners_post_type'));
            
            add_action('wp_head', array($this, 'goat_raffles_noindex_nofollow'));
        }

        public function goat_raffles_noindex_nofollow() {
            // Check if we are on a singular page and the post type is your custom CPT
            if (is_singular('goat_feedback')) {
                echo '<meta name="robots" content="noindex, nofollow">' . "\n";
            }
        }
        

        public function raffles_post_type() {
            register_post_type('goat_raffles', [
                'labels' => [
                    'name'               => 'Giveaways',
                    'singular_name'      => 'Giveaway',
                    'add_new'            => 'Add Giveaway',
                    'add_new_item'       => 'Adding a new Giveaway',
                    'edit_item'          => 'Editing Giveaway',
                    'new_item'           => 'New Giveaway',
                    'view_item'          => 'View Giveaway',
                    'search_items'       => 'Find Giveaway',
                    'not_found'          => 'Not find',
                    'not_found_in_trash' => 'Not find in the trash',
                    'menu_name'          => 'Giveaways',
                ],
                'menu_icon'          => 'dashicons-tickets',
                'public'             => true,
                'menu_position'      => 5,
                'supports'           => [
                    'title', 'edtor', 'thumbnail'
                ],
                'has_archive'        => true,
                'rewrite'            => [
                    'slug' => 'giveaways'
                ],
                'numberposts'        => -1
            ]); 
        }

        public function feedback_post_type() {
            register_post_type('goat_feedback', [
                'labels' => [
                    'name'               => 'Feedback',
                    'singular_name'      => 'Feedback',
                    'add_new'            => 'Add Feedback',
                    'add_new_item'       => 'Adding a new Feedback',
                    'edit_item'          => 'Editing Feedback',
                    'new_item'           => 'New Feedback',
                    'view_item'          => 'View Feedback',
                    'search_items'       => 'Find Feedback',
                    'not_found'          => 'Not find',
                    'not_found_in_trash' => 'Not find in the trash',
                    'menu_name'          => 'Feedback',
                ],
                'menu_icon'          => 'dashicons-feedback',
                'public'             => true,
                'menu_position'      => 5,
                'supports'           => [
                    'title', 'editor'
                ],
                'has_archive'        => false,
                'rewrite'            => [
                    'slug' => 'feedback'
                ],
                'numberposts'        => -1
            ]); 
        }

        public function winners_post_type() {
            register_post_type('previous_winners', [
                'labels' => [
                    'name'               => 'Previous winners',
                    'singular_name'      => 'Previous winners',
                    'add_new'            => 'Add winner',
                    'add_new_item'       => 'Adding a new winner',
                    'edit_item'          => 'Editing winner',
                    'new_item'           => 'New winner',
                    'view_item'          => 'View winner',
                    'search_items'       => 'Find winner',
                    'not_found'          => 'Not find',
                    'not_found_in_trash' => 'Not find in the trash',
                    'menu_name'          => 'Winners',
                ],
                'menu_icon'          => 'dashicons-feedback',
                'public'             => true,
                'menu_position'      => 5,
                'supports'           => [
                    'title'
                ],
                'has_archive'        => true,
                'rewrite'            => [
                    'slug' => 'winners'
                ],
                'numberposts'        => -1
            ]); 
        }
    }
endif;
$Goat_cpts = new Goat_cpts();