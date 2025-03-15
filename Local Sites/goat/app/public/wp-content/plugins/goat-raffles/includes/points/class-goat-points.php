<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_points') ) :
    class Goat_points {
        public function __construct() {
            add_shortcode('goat_points_widget', [$this, 'goat_points_widget']);
        }

        public function goat_points_widget(){
            $user = wp_get_current_user();
            ob_start();

            if($user) {
                extract(['user' => $user]);
                include realpath(dirname(__FILE__) . '/../../templates/points/points-widget.php');
            }

            return ob_get_clean();
        }
    }
endif;
$Goat_points = new Goat_points();