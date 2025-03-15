<?php

function register_product_type() {
    if (!class_exists('GoatProductsType') && class_exists('WC_Product')) {
        class GoatProductsType extends WC_Product {
            public function get_type() {
                return 'goat_subscription';
            }
        }
    }
}

class GoatProductManager {
    public function __construct() {
        add_action('init', 'register_product_type');
        add_filter('woocommerce_product_class', [$this, 'set_product_class'], 10, 2);
        add_filter('product_type_selector', [$this, 'add_product_type_selector']);
        add_action('woocommerce_product_options_general_product_data', [$this, 'show_product_type_price']);
    }
  

    public function set_product_class($classname, $product_type) {
        if ($product_type == 'goat_subscription') {
            $classname = 'GoatProductsType';
        }
        return $classname;
    }

    public function add_product_type_selector($types) {
        $types = [
            'simple' => __('One-time entry', 'goat_raffles'),
            'goat_subscription' => __('Goat tier', 'goat_raffles')
        ];
        return $types;
    }

    public function show_product_type_price() {
        global $product_object;
        if ($product_object && 'goat_subscription' === $product_object->get_type()) {
            wc_enqueue_js("
                $('.product_data_tabs .general_tab').addClass('show_if_goat_subscription').show();
                $('.pricing').addClass('show_if_goat_subscription').show();
            ");
        }
    }
}

new GoatProductManager();