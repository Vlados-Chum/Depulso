<?php

function theme_setup() {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'comment-form' );
    add_theme_support( 'comment-list' );
    add_theme_support( 'post-thumbnails' ); // img sizes addition
    add_theme_support( 'custom-logo' );
    add_theme_support( 'custom-background' );
    add_theme_support( 'custom-header' );
    add_theme_support( 'custom-footer' );
    add_theme_support( 'custom-sidebar' );
    add_theme_support( 'custom-menu' );
}

add_action('after_setup_theme', 'theme_setup');

// add_image_size('thumbnail_550x510', 550, 510, true); // img additional size
// add_image_size('thumbnail_680x600', 680, 600, true); // img additional size

/**
 * Languages setup
 */

function theme_localization(){
	load_theme_textdomain('ma', get_template_directory() . '/language');
	add_theme_support( 'automatic-feed-links' );
}

/**
 * Custom posts setup
 */

function mytheme_custom_post_formats() {
   add_theme_support('post-formats', array('quote', 'image'));
}

/*
 * DISPLAY (enqueue) styles by name
 */

function fb_css_blocks( $css_name='' ){
    $path = get_template_directory() . '/assets/css/'.$css_name.'.css';
    if( file_exists( $path ) ){
        static $arr_css_names = array();
        if( !in_array( $css_name, $arr_css_names ) ){
            $arr_css_names[] = $css_name;
            $handle   = fopen( $path, 'r' );
            $contents = fread( $handle, filesize( $path ) );
            fclose( $handle );
            return chr( 10 ) . '<style id="' . $css_name . '">' . $contents . '</style>' . chr( 10 );
            return $path;
        } else {
            return '';
        }
    }
}

/*
 * print all css for site
 */

function the_css_blocks(){
    if( have_rows('fb') ){
        while( have_rows('fb') ){ 
            the_row();
            echo fb_css_blocks( get_row_layout() );
        }
    }
}

?>

