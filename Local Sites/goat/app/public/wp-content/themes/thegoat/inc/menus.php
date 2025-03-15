<?php


//===Theme main front menus===
register_nav_menus( array(
    'HeaderMenu' => __( 'Header Menu', 'gt' ),
    'HeaderMobileMenu' => __( 'Header Mobile Menu', 'gt' ),
    'HeaderMobileMenuHelp' => __( 'Header Mobile Menu Help', 'gt' ),
    'FooterMenu' => __( 'Footer Menu', 'gt' ),
) );


//===ACF options admin menu===
if( function_exists('acf_add_options_page') ) {
    
    acf_add_options_page();
    acf_add_options_page('Live draws');
    acf_add_options_page('Modals');
}