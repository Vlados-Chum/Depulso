<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_shortcode') ) :
    class Goat_shortcode {
        public function __construct() {
            add_action('admin_enqueue_scripts', array($this, 'goat_shortcode_enqueue_scripts'));

           add_action('add_meta_boxes', array($this, 'goat_shortcode_cpt_meta_box'));
        }

        public function goat_shortcode_cpt_meta_box() {
            add_meta_box(
                'goat_shortcode_metabox',
                __('Raffle shortcode', 'goat_raffles'),
                array($this, 'goat_shortcode_metabox_callback'),
                'goat_raffles', 
                'side',
                'low'
            );
        }

        public function goat_shortcode_enqueue_scripts() {
            wp_enqueue_style('goat-shortcode-styles', goat_raffles_url . '/assets/css/meta-shortcode.css');
        }
        
        public function goat_shortcode_metabox_callback($post) {
            ob_start(); 
            include realpath(dirname(__FILE__) . '/../../templates/cpts/meta-shortcode.php');
            echo ob_get_clean();
        }
    }
endif;
$Goat_shortcode = new Goat_shortcode();