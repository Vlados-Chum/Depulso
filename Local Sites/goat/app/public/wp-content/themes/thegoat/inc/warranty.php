<?php
/**
 * Warranty requests handler
 */
add_action('init', 'register_warranty_request_post_type');
function register_warranty_request_post_type() {
    register_post_type('warranty_request', array(
        'labels' => array(
            'name' => __('Warranty Requests', 'thegoat'),
            'singular_name' => __('Warranty Request', 'thegoat'),
            'menu_name' => __('Warranty Requests', 'thegoat'),
            'add_new' => __('Add New Request', 'thegoat'),
            'add_new_item' => __('Add New Warranty Request', 'thegoat'),
            'edit_item' => __('Edit Warranty Request', 'thegoat'),
            'new_item' => __('New Warranty Request', 'thegoat'),
            'view_item' => __('View Warranty Request', 'thegoat'),
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => false,
        'supports' => array('title', 'editor', 'custom-fields'),
        'capability_type' => 'post',
    ));
}


add_action('add_meta_boxes', 'add_warranty_request_meta_boxes');
function add_warranty_request_meta_boxes() {
    add_meta_box(
        'warranty_request_details',
        __('Warranty Request Details', 'thegoat'),
        'render_warranty_request_meta_box',
        'warranty_request',
        'normal',
        'default'
    );
}


function render_warranty_request_meta_box($post) {
    $order_id = get_post_meta($post->ID, 'order_id', true);
    $customer_name = get_post_meta($post->ID, 'customer_name', true);
    $customer_email = get_post_meta($post->ID, 'customer_email', true);
    $complaint_type = get_post_meta($post->ID, 'complaint_type', true);
    $complaint_item = get_post_meta($post->ID, 'complaint_item', true);

    echo '<p><strong>' . __('Order ID:', 'thegoat') . '</strong> ' . esc_html($order_id) . '</p>';
    echo '<p><strong>' . __('Customer Name:', 'thegoat') . '</strong> ' . esc_html($customer_name) . '</p>';
    echo '<p><strong>' . __('Customer Email:', 'thegoat') . '</strong> ' . esc_html($customer_email) . '</p>';
    echo '<p><strong>' . __('Complaint Type:', 'thegoat') . '</strong> ' . esc_html($complaint_type === 'item' ? __('Specific Item', 'thegoat') : __('Entire Order', 'thegoat')) . '</p>';

    if ($complaint_item) {
        echo '<p><strong>' . __('Complaint Item ID:', 'thegoat') . '</strong> ' . esc_html($complaint_item) . '</p>';
    }
}


add_action('admin_menu', 'add_warranty_requests_submenu', 99);

function add_warranty_requests_submenu() {
    add_submenu_page(
        'woocommerce',
        __('Warranty Requests', 'thegoat'),
        __('Warranty Requests', 'thegoat'),
        'manage_woocommerce',
        'edit.php?post_type=warranty_request'
    );
}


add_action('restrict_manage_posts', 'add_warranty_request_filter_field');
function add_warranty_request_filter_field($post_type) {
    if ($post_type !== 'warranty_request') {
        return;
    }

    $current_duration_hours = get_option('warranty_order_duration', 1);

    echo '<div id="warranty-duration-container" style="display:none;">';
    echo '<label for="warranty_order_duration" style="margin-right: 10px;">' . __('Warranty Duration (hours):', 'thegoat') . '</label>';
    echo '<input type="number" name="warranty_order_duration" id="warranty_order_duration" value="' . esc_attr($current_duration_hours) . '" min="1" step="0.1" />';
    echo '<button type="submit" name="save_warranty_duration" value="1" class="button">' . __('Save', 'thegoat') . '</button>';
    echo '</div>';
}



add_action('admin_footer', 'move_warranty_request_field');
function move_warranty_request_field() {
    $screen = get_current_screen();

    if ($screen->post_type !== 'warranty_request') {
        return;
    }
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var container = document.getElementById('warranty-duration-container');
            if (container) {
                container.style.display = 'block';

                var alignLeftActions = document.querySelectorAll('.tablenav .actions.alignleft');
                if (alignLeftActions.length > 0) {
                    var lastAlignLeftAction = alignLeftActions[alignLeftActions.length - 1];
                    lastAlignLeftAction.insertAdjacentElement('afterend', container);
                }
            }
        });
    </script>
    <?php
}


