<?php
function goat_raffles_create_error_log_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'error_log';
    
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        error_message text NOT NULL,
        error_time datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

register_activation_hook(__FILE__, 'goat_raffles_create_error_log_table');

function goat_raffles_notify_admin($error_message) {
    $admin_email = get_option('admin_email');
    $subject = "New Error Logged on Your Site";
    $message = get_home_url() . "/wp-admin/admin.php?page=goat_log_page \n\nAn error has been logged on your site:\n\n";
    $message .= $error_message;
    $headers = array('Content-Type: text/plain; charset=UTF-8');

    wp_mail($admin_email, $subject, $message, $headers);
}

function goat_raffles_log_error($error_message) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'error_log';

    $wpdb->insert(
        $table_name,
        array(
            'error_message' => sanitize_text_field($error_message),
        )
    );
    //goat_raffles_notify_admin($error_message);
}

// Add a new column to the Users table
add_filter('manage_users_columns', 'add_custom_user_meta_column');
function add_custom_user_meta_column($columns) {
    $columns['custom_meta_field'] = __('Custom Field', 'textdomain'); // Replace 'Custom Field' with your column name
    return $columns;
}

// Populate the column with data
add_action('manage_users_custom_column', 'show_custom_user_meta_column', 10, 3);
function show_custom_user_meta_column($value, $column_name, $user_id) {
    if ('custom_meta_field' === $column_name) {
        // Replace 'your_meta_key' with your actual meta key
        $meta_value = get_user_meta($user_id, '_raffles_entries', true);
        return $meta_value ? esc_html($meta_value) : __('N/A', 'textdomain');
    }
    return $value;
}

// Make the column sortable (Optional)
add_filter('manage_users_sortable_columns', 'make_custom_column_sortable');
function make_custom_column_sortable($sortable_columns) {
    $sortable_columns['custom_meta_field'] = 'custom_meta_field'; // Use the same key as the column
    return $sortable_columns;
}

// Handle sorting by custom meta field (Optional)
add_action('pre_get_users', 'sort_users_by_custom_meta');
function sort_users_by_custom_meta($query) {
    if (!is_admin() || $query->get('orderby') !== 'custom_meta_field') {
        return;
    }

    $query->set('meta_key', '_raffles_entries'); // Replace 'your_meta_key' with your actual meta key
    $query->set('orderby', 'meta_value'); // Use 'meta_value_num' if the meta field is numeric
}
