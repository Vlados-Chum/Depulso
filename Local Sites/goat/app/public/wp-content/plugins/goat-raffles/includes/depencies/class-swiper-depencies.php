<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Swiper_depencies') ) :
    class Swiper_depencies {
        public function __construct() {
            add_action('wp_enqueue_scripts', [$this, 'swiper_scripts']);
        }

        public function swiper_scripts() {
            wp_enqueue_style('goat-swiper-style',  'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
            wp_enqueue_script('goat-swiper-script', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], goat_raffles_version, true);
            // wp_enqueue_script('goat-swipers-script', goat_raffles_url . 'assets/js/goat-swipers.js', ['goat-swiper-script'], goat_raffles_version, true);
        }
    }
endif;
$Swiper_depencies = new Swiper_depencies();