add_action('admin_init', 'save_warranty_duration_from_list');
function save_warranty_duration_from_list() {
    if (isset($_GET['save_warranty_duration']) && isset($_GET['warranty_order_duration'])) {
        if (!current_user_can('manage_woocommerce')) {
            return;
        }

        $new_duration_hours = floatval($_GET['warranty_order_duration']);
        update_option('warranty_order_duration', $new_duration_hours);

        wp_redirect(remove_query_arg(['save_warranty_duration'], wp_get_referer()));
        exit;
    }
}



add_action('admin_post_submit_warranty_request', 'handle_warranty_request');

function handle_warranty_request() {

    error_log('Post data:' . print_r($_POST, true));
    
    if (!isset($_POST['order_id'], $_POST['complaint_text'], $_POST['complaint_type'])) {
        wp_die(__('Invalid form submission.', 'thegoat'));
    }

    $order_id = intval($_POST['order_id']);
    $complaint_text = sanitize_textarea_field($_POST['complaint_text']);
    $complaint_type = sanitize_text_field($_POST['complaint_type']);
    $complaint_item = isset($_POST['complaint_item']) ? intval($_POST['complaint_item']) : null;
    $product_name = html_entity_decode(get_the_title($complaint_item), ENT_QUOTES, 'UTF-8');
    $product_name = esc_html($product_name);
    
    $request_title = $complaint_type === 'item' ? 'Product: ' . esc_html($product_name) : 'Order #' . $order_id;

    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die(__('Invalid order ID.', 'thegoat'));
    }

    $customer_id = $order->get_customer_id();
    $customer_email = $order->get_billing_email();
    $customer_name = $order->get_billing_first_name() . ' ' . $order->get_billing_last_name();

    $request_data = array(
        'post_title' => sprintf(__('Warranty Request for %s', 'thegoat'), $request_title),
        'post_content' => $complaint_text,
        'post_status' => 'publish',
        'post_type' => 'warranty_request',
        'meta_input' => array(
            'order_id' => $order_id,
            'customer_id' => $customer_id,
            'customer_name' => $customer_name,
            'customer_email' => $customer_email,
        ),
    );

    $request_id = wp_insert_post($request_data);

    $order->update_status('warranty', __('Order moved to warranty status.', 'thegoat'));

    // email to website admin
    wp_mail(
        get_option('admin_email'),
        __('New Warranty Request Submitted', 'thegoat'),
        sprintf(
            __('A new warranty request has been submitted. Below are the details:' . "\n\n" .
            'Request ID: %d' . "\n" .
            'Order ID: %d' . "\n" .
            'Order Date: %s' . "\n" .
            'Order Total: $%s' . "\n\n" .
            'Customer Details:' . "\n" .
            'Name: %s' . "\n" .
            'Email: %s' . "\n" .
            'Phone: %s' . "\n" .
            'Address: %s, %s, %s, %s, %s' . "\n\n" .
            'Complaint for: %s' . "\n" .
            'Complaint Text: %s', 
            'thegoat'),
            $request_id,
            $order_id,
            $order->get_date_created()->date('F j, Y'),
            wc_format_decimal($order->get_total(), 2),
            $customer_name,
            $customer_email,
            $order->get_billing_phone(),
            $order->get_billing_address_1(),
            $order->get_billing_address_2(),
            $order->get_billing_city(),
            $order->get_billing_state(),
            $order->get_billing_country(),
            $complaint_type === 'item' ? 'Product ' . esc_html($product_name) : __('Entire Order', 'thegoat'),
            $complaint_text
        )
    );

    // email to customer
    wp_mail(
        $customer_email,
        __('Your Warranty Request Has Been Submitted', 'thegoat'),
        sprintf(
            __('A new warranty request has been submitted. Below are the details:' . "\n\n" .
            'Request ID: %d' . "\n" .
            'Order ID: %d' . "\n" .
            'Order Date: %s' . "\n" .
            'Order Total: $ %s' . "\n\n" .
            'Customer Details:' . "\n" .
            'Name: %s' . "\n" .
            'Email: %s' . "\n" .
            'Phone: %s' . "\n" .
            'Address: %s, %s, %s, %s, %s' . "\n\n" .
            'Complaint for: %s' . "\n" .
            'Complaint Text: %s', 
            'thegoat'),
            $request_id,
            $order_id,
            $order->get_date_created()->date('F j, Y'),
            wc_format_decimal($order->get_total(), 2),
            $customer_name,
            $customer_email,
            $order->get_billing_phone(),
            $order->get_billing_address_1(),
            $order->get_billing_address_2(),
            $order->get_billing_city(),
            $order->get_billing_state(),
            $order->get_billing_country(),
            $complaint_type === 'item' ? 'Product ' . esc_html($product_name) : __('Entire Order', 'thegoat'),
            $complaint_text
        )
    );   

    wp_safe_redirect(add_query_arg(array(
        'request' => 'sent',
    ), wc_get_account_endpoint_url('orders')));

    exit;
}


