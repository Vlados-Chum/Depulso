<?php

function base_scripts_styles() {
    $version   = 1;
    $in_footer = true;

    // styles
    // wp_enqueue_style('theme', get_stylesheet_uri(), [] );
    wp_enqueue_style('theme', get_stylesheet_uri(), [], filemtime(get_stylesheet_directory() . '/style.css'));
    wp_enqueue_style('main',  goat_assets_path.'css/style.css', [] );

    wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', [] );

    // scripts
    wp_deregister_script( 'jquery' );
        
    wp_enqueue_script('main',   goat_assets_path.'js/main.js' ,[], $version, $in_footer );   
    wp_enqueue_script('smooth_scroll',  goat_assets_path.'js/smooth-scroll.js',[], $version, $in_footer );
    wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], $version, $in_footer );
}
add_action( 'wp_enqueue_scripts', 'base_scripts_styles' );

add_filter( 'script_loader_tag', 'wsds_defer_scripts', 10, 3 );
function wsds_defer_scripts( $tag, $handle, $src ) {

	// The handles of the enqueued scripts we want to defer
	$defer_scripts = array( 
        'smooth_scroll',
	);

    if ( in_array( $handle, $defer_scripts ) ) {
        return '<script src="' . $src . '" defer async type="text/javascript"></script>' . "\n";
    }
    
    return $tag;
} 

// function remove_wp_includes_scripts() {
//     global $wp_scripts;
//     if (!is_admin()) {
//         foreach ($wp_scripts->registered as $script) {
//             if (strpos($script->src, '/wp-includes/js/dist/') !== false) {
//                 wp_deregister_script($script->handle);
//             }
//         }
//     }
// }

// add_action('wp_enqueue_scripts', 'remove_wp_includes_scripts', 100);