<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_winners') ) :
    class Goat_winners {
        public function __construct() {
            add_action('add_meta_boxes', array($this, 'goat_meta_box'));
            add_action('save_post', array($this, 'goat_meta_box_data'));
            add_action('admin_enqueue_scripts', array($this, 'goat_enqueue_scripts'));
        }
        
        public function goat_enqueue_scripts() {
            // wp_enqueue_script('thickbox');
            // wp_enqueue_style('thickbox');
            wp_enqueue_script('media-upload');
            // wp_enqueue_script('editor');
            // wp_enqueue_script('word-count');
            // wp_enqueue_script('quicktags');
            // wp_enqueue_script('tiny_mce');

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
                // 'raffle_id',
                // 'winner_name',
                // 'winner_id',
                'winner_img',
                // 'winner_text'
            ];
   
            foreach($metaFields as $metaField){
                if (isset($_POST[$metaField])) {
                    update_post_meta($post_id, '_' . $metaField, $_POST[$metaField]);
                }
            }
        }

        public function goat_meta_box() {
            add_meta_box(
                'goat_meta_box',
                __('Winner settings', 'goat_raffles'),    
                array($this, 'goat_meta_box_html'), 
                'previous_winners', 
                'normal'
            );
        }

        public function goat_meta_box_html($post) {
            ob_start(); 
            include realpath(dirname(__FILE__) . '/../../templates/cpts/winners-settings.php');
            echo ob_get_clean();
        }
    }
endif;
$Goat_winners = new Goat_winners();