add_filter('wc_order_statuses', 'add_warranty_order_status');
function add_warranty_order_status($order_statuses) {
    $order_statuses['wc-warranty'] = _x('Warranty', 'Order status', 'thegoat');
    return $order_statuses;
}

add_action('init', 'register_warranty_order_status');
function register_warranty_order_status() {
    register_post_status('wc-warranty', array(
        'label' => _x('Warranty', 'Order status', 'thegoat'),
        'public' => true,
        'exclude_from_search' => false,
        'show_in_admin_all_list' => true,
        'show_in_admin_status_list' => true,
        'label_count' => _n_noop('Warranty (%s)', 'Warranty (%s)', 'thegoat'),
    ));
}


add_filter('manage_warranty_request_posts_columns', 'warranty_request_columns');
function warranty_request_columns($columns) {
    $columns['order_id'] = __('Order ID', 'thegoat');
    $columns['customer_name'] = __('Customer Name', 'thegoat');
    $columns['customer_email'] = __('Customer Email', 'thegoat');
    return $columns;
}

add_action('manage_warranty_request_posts_custom_column', 'warranty_request_custom_column', 10, 2);
function warranty_request_custom_column($column, $post_id) {
    switch ($column) {
        case 'order_id':
            echo esc_html(get_post_meta($post_id, 'order_id', true));
            break;
        case 'customer_name':
            echo esc_html(get_post_meta($post_id, 'customer_name', true));
            break;
        case 'customer_email':
            echo esc_html(get_post_meta($post_id, 'customer_email', true));
            break;
    }
}


/**
 * Cron event registering
 */
add_action('init', function () {
    if (!wp_next_scheduled('check_warranty_orders_cron')) {
        wp_schedule_event(time(), 'hourly', 'check_warranty_orders_cron');
    }
});

register_deactivation_hook(__FILE__, function () {
    wp_clear_scheduled_hook('check_warranty_orders_cron');
});

if (!function_exists('check_warranty_orders')) {
    function check_warranty_orders() {

        $warranty_duration = get_option('warranty_order_duration', 1);
        $args = array(
            'status' => 'wc-warranty',
            'date_modified' => '<=' . date('Y-m-d H:i:s', strtotime("-$warranty_duration hours")),
            'return' => 'ids',
        );
    
        $orders = wc_get_orders($args);
    
        if (!empty($orders)) {
    
            $admin_email = get_option('admin_email');
            $message = "Reminder: The following orders have been in warranty status for over $warranty_duration hours:\n\n";
    
            foreach ($orders as $order_id) {
                $order = wc_get_order($order_id);
                if (!$order) {
                    continue;
                }
    
                $customer_name = $order->get_billing_first_name() . ' ' . $order->get_billing_last_name();
                $customer_email = $order->get_billing_email();
                $customer_phone = $order->get_billing_phone();
                $order_date = $order->get_date_created()->date('F j, Y');
                $order_total = wc_format_decimal($order->get_total(), 2) . ' ' . get_woocommerce_currency_symbol();
    
                $items = $order->get_items();
                $item_details = '';
                foreach ($items as $item) {
                    $item_details .= sprintf(
                        "- %s (x%d)\n",
                        $item->get_name(),
                        $item->get_quantity()
                    );
                }
    
                $message .= sprintf(
                    "Order ID: %d\n" .
                    "Order Date: %s\n" .
                    "Order Total: %s\n\n" .
                    "Customer Details:\n" .
                    "Name: %s\n" .
                    "Email: %s\n" .
                    "Phone: %s\n\n" .
                    "Order Items:\n%s\n\n" .
                    "---------------------------\n\n",
                    $order_id,
                    $order_date,
                    $order_total,
                    $customer_name,
                    $customer_email,
                    $customer_phone,
                    $item_details
                );
            }
    
            wp_mail(
                $admin_email,
                __("Orders in Warranty Status for Over $warranty_duration Hours", 'thegoat'),
                $message
            );
        }
    }    
}

add_action('check_warranty_orders_cron', 'check_warranty_orders');
