<?php

class Purchase_Orders {

    public static $is_updating = false;

    public function __construct() {
        add_action( 'init', [ $this, 'register_purchase_orders_post_type' ] );
        add_action( 'admin_menu', [ $this, 'add_purchase_orders_to_woocommerce_menu' ] );
        add_action( 'add_meta_boxes', [ $this, 'add_purchase_order_meta_boxes' ] );
        add_action( 'save_post', [ $this, 'save_purchase_order_meta' ] );
        add_filter( 'manage_purchase_order_posts_columns', [ $this, 'set_custom_purchase_order_columns' ] );
        add_action( 'manage_purchase_order_posts_custom_column', [ $this, 'custom_purchase_order_column' ], 10, 2 );

        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_styles' ] );

        add_action( 'admin_menu', [ $this, 'rename_woocommerce_orders_submenu' ], 999 );
    }
    
    public function enqueue_admin_styles( $hook_suffix ) {
        global $post_type;
        if ( $post_type === 'purchase_order' ) {
            wp_enqueue_style( 'purchase_orders_admin_styles', wpo_assets_url . 'css/purchase-orders.css' );
        }
    }

    public function rename_woocommerce_orders_submenu() {
        global $submenu;

        if ( isset( $submenu['woocommerce'] ) ) {
            foreach ( $submenu['woocommerce'] as &$menu_item ) {
                if ( $menu_item[2] === 'wc-orders' ) {
                    $menu_item[0] = sprintf( __( 'Sales %s', 'woo-purchase-orders' ), $menu_item[0] );
                    break;
                }
            }
        }
    }

    public function register_purchase_orders_post_type() {
        $labels = array(
            'name'               => 'Purchase Orders',
            'singular_name'      => 'Purchase Order',
            'menu_name'          => 'Purchase Orders',
            'name_admin_bar'     => 'Purchase Order',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Purchase Order',
            'new_item'           => 'New Purchase Order',
            'edit_item'          => 'Edit Purchase Order',
            'view_item'          => 'View Purchase Order',
            'all_items'          => 'All Purchase Orders',
            'search_items'       => 'Search Purchase Orders',
            'not_found'          => 'No purchase orders found',
            'not_found_in_trash' => 'No purchase orders found in trash',
        );

        $args = array(
            'labels'             => $labels,
            'public'             => false,
            'publicly_queryable' => false,
            'show_ui'            => true,
            'show_in_menu'       => false,
            'query_var'          => true,
            'rewrite'            => array( 'slug' => 'purchase_order' ),
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_position'      => 58,
            'supports'           => array( 'title', ),
        );

        register_post_type( 'purchase_order', $args );
    }

    
    public function add_purchase_orders_to_woocommerce_menu() {
        add_submenu_page(
            'woocommerce',
            'Purchase Orders',
            'Purchase Orders',
            'manage_woocommerce',
            'edit.php?post_type=purchase_order'
        );
    }

    public function add_purchase_order_meta_boxes() {
        add_meta_box(
            'purchase_order_details',
            'Purchase Order Details',
            [ $this, 'purchase_order_meta_box_callback' ],
            'purchase_order',
            'normal',
            'high'
        );
    }

