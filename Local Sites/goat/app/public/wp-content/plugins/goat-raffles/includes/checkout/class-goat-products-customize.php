<?php
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_products_customize') ) :
    class Goat_products_customize {
        private $types;
        public function __construct() {   
            $this->types = [
                'simple' => __('One-time entry', 'goat_raffles'),
                'goat_subscription' => __('Goat tier', 'goat_raffles'),
            ];

            add_filter('manage_edit-product_columns', array($this, 'add_product_type_column'));
            add_action('pre_get_posts', array($this, 'sort_product_type_column'));
            add_action('manage_product_posts_custom_column', array($this, 'display_product_type_column'), 10, 2);
            add_filter('manage_edit-product_sortable_columns', array($this, 'sortable_product_type_column'));
            add_action('admin_enqueue_scripts', array($this, 'goat_products_customize_enqueue_scripts'));

            // custom fields
            add_action('woocommerce_product_options_general_product_data',  array($this, 'goat_product_custom_fields'));
            add_action('woocommerce_process_product_meta',  array($this, 'goat_product_custom_fields_save'));


            add_filter( 'wc_order_statuses', array($this, 'wc_renaming_order_status'));
        }

        public function wc_renaming_order_status( $order_statuses ) {
            $order_statuses['wc-on-hold'] = _x('Downgraded or Upgraded', 'Order status', 'woocommerce');
            $order_statuses['wc-completed'] = _x( 'Delivered', 'Order status', 'woocommerce');
            $order_statuses['wc-shipped'] = _x( 'Shipped', 'Order status', 'woocommerce');
            
            return $order_statuses;
        }

        public function add_product_type_column($columns) {
            $new_columns = array();

            foreach ($columns as $key => $column) {
                $new_columns[$key] = $column;
                if ($key === 'thumb') { // Add the custom column after the product name column
                    $new_columns['product_type'] = __('Type', 'goat_raffles');
                }
            }
            unset($new_columns['thumb']);

            return $new_columns;
        }
 
        public function display_product_type_column($column, $post_id) {
            if ($column === 'product_type') {
                $product = wc_get_product($post_id);
                echo $this->types[$product->get_type()];
            }
        }

        public function sortable_product_type_column($columns) {
            $columns['product_type'] = 'product_type';
            return $columns;
        }
  
        public function sort_product_type_column($query) {
            if (!is_admin()) return;

            $orderby = $query->get('orderby');
            if ('product_type' === $orderby) {
                $query->set('meta_key', '_product_type');
                $query->set('orderby', 'meta_value');
            }
        }

        public function goat_products_customize_enqueue_scripts(){
            if ('product' == get_post_type()) {
                wp_enqueue_script('goat-table-script', goat_raffles_url . '/assets/js/goat-table.js', array('jquery'), '1.0', true);
            }
            wp_enqueue_style('goat-products-customize-styles', goat_raffles_url . '/assets/css/goat-products-customize.css'); 
        }

        public function goat_product_custom_fields()
        {
            global $woocommerce, $post;
            echo '<div class="goat-products-fields">';

                $product = wc_get_product(get_the_ID());
                if($product->get_type() === 'goat_subscription') {
                    // echo '<div class="options_group">';
                    // woocommerce_wp_text_input(
                    //     array(
                    //         'id' => '_yearly_price',
                    //         'placeholder' => '',
                    //         'label' => __('Yearly price', 'goat_raffles'),
                    //         'type' => 'text',
                    //         'custom_attributes' => array(
                    //             'step' => '1',
                    //             'min' => '1'
                    //         )
                    //     )
                    // );
                    // woocommerce_wp_text_input(
                    //     array(
                    //         'id' => '_yearly_price_sale',
                    //         'placeholder' => '',
                    //         'label' => __('Yearly price sale (optional)', 'goat_raffles'),
                    //         'type' => 'text',
                    //         'custom_attributes' => array(
                    //             'step' => '1',
                    //             'min' => '1'
                    //         )
                    //     )
                    // );
                    // echo '</div>';

                    woocommerce_wp_select(array(
                        'id'          => '_raffles_interval',
                        'label'       => __('Raffles interval', 'goat_raffles'),
                        'desc_tip'    => false,
                        'options'     => array(
                            'day'     => __('Day', 'goat_raffles'),
                            'week'    => __('Week', 'goat_raffles'),
                            'month'   => __('Month', 'goat_raffles'),
                            'year'    => __('Year', 'goat_raffles')
                        )
                    ));
                    woocommerce_wp_text_input(
                        array(
                            'id' => '_raffles_interval_count',
                            'placeholder' => 'Raffles interval count',
                            'label' => __('Raffles interval count', 'goat_raffles'),
                            'type' => 'number',
                            'custom_attributes' => array(
                                'step' => '1',
                                'min' => '1'
                            )
                        )
                    );
                 
                }
                
                if($product->get_type() === 'simple') {
                    woocommerce_wp_text_input(
                        array(
                            'id' => '_raffles_entries',
                            'placeholder' => 'Raffles entries per interval',
                            'label' => __('Raffles entries count', 'goat_raffles'),
                            'type' => 'number',
                            'custom_attributes' => array(
                                'step' => '1',
                                'min' => '1'
                            )
                        )
                    );
                }

                woocommerce_wp_text_input(
                    array(
                        'id' => '_points_per_purchase',
                        'placeholder' => 'Points per purchase',
                        'label' => __('Points per purchase', 'goat_raffles'),
                        'type' => 'number',
                        'custom_attributes' => array(
                            'step' => '1',
                            'min' => '1'
                        )
                    )
                );

                // Container for repeater fields
                if($product->get_type() !== 'simple') {
                echo '<table style="padding: 0 10px" id="goat_entries_table_container">';
                    echo '<thead>';
                        echo '<tr>';
                        echo '<th>Interval:</th>';
                        echo '<th>Entries:</th>';
                        echo '<th>Total:</th>';
                        echo '<th><button type="button" id="add_goat_entry_field" class="button">Add</button></th>';
                        echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';
                        // Retrieve existing values
                        $goat_entries_table = get_post_meta( $post->ID, '_goat_entries_table', true );
                        $values = [];
                        if (!empty( $goat_entries_table ) && is_array( $goat_entries_table ) ) {
                            foreach ( $goat_entries_table as $i => $field ) {
                                $values[] = $field;

                                echo '<tr class="goat_entry_field">';
                                    echo '<td>' . $i + 1 . '</td>';
                                    echo '<td>';
                                        woocommerce_wp_text_input(array(
                                            'id'          => 'goat_entries_table[]',
                                            'label'       => __('Entries Quantity:', 'goat_raffles'),
                                            'value'       => esc_attr( $field ),
                                            'type' => 'number',
                                        ));
                                    echo '</td>';
                                    echo '<td>' . array_sum($values) .'</td>';
                                    echo '<td><button type="button" class="button remove_goat_entry_field">Remove</button></td>';
                                echo '</tr>';
                            }
                        }
                    echo '<tbody>';
                echo '</table>';
            }
            echo '</div>';
        }
        
        public function goat_product_custom_fields_save($post_id)
        { 
            $woocommerce_yearly_price_text_field = $_POST['_yearly_price'];
            if (!empty($woocommerce_yearly_price_text_field))
                update_post_meta($post_id, '_yearly_price', esc_attr($woocommerce_yearly_price_text_field));
                $woocommerce_yearly_price_sale_text_field = $_POST['_yearly_price_sale'];
                if (!empty($woocommerce_yearly_price_sale_text_field))
                    update_post_meta($post_id, '_yearly_price_sale', esc_attr($woocommerce_yearly_price_sale_text_field));

            // Custom Product Text Field
            $woocommerce_custom_product_text_field = $_POST['_raffles_interval'];
            if (!empty($woocommerce_custom_product_text_field))
                update_post_meta($post_id, '_raffles_interval', esc_attr($woocommerce_custom_product_text_field));
            // Custom Product Number Field
            $woocommerce_custom_product_number_field = $_POST['_raffles_interval_count'];
            if (!empty($woocommerce_custom_product_number_field))
                update_post_meta($post_id, '_raffles_interval_count', esc_attr($woocommerce_custom_product_number_field));
            // Custom Product Textarea Field
            $woocommerce_custom_procut_textarea = $_POST['_raffles_entries'];
            if (!empty($woocommerce_custom_procut_textarea))
                update_post_meta($post_id, '_raffles_entries', esc_html($woocommerce_custom_procut_textarea));

            
            $points_per_purchase = $_POST['_points_per_purchase'];
            if (!empty($points_per_purchase))
                update_post_meta($post_id, '_points_per_purchase', esc_attr($points_per_purchase));


            // Custom Product Table Field
            $goat_entries_table = isset( $_POST['goat_entries_table'] ) ? array_map( 'sanitize_text_field', $_POST['goat_entries_table'] ) : array();
                update_post_meta( $post_id, '_goat_entries_table', $goat_entries_table );
        }
    }
endif;
$Goat_products_customize = new Goat_products_customize();