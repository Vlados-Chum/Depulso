<?php

/**
 * Styles and scripts registration
 */
function hw_enqueue_styles_scripts() {

    // Styles
    wp_enqueue_style( 'theme', get_stylesheet_uri() ); // Стиль текущей темы

    wp_enqueue_style( 'main', get_template_directory_uri() . '/assets/css/style.css', [], filemtime(get_template_directory() . '/assets/css/style.css') ); // Добавляем filemtime для правильного кэширования

     wp_enqueue_style( 'pages', get_template_directory_uri() . '/assets/css/page.css', [], filemtime(get_template_directory() . '/assets/css/page.css') );
     
    wp_enqueue_style( 'swiper-style', 
    'https://unpkg.com/swiper/swiper-bundle.min.css', [], null, 'all' ); // Стиль для Swiper

    // Scripts
    wp_enqueue_script( 'index', get_template_directory_uri() . '/assets/js/index.js', [], filemtime(get_template_directory() . '/assets/js/index.js'), true ); // Добавляем filemtime
    wp_enqueue_script( 'burger', get_template_directory_uri() . '/assets/js/burger.js', [], filemtime(get_template_directory() . '/assets/js/burger.js'), true ); // Скрипт для бургера
    wp_enqueue_script( 'swiper-script', 'https://unpkg.com/swiper/swiper-bundle.min.js', [], null, true ); // Скрипт для Swiper
}

/**
 * Styles and scripts initialization
 */
add_action( 'wp_enqueue_scripts', 'hw_enqueue_styles_scripts' );


?>
