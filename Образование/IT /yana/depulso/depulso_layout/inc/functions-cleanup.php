<?php

/**
 * Admin panel switch off
 */

add_filter('show_admin_bar', '__return_false');


/**
 * wpautop (WYSIWYG <p></p> wrapper) switching off
 */

add_filter('acf/format_value/type=wysiwyg', 'clean_p_tags_around_media', 10, 3);

function clean_p_tags_around_media($value, $post_id, $field) {
    // Убираем <p> вокруг изображений
    $value = preg_replace('/<p>\s*(<img [^>]+>)\s*<\/p>/i', '$1', $value);

    // Убираем <p> вокруг iframe (видео)
    $value = preg_replace('/<p>\s*(<iframe [^>]+><\/iframe>)\s*<\/p>/i', '$1', $value);

    // Убираем <p> вокруг видео тега
    $value = preg_replace('/<p>\s*(<video [^>]+>.*?<\/video>)\s*<\/p>/is', '$1', $value);

    return $value;
}


/**
 * Unnessesary and danger action hooks removal
 */

remove_action('wp_head', 'print_emoji_detection_script', 7 );
remove_action('admin_print_scripts', 'print_emoji_detection_script' );
remove_action('wp_print_styles', 'print_emoji_styles' );
remove_action('admin_print_styles', 'print_emoji_styles' );
remove_action('wp_head', 'wp_resource_hints', 2 );
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'rest_output_link_wp_head');
remove_action('wp_head', 'wp_shortlink_wp_head', 10);
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');

add_action('init', function(){
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
    remove_action('wp_head', 'wp_oembed_add_host_js');
    remove_action('wp_head', 'wp_generator');
}, PHP_INT_MAX - 1);

?>