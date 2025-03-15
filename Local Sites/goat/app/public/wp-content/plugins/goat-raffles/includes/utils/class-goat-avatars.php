<?php
// Include the necessary files manually
if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('Goat_avatars') ) :
    class Goat_avatars {
        public function __construct() {
            add_action('wp_ajax_upload_custom_avatar', [$this, 'handle_custom_avatar_upload']);
            add_action('wp_ajax_nopriv_upload_custom_avatar', [$this, 'handle_custom_avatar_upload']);
            add_filter('get_avatar', [$this, 'custom_get_avatar_with_attributes'], 10, 5);
            
            add_action('wp_ajax_set_prebuilt_avatar', [$this, 'set_prebuilt_avatar']);
            add_action('wp_ajax_nopriv_set_prebuilt_avatar', [$this, 'set_prebuilt_avatar']);
        }

        public function set_prebuilt_avatar() {
            if (!is_user_logged_in()) {
                wp_send_json_error(['message' => 'You must be logged in to select an avatar.']);
            }

            $avatar_url = sanitize_text_field($_POST['avatar_url']);
            if (empty($avatar_url)) {
                wp_send_json_error(['message' => 'No avatar URL provided.']);
            }

            $user_id = get_current_user_id();
            update_user_meta($user_id, 'custom_avatar_url', $avatar_url);

            wp_send_json_success(['url' => $avatar_url]);
        }


        public function custom_get_avatar_with_attributes($avatar, $id_or_email, $size, $default, $args) {
            // Get the user ID
            $user_id = false;

            if (is_numeric($id_or_email)) {
                $user_id = (int) $id_or_email;
            } elseif (is_object($id_or_email) && !empty($id_or_email->user_id)) {
                $user_id = (int) $id_or_email->user_id;
            } elseif (is_email($id_or_email)) {
                $user = get_user_by('email', $id_or_email);
                if ($user) {
                    $user_id = $user->ID;
                }
            }

            if (!$user_id) {
                return $avatar; // Return the default avatar if no user ID is found
            }

            // Check if the user has a custom avatar
            $custom_avatar_url = get_user_meta($user_id, 'custom_avatar_url', true);

            if ($custom_avatar_url) {
                // Get the WordPress uploads base URL
                // $upload_dir = wp_upload_dir();
                $custom_avatar_url = get_home_url() . $custom_avatar_url;

                // Construct the list of attributes
                $attributes = [
                    'src'   => esc_url($custom_avatar_url),
                    'class' => esc_attr($args['class'] ?? 'avatar avatar-' . $size),
                    'width' => (int) $size,
                    'height' => (int) $size,
                ];

                // Include any extra attributes
                if (!empty($args['extra_attr'])) {
                    $attributes['extra_attr'] = $args['extra_attr'];
                }

                // Convert attributes array to an HTML string
                $attributes_html = '';
                foreach ($attributes as $key => $value) {
                    if ($key === 'extra_attr') {
                        $attributes_html .= ' ' . $value;
                    } else {
                        $attributes_html .= sprintf(' %s="%s"', $key, $value);
                    }
                }

                // Build the custom avatar HTML
                $avatar = sprintf('<img%s />', $attributes_html);
            }

            return $avatar;
        }

        public function handle_custom_avatar_upload() {
            // Check user permissions
            if (!is_user_logged_in()) {
                wp_send_json_error(['message' => 'You must be logged in to upload.']);
            }

            // Verify file
            if (empty($_FILES['custom-avatar'])) {
                wp_send_json_error(['message' => 'No file uploaded.']);
            }
            if ($_FILES['custom-avatar']['error'] !== UPLOAD_ERR_OK) {
                wp_send_json_error(['message' => 'File upload error: ' . print_r($_FILES['custom-avatar'], true)]);
            }
            set_time_limit(100);

            $file = $_FILES['custom-avatar'];

            // Handle file upload
            $upload_dir = wp_upload_dir();
            $custom_dir = $upload_dir['basedir'] . '/custom_avatars';
            if (!file_exists($custom_dir)) {
                mkdir($custom_dir, 0755, true);
            }

            $file_name = sanitize_file_name($file['name']);
            $file_path = $custom_dir . '/' . $file_name;

            if (move_uploaded_file($file['tmp_name'], $file_path)) {
                $relative_url = str_replace($upload_dir['basedir'], '/wp-content/uploads/', $file_path);

                // Update user meta
                $user_id = get_current_user_id();
                update_user_meta($user_id, 'custom_avatar_url', $relative_url);

                wp_send_json_success(['url' => $relative_url]);
            } else {
                wp_send_json_error(['message' => 'Failed to move uploaded file.']);
            }
        }
    }
endif;
$Goat_avatars = new Goat_avatars();