    public function purchase_order_meta_box_callback( $post ) {

        $order_date = get_the_date( 'Y-m-d', $post );
        $order_time = get_the_time( 'H:i', $post );
        $status = get_post_meta( $post->ID, '_purchase_order_status', true );
        $supplier = get_post_meta( $post->ID, '_purchase_order_supplier', true );
        $supplier_address = get_post_meta( $post->ID, '_purchase_order_supplier_address', true );
        $price = get_post_meta( $post->ID, '_purchase_order_price', true );
        $currency_symbol = get_woocommerce_currency_symbol();

        ?>
        <div class="field-group date">
            <label for="purchase_order_date"><?php echo __('Date:', 'woo-purchase-orders'); ?></label>
            <input type="date" id="purchase_order_date" name="purchase_order_date" value="<?php echo esc_attr( $order_date ); ?>" />
        </div>
        <div class="field-group time">
            <label for="purchase_order_time"><?php echo __('Time:', 'woo-purchase-orders'); ?></label>
            <input type="time" id="purchase_order_time" name="purchase_order_time" value="<?php echo esc_attr( $order_time ); ?>" />
        </div>
        <div class="field-group status">
            <label for="purchase_order_status"><?php echo __('Status:', 'woo-purchase-orders'); ?></label>
            <select id="purchase_order_status" name="purchase_order_status">
                <option value="pending" <?php selected( $status, 'pending' ); ?>><?php echo __('Pending', 'woo-purchase-orders'); ?></option>
                <option value="shipping" <?php selected( $status, 'shipping' ); ?>><?php echo __('Shipping', 'woo-purchase-orders'); ?></option>
                <option value="processing" <?php selected( $status, 'processing' ); ?>><?php echo __('Processing', 'woo-purchase-orders'); ?></option>
                <option value="completed" <?php selected( $status, 'completed' ); ?>><?php echo __('Completed', 'woo-purchase-orders'); ?></option>
            </select>
        </div>
        <div class="field-group price">
            <label for="purchase_order_price"><?php echo __('Price ', 'woo-purchase-orders'); ?><?php echo $currency_symbol; ?>:</label>
            <input type="number" id="purchase_order_price" name="purchase_order_price" value="<?php echo esc_attr( $price ); ?>" />
        </div>
        <div class="field-group supplier">
            <label for="purchase_order_supplier"><?php echo __('Supplier:', 'woo-purchase-orders'); ?></label>
            <input type="text" id="purchase_order_supplier" name="purchase_order_supplier" value="<?php echo esc_attr( $supplier ); ?>" />
        </div>
        <div class="field-group address">
            <label for="purchase_order_supplier_address">Supplier Address:</label>
            <textarea id="purchase_order_supplier_address" name="purchase_order_supplier_address"><?php echo esc_textarea( $supplier_address ); ?></textarea>
        </div>
        <?php
    }

    public function save_purchase_order_meta( $post_id ) {
        if ( self::$is_updating ) {
            return;
        }
        
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
    
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            error_log( 'User cannot edit post: ' . $post_id );
            return;
        }
    
        if ( isset( $_POST['purchase_order_status'] ) ) {
            update_post_meta( $post_id, '_purchase_order_status', sanitize_text_field( $_POST['purchase_order_status'] ) );
        }
    
        if ( isset( $_POST['purchase_order_price'] ) ) {
            update_post_meta( $post_id, '_purchase_order_price', sanitize_text_field( $_POST['purchase_order_price'] ) );
        }
    
        if ( isset( $_POST['purchase_order_supplier'] ) ) {
            update_post_meta( $post_id, '_purchase_order_supplier', sanitize_text_field( $_POST['purchase_order_supplier'] ) );
        }
    
        if ( isset( $_POST['purchase_order_supplier_address'] ) ) {
            update_post_meta( $post_id, '_purchase_order_supplier_address', sanitize_textarea_field( $_POST['purchase_order_supplier_address'] ) );
        }
    
        if ( isset( $_POST['purchase_order_date'] ) && isset( $_POST['purchase_order_time'] ) ) {
            $new_date = sanitize_text_field( $_POST['purchase_order_date'] );
            $new_time = sanitize_text_field( $_POST['purchase_order_time'] );
            $new_post_date = $new_date . ' ' . $new_time . ':00';
    
            self::$is_updating = true;
    
            wp_update_post( array(
                'ID' => $post_id,
                'post_date' => $new_post_date,
                'post_date_gmt' => get_gmt_from_date( $new_post_date ),
            ));
    
            self::$is_updating = false;
        }
    }

    public function set_custom_purchase_order_columns( $columns ) {
        $columns['purchase_order_status'] = 'Status';
        $columns['purchase_order_price'] = 'Price';
        return $columns;
    }
    
    public function custom_purchase_order_column( $column, $post_id ) {
        switch ( $column ) {
            case 'purchase_order_status':
                $status = get_post_meta( $post_id, '_purchase_order_status', true );
                echo esc_html( $status ? ucfirst( $status ) : 'N/A' );
                break;
    
            case 'purchase_order_price':
                $price = get_post_meta( $post_id, '_purchase_order_price', true );
                $price = is_numeric( $price ) ? (float) $price : 0;
                $currency_symbol = get_woocommerce_currency_symbol();
                echo esc_html( $currency_symbol . number_format( $price, 2 ) );
                break;
        }
    }
}