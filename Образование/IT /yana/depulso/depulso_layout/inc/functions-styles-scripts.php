<?php

/**
 * Styles and scripts registration
 */

function hw_enqueue_styles_scripts() {
   
   // Styles

   wp_enqueue_style( 'theme', get_stylesheet_uri() );
   wp_enqueue_style( 'main', get_template_directory_uri() . '/assets/css/style.css', [], time() );
   wp_enqueue_style( 'swiper-style', 'https://unpkg.com/swiper/swiper-bundle.min.css', [], null, 'all' );

   // Scritps

   wp_enqueue_script( 'index', get_template_directory_uri() . '/assets/js/index.js', [], time(), true );
   wp_enqueue_script( 'burger', get_template_directory_uri() . '/assets/js/burger.js', [], time(), true );
   wp_enqueue_script( 'swiper-script', 'https://unpkg.com/swiper/swiper-bundle.min.js', [], null, true );

}

/**
 * Styles and scripts initialization
 */

add_action('wp_enqueue_scripts', 'hw_enqueue_styles_scripts', );

?>