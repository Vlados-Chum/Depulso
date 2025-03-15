<?php 
// Provide _points API
add_action('rest_api_init', function() {
    register_rest_route('custom-api/v1', '/get-user-points/', array(
        'methods'  => 'GET',
        'callback' => 'get_user_points_by_email',
        'permission_callback' => '__return_true' // Secure in production
        // 'permission_callback' => function(WP_REST_Request $request) {
        //     return $request->get_header('X-API-KEY') === 'your-secure-api-key';
        // }
        
    ));
});

function get_user_points_by_email(WP_REST_Request $request) {
    $email = sanitize_email($request->get_param('email'));

    if (empty($email)) {
        error_log("missing_email {$email}");
        return;
        
    }

    $user = get_user_by('email', $email);
    if (!$user) {
        error_log("User not found {$email}");
        return;
    }

    $points = get_user_meta($user->ID, '_points', true);
    $tier_id = get_user_meta($user->ID, '_tier_id', true);

    $tier_mapping = [
        25 => 'Master Tier',
        26 => 'Legendary Tier',
        27 => 'Goat Tier',
        779 => 'God Tier',
        3609 => 'Master Tier',
        3610 => 'Legendary Tier',
        3611 => 'Goat Tier',
        3612 => 'God Tier'
    ];
    
    $tier_name = isset($tier_mapping[$tier_id]) ? $tier_mapping[$tier_id] : '';


    return rest_ensure_response(['email' => $email, 'points' => $points, 'tier' => $tier_name]);
}

// Accept Updates from Store
add_action('rest_api_init', function() {
    register_rest_route('custom-api/v1', '/update-user-points/', array(
        'methods' => 'POST',
        'callback' => 'update_user_points_by_email',
        'permission_callback' => '__return_true' // Secure in production
    ));
});

function update_user_points_by_email(WP_REST_Request $request) {
    $params = $request->get_json_params();
    $email = sanitize_email($params['email']);
    $points = sanitize_text_field($params['points']);

    if (empty($email) || !is_numeric($points)) {
        error_log("Email and points are required and must be numeric {$points}");
        return;
    }

    $user = get_user_by('email', $email);
    if (!$user) {
        error_log("User not found {$user}");
        return;
    }

    update_user_meta($user->ID, '_points', $points);

    return rest_ensure_response(['success' => true, 'message' => 'User points updated successfully']);
}

// Sync _points to Store on update (memberhip)
add_action('updated_user_meta', function($meta_id, $object_id, $meta_key, $_meta_value) {
    if ($meta_key !== '_points') return;

    $user = get_user_by('ID', $object_id);
    if (!$user) return;

    $api_url = 'https://staging-store.goatclub.store/wp-json/custom-api/v1/update-user-points/';
    $response = wp_remote_post($api_url, array(
        'method'    => 'POST',
        'body'      => json_encode(['email' => $user->user_email, 'points' => $_meta_value]),
        'headers'   => array('Content-Type' => 'application/json'),
        // 'headers' => array('Content-Type' => 'application/json', 'X-API-KEY' => 'your-secure-api-key')
    ));

    if (is_wp_error($response)) {
        error_log("Error syncing points to Site B: " . $response->get_error_message());
    } else {
        error_log("Points successfully synced to Site B for {$user->user_email}");
    }
}, 10, 4);

// Sync "_tier_id" meta to Store when updated on Main site
add_action('updated_user_meta', function($meta_id, $object_id, $meta_key, $_meta_value) {
    if ($meta_key !== '_tier_id') return; 

    $user = get_user_by('ID', $object_id);
    if (!$user) return;

    $tier_mapping = [
        25 => 'Master Tier',
        26 => 'Legendary Tier',
        27 => 'Goat Tier',
        779 => 'God Tier',
        3609 => 'Master Tier',
        3610 => 'Legendary Tier',
        3611 => 'Goat Tier',
        3612 => 'God Tier'
    ];

    $tier_title = isset($tier_mapping[$_meta_value]) ? $tier_mapping[$_meta_value] : '';

    $api_url = 'https://staging-store.goatclub.store/wp-json/custom-api/v1/update-user-tier/';

    $body = json_encode([
        'email' => $user->user_email,
        'tier' => $tier_title,
    ]);

    $response = wp_remote_post($api_url, [
        'method'    => 'POST',
        'body'      => $body,
        'headers'   => ['Content-Type' => 'application/json'],
    ]);

    if (is_wp_error($response)) {
        goat_raffles_log_error("❌ Error syncing tier to Store: " . $response->get_error_message());
    } else {
        goat_raffles_log_error("✅ Tier successfully synced to Store for {$user->user_email} ({$tier_title})");
    }
}, 10, 4);