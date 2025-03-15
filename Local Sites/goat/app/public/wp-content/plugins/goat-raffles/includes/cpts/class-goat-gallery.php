<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_gallery') ) :
    class Goat_gallery {
        public function __construct() {
            // scripts
            add_action('admin_enqueue_scripts', array($this, 'goat_gallery_enqueue_scripts'));

            // metaboxes
            add_action('add_meta_boxes', array($this, 'goat_gallery_add_meta_box'));
            add_action('save_post', array($this, 'goat_gallery_save_meta_box_data'));
        }

        public function goat_gallery_enqueue_scripts() {
            wp_enqueue_media();
            wp_enqueue_script('jquery-ui-sortable');
            wp_enqueue_script('goat-gallery-scripts', goat_raffles_url . '/assets/js/goat-gallery.js', array('jquery'), '1.0', true);
            wp_enqueue_style('goat-gallery-styles', goat_raffles_url . '/assets/css/meta-gallery.css');
        }

        public function goat_gallery_add_meta_box() {
            add_meta_box(
                'goat_gallery_meta_box',
                __('Raffle gallery', 'goat_raffles'),
                array($this, 'goat_gallery_meta_box_callback'),
                'goat_raffles',
                'side',
                'low'
            );
        }

        public function goat_gallery_meta_box_callback($post) {
            ob_start(); 
            include realpath(dirname(__FILE__) . '/../../templates/cpts/meta-gallery.php');
            echo ob_get_clean();
        }

        public function goat_gallery_save_meta_box_data($post_id) {
            if (!isset($_POST['goat_gallery_meta_box_nonce'])) {
                return;
            }
            if (!wp_verify_nonce($_POST['goat_gallery_meta_box_nonce'], 'goat_gallery_meta_box')) {
                return;
            }
            if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
                return;
            }
            if (!current_user_can('edit_post', $post_id)) {
                return;
            }

            if (isset($_POST['goat_gallery_gallery_data'])) {
                $gallery_data = array();
                foreach ($_POST['goat_gallery_gallery_data'] as $attachment_url) {
                    $gallery_data[] = $attachment_url;
                }
                update_post_meta($post_id, '_goat_gallery_gallery_data', $gallery_data);
            } else {
                delete_post_meta($post_id, '_goat_gallery_gallery_data');
            }
        }
    }
endif;

$Goat_gallery = new Goat_gallery();