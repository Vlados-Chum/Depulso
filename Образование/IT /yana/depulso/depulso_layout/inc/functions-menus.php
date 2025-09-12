<?php

/**
 * Register manus
 */

function hw_register_menus() {
    register_nav_menus(
        array(
            'headerMenu' => __('Header menu', 'depulso'),
            'footerMenu' => __('Footer menu', 'depulso'),
        )
    );
}
add_action('after_setup_theme', 'hw_register_menus');

?>