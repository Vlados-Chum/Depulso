<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_meta') ) :
    class Goat_meta {
        public function __construct() {
            add_action('add_meta_boxes', array($this, 'goat_meta_box'));
            add_action('save_post', array($this, 'goat_meta_box_data'));
            add_action('admin_enqueue_scripts', array($this, 'goat_enqueue_scripts'));
        }
        
        public function goat_enqueue_scripts() {
            wp_enqueue_script('thickbox');
            wp_enqueue_style('thickbox');
            wp_enqueue_script('media-upload');
            wp_enqueue_script('editor');
            wp_enqueue_script('word-count');
            wp_enqueue_script('quicktags');
            wp_enqueue_script('tiny_mce');

            wp_enqueue_style('goat-meta-styles', goat_raffles_url . '/assets/css/meta-settings.css');
        }

        public function goat_meta_box_data($post_id) {
            if (!isset($_POST['goat_meta_nonce']) || !wp_verify_nonce($_POST['goat_meta_nonce'], plugin_basename(goat_raffles_url_main))) {
                return;
            }

            // Check the user's permissions.
            if (!current_user_can('edit_post', $post_id)) {
                return;
            }


            // Update the meta field in the database.
            $metaFields = [
                'goat_raffle_description',
                'goat_is_public_raffle',
                'goat_type',
                'goat_raffle_media',
                'goat_raffle_start_date',
                'goat_raffle_end_date',
                'goat_valued_at',
                'goat_licences',
                'custom_spec_fields',
                'custom_devices_fields',
                'goat_is_attached',
                'goat_badge',
                'goat_color_picker',
                'goat_display_glow'
            ];
   
            foreach($metaFields as $metaField){
                if (isset($_POST[$metaField]) || $metaField === 'goat_is_attached') {
                    update_post_meta($post_id, '_' . $metaField, $_POST[$metaField]);
                }
            }

            if (isset($_POST['goat_raffle_products'])) {
                $selected_products = array_map('intval', $_POST['goat_raffle_products']);
                update_post_meta($post_id, '_goat_raffle_products', $selected_products);
            } else {
                delete_post_meta($post_id, '_goat_raffle_products');
            }
        }

        public function goat_meta_box() {
            add_meta_box(
                'goat_meta_box',
                __('Raffle settings', 'goat_raffles'),    
                array($this, 'goat_meta_box_html'), 
                'goat_raffles', 
                'normal'
            );
        }

        public function goat_meta_box_html($post) {
            ob_start(); 
            include realpath(dirname(__FILE__) . '/../../templates/cpts/meta-settings.php');
            echo ob_get_clean();
        }
    }
endif;
$Goat_meta = new Goat_meta();